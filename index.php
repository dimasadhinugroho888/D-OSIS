<?php
/**
 * ============================================
 *  D-OSIS - Front Controller
 * ============================================
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

// Autoloader sederhana (models & controllers)
spl_autoload_register(function ($class) {
    $dirs = ['models', 'controllers', 'config'];
    foreach ($dirs as $dir) {
        $file = __DIR__ . '/' . $dir . '/' . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Load helper
require_once __DIR__ . '/helpers/functions.php';
require_once __DIR__ . '/helpers/auth.php';
require_once __DIR__ . '/helpers/flash.php';
require_once __DIR__ . '/helpers/csrf.php';
require_once __DIR__ . '/helpers/upload.php';
require_once __DIR__ . '/helpers/validation.php';
require_once __DIR__ . '/helpers/export.php';
require_once __DIR__ . '/helpers/backup.php';
require_once __DIR__ . '/middleware/AuthMiddleware.php';

// Mulai session (dengan timeout)
start_session();

// Muat route & dispatch
$routes = require __DIR__ . '/routes/web.php';

// Tentukan URI dari query (rewrite Apache) atau dari REQUEST_URI (dev server)
$url = $_GET['url'] ?? '';
if ($url === '') {
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/');
    if ($path !== $scriptDir && str_starts_with($path, $scriptDir . '/')) {
        $url = ltrim(substr($path, strlen($scriptDir)), '/');
    }
}
$_GET['url'] = trim($url, '/');

dispatch($routes);
