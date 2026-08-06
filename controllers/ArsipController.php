<?php
/**
 * Controller Arsip.
 */
class ArsipController extends Controller
{
    private function data()
    {
        return new Arsip();
    }

    public function index()
    {
        require_permission('view', 'arsip');

        $perPage = 10;
        $page = max(1, (int)query('page', 1));
        $search = trim(query('search'));
        $kategori = query('kategori');

        $where = '1=1';
        $params = [];
        if ($kategori !== '' && in_array($kategori, ['SK', 'AD/ART', 'Sertifikat', 'Dokumen Penting'])) {
            $where .= " AND kategori = ?";
            $params[] = $kategori;
        }

        $pagination = $this->data()->paginate($perPage, $page, $search, null, $where, $params);

        view('arsip/index', [
            'title'      => 'Arsip',
            'breadcrumb' => ['Administrasi', 'Arsip'],
            'pagination' => $pagination,
            'search'     => $search,
            'kategori'   => $kategori,
        ]);
    }

    public function create()
    {
        require_permission('create', 'arsip');

        view('arsip/form', [
            'title'      => 'Tambah Arsip',
            'breadcrumb' => ['Administrasi', ['label' => 'Arsip', 'url' => 'arsip'], 'Tambah'],
            'arsip'      => null,
            'errors'     => form_errors(),
        ]);
    }

    public function store()
    {
        require_permission('create', 'arsip');
        csrf_verify();

        $errors = validate($_POST, [
            'judul'    => 'required',
            'kategori' => 'required|in:SK,AD/ART,Sertifikat,Dokumen Penting',
        ]);

        if (!empty($errors)) {
            with_errors($errors, $_POST);
            set_flash('error', 'Periksa kembali isian form.');
            redirect('arsip/create');
        }

        $data = [
            'judul'     => trim(input('judul')),
            'kategori'  => input('kategori'),
            'keterangan' => trim(input('keterangan')),
        ];

        try {
            if (!empty($_FILES['file']['name'])) {
                $data['file'] = upload_file($_FILES['file'], 'arsip', ALLOWED_DOC, MAX_UPLOAD_SIZE);
            }
        } catch (Exception $e) {
            with_errors([], $_POST);
            set_flash('error', $e->getMessage());
            redirect('arsip/create');
        }

        if (empty($data['file'])) {
            with_errors(['file' => 'File arsip wajib diunggah.'], $_POST);
            set_flash('error', 'File arsip wajib diunggah.');
            redirect('arsip/create');
        }

        $this->data()->create($data);
        flash_success('Arsip berhasil disimpan.');
        redirect('arsip');
    }

    public function edit($id)
    {
        require_permission('edit', 'arsip');

        $arsip = $this->data()->find((int)$id);
        if (!$arsip) abort(404, 'Arsip tidak ditemukan.');

        $errors = form_errors();
        if (!empty($errors)) {
            $arsip = array_merge($arsip, $_SESSION['form_data'] ?? []);
            unset($_SESSION['form_data']);
        }

        view('arsip/form', [
            'title'      => 'Edit Arsip',
            'breadcrumb' => ['Administrasi', ['label' => 'Arsip', 'url' => 'arsip'], 'Edit'],
            'arsip'      => $arsip,
            'errors'     => $errors,
        ]);
    }

    public function update($id)
    {
        require_permission('edit', 'arsip');
        csrf_verify();

        $arsip = $this->data()->find((int)$id);
        if (!$arsip) abort(404, 'Arsip tidak ditemukan.');

        $errors = validate($_POST, [
            'judul'    => 'required',
            'kategori' => 'required|in:SK,AD/ART,Sertifikat,Dokumen Penting',
        ]);

        if (!empty($errors)) {
            with_errors($errors, $_POST);
            set_flash('error', 'Periksa kembali isian form.');
            redirect('arsip/edit/' . $id);
        }

        $data = [
            'judul'      => trim(input('judul')),
            'kategori'   => input('kategori'),
            'keterangan' => trim(input('keterangan')),
        ];

        try {
            if (!empty($_FILES['file']['name'])) {
                $data['file'] = upload_file($_FILES['file'], 'arsip', ALLOWED_DOC, MAX_UPLOAD_SIZE);
                delete_uploaded_file('arsip', $arsip['file']);
            }
        } catch (Exception $e) {
            with_errors([], $_POST);
            set_flash('error', $e->getMessage());
            redirect('arsip/edit/' . $id);
        }

        $this->data()->update($id, $data);
        flash_success('Arsip berhasil diperbarui.');
        redirect('arsip');
    }

    public function destroy($id)
    {
        require_permission('delete', 'arsip');
        csrf_verify();

        $arsip = $this->data()->find((int)$id);
        if (!$arsip) abort(404, 'Arsip tidak ditemukan.');

        delete_uploaded_file('arsip', $arsip['file']);
        $this->data()->delete($id);
        flash_success('Arsip berhasil dihapus.');
        redirect('arsip');
    }

    public function download($id)
    {
        require_permission('view', 'arsip');

        $arsip = $this->data()->find((int)$id);
        if (!$arsip || !$arsip['file']) abort(404, 'File tidak ditemukan.');

        $path = upload_path('arsip', $arsip['file']);
        if (!file_exists($path)) abort(404, 'File tidak ditemukan.');

        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $arsip['file'] . '"');
        header('Cache-Control: max-age=0');
        readfile($path);
        exit;
    }
}
