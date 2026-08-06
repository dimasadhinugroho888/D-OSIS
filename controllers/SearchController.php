<?php
/**
 * Controller Pencarian Global.
 */
class SearchController extends Controller
{
    public function index()
    {
        $q = trim(query('q'));
        if ($q === '') {
            redirect('dashboard');
        }

        $limit = 5;

        $results = [];

        if (can('view', 'anggota')) {
            $results['Anggota'] = (new Anggota())->where([
                'status' => 'Aktif',
            ], 'id DESC');
            $results['Anggota'] = array_filter($results['Anggota'], fn($r) => stripos($r['nama'], $q) !== false || stripos($r['nis'], $q) !== false || stripos($r['kelas'] ?? '', $q) !== false);
            $results['Anggota'] = array_slice($results['Anggota'], 0, $limit);
        }

        if (can('view', 'program')) {
            $results['Program Kerja'] = array_slice((new ProgramKerja())->query(
                "SELECT * FROM program_kerja WHERE nama_program LIKE ? OR divisi LIKE ? OR penanggung_jawab LIKE ? ORDER BY id DESC",
                ["%$q%", "%$q%", "%$q%"]
            ), 0, $limit);
        }

        if (can('view', 'agenda')) {
            $results['Agenda'] = array_slice((new Agenda())->query(
                "SELECT * FROM agenda WHERE nama_agenda LIKE ? OR lokasi LIKE ? OR penanggung_jawab LIKE ? ORDER BY tanggal DESC",
                ["%$q%", "%$q%", "%$q%"]
            ), 0, $limit);
        }

        if (can('view', 'pengumuman')) {
            $results['Pengumuman'] = array_slice((new Pengumuman())->query(
                "SELECT * FROM pengumuman WHERE judul LIKE ? OR isi LIKE ? ORDER BY tanggal_publikasi DESC",
                ["%$q%", "%$q%"]
            ), 0, $limit);
        }

        if (can('view', 'inventaris')) {
            $results['Inventaris'] = array_slice((new Inventaris())->query(
                "SELECT * FROM inventaris WHERE nama_barang LIKE ? OR kategori LIKE ? ORDER BY id DESC",
                ["%$q%", "%$q%"]
            ), 0, $limit);
        }

        if (can('view', 'surat')) {
            $results['Surat'] = array_slice((new Surat())->query(
                "SELECT * FROM surat WHERE nomor_surat LIKE ? OR perihal LIKE ? OR asal_tujuan LIKE ? ORDER BY tanggal DESC",
                ["%$q%", "%$q%", "%$q%"]
            ), 0, $limit);
        }

        if (can('view', 'proposal')) {
            $results['Proposal & LPJ'] = array_slice((new Dokumen())->query(
                "SELECT * FROM dokumen WHERE nama_kegiatan LIKE ? ORDER BY id DESC",
                ["%$q%"]
            ), 0, $limit);
        }

        if (can('view', 'arsip')) {
            $results['Arsip'] = array_slice((new Arsip())->query(
                "SELECT * FROM arsip WHERE judul LIKE ? OR kategori LIKE ? ORDER BY id DESC",
                ["%$q%", "%$q%"]
            ), 0, $limit);
        }

        $total = array_sum(array_map('count', $results));

        view('search/index', [
            'title'      => 'Hasil Pencarian',
            'breadcrumb' => ['Pencarian: ' . truncate($q, 30)],
            'q'          => $q,
            'results'    => $results,
            'total'      => $total,
        ]);
    }
}
