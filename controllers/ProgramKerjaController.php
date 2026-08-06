<?php
/**
 * Controller Program Kerja.
 */
class ProgramKerjaController extends Controller
{
    private function data()
    {
        return new ProgramKerja();
    }

    public function index()
    {
        require_permission('view', 'program');

        $perPage = 10;
        $page = max(1, (int)query('page', 1));
        $search = trim(query('search'));
        $status = query('status');

        $where = '1=1';
        $params = [];
        if ($status !== '' && in_array($status, ['Perencanaan', 'Berjalan', 'Selesai'])) {
            $where .= " AND status = ?";
            $params[] = $status;
        }

        $pagination = $this->data()->paginate($perPage, $page, $search, null, $where, $params);

        view('program/index', [
            'title'      => 'Program Kerja',
            'breadcrumb' => ['Kegiatan', 'Program Kerja'],
            'pagination' => $pagination,
            'search'     => $search,
            'status'     => $status,
        ]);
    }

    public function create()
    {
        require_permission('create', 'program');

        $anggota = new Anggota();
        $anggotaList = $anggota->where(['status' => 'Aktif'], 'nama ASC');

        view('program/form', [
            'title'       => 'Tambah Program Kerja',
            'breadcrumb'  => ['Kegiatan', ['label' => 'Program Kerja', 'url' => 'program'], 'Tambah'],
            'program'     => null,
            'errors'      => form_errors(),
            'anggotaList' => $anggotaList,
        ]);
    }

    public function store()
    {
        require_permission('create', 'program');
        csrf_verify();

        $errors = validate($_POST, [
            'nama_program' => 'required',
            'divisi'       => 'required',
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'progress'     => 'numeric',
            'status'       => 'required|in:Perencanaan,Berjalan,Selesai',
        ]);

        if (!empty($errors)) {
            with_errors($errors, $_POST);
            set_flash('error', 'Periksa kembali isian form.');
            redirect('program/create');
        }

        $this->data()->create([
            'nama_program'     => trim(input('nama_program')),
            'divisi'           => input('divisi'),
            'penanggung_jawab' => input('penanggung_jawab'),
            'deskripsi'        => trim(input('deskripsi')),
            'target'           => trim(input('target')),
            'tanggal_mulai'    => input('tanggal_mulai') ?: null,
            'tanggal_selesai'  => input('tanggal_selesai') ?: null,
            'progress'         => max(0, min(100, (int)input('progress', 0))),
            'status'           => input('status'),
        ]);

        flash_success('Program kerja berhasil ditambahkan.');
        redirect('program');
    }

    public function edit($id)
    {
        require_permission('edit', 'program');

        $program = $this->data()->find((int)$id);
        if (!$program) abort(404, 'Program kerja tidak ditemukan.');

        $errors = form_errors();
        if (!empty($errors)) {
            $program = array_merge($program, $_SESSION['form_data'] ?? []);
            unset($_SESSION['form_data']);
        }

        $anggota = new Anggota();
        $anggotaList = $anggota->where(['status' => 'Aktif'], 'nama ASC');

        view('program/form', [
            'title'       => 'Edit Program Kerja',
            'breadcrumb'  => ['Kegiatan', ['label' => 'Program Kerja', 'url' => 'program'], 'Edit'],
            'program'     => $program,
            'errors'      => $errors,
            'anggotaList' => $anggotaList,
        ]);
    }

    public function update($id)
    {
        require_permission('edit', 'program');
        csrf_verify();

        $program = $this->data()->find((int)$id);
        if (!$program) abort(404, 'Program kerja tidak ditemukan.');

        $errors = validate($_POST, [
            'nama_program' => 'required',
            'divisi'       => 'required',
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'progress'     => 'numeric',
            'status'       => 'required|in:Perencanaan,Berjalan,Selesai',
        ]);

        if (!empty($errors)) {
            with_errors($errors, $_POST);
            set_flash('error', 'Periksa kembali isian form.');
            redirect('program/edit/' . $id);
        }

        $this->data()->update($id, [
            'nama_program'     => trim(input('nama_program')),
            'divisi'           => input('divisi'),
            'penanggung_jawab' => input('penanggung_jawab'),
            'deskripsi'        => trim(input('deskripsi')),
            'target'           => trim(input('target')),
            'tanggal_mulai'    => input('tanggal_mulai') ?: null,
            'tanggal_selesai'  => input('tanggal_selesai') ?: null,
            'progress'         => max(0, min(100, (int)input('progress', 0))),
            'status'           => input('status'),
        ]);

        flash_success('Program kerja berhasil diperbarui.');
        redirect('program');
    }

    public function destroy($id)
    {
        require_permission('delete', 'program');
        csrf_verify();

        $program = $this->data()->find((int)$id);
        if (!$program) abort(404, 'Program kerja tidak ditemukan.');

        $this->data()->delete($id);
        flash_success('Program kerja berhasil dihapus.');
        redirect('program');
    }
}
