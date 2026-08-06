<?php
/**
 * Controller Laporan.
 */
class LaporanController extends Controller
{
    public function index()
    {
        require_permission('view', 'laporan');

        view('laporan/index', [
            'title'      => 'Laporan',
            'breadcrumb' => ['Laporan'],
        ]);
    }

    public function anggota()
    {
        require_permission('view', 'laporan');

        $anggota = new Anggota();
        $periodeId = query('periode_id');
        $where = '1=1';
        $params = [];
        if ($periodeId !== '') {
            $where .= " AND periode_id = ?";
            $params[] = (int)$periodeId;
        }
        $rows = $anggota->whereRaw($where, $params);

        view('laporan/anggota', [
            'title'      => 'Laporan Anggota',
            'breadcrumb' => ['Laporan', 'Laporan Anggota'],
            'rows'       => $rows,
            'periodeList' => (new Periode())->all('tahun_awal DESC'),
            'periodeId'  => $periodeId,
        ]);
    }

    public function program()
    {
        require_permission('view', 'laporan');

        $program = new ProgramKerja();
        $status = query('status');
        $where = '1=1';
        $params = [];
        if ($status !== '' && in_array($status, ['Perencanaan', 'Berjalan', 'Selesai'])) {
            $where .= " AND status = ?";
            $params[] = $status;
        }
        $rows = $program->whereRaw($where, $params);

        view('laporan/program', [
            'title'      => 'Laporan Program Kerja',
            'breadcrumb' => ['Laporan', 'Laporan Program Kerja'],
            'rows'       => $rows,
            'status'     => $status,
        ]);
    }

    public function keuangan()
    {
        require_permission('view', 'laporan');

        $tahun = (int)query('tahun', date('Y'));
        $rekap = (new Keuangan())->rekapBulanan($tahun);

        view('laporan/keuangan', [
            'title'      => 'Laporan Keuangan',
            'breadcrumb' => ['Laporan', 'Laporan Keuangan'],
            'tahun'      => $tahun,
            'rekap'      => $rekap,
        ]);
    }

    public function inventaris()
    {
        require_permission('view', 'laporan');

        $rows = (new Inventaris())->all();
        view('laporan/inventaris', [
            'title'      => 'Laporan Inventaris',
            'breadcrumb' => ['Laporan', 'Laporan Inventaris'],
            'rows'       => $rows,
        ]);
    }

    public function anggotaPdf()
    {
        require_permission('export', 'laporan');
        $rows = (new Anggota())->all('nama ASC');
        $data = [];
        foreach ($rows as $r) {
            $data[] = [$r['nis'], $r['nama'], $r['jenis_kelamin'], $r['kelas'] ?? '-', $r['jabatan'] ?? '-', $r['status']];
        }
        export_pdf('laporan_anggota.pdf', 'Laporan Data Anggota OSIS', ['NIS', 'Nama', 'JK', 'Kelas', 'Jabatan', 'Status'], $data, ['Sekolah' => settings('nama_sekolah')]);
    }

    public function programPdf()
    {
        require_permission('export', 'laporan');
        $rows = (new ProgramKerja())->all();
        $data = [];
        foreach ($rows as $r) {
            $data[] = [$r['nama_program'], $r['divisi'] ?? '-', $r['penanggung_jawab'] ?? '-', format_date($r['tanggal_mulai']), format_date($r['tanggal_selesai']), $r['progress'] . '%', $r['status']];
        }
        export_pdf('laporan_program.pdf', 'Laporan Program Kerja OSIS', ['Program', 'Divisi', 'PJ', 'Mulai', 'Selesai', 'Progress', 'Status'], $data, ['Sekolah' => settings('nama_sekolah')]);
    }

    public function inventarisPdf()
    {
        require_permission('export', 'laporan');
        $rows = (new Inventaris())->all();
        $data = [];
        foreach ($rows as $r) {
            $data[] = [$r['nama_barang'], $r['kategori'] ?? '-', $r['jumlah'], $r['kondisi'], $r['lokasi_penyimpanan'] ?? '-', format_date($r['tanggal_pembelian'])];
        }
        export_pdf('laporan_inventaris.pdf', 'Laporan Inventaris OSIS', ['Barang', 'Kategori', 'Jumlah', 'Kondisi', 'Lokasi', 'Tgl Pembelian'], $data, ['Sekolah' => settings('nama_sekolah')]);
    }

    public function anggotaExcel()
    {
        require_permission('export', 'laporan');
        $rows = (new Anggota())->all('nama ASC');
        $data = [];
        foreach ($rows as $r) {
            $data[] = [$r['nis'], $r['nama'], $r['jenis_kelamin'], $r['kelas'] ?? '', $r['jabatan'] ?? '', $r['divisi'] ?? '', $r['nomor_hp'] ?? '', $r['email'] ?? '', $r['status']];
        }
        export_excel('laporan_anggota.xls', ['NIS', 'Nama', 'JK', 'Kelas', 'Jabatan', 'Divisi', 'No HP', 'Email', 'Status'], $data);
    }

    public function programExcel()
    {
        require_permission('export', 'laporan');
        $rows = (new ProgramKerja())->all();
        $data = [];
        foreach ($rows as $r) {
            $data[] = [$r['nama_program'], $r['divisi'] ?? '', $r['penanggung_jawab'] ?? '', $r['tanggal_mulai'], $r['tanggal_selesai'], (int)$r['progress'], $r['status']];
        }
        export_excel('laporan_program.xls', ['Program', 'Divisi', 'PJ', 'Mulai', 'Selesai', 'Progress (%)', 'Status'], $data);
    }

    public function inventarisExcel()
    {
        require_permission('export', 'laporan');
        $rows = (new Inventaris())->all();
        $data = [];
        foreach ($rows as $r) {
            $data[] = [$r['nama_barang'], $r['kategori'] ?? '', $r['jumlah'], $r['kondisi'], $r['lokasi_penyimpanan'] ?? '', $r['tanggal_pembelian']];
        }
        export_excel('laporan_inventaris.xls', ['Barang', 'Kategori', 'Jumlah', 'Kondisi', 'Lokasi', 'Tgl Pembelian'], $data);
    }
}
