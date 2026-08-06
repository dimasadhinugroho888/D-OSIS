<?php
/**
 * Controller Dokumentasi Kegiatan.
 */
class DokumentasiController extends Controller
{
    private function data()
    {
        return new Dokumentasi();
    }

    public function index()
    {
        require_permission('view', 'dokumentasi');

        $perPage = 9;
        $page = max(1, (int)query('page', 1));
        $search = trim(query('search'));

        $pagination = $this->data()->paginate($perPage, $page, $search, null, '1=1', [], 'tanggal DESC, id DESC');

        view('dokumentasi/index', [
            'title'      => 'Dokumentasi',
            'breadcrumb' => ['Kegiatan', 'Dokumentasi'],
            'pagination' => $pagination,
            'search'     => $search,
        ]);
    }

    public function create()
    {
        require_permission('create', 'dokumentasi');

        view('dokumentasi/form', [
            'title'      => 'Tambah Dokumentasi',
            'breadcrumb' => ['Kegiatan', ['label' => 'Dokumentasi', 'url' => 'dokumentasi'], 'Tambah'],
            'dokumentasi' => null,
            'errors'     => form_errors(),
        ]);
    }

    public function store()
    {
        require_permission('create', 'dokumentasi');
        csrf_verify();

        $errors = validate($_POST, [
            'nama_kegiatan' => 'required',
            'tanggal'       => 'date',
        ]);

        if (!empty($errors)) {
            with_errors($errors, $_POST);
            set_flash('error', 'Periksa kembali isian form.');
            redirect('dokumentasi/create');
        }

        $id = $this->data()->create([
            'nama_kegiatan' => trim(input('nama_kegiatan')),
            'deskripsi'     => trim(input('deskripsi')),
            'tanggal'       => input('tanggal') ?: null,
        ]);

        // Upload banyak foto
        $fotoModel = new DokumentasiFoto();
        if (!empty($_FILES['fotos']['name'][0])) {
            $files = $_FILES['fotos'];
            $count = count($files['name']);
            for ($i = 0; $i < $count; $i++) {
                $single = [
                    'name'     => $files['name'][$i],
                    'type'     => $files['type'][$i],
                    'tmp_name' => $files['tmp_name'][$i],
                    'error'    => $files['error'][$i],
                    'size'     => $files['size'][$i],
                ];
                try {
                    $file = upload_file($single, 'dokumentasi', ALLOWED_IMAGE, MAX_IMAGE_SIZE);
                    if ($file) {
                        $fotoModel->create(['dokumentasi_id' => $id, 'file' => $file]);
                    }
                } catch (Exception $e) {
                    set_flash('error', 'Beberapa foto gagal diunggah: ' . $e->getMessage());
                }
            }
        }

        // Simpan link video
        $videoModel = new DokumentasiVideo();
        $links = input('video_links', []);
        $titles = input('video_titles', []);
        foreach ($links as $i => $link) {
            $link = trim($link);
            if ($link === '') continue;
            $videoModel->create([
                'dokumentasi_id' => $id,
                'judul'          => trim($titles[$i] ?? ''),
                'link'           => $link,
                'tipe'           => DokumentasiVideo::detectType($link),
            ]);
        }

        flash_success('Dokumentasi berhasil ditambahkan.');
        redirect('dokumentasi/' . $id);
    }

    public function show($id)
    {
        require_permission('view', 'dokumentasi');

        $dokumentasi = $this->data()->find((int)$id);
        if (!$dokumentasi) abort(404, 'Dokumentasi tidak ditemukan.');

        view('dokumentasi/show', [
            'title'       => 'Detail Dokumentasi',
            'breadcrumb'  => ['Kegiatan', ['label' => 'Dokumentasi', 'url' => 'dokumentasi'], $dokumentasi['nama_kegiatan']],
            'dokumentasi' => $dokumentasi,
            'fotos'       => $this->data()->fotos($dokumentasi['id']),
            'videos'      => $this->data()->videos($dokumentasi['id']),
        ]);
    }

    public function edit($id)
    {
        require_permission('edit', 'dokumentasi');

        $dokumentasi = $this->data()->find((int)$id);
        if (!$dokumentasi) abort(404, 'Dokumentasi tidak ditemukan.');

        $errors = form_errors();
        if (!empty($errors)) {
            $dokumentasi = array_merge($dokumentasi, $_SESSION['form_data'] ?? []);
            unset($_SESSION['form_data']);
        }

        view('dokumentasi/edit', [
            'title'       => 'Edit Dokumentasi',
            'breadcrumb'  => ['Kegiatan', ['label' => 'Dokumentasi', 'url' => 'dokumentasi'], 'Edit'],
            'dokumentasi' => $dokumentasi,
            'errors'      => $errors,
            'fotos'       => $this->data()->fotos($dokumentasi['id']),
            'videos'      => $this->data()->videos($dokumentasi['id']),
        ]);
    }

