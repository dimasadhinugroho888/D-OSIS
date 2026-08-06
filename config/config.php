<?php
/**
 * ============================================
 *  D-OSIS - Digital Organization Information System
 *  Konfigurasi Utama Aplikasi
 * ============================================
 */

// ---------- Error Reporting ----------
error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('log_errors', '1');

// ---------- Timezone ----------
date_default_timezone_set('Asia/Jakarta');

// ---------- Path Direktori ----------
define('BASE_PATH', dirname(__DIR__));
define('VIEW_PATH', BASE_PATH . '/views');
define('UPLOAD_PATH', BASE_PATH . '/uploads');
define('UPLOAD_URL', base_url('uploads'));

// ---------- Informasi Aplikasi ----------
define('APP_NAME', 'D-OSIS');
define('APP_FULL_NAME', 'Digital Organization Information System');
define('APP_VERSION', '1.0.0');

// ---------- Session ----------
define('SESSION_NAME', 'dosis_session');
define('SESSION_TIMEOUT', 3600); // Detik (60 menit)

// ---------- Pengaturan Upload ----------
define('MAX_UPLOAD_SIZE', 2 * 1024 * 1024); // 2 MB
define('MAX_IMAGE_SIZE', 2 * 1024 * 1024);
define('ALLOWED_IMAGE', ['jpg', 'jpeg', 'png', 'gif', 'webp']);
define('ALLOWED_PDF', ['pdf']);
define('ALLOWED_DOC', ['pdf', 'doc', 'docx']);
define('ALLOWED_ALL', ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf', 'doc', 'docx']);

/**
 * Menghasilkan base URL secara otomatis
 * dari lokasi script yang diakses.
 */
function base_url($path = '')
{
    static $base = null;

    if ($base === null) {
        $scriptName = isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '/index.php';
        $base = rtrim(str_replace('\\', '/', dirname($scriptName)), '/') . '/';
        if (!str_starts_with($base, '/')) {
            $base = '/' . $base;
        }
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $base = $scheme . '://' . $host . $base;
    }

    return $base . ltrim($path, '/');
}
