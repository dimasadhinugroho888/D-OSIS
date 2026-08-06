<?php
/**
 * Controller Pengumuman.
 */
class PengumumanController extends Controller
{
    private function data()
    {
        return new Pengumuman();
    }

    public function index()
    {
        require_permission('view', 'pengumuman');

        $perPage = 10;
        $page = max(1, (int)query('page', 1));
        $search = trim(query('search'));

        $pagination = $this->data()->paginate($perPage, $page, $search, null, '1=1', [], 'tanggal_publikasi DESC, id DESC');

        view('pengumuman/index', [
            'title'      => 'Pengumuman',
            'breadcrumb' => ['Kegiatan', 'Pengumuman'],
            'pagination' => $pagination,
            'search'     => $search,
        ]);
    }

    public function create()
    {
        require_permission('create', 'pengumuman');

        view('pengumuman/form', [
            'title'      => 'Tambah Pengumuman',
            'breadcrumb' => ['Kegiatan', ['label' => 'Pengumuman', 'url' => 'pengumuman'], 'Tambah'],
            'pengumuman' => null,
            'errors'     => form_errors(),
        ]);
    }

    public function store()
    {
        require_permission('create', 'pengumuman');
        csrf_verify();

        $errors = validate($_POST, [
            'judul'             => 'required',
            'isi'               => 'required',
            'tanggal_publikasi' => 'required',
        ]);

        if (!empty($errors)) {
            with_errors($errors, $_POST);
            set_flash('error', 'Periksa kembali isian form.');
            redirect('pengumuman/create');
        }

        $data = [
            'judul'             => trim(input('judul')),
            'isi'               => trim(input('isi')),
            'tanggal_publikasi' => input('tanggal_publikasi') . ':00',
        ];

        try {
            if (!empty($_FILES['lampiran']['name'])) {
                $data['lampiran'] = upload_file($_FILES['lampiran'], 'pengumuman', ALLOWED_PDF, MAX_UPLOAD_SIZE);
            }
        } catch (Exception $e) {
            with_errors([], $_POST);
            set_flash('error', $e->getMessage());
            redirect('pengumuman/create');
        }

        $this->data()->create($data);
        flash_success('Pengumuman berhasil dipublikasikan.');
        redirect('pengumuman');
    }

    public function edit($id)
    {
        require_permission('edit', 'pengumuman');

        $pengumuman = $this->data()->find((int)$id);
        if (!$pengumuman) abort(404, 'Pengumuman tidak ditemukan.');

        $errors = form_errors();
        if (!empty($errors)) {
            $pengumuman = array_merge($pengumuman, $_SESSION['form_data'] ?? []);
            unset($_SESSION['form_data']);
        }

        view('pengumuman/form', [
            'title'      => 'Edit Pengumuman',
            'breadcrumb' => ['Kegiatan', ['label' => 'Pengumuman', 'url' => 'pengumuman'], 'Edit'],
            'pengumuman' => $pengumuman,
            'errors'     => $errors,
        ]);
    }

    public function update($id)
    {
        require_permission('edit', 'pengumuman');
        csrf_verify();

        $pengumuman = $this->data()->find((int)$id);
        if (!$pengumuman) abort(404, 'Pengumuman tidak ditemukan.');

        $errors = validate($_POST, [
            'judul'             => 'required',
            'isi'               => 'required',
            'tanggal_publikasi' => 'required',
        ]);

        if (!empty($errors)) {
            with_errors($errors, $_POST);
            set_flash('error', 'Periksa kembali isian form.');
            redirect('pengumuman/edit/' . $id);
        }

        $data = [
            'judul'             => trim(input('judul')),
            'isi'               => trim(input('isi')),
            'tanggal_publikasi' => input('tanggal_publikasi') . ':00',
        ];

        try {
            if (!empty($_FILES['lampiran']['name'])) {
                $data['lampiran'] = upload_file($_FILES['lampiran'], 'pengumuman', ALLOWED_PDF, MAX_UPLOAD_SIZE);
                delete_uploaded_file('pengumuman', $pengumuman['lampiran']);
            }
        } catch (Exception $e) {
            with_errors([], $_POST);
            set_flash('error', $e->getMessage());
            redirect('pengumuman/edit/' . $id);
        }

        $this->data()->update($id, $data);
        flash_success('Pengumuman berhasil diperbarui.');
        redirect('pengumuman');
    }

    public function destroy($id)
    {
        require_permission('delete', 'pengumuman');
        csrf_verify();

        $pengumuman = $this->data()->find((int)$id);
        if (!$pengumuman) abort(404, 'Pengumuman tidak ditemukan.');

        delete_uploaded_file('pengumuman', $pengumuman['lampiran']);
        $this->data()->delete($id);
        flash_success('Pengumuman berhasil dihapus.');
        redirect('pengumuman');
    }

    public function download($id)
    {
        require_permission('view', 'pengumuman');

        $pengumuman = $this->data()->find((int)$id);
        if (!$pengumuman || !$pengumuman['lampiran']) abort(404, 'File tidak ditemukan.');

        $path = upload_path('pengumuman', $pengumuman['lampiran']);
        if (!file_exists($path)) abort(404, 'File tidak ditemukan.');

        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $pengumuman['lampiran'] . '"');
        header('Cache-Control: max-age=0');
        readfile($path);
        exit;
    }
}
