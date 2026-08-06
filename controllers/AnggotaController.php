<?php
/**
 * Controller Manajemen Anggota OSIS.
 */
class AnggotaController extends Controller
{
    private function data()
    {
        return new Anggota();
    }

    private function periodeList()
    {
        return (new Periode())->all('tahun_awal DESC');
    }

    /**
     * GET /anggota - Daftar anggota.
     */
    public function index()
    {
        require_permission('view', 'anggota');

        $perPage = 10;
        $page = max(1, (int)query('page', 1));
        $search = trim(query('search'));
        $status = query('status');
        $divisi = query('divisi');

        $where = '1=1';
        $params = [];
        if ($status !== '' && in_array($status, ['Aktif', 'Nonaktif'])) {
            $where .= " AND status = ?";
            $params[] = $status;
        }
        if ($divisi !== '') {
            $where .= " AND divisi = ?";
            $params[] = $divisi;
        }

        $pagination = $this->data()->paginate($perPage, $page, $search, null, $where, $params);

        view('anggota/index', [
            'title'      => 'Data Anggota',
            'breadcrumb' => ['Organisasi', 'Data Anggota'],
            'pagination' => $pagination,
            'search'     => $search,
            'status'     => $status,
            'divisi'     => $divisi,
            'divisiList' => daftar_divisi(),
        ]);
    }

    /**
     * GET /anggota/create - Form tambah anggota.
     */
    public function create()
    {
        require_permission('create', 'anggota');

        view('anggota/form', [
            'title'      => 'Tambah Anggota',
            'breadcrumb' => ['Organisasi', ['label' => 'Data Anggota', 'url' => 'anggota'], 'Tambah'],
            'anggota'    => null,
            'errors'     => form_errors(),
            'periodeList' => $this->periodeList(),
            'periodeAktif' => Periode::periodeAktif(),
        ]);
    }

    /**
     * POST /anggota/store - Simpan anggota baru.
     */
    public function store()
    {
        require_permission('create', 'anggota');
        csrf_verify();

        $errors = validate($_POST, [
            'nis'           => 'required',
            'nama'          => 'required',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'kelas'         => 'required',
        ]);

        if (!empty($errors)) {
            with_errors($errors, $_POST);
            set_flash('error', 'Periksa kembali isian form.');
            redirect('anggota/create');
        }

        $existing = $this->data()->findWhere(['nis' => input('nis')]);
        if ($existing) {
            with_errors(['nis' => 'NIS sudah terdaftar.'], $_POST);
            set_flash('error', 'NIS ' . e(input('nis')) . ' sudah terdaftar.');
            redirect('anggota/create');
        }

        $data = [
            'nis'           => trim(input('nis')),
            'nama'          => trim(input('nama')),
            'jenis_kelamin' => input('jenis_kelamin'),
            'kelas'         => trim(input('kelas')),
            'jabatan'       => input('jabatan'),
            'divisi'        => input('divisi'),
            'nomor_hp'      => trim(input('nomor_hp')),
            'email'         => trim(input('email')),
            'alamat'        => trim(input('alamat')),
            'periode_id'    => input('periode_id') ?: null,
            'status'        => input('status'),
        ];

        try {
            if (!empty($_FILES['foto']['name'])) {
                $data['foto'] = upload_file($_FILES['foto'], 'anggota', ALLOWED_IMAGE, MAX_IMAGE_SIZE);
            }
        } catch (Exception $e) {
            with_errors([], $_POST);
            set_flash('error', $e->getMessage());
            redirect('anggota/create');
        }

        $this->data()->create($data);
        flash_success('Data anggota berhasil ditambahkan.');
        redirect('anggota');
    }

    /**
     * GET /anggota/{id} - Detail anggota.
     */
    public function show($id)
    {
        require_permission('view', 'anggota');

        $anggota = $this->data()->find((int)$id);
        if (!$anggota) abort(404, 'Anggota tidak ditemukan.');

        $periode = $anggota['periode_id'] ? (new Periode())->find($anggota['periode_id']) : null;

        view('anggota/show', [
            'title'      => 'Detail Anggota',
            'breadcrumb' => ['Organisasi', ['label' => 'Data Anggota', 'url' => 'anggota'], $anggota['nama']],
            'anggota'    => $anggota,
            'periode'    => $periode,
        ]);
    }

