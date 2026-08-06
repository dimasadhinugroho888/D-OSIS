<?php
/**
 * Controller Dashboard.
 */
class DashboardController extends Controller
{
    public function index()
    {
        $anggota = new Anggota();
        $program = new ProgramKerja();
        $agenda = new Agenda();
        $inventaris = new Inventaris();
        $surat = new Surat();
        $pengumuman = new Pengumuman();
        $dokumen = new Dokumen();
        $dokumentasi = new Dokumentasi();
        $keuangan = new Keuangan();

        $periodeAktif = Periode::periodeAktif();

        $data = [
            'title'        => 'Dashboard',
            'breadcrumb'   => ['Dashboard'],
            'totalAnggota'   => $anggota->anggotaAktif(),
            'totalProgram'   => $program->count(),
            'totalAgenda'    => $agenda->count(),
            'totalInventaris'=> $inventaris->count(),
            'totalSurat'     => $surat->count(),
            'totalPengumuman'=> $pengumuman->count(),
            'totalProposal'  => $dokumen->countJenis('Proposal'),
            'totalLpj'       => $dokumen->countJenis('LPJ'),
            'totalDokumentasi' => $dokumentasi->count(),
            'saldo'          => Keuangan::saldo(),
            'totalMasuk'     => Keuangan::totalMasuk(),
            'totalKeluar'    => Keuangan::totalKeluar(),
            'agendaTerdekat' => $agenda->upcoming(5),
            'programTerbaru' => $program->all('created_at DESC, id DESC'),
            'pengumumanTerbaru' => $pengumuman->terbaru(5),
            'periodeAktif'   => $periodeAktif,
            'rekapKeuangan'  => $keuangan->rekapBulanan(),
            'progressRata'   => $program->progressRataRata(),
            'programSelesai' => $program->countWhere("status = 'Selesai'"),
        ];

        view('dashboard/index', $data);
    }
}
