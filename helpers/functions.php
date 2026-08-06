<?php
/**
 * ============================================
 *  Helper Fungsi Umum D-OSIS
 * ============================================
 */

/**
 * Sanitasi output (mencegah XSS).
 */
function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/**
 * Mendapatkan nilai input dari $_POST.
 */
function input($key, $default = '')
{
    return $_POST[$key] ?? $default;
}

/**
 * Mendapatkan nilai input dari $_GET.
 */
function query($key, $default = '')
{
    return $_GET[$key] ?? $default;
}

/**
 * Mendapatkan nilai input dari $_GET atau $_POST.
 */
function request($key, $default = '')
{
    return $_REQUEST[$key] ?? $default;
}

/**
 * Redirect ke halaman tertentu.
 */
function redirect($path)
{
    header('Location: ' . base_url($path));
    exit;
}

/**
 * Menampilkan halaman dengan layout.
 */
function view($view, $data = [], $layout = 'app')
{
    $data['view'] = $view;

    foreach ($data as $key => $value) {
        $$key = $value;
    }

    $__content = '';
    $__viewFile = VIEW_PATH . '/' . $view . '.php';

    if (file_exists($__viewFile)) {
        ob_start();
        require $__viewFile;
        $__content = ob_get_clean();
    } else {
        $__content = 'View tidak ditemukan: ' . e($view);
    }

    $__layoutFile = VIEW_PATH . '/layouts/' . $layout . '.php';
    if (file_exists($__layoutFile)) {
        require $__layoutFile;
    } else {
        echo $__content;
    }
}

/**
 * Render partial view menjadi string.
 */
function partial($view, $data = [])
{
    foreach ($data as $key => $value) {
        $$key = $value;
    }
    $file = VIEW_PATH . '/' . $view . '.php';
    if (file_exists($file)) {
        ob_start();
        require $file;
        return ob_get_clean();
    }
    return '';
}

/**
 * URL untuk asset.
 */
function asset($path)
{
    return base_url('assets/' . ltrim($path, '/'));
}

/**
 * Ambil nilai dari config/app via helper.
 */
function app_config($key, $default = null)
{
    return Pengaturan::get($key, $default);
}

/**
 * Ambil nilai dari config/app via helper (alias).
 */
function settings($key, $default = null)
{
    return app_config($key, $default);
}

/**
 * Format Rupiah.
 */
function format_rupiah($number)
{
    $number = (float)$number;
    return 'Rp ' . number_format($number, 0, ',', '.');
}

/**
 * Format angka.
 */
function format_number($number)
{
    return number_format((float)$number, 0, ',', '.');
}

/**
 * Format tanggal Indonesia.
 */
function format_date($date, $withTime = false)
{
    if (empty($date)) return '-';

    $time = strtotime($date);
    if ($time === false) return e($date);

    $months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $result = date('j', $time) . ' ' . $months[(int)date('n', $time) - 1] . ' ' . date('Y', $time);

    if ($withTime) {
        $result .= ' ' . date('H:i', $time);
    }

    return $result;
}

/**
 * Format hari Indonesia.
 */
function format_day($date)
{
    $time = strtotime($date);
    if ($time === false) return '';
    $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    return $days[(int)date('w', $time)];
}

/**
 * Format bulan Indonesia (untuk laporan).
 */
function bulan_indonesia($month)
{
    $months = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    return $months[(int)$month] ?? $month;
}

/**
 * Konversi bulan (angka) menjadi angka Romawi.
 */
function roman_month($month)
{
    $roman = [1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
    return $roman[(int)$month] ?? $month;
}

/**
 * Respons JSON.
 */
function json_response($data, $code = 200)
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    exit;
}

/**
 * Abort dengan status & halaman error.
 */
function abort($code = 404, $message = 'Halaman tidak ditemukan.')
{
    http_response_code($code);
    view('errors/' . $code, ['message' => $message], 'errors');
    exit;
}

/**
 * Membuat slug dari teks.
 */
function slugify($text)
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9-]/', '-', $text);
    $text = preg_replace('/-+/', '-', $text);
    return trim($text, '-');
}

/**
 * Truncate teks.
 */
function truncate($text, $limit = 80)
{
    if (strlen($text) <= $limit) return $text;
    return substr($text, 0, $limit) . '...';
}

