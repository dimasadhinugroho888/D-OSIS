<?php
/**
 * Controller Keuangan (Pemasukan & Pengeluaran).
 */
class KeuanganController extends Controller
{
    private function data()
    {
        return new Keuangan();
    }

    public function index()
    {
        require_permission('view', 'keuangan');

        $perPage = 10;
        $page = max(1, (int)query('page', 1));
        $search = trim(query('search'));
        $jenis = query('jenis');
        $bulan = query('bulan');
        $tahun = query('tahun', date('Y'));

        $where = '1=1';
        $params = [];
        if ($jenis !== '' && in_array($jenis, ['pemasukan', 'pengeluaran'])) {
            $where .= " AND jenis = ?";
            $params[] = $jenis;
        }
        if ($bulan !== '' && (int)$bulan >= 1 && (int)$bulan <= 12) {
            $where .= " AND MONTH(tanggal) = ?";
            $params[] = (int)$bulan;
        }
        $where .= " AND YEAR(tanggal) = ?";
        $params[] = (int)$tahun;

        $pagination = $this->data()->paginate($perPage, $page, $search, null, $where, $params, 'tanggal DESC, id DESC');

        view('keuangan/index', [
            'title'      => 'Keuangan',
            'breadcrumb' => ['Administrasi', 'Keuangan'],
            'pagination' => $pagination,
            'search'     => $search,
            'jenis'      => $jenis,
            'bulan'      => $bulan,
            'tahun'      => $tahun,
            'saldo'      => Keuangan::saldo(),
            'totalMasuk' => Keuangan::totalMasuk(),
            'totalKeluar' => Keuangan::totalKeluar(),
        ]);
    }

    public function create()
    {
        require_permission('create', 'keuangan');

        view('keuangan/form', [
            'title'      => 'Tambah Transaksi',
            'breadcrumb' => ['Administrasi', ['label' => 'Keuangan', 'url' => 'keuangan'], 'Tambah'],
            'transaksi'  => null,
            'errors'     => form_errors(),
        ]);
    }

    public function store()
    {
        require_permission('create', 'keuangan');
        csrf_verify();

        $errors = validate($_POST, [
            'jenis'   => 'required|in:pemasukan,pengeluaran',
            'tanggal' => 'required|date',
            'kategori' => 'required',
            'nominal' => 'required|numeric',
        ]);

        if (!empty($errors)) {
            with_errors($errors, $_POST);
            set_flash('error', 'Periksa kembali isian form.');
            redirect('keuangan/create');
        }

        $data = [
            'jenis'      => input('jenis'),
            'tanggal'    => input('tanggal'),
            'kategori'   => trim(input('kategori')),
            'nominal'    => (float)input('nominal'),
            'keterangan' => trim(input('keterangan')),
        ];

        try {
            if (!empty($_FILES['bukti']['name'])) {
                $data['bukti'] = upload_file($_FILES['bukti'], 'keuangan', ALLOWED_IMAGE, MAX_IMAGE_SIZE);
            }
        } catch (Exception $e) {
            with_errors([], $_POST);
            set_flash('error', $e->getMessage());
            redirect('keuangan/create');
        }

        $this->data()->create($data);
        flash_success('Transaksi keuangan berhasil disimpan.');
        redirect('keuangan');
    }

    public function edit($id)
    {
        require_permission('edit', 'keuangan');

        $transaksi = $this->data()->find((int)$id);
        if (!$transaksi) abort(404, 'Transaksi tidak ditemukan.');

        $errors = form_errors();
        if (!empty($errors)) {
            $transaksi = array_merge($transaksi, $_SESSION['form_data'] ?? []);
            unset($_SESSION['form_data']);
        }

        view('keuangan/form', [
            'title'      => 'Edit Transaksi',
            'breadcrumb' => ['Administrasi', ['label' => 'Keuangan', 'url' => 'keuangan'], 'Edit'],
            'transaksi'  => $transaksi,
            'errors'     => $errors,
        ]);
    }

