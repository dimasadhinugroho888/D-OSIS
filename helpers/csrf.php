<?php
/**
 * Helper CSRF Protection
 */

/**
 * Mendapatkan / membuat token CSRF.
 */
function csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Menghasilkan hidden input token CSRF.
 */
function csrf_field()
{
    return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
}

/**
 * Verifikasi token CSRF dari POST.
 */
function csrf_verify()
{
    $token = $_POST['_token'] ?? '';

    if ($token === '' || !hash_equals(csrf_token(), $token)) {
        $referer = $_SERVER['HTTP_REFERER'] ?? 'dashboard';
        $_SESSION['flash']['error'][] = 'Token keamanan tidak valid. Silakan coba lagi.';
        header('Location: ' . $referer);
        exit;
    }
}
