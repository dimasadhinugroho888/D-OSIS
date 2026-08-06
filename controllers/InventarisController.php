<?php
/**
 * Controller Inventaris.
 */
class InventarisController extends Controller
{
    private function data()
    {
        return new Inventaris();
    }

    public function index()
    {
        require_permission('view', 'inventaris');

        $perPage = 10;
        $page = max(1, (int)query('page', 1));
        $search = trim(query('search'));
        $kondisi = query('kondisi');

        $where = '1=1';
        $params = [];
        if ($kondisi !== '' && in_array($kondisi, ['Baik', 'Rusak Ringan', 'Rusak Berat'])) {
            $where .= " AND kondisi = ?";
            $params[] = $kondisi;
        }

        $pagination = $this->data()->paginate($perPage, $page, $search, null, $where, $params);

        view('inventaris/index', [
            'title'      => 'Inventaris',
            'breadcrumb' => ['Administrasi', 'Inventaris'],
            'pagination' => $pagination,
            'search'     => $search,
            'kondisi'    => $kondisi,
        ]);
    }

    public function create()
    {
        require_permission('create', 'inventaris');

        view('inventaris/form', [
            'title'      => 'Tambah Barang',
            'breadcrumb' => ['Administrasi', ['label' => 'Inventaris', 'url' => 'inventaris'], 'Tambah'],
            'barang'     => null,
            'errors'     => form_errors(),
        ]);
    }

    public function store()
    {
        require_permission('create', 'inventaris');
        csrf_verify();

        $errors = validate($_POST, [
            'nama_barang' => 'required',
            'kategori'    => 'required',
            'jumlah'      => 'required|numeric',
            'kondisi'     => 'required|in:Baik,Rusak Ringan,Rusak Berat',
        ]);

        if (!empty($errors)) {
            with_errors($errors, $_POST);
            set_flash('error', 'Periksa kembali isian form.');
            redirect('inventaris/create');
        }

        $data = [
            'nama_barang'       => trim(input('nama_barang')),
            'kategori'          => input('kategori'),
            'jumlah'            => max(0, (int)input('jumlah')),
            'kondisi'           => input('kondisi'),
            'lokasi_penyimpanan' => trim(input('lokasi_penyimpanan')),
            'tanggal_pembelian' => input('tanggal_pembelian') ?: null,
            'keterangan'        => trim(input('keterangan')),
        ];

        try {
            if (!empty($_FILES['foto']['name'])) {
                $data['foto'] = upload_file($_FILES['foto'], 'inventaris', ALLOWED_IMAGE, MAX_IMAGE_SIZE);
            }
        } catch (Exception $e) {
            with_errors([], $_POST);
            set_flash('error', $e->getMessage());
            redirect('inventaris/create');
        }

        $this->data()->create($data);
        flash_success('Barang inventaris berhasil ditambahkan.');
        redirect('inventaris');
    }

    public function edit($id)
    {
        require_permission('edit', 'inventaris');

        $barang = $this->data()->find((int)$id);
        if (!$barang) abort(404, 'Barang tidak ditemukan.');

        $errors = form_errors();
        if (!empty($errors)) {
            $barang = array_merge($barang, $_SESSION['form_data'] ?? []);
            unset($_SESSION['form_data']);
        }

        view('inventaris/form', [
            'title'      => 'Edit Barang',
            'breadcrumb' => ['Administrasi', ['label' => 'Inventaris', 'url' => 'inventaris'], 'Edit'],
            'barang'     => $barang,
            'errors'     => $errors,
        ]);
    }

    public function update($id)
    {
        require_permission('edit', 'inventaris');
        csrf_verify();

        $barang = $this->data()->find((int)$id);
        if (!$barang) abort(404, 'Barang tidak ditemukan.');

        $errors = validate($_POST, [
            'nama_barang' => 'required',
            'kategori'    => 'required',
            'jumlah'      => 'required|numeric',
            'kondisi'     => 'required|in:Baik,Rusak Ringan,Rusak Berat',
        ]);

        if (!empty($errors)) {
            with_errors($errors, $_POST);
            set_flash('error', 'Periksa kembali isian form.');
            redirect('inventaris/edit/' . $id);
        }

        $data = [
            'nama_barang'       => trim(input('nama_barang')),
            'kategori'          => input('kategori'),
            'jumlah'            => max(0, (int)input('jumlah')),
            'kondisi'           => input('kondisi'),
            'lokasi_penyimpanan' => trim(input('lokasi_penyimpanan')),
            'tanggal_pembelian' => input('tanggal_pembelian') ?: null,
            'keterangan'        => trim(input('keterangan')),
        ];

        try {
            if (!empty($_FILES['foto']['name'])) {
                $data['foto'] = upload_file($_FILES['foto'], 'inventaris', ALLOWED_IMAGE, MAX_IMAGE_SIZE);
                delete_uploaded_file('inventaris', $barang['foto']);
            }
        } catch (Exception $e) {
            with_errors([], $_POST);
            set_flash('error', $e->getMessage());
            redirect('inventaris/edit/' . $id);
        }

        $this->data()->update($id, $data);
        flash_success('Barang inventaris berhasil diperbarui.');
        redirect('inventaris');
    }

    public function destroy($id)
    {
        require_permission('delete', 'inventaris');
        csrf_verify();

        $barang = $this->data()->find((int)$id);
        if (!$barang) abort(404, 'Barang tidak ditemukan.');

        delete_uploaded_file('inventaris', $barang['foto']);
        $this->data()->delete($id);
        flash_success('Barang inventaris berhasil dihapus.');
        redirect('inventaris');
    }
}