    /**
     * GET /anggota/edit/{id} - Form edit anggota.
     */
    public function edit($id)
    {
        require_permission('edit', 'anggota');

        $anggota = $this->data()->find((int)$id);
        if (!$anggota) abort(404, 'Anggota tidak ditemukan.');

        $errors = form_errors();
        if (!empty($errors)) {
            $anggota = array_merge($anggota, array_intersect_key($_SESSION['form_data'] ?? [], array_flip([
                'nis', 'nama', 'jenis_kelamin', 'kelas', 'jabatan', 'divisi', 'nomor_hp', 'email', 'alamat', 'status', 'periode_id'
            ])));
            unset($_SESSION['form_data']);
        }

        view('anggota/form', [
            'title'      => 'Edit Anggota',
            'breadcrumb' => ['Organisasi', ['label' => 'Data Anggota', 'url' => 'anggota'], 'Edit'],
            'anggota'    => $anggota,
            'errors'     => $errors,
            'periodeList' => $this->periodeList(),
            'periodeAktif' => Periode::periodeAktif(),
        ]);
    }

    /**
     * POST /anggota/update/{id} - Update anggota.
     */
    public function update($id)
    {
        require_permission('edit', 'anggota');
        csrf_verify();

        $anggota = $this->data()->find((int)$id);
        if (!$anggota) abort(404, 'Anggota tidak ditemukan.');

        $errors = validate($_POST, [
            'nis'           => 'required',
            'nama'          => 'required',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'kelas'         => 'required',
        ]);

        if (!empty($errors)) {
            with_errors($errors, $_POST);
            set_flash('error', 'Periksa kembali isian form.');
            redirect('anggota/edit/' . $id);
        }

        $existing = $this->data()->findWhere(['nis' => input('nis')]);
        if ($existing && (int)$existing['id'] !== (int)$id) {
            with_errors(['nis' => 'NIS sudah terdaftar.'], $_POST);
            set_flash('error', 'NIS ' . e(input('nis')) . ' sudah terdaftar.');
            redirect('anggota/edit/' . $id);
        }

        $data = [
            'nis'           => trim(input('nis')),
            'nama'          => trim(input('nama')),
            'jenis_kelamin' => input('jenis_kelamin'),
            'kelas'         => trim(input('kelas')),
            'jabatan'       => input('jabatan'),
            'divisi'        => input('divisi'),
            'nomor_hp'      => trim(input('nomor_hp')),
            'email'         => trim(input('email')),
            'alamat'        => trim(input('alamat')),
            'periode_id'    => input('periode_id') ?: null,
            'status'        => input('status'),
        ];

        try {
            if (!empty($_FILES['foto']['name'])) {
                $data['foto'] = upload_file($_FILES['foto'], 'anggota', ALLOWED_IMAGE, MAX_IMAGE_SIZE);
                delete_uploaded_file('anggota', $anggota['foto']);
            }
        } catch (Exception $e) {
            with_errors([], $_POST);
            set_flash('error', $e->getMessage());
            redirect('anggota/edit/' . $id);
        }

        $this->data()->update($id, $data);
        flash_success('Data anggota berhasil diperbarui.');
        redirect('anggota');
    }

    /**
     * POST /anggota/delete/{id} - Hapus anggota.
     */
    public function destroy($id)
    {
        require_permission('delete', 'anggota');
        csrf_verify();

        $anggota = $this->data()->find((int)$id);
        if (!$anggota) abort(404, 'Anggota tidak ditemukan.');

        delete_uploaded_file('anggota', $anggota['foto']);
        $this->data()->delete($id);

        flash_success('Data anggota berhasil dihapus.');
        redirect('anggota');
    }
}
