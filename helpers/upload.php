<?php
/**
 * Helper Upload File
 */

/**
 * Validasi & upload file.
 *
 * @param array  $file      Array $_FILES['field']
 * @param string $dir       Subfolder di dalam uploads/
 * @param array  $allowed   Daftar ekstensi yang diizinkan (tanpa titik)
 * @param int    $maxSize   Ukuran maksimal dalam byte
 *
 * @return string|null Nama file baru, atau null jika tidak ada file diupload.
 * @throws Exception Jika validasi gagal.
 */
function upload_file($file, $dir, $allowed = ALLOWED_IMAGE, $maxSize = MAX_IMAGE_SIZE)
{
    if (!isset($file['name']) || $file['name'] === '') {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        if ($file['error'] === UPLOAD_ERR_NO_FILE) return null;
        throw new Exception('Gagal mengunggah file. Kode error: ' . $file['error']);
    }

    if ($file['size'] > $maxSize) {
        $maxMb = number_format($maxSize / 1048576, 1, ',', '.');
        throw new Exception('Ukuran file melebihi batas maksimal (' . $maxMb . ' MB).');
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        throw new Exception('Tipe file tidak diizinkan. Gunakan: ' . implode(', ', $allowed));
    }

    // Verifikasi gambar benar-benar valid
    if (in_array($ext, ALLOWED_IMAGE)) {
        $info = @getimagesize($file['tmp_name']);
        if ($info === false) {
            throw new Exception('File yang diunggah bukan gambar yang valid.');
        }
    }

    $targetDir = UPLOAD_PATH . '/' . $dir;
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    $filename = date('YmdHis') . '_' . bin2hex(random_bytes(6)) . '.' . $ext;

    if (!move_uploaded_file($file['tmp_name'], $targetDir . '/' . $filename)) {
        throw new Exception('Gagal menyimpan file. Periksa izin folder uploads.');
    }

    return $filename;
}

/**
 * Hapus file upload jika ada.
 */
function delete_uploaded_file($dir, $filename)
{
    if (empty($filename)) return;

    $path = UPLOAD_PATH . '/' . $dir . '/' . $filename;
    if (is_file($path)) {
        @unlink($path);
    }
}

/**
 * Format ukuran file.
 */
function format_filesize($bytes)
{
    if ($bytes >= 1048576) return number_format($bytes / 1048576, 1, ',', '.') . ' MB';
    if ($bytes >= 1024) return number_format($bytes / 1024, 1, ',', '.') . ' KB';
    return $bytes . ' B';
}
