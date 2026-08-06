<?php
/**
 * Controller Manajemen Pengguna & Profil.
 */
class UserController extends Controller
{
    private function data()
    {
        return new User();
    }

    public function index()
    {
        require_role('administrator');

        $perPage = 10;
        $page = max(1, (int)query('page', 1));
        $search = trim(query('search'));

        $pagination = $this->data()->paginate($perPage, $page, $search);

        view('user/index', [
            'title'      => 'Manajemen Pengguna',
            'breadcrumb' => ['Pengaturan', 'Manajemen Pengguna'],
            'pagination' => $pagination,
            'search'     => $search,
        ]);
    }

    public function create()
    {
        require_role('administrator');

        view('user/form', [
            'title'      => 'Tambah Pengguna',
            'breadcrumb' => ['Pengaturan', ['label' => 'Manajemen Pengguna', 'url' => 'user'], 'Tambah'],
            'user'       => null,
            'errors'     => form_errors(),
        ]);
    }

    public function store()
    {
        require_role('administrator');
        csrf_verify();

        $errors = validate($_POST, [
            'username' => 'required|min:3',
            'nama'     => 'required',
            'password' => 'required|min:6',
            'role'     => 'required|in:administrator,pembina,pengurus',
        ]);

        if (!empty($errors)) {
            with_errors($errors, $_POST);
            set_flash('error', 'Periksa kembali isian form.');
            redirect('user/create');
        }

        if ($this->data()->findByUsername(input('username'))) {
            with_errors(['username' => 'Username sudah digunakan.'], $_POST);
            set_flash('error', 'Username sudah digunakan.');
            redirect('user/create');
        }

        $this->data()->create([
            'username' => trim(input('username')),
            'password' => password_hash(input('password'), PASSWORD_BCRYPT),
            'nama'     => trim(input('nama')),
            'role'     => input('role'),
            'status'   => input('status'),
        ]);

        flash_success('Pengguna baru berhasil ditambahkan.');
        redirect('user');
    }

    public function edit($id)
    {
        require_role('administrator');

        $user = $this->data()->find((int)$id);
        if (!$user) abort(404, 'Pengguna tidak ditemukan.');

        $errors = form_errors();
        if (!empty($errors)) {
            $user = array_merge($user, $_SESSION['form_data'] ?? []);
            unset($_SESSION['form_data']);
        }

        view('user/form', [
            'title'      => 'Edit Pengguna',
            'breadcrumb' => ['Pengaturan', ['label' => 'Manajemen Pengguna', 'url' => 'user'], 'Edit'],
            'user'       => $user,
            'errors'     => $errors,
        ]);
    }

    public function update($id)
    {
        require_role('administrator');
        csrf_verify();

        $user = $this->data()->find((int)$id);
        if (!$user) abort(404, 'Pengguna tidak ditemukan.');

        $errors = validate($_POST, [
            'username' => 'required|min:3',
            'nama'     => 'required',
            'role'     => 'required|in:administrator,pembina,pengurus',
            'password' => 'min:6',
        ]);

        if (!empty($errors)) {
            with_errors($errors, $_POST);
            set_flash('error', 'Periksa kembali isian form.');
            redirect('user/edit/' . $id);
        }

        $existing = $this->data()->findByUsername(input('username'));
        if ($existing && (int)$existing['id'] !== (int)$id) {
            with_errors(['username' => 'Username sudah digunakan.'], $_POST);
            set_flash('error', 'Username sudah digunakan.');
            redirect('user/edit/' . $id);
        }

        $data = [
            'username' => trim(input('username')),
            'nama'     => trim(input('nama')),
            'role'     => input('role'),
            'status'   => input('status'),
        ];

        if (input('password') !== '') {
            $data['password'] = password_hash(input('password'), PASSWORD_BCRYPT);
        }

        $this->data()->update($id, $data);
        flash_success('Pengguna berhasil diperbarui.');
        redirect('user');
    }

    public function destroy($id)
    {
        require_role('administrator');
        csrf_verify();

        $user = $this->data()->find((int)$id);
        if (!$user) abort(404, 'Pengguna tidak ditemukan.');

        if ((int)$id === (int)auth()['id']) {
            set_flash('error', 'Tidak dapat menghapus akun yang sedang digunakan.');
            redirect('user');
        }

        $this->data()->delete($id);
        flash_success('Pengguna berhasil dihapus.');
        redirect('user');
    }

    /**
     * GET /profil - Profil pengguna yang login.
     */
    public function profil()
    {
        $user = $this->data()->find((int)auth()['id']);
        if (!$user) abort(404, 'Pengguna tidak ditemukan.');

        view('user/profil', [
            'title'      => 'Profil Saya',
            'breadcrumb' => ['Profil Saya'],
            'user'       => $user,
            'errors'     => form_errors(),
        ]);
    }

    /**
     * POST /profil/update - Perbarui profil.
     */
    public function updateProfil()
    {
        csrf_verify();

        $id = (int)auth()['id'];
        $user = $this->data()->find($id);

        $errors = validate($_POST, [
            'nama'      => 'required',
            'username'  => 'required|min:3',
            'password'  => 'min:6',
        ]);

        if (!empty($errors)) {
            with_errors($errors, $_POST);
            set_flash('error', 'Periksa kembali isian form.');
            redirect('profil');
        }

        $existing = $this->data()->findByUsername(input('username'));
        if ($existing && (int)$existing['id'] !== $id) {
            with_errors(['username' => 'Username sudah digunakan.'], $_POST);
            set_flash('error', 'Username sudah digunakan.');
            redirect('profil');
        }

        $data = [
            'nama'     => trim(input('nama')),
            'username' => trim(input('username')),
        ];

        if (input('password') !== '') {
            $data['password'] = password_hash(input('password'), PASSWORD_BCRYPT);
        }

        $this->data()->update($id, $data);

        $_SESSION['user']['nama'] = $data['nama'];
        $_SESSION['user']['username'] = $data['username'];

        flash_success('Profil berhasil diperbarui.');
        redirect('profil');
    }
}
