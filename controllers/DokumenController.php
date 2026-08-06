<?php
/**
 * Controller Proposal & LPJ.
 */
class DokumenController extends Controller
{
    private function data()
    {
        return new Dokumen();
    }

    public function index()
    {
        require_permission('view', 'proposal');

        $perPage = 10;
        $page = max(1, (int)query('page', 1));
        $search = trim(query('search'));
        $jenis = query('jenis');
        $status = query('status');

        $where = '1=1';
        $params = [];
        if ($jenis !== '' && in_array($jenis, ['Proposal', 'LPJ'])) {
            $where .= " AND jenis = ?";
            $params[] = $jenis;
        }
        if ($status !== '' && in_array($status, ['Draft', 'Disetujui', 'Revisi'])) {
            $where .= " AND status = ?";
            $params[] = $status;
        }

        $pagination = $this->data()->paginate($perPage, $page, $search, null, $where, $params);

        view('proposal/index', [
            'title'      => 'Proposal & LPJ',
            'breadcrumb' => ['Administrasi', 'Proposal & LPJ'],
            'pagination' => $pagination,
            'search'     => $search,
            'jenis'      => $jenis,
            'status'     => $status,
        ]);
    }

    public function create()
    {
        require_permission('create', 'proposal');

        view('proposal/form', [
            'title'      => 'Tambah Dokumen',
            'breadcrumb' => ['Administrasi', ['label' => 'Proposal & LPJ', 'url' => 'proposal'], 'Tambah'],
            'dokumen'    => null,
            'errors'     => form_errors(),
        ]);
    }

    public function store()
    {
        require_permission('create', 'proposal');
        csrf_verify();

        $errors = validate($_POST, [
            'nama_kegiatan' => 'required',
            'jenis'         => 'required|in:Proposal,LPJ',
            'status'        => 'required|in:Draft,Disetujui,Revisi',
        ]);

        if (!empty($errors)) {
            with_errors($errors, $_POST);
            set_flash('error', 'Periksa kembali isian form.');
            redirect('proposal/create');
        }

        $jenis = input('jenis');
        $dir = $jenis === 'Proposal' ? 'proposal' : 'lpj';

        $data = [
            'nama_kegiatan' => trim(input('nama_kegiatan')),
            'jenis'         => $jenis,
            'status'        => input('status'),
        ];

        try {
            if (!empty($_FILES['file']['name'])) {
                $data['file'] = upload_file($_FILES['file'], $dir, ALLOWED_PDF, MAX_UPLOAD_SIZE);
            }
        } catch (Exception $e) {
            with_errors([], $_POST);
            set_flash('error', $e->getMessage());
            redirect('proposal/create');
        }

        if (empty($data['file'])) {
            with_errors(['file' => 'File dokumen wajib diunggah.'], $_POST);
            set_flash('error', 'File dokumen wajib diunggah.');
            redirect('proposal/create');
        }

        $this->data()->create($data);
        flash_success('Dokumen berhasil disimpan.');
        redirect('proposal');
    }

    public function edit($id)
    {
        require_permission('edit', 'proposal');

        $dokumen = $this->data()->find((int)$id);
        if (!$dokumen) abort(404, 'Dokumen tidak ditemukan.');

        $errors = form_errors();
        if (!empty($errors)) {
            $dokumen = array_merge($dokumen, $_SESSION['form_data'] ?? []);
            unset($_SESSION['form_data']);
        }

        view('proposal/form', [
            'title'      => 'Edit Dokumen',
            'breadcrumb' => ['Administrasi', ['label' => 'Proposal & LPJ', 'url' => 'proposal'], 'Edit'],
            'dokumen'    => $dokumen,
            'errors'     => $errors,
        ]);
    }

    public function update($id)
    {
        require_permission('edit', 'proposal');
        csrf_verify();

        $dokumen = $this->data()->find((int)$id);
        if (!$dokumen) abort(404, 'Dokumen tidak ditemukan.');

        $errors = validate($_POST, [
            'nama_kegiatan' => 'required',
            'jenis'         => 'required|in:Proposal,LPJ',
            'status'        => 'required|in:Draft,Disetujui,Revisi',
        ]);

        if (!empty($errors)) {
            with_errors($errors, $_POST);
            set_flash('error', 'Periksa kembali isian form.');
            redirect('proposal/edit/' . $id);
        }

        $jenis = input('jenis');
        $dir = $jenis === 'Proposal' ? 'proposal' : 'lpj';

        $data = [
            'nama_kegiatan' => trim(input('nama_kegiatan')),
            'jenis'         => $jenis,
            'status'        => input('status'),
        ];

        try {
            if (!empty($_FILES['file']['name'])) {
                $data['file'] = upload_file($_FILES['file'], $dir, ALLOWED_PDF, MAX_UPLOAD_SIZE);
                $oldDir = $dokumen['jenis'] === 'Proposal' ? 'proposal' : 'lpj';
                delete_uploaded_file($oldDir, $dokumen['file']);
            }
        } catch (Exception $e) {
            with_errors([], $_POST);
            set_flash('error', $e->getMessage());
            redirect('proposal/edit/' . $id);
        }

        $this->data()->update($id, $data);
        flash_success('Dokumen berhasil diperbarui.');
        redirect('proposal');
    }

    public function destroy($id)
    {
        require_permission('delete', 'proposal');
        csrf_verify();

        $dokumen = $this->data()->find((int)$id);
        if (!$dokumen) abort(404, 'Dokumen tidak ditemukan.');

        $dir = $dokumen['jenis'] === 'Proposal' ? 'proposal' : 'lpj';
        delete_uploaded_file($dir, $dokumen['file']);
        $this->data()->delete($id);
        flash_success('Dokumen berhasil dihapus.');
        redirect('proposal');
    }

    public function download($id)
    {
        require_permission('view', 'proposal');

        $dokumen = $this->data()->find((int)$id);
        if (!$dokumen || !$dokumen['file']) abort(404, 'File tidak ditemukan.');

        $dir = $dokumen['jenis'] === 'Proposal' ? 'proposal' : 'lpj';
        $path = upload_path($dir, $dokumen['file']);
        if (!file_exists($path)) abort(404, 'File tidak ditemukan.');

        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $dokumen['file'] . '"');
        header('Cache-Control: max-age=0');
        readfile($path);
        exit;
    }
}
