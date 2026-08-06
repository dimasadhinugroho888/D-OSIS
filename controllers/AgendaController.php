<?php
/**
 * Controller Agenda.
 */
class AgendaController extends Controller
{
    private function data()
    {
        return new Agenda();
    }

    public function index()
    {
        require_permission('view', 'agenda');

        $perPage = 10;
        $page = max(1, (int)query('page', 1));
        $search = trim(query('search'));
        $bulan = query('bulan');
        $tahun = query('tahun', date('Y'));

        $where = '1=1';
        $params = [];
        if ($bulan !== '' && (int)$bulan >= 1 && (int)$bulan <= 12) {
            $where .= " AND MONTH(tanggal) = ?";
            $params[] = (int)$bulan;
        }
        $where .= " AND YEAR(tanggal) = ?";
        $params[] = (int)$tahun;

        $pagination = $this->data()->paginate($perPage, $page, $search, null, $where, $params, 'tanggal ASC, jam ASC');

        view('agenda/index', [
            'title'      => 'Agenda',
            'breadcrumb' => ['Kegiatan', 'Agenda'],
            'pagination' => $pagination,
            'search'     => $search,
            'bulan'      => $bulan,
            'tahun'      => $tahun,
        ]);
    }

    public function kalender()
    {
        require_permission('view', 'agenda');

        $tahun = (int)query('tahun', date('Y'));
        $bulan = (int)query('bulan', date('m'));
        $bulan = max(1, min(12, $bulan));

        $agendaModel = $this->data();
        $agendas = $agendaModel->forCalendar(
            sprintf('%04d-%02d-01', $tahun, $bulan),
            date('Y-m-t', strtotime(sprintf('%04d-%02d-01', $tahun, $bulan)))
        );

        // Kelompokkan agenda per tanggal
        $byDate = [];
        foreach ($agendas as $a) {
            $byDate[$a['tanggal']][] = $a;
        }

        view('agenda/kalender', [
            'title'      => 'Kalender Agenda',
            'breadcrumb' => ['Kegiatan', ['label' => 'Agenda', 'url' => 'agenda'], 'Kalender'],
            'tahun'      => $tahun,
            'bulan'      => $bulan,
            'byDate'     => $byDate,
        ]);
    }

    public function create()
    {
        require_permission('create', 'agenda');

        $anggota = new Anggota();
        $anggotaList = $anggota->where(['status' => 'Aktif'], 'nama ASC');

        view('agenda/form', [
            'title'       => 'Tambah Agenda',
            'breadcrumb'  => ['Kegiatan', ['label' => 'Agenda', 'url' => 'agenda'], 'Tambah'],
            'agenda'      => null,
            'errors'      => form_errors(),
            'anggotaList' => $anggotaList,
        ]);
    }

    public function store()
    {
        require_permission('create', 'agenda');
        csrf_verify();

        $errors = validate($_POST, [
            'nama_agenda' => 'required',
            'tanggal'     => 'required|date',
            'jam'         => 'time',
        ]);

        if (!empty($errors)) {
            with_errors($errors, $_POST);
            set_flash('error', 'Periksa kembali isian form.');
            redirect('agenda/create');
        }

        $this->data()->create([
            'nama_agenda'      => trim(input('nama_agenda')),
            'lokasi'           => trim(input('lokasi')),
            'deskripsi'        => trim(input('deskripsi')),
            'tanggal'          => input('tanggal'),
            'jam'              => input('jam') ?: null,
            'penanggung_jawab' => input('penanggung_jawab'),
        ]);

        flash_success('Agenda berhasil ditambahkan.');
        redirect('agenda');
    }

    public function edit($id)
    {
        require_permission('edit', 'agenda');

        $agenda = $this->data()->find((int)$id);
        if (!$agenda) abort(404, 'Agenda tidak ditemukan.');

        $errors = form_errors();
        if (!empty($errors)) {
            $agenda = array_merge($agenda, $_SESSION['form_data'] ?? []);
            unset($_SESSION['form_data']);
        }

        $anggota = new Anggota();
        $anggotaList = $anggota->where(['status' => 'Aktif'], 'nama ASC');

        view('agenda/form', [
            'title'       => 'Edit Agenda',
            'breadcrumb'  => ['Kegiatan', ['label' => 'Agenda', 'url' => 'agenda'], 'Edit'],
            'agenda'      => $agenda,
            'errors'      => $errors,
            'anggotaList' => $anggotaList,
        ]);
    }

    public function update($id)
    {
        require_permission('edit', 'agenda');
        csrf_verify();

        $agenda = $this->data()->find((int)$id);
        if (!$agenda) abort(404, 'Agenda tidak ditemukan.');

        $errors = validate($_POST, [
            'nama_agenda' => 'required',
            'tanggal'     => 'required|date',
            'jam'         => 'time',
        ]);

        if (!empty($errors)) {
            with_errors($errors, $_POST);
            set_flash('error', 'Periksa kembali isian form.');
            redirect('agenda/edit/' . $id);
        }

        $this->data()->update($id, [
            'nama_agenda'      => trim(input('nama_agenda')),
            'lokasi'           => trim(input('lokasi')),
            'deskripsi'        => trim(input('deskripsi')),
            'tanggal'          => input('tanggal'),
            'jam'              => input('jam') ?: null,
            'penanggung_jawab' => input('penanggung_jawab'),
        ]);

        flash_success('Agenda berhasil diperbarui.');
        redirect('agenda');
    }

    public function destroy($id)
    {
        require_permission('delete', 'agenda');
        csrf_verify();

        $agenda = $this->data()->find((int)$id);
        if (!$agenda) abort(404, 'Agenda tidak ditemukan.');

        $this->data()->delete($id);
        flash_success('Agenda berhasil dihapus.');
        redirect('agenda');
    }
}
