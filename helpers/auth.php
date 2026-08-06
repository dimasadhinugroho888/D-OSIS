<?php
/**
 * Helper Autentikasi & Sesi
 */

/**
 * Memulai session dengan pengaturan timeout.
 */
function start_session()
{
    if (session_status() === PHP_SESSION_ACTIVE) return;

    session_name(SESSION_NAME);
    session_start();

    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT)) {
        session_unset();
        session_destroy();
        session_name(SESSION_NAME);
        session_start();
        $_SESSION['flash']['error'][] = 'Sesi Anda telah berakhir. Silakan login kembali.';
        redirect('login');
    }

    $_SESSION['last_activity'] = time();
}

/**
 * Pengguna yang sedang login (array user atau null).
 */
function auth()
{
    return $_SESSION['user'] ?? null;
}

/**
 * Cek apakah pengguna sudah login.
 */
function is_logged_in()
{
    return !empty($_SESSION['user']);
}

/**
 * Cek peran pengguna saat ini.
 */
function is_role($role)
{
    $user = auth();
    return $user && $user['role'] === $role;
}

/**
 * Cek apakah pengguna administrator.
 */
function is_admin()
{
    return is_role('administrator');
}

/**
 * Cek izin akses.
 *
 * $action : view | create | edit | delete | export
 * $module : nama modul (untuk future use per-modul permission)
 */
function can($action, $module = null)
{
    $user = auth();
    if (!$user) return false;

    $role = $user['role'];

    if ($role === 'administrator') return true;

    if ($role === 'pembina') {
        return in_array($action, ['view', 'show', 'detail', 'export', 'laporan']);
    }

    if ($role === 'pengurus') {
        // Pengurus mengelola data modul, tidak boleh akses modul admin
        $adminModules = ['user', 'pengaturan', 'backup'];
        if ($module && in_array($module, $adminModules)) return false;
        return in_array($action, ['view', 'show', 'detail', 'create', 'store', 'edit', 'update', 'delete', 'export']);
    }

    return false;
}

/**
 * Wajib login (middleware). Route publik diizinkan.
 */
function require_login($uri)
{
    $segments = explode('/', trim($uri, '/'));
    $first = $segments[0] ?? '';

    $publicRoutes = ['login'];

    if (in_array($first, $publicRoutes)) {
        return;
    }

    if (!is_logged_in()) {
        $_SESSION['flash']['error'][] = 'Silakan login terlebih dahulu.';
        redirect('login');
    }
}

/**
 * Wajib peran tertentu, jika tidak -> 403.
 */
function require_role($role)
{
    if (!is_role($role)) {
        abort(403, 'Anda tidak memiliki hak akses.');
    }
}

/**
 * Wajib izin akses, jika tidak -> 403.
 */
function require_permission($action, $module = null)
{
    if (!can($action, $module)) {
        abort(403, 'Anda tidak memiliki izin untuk melakukan aksi ini.');
    }
}