/**
 * Cek request adalah AJAX.
 */
function is_ajax()
{
    return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

/**
 * Daftar divisi OSIS.
 */
function daftar_divisi()
{
    return [
        'Ketua'               => 'Ketua OSIS',
        'Wakil Ketua'         => 'Wakil Ketua OSIS',
        'Sekretaris'          => 'Sekretaris',
        'Bendahara'           => 'Bendahara',
        'Seksi 1'             => 'Seksi Bidang Keimanan dan Ketakwaan',
        'Seksi 2'             => 'Seksi Bidang Budi Pekerti Luhur',
        'Seksi 3'             => 'Seksi Bidang Kepribadian Unggul',
        'Seksi 4'             => 'Seksi Bidang Berprestasi dan Kreativitas',
        'Seksi 5'             => 'Seksi Bidang Demokrasi dan HAM',
        'Seksi 6'             => 'Seksi Bidang Minat dan Bakat',
        'Seksi 7'             => 'Seksi Bidang Teknologi Informasi dan Komunikasi',
        'Seksi 8'             => 'Seksi Bidang Komunikasi dan Bahasa',
        'Seksi 9'             => 'Seksi Bidang Kesehatan Jasmani dan Rohani',
        'Seksi 10'            => 'Seksi Bidang Ketertiban dan Keamanan',
        'Anggota'             => 'Anggota',
    ];
}

/**
 * Daftar jabatan umum.
 */
function daftar_jabatan()
{
    return [
        'Ketua',
        'Wakil Ketua',
        'Sekretaris',
        'Bendahara',
        'Koordinator Seksi',
        'Anggota',
    ];
}

/**
 * Daftar kondisi barang inventaris.
 */
function daftar_kondisi()
{
    return ['Baik', 'Rusak Ringan', 'Rusak Berat'];
}

/**
 * Daftar status program kerja.
 */
function daftar_status_program()
{
    return ['Perencanaan', 'Berjalan', 'Selesai'];
}

/**
 * Daftar status proposal / LPJ.
 */
function daftar_status_dokumen()
{
    return ['Draft', 'Disetujui', 'Revisi'];
}

/**
 * Warna badge berdasarkan status.
 */
function badge_color($status, $type = 'status')
{
    $map = [
        'status' => [
            'Aktif'         => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
            'Nonaktif'      => 'bg-gray-100 text-gray-600 ring-gray-200',
            'Perencanaan'   => 'bg-amber-50 text-amber-700 ring-amber-200',
            'Berjalan'      => 'bg-blue-50 text-blue-700 ring-blue-200',
            'Selesai'       => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
            'Draft'         => 'bg-gray-100 text-gray-600 ring-gray-200',
            'Disetujui'     => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
            'Revisi'        => 'bg-red-50 text-red-700 ring-red-200',
            'Baik'          => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
            'Rusak Ringan'  => 'bg-amber-50 text-amber-700 ring-amber-200',
            'Rusak Berat'   => 'bg-red-50 text-red-700 ring-red-200',
            'Laki-laki'     => 'bg-blue-50 text-blue-700 ring-blue-200',
            'Perempuan'     => 'bg-pink-50 text-pink-700 ring-pink-200',
            'Masuk'         => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
            'Keluar'        => 'bg-red-50 text-red-700 ring-red-200',
        ],
        'default' => 'bg-gray-100 text-gray-600 ring-gray-200',
    ];

    $colors = $map[$type] ?? $map['status'];
    return $colors[$status] ?? $map['default'];
}

/**
 * Ambil path file upload.
 */
function upload_path($dir, $filename)
{
    return UPLOAD_PATH . '/' . $dir . '/' . $filename;
}

/**
 * Ambil URL file upload.
 */
function upload_url($dir, $filename)
{
    return $filename ? upload_base_url($dir, $filename) : '';
}

function upload_base_url($dir, $filename)
{
    return base_url('uploads/' . $dir . '/' . rawurlencode($filename));
}

/**
 * Menampilkan ikon file berdasarkan ekstensi.
 */
function file_extension($filename)
{
    return strtolower(pathinfo($filename, PATHINFO_EXTENSION));
}