    public function update($id)
    {
        require_permission('edit', 'keuangan');
        csrf_verify();

        $transaksi = $this->data()->find((int)$id);
        if (!$transaksi) abort(404, 'Transaksi tidak ditemukan.');

        $errors = validate($_POST, [
            'jenis'   => 'required|in:pemasukan,pengeluaran',
            'tanggal' => 'required|date',
            'kategori' => 'required',
            'nominal' => 'required|numeric',
        ]);

        if (!empty($errors)) {
            with_errors($errors, $_POST);
            set_flash('error', 'Periksa kembali isian form.');
            redirect('keuangan/edit/' . $id);
        }

        $data = [
            'jenis'      => input('jenis'),
            'tanggal'    => input('tanggal'),
            'kategori'   => trim(input('kategori')),
            'nominal'    => (float)input('nominal'),
            'keterangan' => trim(input('keterangan')),
        ];

        try {
            if (!empty($_FILES['bukti']['name'])) {
                $data['bukti'] = upload_file($_FILES['bukti'], 'keuangan', ALLOWED_IMAGE, MAX_IMAGE_SIZE);
                delete_uploaded_file('keuangan', $transaksi['bukti']);
            }
        } catch (Exception $e) {
            with_errors([], $_POST);
            set_flash('error', $e->getMessage());
            redirect('keuangan/edit/' . $id);
        }

        $this->data()->update($id, $data);
        flash_success('Transaksi berhasil diperbarui.');
        redirect('keuangan');
    }

    public function destroy($id)
    {
        require_permission('delete', 'keuangan');
        csrf_verify();

        $transaksi = $this->data()->find((int)$id);
        if (!$transaksi) abort(404, 'Transaksi tidak ditemukan.');

        delete_uploaded_file('keuangan', $transaksi['bukti']);
        $this->data()->delete($id);
        flash_success('Transaksi berhasil dihapus.');
        redirect('keuangan');
    }

    public function laporan()
    {
        require_permission('view', 'keuangan');

        $tahun = (int)query('tahun', date('Y'));
        $rekap = $this->data()->rekapBulanan($tahun);

        view('keuangan/laporan', [
            'title'      => 'Laporan Keuangan',
            'breadcrumb' => ['Administrasi', ['label' => 'Keuangan', 'url' => 'keuangan'], 'Laporan'],
            'tahun'      => $tahun,
            'rekap'      => $rekap,
            'saldo'      => Keuangan::saldo(),
            'totalMasuk' => Keuangan::totalMasuk(),
            'totalKeluar' => Keuangan::totalKeluar(),
        ]);
    }

    public function exportPdf()
    {
        require_permission('export', 'keuangan');

        $tahun = (int)query('tahun', date('Y'));
        $rows = $this->data()->query(
            "SELECT tanggal, jenis, kategori, nominal, keterangan FROM keuangan WHERE YEAR(tanggal) = ? ORDER BY tanggal ASC, id ASC",
            [$tahun]
        );

        $headers = ['Tanggal', 'Jenis', 'Kategori', 'Nominal', 'Keterangan'];
        $data = [];
        foreach ($rows as $r) {
            $data[] = [
                format_date($r['tanggal']),
                ucfirst($r['jenis']),
                $r['kategori'],
                number_format((float)$r['nominal'], 0, ',', '.'),
                $r['keterangan'] ?? '-',
            ];
        }

        export_pdf(
            'laporan_keuangan_' . $tahun . '.pdf',
            'Laporan Keuangan OSIS ' . $tahun,
            $headers,
            $data,
            ['Sekolah' => settings('nama_sekolah'), 'Total Pemasukan' => format_rupiah(Keuangan::totalMasuk()), 'Total Pengeluaran' => format_rupiah(Keuangan::totalKeluar()), 'Saldo' => format_rupiah(Keuangan::saldo())]
        );
    }

    public function exportExcel()
    {
        require_permission('export', 'keuangan');

        $tahun = (int)query('tahun', date('Y'));
        $rows = $this->data()->query(
            "SELECT tanggal, jenis, kategori, nominal, keterangan FROM keuangan WHERE YEAR(tanggal) = ? ORDER BY tanggal ASC, id ASC",
            [$tahun]
        );

        $headers = ['No', 'Tanggal', 'Jenis', 'Kategori', 'Nominal', 'Keterangan'];
        $data = [];
        $no = 1;
        foreach ($rows as $r) {
            $data[] = [$no++, $r['tanggal'], ucfirst($r['jenis']), $r['kategori'], (float)$r['nominal'], $r['keterangan'] ?? ''];
        }
        $data[] = ['', '', '', 'Total Pemasukan', (float)Keuangan::totalMasuk(), ''];
        $data[] = ['', '', '', 'Total Pengeluaran', (float)Keuangan::totalKeluar(), ''];
        $data[] = ['', '', '', 'Saldo', (float)Keuangan::saldo(), ''];

        export_excel('laporan_keuangan_' . $tahun . '.xls', $headers, $data);
    }
}
