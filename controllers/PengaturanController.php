<?php
/**
 * Controller Pengaturan Aplikasi.
 */
class PengaturanController extends Controller
{
    public function index()
    {
        require_role('administrator');
        redirect('pengaturan/profil');
    }

    /**
     * GET /pengaturan/profil - Profil sekolah & organisasi.
     */
    public function profil()
    {
        require_role('administrator');

        view('pengaturan/profil', [
            'title'      => 'Profil Sekolah',
            'breadcrumb' => ['Pengaturan', 'Profil Sekolah'],
            'data'       => Pengaturan::getAll(),
            'errors'     => form_errors(),
        ]);
    }

    /**
     * POST /pengaturan/profil/save - Simpan profil sekolah.
     */
    public function saveProfil()
    {
        require_role('administrator');
        csrf_verify();

        $fields = ['nama_sekolah', 'nama_osis', 'alamat_sekolah', 'email_sekolah', 'telepon_sekolah', 'tahun_ajaran'];

        foreach ($fields as $field) {
            if ($field === 'nama_sekolah') {
                if (trim(input($field)) === '') {
                    set_flash('error', 'Nama sekolah wajib diisi.');
                    redirect('pengaturan/profil');
                }
            }
            Pengaturan::set($field, trim(input($field)));
        }

        // Upload logo
        if (!empty($_FILES['logo_sekolah']['name'])) {
            try {
                $logo = upload_file($_FILES['logo_sekolah'], 'pengaturan', ALLOWED_IMAGE, MAX_IMAGE_SIZE);
                if ($logo) {
                    $old = Pengaturan::get('logo_sekolah');
                    Pengaturan::set('logo_sekolah', $logo);
                    delete_uploaded_file('pengaturan', $old);
                }
            } catch (Exception $e) {
                set_flash('error', $e->getMessage());
                redirect('pengaturan/profil');
            }
        }

        flash_success('Profil sekolah berhasil diperbarui.');
        redirect('pengaturan/profil');
    }

    /**
     * GET /pengaturan/periode - Periode kepengurusan.
     */
    public function periode()
    {
        require_role('administrator');

        view('pengaturan/periode', [
            'title'      => 'Periode Kepengurusan',
            'breadcrumb' => ['Pengaturan', 'Periode'],
            'periodeList' => (new Periode())->all('tahun_awal DESC'),
            'errors'     => form_errors(),
        ]);
    }

    public function storePeriode()
    {
        require_role('administrator');
        csrf_verify();

        $errors = validate($_POST, [
            'nama'        => 'required',
            'tahun_awal'  => 'required|numeric',
            'tahun_akhir' => 'required|numeric',
        ]);

        if (!empty($errors)) {
            with_errors($errors, $_POST);
            set_flash('error', 'Periksa kembali isian form.');
            redirect('pengaturan/periode');
        }

        $periode = new Periode();
        $id = $periode->create([
            'nama'        => trim(input('nama')),
            'tahun_awal'  => (int)input('tahun_awal'),
            'tahun_akhir' => (int)input('tahun_akhir'),
            'status'      => 'Nonaktif',
        ]);

        if (input('set_aktif') === '1') {
            $periode->setAktif($id);
        }

        flash_success('Periode kepengurusan berhasil ditambahkan.');
        redirect('pengaturan/periode');
    }

    public function updatePeriode($id)
    {
        require_role('administrator');
        csrf_verify();

        $periode = new Periode();
        $data = $periode->find((int)$id);
        if (!$data) abort(404, 'Periode tidak ditemukan.');

        $errors = validate($_POST, [
            'nama'        => 'required',
            'tahun_awal'  => 'required|numeric',
            'tahun_akhir' => 'required|numeric',
        ]);

        if (!empty($errors)) {
            with_errors($errors, $_POST);
            set_flash('error', 'Periksa kembali isian form.');
            redirect('pengaturan/periode');
        }

        $periode->update($id, [
            'nama'        => trim(input('nama')),
            'tahun_awal'  => (int)input('tahun_awal'),
            'tahun_akhir' => (int)input('tahun_akhir'),
        ]);

        if (input('set_aktif') === '1') {
            $periode->setAktif($id);
        }

        flash_success('Periode berhasil diperbarui.');
        redirect('pengaturan/periode');
    }

    public function deletePeriode($id)
    {
        require_role('administrator');
        csrf_verify();

        $periode = new Periode();
        $data = $periode->find((int)$id);
        if (!$data) abort(404, 'Periode tidak ditemukan.');

        if ($data['status'] === 'Aktif') {
            set_flash('error', 'Tidak dapat menghapus periode aktif.');
            redirect('pengaturan/periode');
        }

        $periode->delete($id);
        flash_success('Periode berhasil dihapus.');
        redirect('pengaturan/periode');
    }

    /**
     * GET /pengaturan/surat - Konfigurasi nomor surat.
     */
    public function surat()
    {
        require_role('administrator');

        view('pengaturan/surat', [
            'title'      => 'Format Nomor Surat',
            'breadcrumb' => ['Pengaturan', 'Format Nomor Surat'],
            'data'       => Pengaturan::getAll(),
        ]);
    }

    public function saveSurat()
    {
        require_role('administrator');
        csrf_verify();

        Pengaturan::set('format_nomor_surat', trim(input('format_nomor_surat')));
        Pengaturan::set('kode_surat_masuk', trim(input('kode_surat_masuk')));
        Pengaturan::set('kode_surat_keluar', trim(input('kode_surat_keluar')));

        flash_success('Format nomor surat berhasil disimpan.');
        redirect('pengaturan/surat');
    }

    /**
     * GET /pengaturan/backup - Backup database.
     */
    public function backup()
    {
        require_role('administrator');

        view('pengaturan/backup', [
            'title'      => 'Backup Database',
            'breadcrumb' => ['Pengaturan', 'Backup Database'],
            'size'       => 0,
        ]);
    }

    /**
     * POST /pengaturan/backup - Buat & unduh backup.
     */
    public function createBackup()
    {
        require_role('administrator');
        csrf_verify();

        try {
            $backup = backup_database();
            download_backup($backup['name']);
        } catch (Exception $e) {
            set_flash('error', $e->getMessage());
            redirect('pengaturan/backup');
        }
    }

    public function downloadBackup($file)
    {
        require_role('administrator');
        download_backup(basename($file));
    }
}
