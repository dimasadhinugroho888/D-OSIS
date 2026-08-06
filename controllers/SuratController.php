<?php
/**
 * Controller Surat Menyurat (Masuk & Keluar).
 */
class SuratController extends Controller
{
    private function data()
    {
        return new Surat();
    }

    private function romanMonth($month)
    {
        $roman = ['', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
        return $roman[(int)$month] ?? $month;
    }

    /**
     * Generate nomor surat otomatis.
     */
    public function generateNomor($jenis, $tanggal, $kode = null)
    {
        $format = Pengaturan::get('format_nomor_surat', '{no}/{OSIS}/{kode}/{bulan}/{tahun}');
        $tahun = date('Y', strtotime($tanggal));

        $count = $this->data()->countWhere("jenis = ? AND YEAR(tanggal) = ?", [$jenis, $tahun]);
        $no = str_pad($count + 1, 3, '0', STR_PAD_LEFT);

        $kode = $kode !== '' && $kode !== null
            ? $kode
            : ($jenis === 'masuk' ? Pengaturan::get('kode_surat_masuk', 'SM') : Pengaturan::get('kode_surat_keluar', 'SK'));

        $replace = [
            '{no}'    => $no,
            '{OSIS}'  => 'OSIS',
            '{kode}'  => $kode,
            '{bulan}' => $this->romanMonth(date('n', strtotime($tanggal))),
            '{tahun}' => $tahun,
        ];

        return strtr($format, $replace);
    }

    /**
     * GET /surat/nomor - Endpoint AJAX untuk preview nomor surat.
     */
    public function nomorAjax()
    {
        require_permission('view', 'surat');

        $jenis = query('jenis', 'keluar');
        $tanggal = query('tanggal', date('Y-m-d'));
        $kode = query('kode');

        if (!in_array($jenis, ['masuk', 'keluar'])) $jenis = 'keluar';

        json_response(['success' => true, 'nomor' => $this->generateNomor($jenis, $tanggal, $kode)]);
    }

    /**
     * GET /surat - Daftar semua surat.
     */
    public function index()
    {
        require_permission('view', 'surat');

        $perPage = 10;
        $page = max(1, (int)query('page', 1));
        $search = trim(query('search'));
        $jenis = query('jenis');

        $where = '1=1';
        $params = [];
        if ($jenis !== '' && in_array($jenis, ['masuk', 'keluar'])) {
            $where .= " AND jenis = ?";
            $params[] = $jenis;
        }

        $pagination = $this->data()->paginate($perPage, $page, $search, null, $where, $params, 'tanggal DESC, id DESC');

        view('surat/index', [
            'title'      => 'Surat Menyurat',
            'breadcrumb' => ['Administrasi', 'Surat Menyurat'],
            'pagination' => $pagination,
            'search'     => $search,
            'jenis'      => $jenis,
        ]);
    }

    public function masuk()
    {
        redirect('surat?jenis=masuk');
    }

    public function keluar()
    {
        redirect('surat?jenis=keluar');
    }

    public function create()
    {
        require_permission('create', 'surat');

        $jenis = query('jenis', 'keluar');

        view('surat/form', [
            'title'      => 'Tambah Surat',
            'breadcrumb' => ['Administrasi', ['label' => 'Surat Menyurat', 'url' => 'surat'], 'Tambah'],
            'surat'      => null,
            'errors'     => form_errors(),
            'jenis'      => $jenis,
        ]);
    }

    public function store()
    {
        require_permission('create', 'surat');
        csrf_verify();

        $jenis = input('jenis', 'keluar');
        if (!in_array($jenis, ['masuk', 'keluar'])) $jenis = 'keluar';

        $errors = validate($_POST, [
            'jenis'    => 'required|in:masuk,keluar',
            'perihal'  => 'required',
            'tanggal'  => 'required|date',
        ]);

        if (!empty($errors)) {
            with_errors($errors, $_POST);
            set_flash('error', 'Periksa kembali isian form.');
            redirect('surat/create?jenis=' . $jenis);
        }

        $tanggal = input('tanggal');
        $nomorSurat = trim(input('nomor_surat'));
        if ($nomorSurat === '') {
            $nomorSurat = $this->generateNomor($jenis, $tanggal, input('kode'));
        }

        $data = [
            'jenis'       => $jenis,
            'nomor_surat' => $nomorSurat,
            'asal_tujuan' => trim(input('asal_tujuan')),
            'perihal'     => trim(input('perihal')),
            'tanggal'     => $tanggal,
        ];

        try {
            if (!empty($_FILES['file']['name'])) {
                $data['file'] = upload_file($_FILES['file'], 'surat', ALLOWED_PDF, MAX_UPLOAD_SIZE);
            }
        } catch (Exception $e) {
            with_errors([], $_POST);
            set_flash('error', $e->getMessage());
            redirect('surat/create?jenis=' . $jenis);
        }

        $this->data()->create($data);
        flash_success('Surat berhasil disimpan.');
        redirect('surat');
    }

    public function edit($id)
    {
        require_permission('edit', 'surat');

        $surat = $this->data()->find((int)$id);
        if (!$surat) abort(404, 'Surat tidak ditemukan.');

        $errors = form_errors();
        if (!empty($errors)) {
            $surat = array_merge($surat, $_SESSION['form_data'] ?? []);
            unset($_SESSION['form_data']);
        }

        view('surat/form', [
            'title'      => 'Edit Surat',
            'breadcrumb' => ['Administrasi', ['label' => 'Surat Menyurat', 'url' => 'surat'], 'Edit'],
            'surat'      => $surat,
            'errors'     => $errors,
            'jenis'      => $surat['jenis'],
        ]);
    }

    public function update($id)
    {
        require_permission('edit', 'surat');
        csrf_verify();

        $surat = $this->data()->find((int)$id);
        if (!$surat) abort(404, 'Surat tidak ditemukan.');

        $jenis = input('jenis', $surat['jenis']);
        if (!in_array($jenis, ['masuk', 'keluar'])) $jenis = $surat['jenis'];

        $errors = validate($_POST, [
            'perihal' => 'required',
            'tanggal' => 'required|date',
        ]);

        if (!empty($errors)) {
            with_errors($errors, $_POST);
            set_flash('error', 'Periksa kembali isian form.');
            redirect('surat/edit/' . $id);
        }

        $data = [
            'jenis'       => $jenis,
            'nomor_surat' => trim(input('nomor_surat')) ?: $surat['nomor_surat'],
            'asal_tujuan' => trim(input('asal_tujuan')),
            'perihal'     => trim(input('perihal')),
            'tanggal'     => input('tanggal'),
        ];

        try {
            if (!empty($_FILES['file']['name'])) {
                $data['file'] = upload_file($_FILES['file'], 'surat', ALLOWED_PDF, MAX_UPLOAD_SIZE);
                delete_uploaded_file('surat', $surat['file']);
            }
        } catch (Exception $e) {
            with_errors([], $_POST);
            set_flash('error', $e->getMessage());
            redirect('surat/edit/' . $id);
        }

        $this->data()->update($id, $data);
        flash_success('Surat berhasil diperbarui.');
        redirect('surat');
    }

    public function destroy($id)
    {
        require_permission('delete', 'surat');
        csrf_verify();

        $surat = $this->data()->find((int)$id);
        if (!$surat) abort(404, 'Surat tidak ditemukan.');

        delete_uploaded_file('surat', $surat['file']);
        $this->data()->delete($id);
        flash_success('Surat berhasil dihapus.');
        redirect('surat');
    }

    public function download($id)
    {
        require_permission('view', 'surat');

        $surat = $this->data()->find((int)$id);
        if (!$surat || !$surat['file']) abort(404, 'File tidak ditemukan.');

        $path = upload_path('surat', $surat['file']);
        if (!file_exists($path)) abort(404, 'File tidak ditemukan.');

        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $surat['file'] . '"');
        header('Cache-Control: max-age=0');
        readfile($path);
        exit;
    }
}
