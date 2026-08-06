<?php
/**
 * Controller Struktur Organisasi.
 */
class StrukturController extends Controller
{
    /**
     * GET /struktur - Struktur & daftar pengurus.
     */
    public function index()
    {
        require_permission('view', 'struktur');

        $anggota = new Anggota();
        $pengurus = $anggota->terstruktur();

        view('struktur/index', [
            'title'      => 'Struktur Organisasi',
            'breadcrumb' => ['Organisasi', 'Struktur Organisasi'],
            'pengurus'   => $pengurus,
        ]);
    }

    /**
     * GET /struktur/bagan - Bagan sederhana.
     */
    public function bagan()
    {
        require_permission('view', 'struktur');

        $anggota = new Anggota();
        $pengurus = $anggota->terstruktur();

        // Kelompokkan berdasarkan jabatan
        $grouped = ['Ketua' => null, 'Wakil Ketua' => null, 'Sekretaris' => null, 'Bendahara' => null, 'Seksi' => []];
        foreach ($pengurus as $p) {
            if ($p['jabatan'] === 'Koordinator Seksi') {
                $grouped['Seksi'][] = $p;
            } elseif (isset($grouped[$p['jabatan']])) {
                $grouped[$p['jabatan']] = $p;
            }
        }

        view('struktur/bagan', [
            'title'      => 'Bagan Struktur',
            'breadcrumb' => ['Organisasi', ['label' => 'Struktur Organisasi', 'url' => 'struktur'], 'Bagan'],
            'grouped'    => $grouped,
        ]);
    }

    /**
     * POST /struktur/simpan - Simpan susunan pengurus.
     */
    public function save()
    {
        require_permission('edit', 'struktur');
        csrf_verify();

        $jabatanMap = [
            'ketua'        => 'Ketua',
            'wakil_ketua'  => 'Wakil Ketua',
            'sekretaris'   => 'Sekretaris',
            'bendahara'    => 'Bendahara',
        ];

        $anggota = new Anggota();
        $seksiIds = input('seksi', []);

        // Reset jabatan koordinator yang lama
        $anggota->raw("UPDATE anggota SET jabatan = 'Anggota' WHERE jabatan = 'Koordinator Seksi'");
        foreach ((array)$seksiIds as $id) {
            if ((int)$id > 0) {
                $anggota->update((int)$id, ['jabatan' => 'Koordinator Seksi']);
            }
        }

        foreach ($jabatanMap as $field => $jabatan) {
            $id = (int)input($field);
            if ($id > 0) {
                $anggota->update($id, ['jabatan' => $jabatan]);
            }
        }

        flash_success('Struktur organisasi berhasil diperbarui.');
        redirect('struktur');
    }
}