    public function update($id)
    {
        require_permission('edit', 'dokumentasi');
        csrf_verify();

        $dokumentasi = $this->data()->find((int)$id);
        if (!$dokumentasi) abort(404, 'Dokumentasi tidak ditemukan.');

        $errors = validate($_POST, [
            'nama_kegiatan' => 'required',
            'tanggal'       => 'date',
        ]);

        if (!empty($errors)) {
            with_errors($errors, $_POST);
            set_flash('error', 'Periksa kembali isian form.');
            redirect('dokumentasi/edit/' . $id);
        }

        $this->data()->update($id, [
            'nama_kegiatan' => trim(input('nama_kegiatan')),
            'deskripsi'     => trim(input('deskripsi')),
            'tanggal'       => input('tanggal') ?: null,
        ]);

        // Upload foto baru
        $fotoModel = new DokumentasiFoto();
        if (!empty($_FILES['fotos']['name'][0])) {
            $files = $_FILES['fotos'];
            $count = count($files['name']);
            for ($i = 0; $i < $count; $i++) {
                $single = [
                    'name'     => $files['name'][$i],
                    'type'     => $files['type'][$i],
                    'tmp_name' => $files['tmp_name'][$i],
                    'error'    => $files['error'][$i],
                    'size'     => $files['size'][$i],
                ];
                try {
                    $file = upload_file($single, 'dokumentasi', ALLOWED_IMAGE, MAX_IMAGE_SIZE);
                    if ($file) {
                        $fotoModel->create(['dokumentasi_id' => $id, 'file' => $file]);
                    }
                } catch (Exception $e) {
                    set_flash('error', 'Beberapa foto gagal diunggah: ' . $e->getMessage());
                }
            }
        }

        // Simpan link video baru
        $videoModel = new DokumentasiVideo();
        $links = input('video_links', []);
        $titles = input('video_titles', []);
        foreach ($links as $i => $link) {
            $link = trim($link);
            if ($link === '') continue;
            $videoModel->create([
                'dokumentasi_id' => $id,
                'judul'          => trim($titles[$i] ?? ''),
                'link'           => $link,
                'tipe'           => DokumentasiVideo::detectType($link),
            ]);
        }

        flash_success('Dokumentasi berhasil diperbarui.');
        redirect('dokumentasi/' . $id);
    }

    public function destroy($id)
    {
        require_permission('delete', 'dokumentasi');
        csrf_verify();

        $dokumentasi = $this->data()->find((int)$id);
        if (!$dokumentasi) abort(404, 'Dokumentasi tidak ditemukan.');

        // Hapus foto
        foreach ($this->data()->fotos($id) as $foto) {
            delete_uploaded_file('dokumentasi', $foto['file']);
        }

        $this->data()->delete($id);
        flash_success('Dokumentasi berhasil dihapus.');
        redirect('dokumentasi');
    }

    public function deleteFoto($id)
    {
        require_permission('delete', 'dokumentasi');
        csrf_verify();

        $foto = (new DokumentasiFoto())->find((int)$id);
        if (!$foto) abort(404, 'Foto tidak ditemukan.');

        $docId = $foto['dokumentasi_id'];
        delete_uploaded_file('dokumentasi', $foto['file']);
        (new DokumentasiFoto())->delete($foto['id']);

        flash_success('Foto berhasil dihapus.');
        redirect('dokumentasi/edit/' . $docId);
    }

    public function storeVideo()
    {
        require_permission('edit', 'dokumentasi');
        csrf_verify();

        $videoModel = new DokumentasiVideo();
        $dokumentasiId = (int)input('dokumentasi_id');
        $link = trim(input('link'));

        $errors = validate($_POST, [
            'dokumentasi_id' => 'required|numeric',
            'link'           => 'required|url',
        ]);

        if (!empty($errors)) {
            set_flash('error', 'Link video tidak valid.');
        } else {
            $videoModel->create([
                'dokumentasi_id' => $dokumentasiId,
                'judul'          => trim(input('judul')),
                'link'           => $link,
                'tipe'           => DokumentasiVideo::detectType($link),
            ]);
            flash_success('Video berhasil ditambahkan.');
        }

        redirect('dokumentasi/edit/' . $dokumentasiId);
    }

    public function deleteVideo($id)
    {
        require_permission('delete', 'dokumentasi');
        csrf_verify();

        $video = (new DokumentasiVideo())->find((int)$id);
        if (!$video) abort(404, 'Video tidak ditemukan.');

        $docId = $video['dokumentasi_id'];
        (new DokumentasiVideo())->delete($video['id']);

        flash_success('Video berhasil dihapus.');
        redirect('dokumentasi/edit/' . $docId);
    }
}
