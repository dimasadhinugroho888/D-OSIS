<?php
/**
 * Middleware Autentikasi & Routing.
 */

/**
 * Mencocokkan URI dengan pola route.
 */
function match_route($method, $uri, $routes)
{
    $uri = trim($uri, '/');

    $list = $routes[$method] ?? [];

    foreach ($list as $pattern => $handler) {
        $pattern = trim($pattern, '/');
        $regex = '#^' . preg_replace('/\{[a-zA-Z_]+\}/', '([^/]+)', $pattern) . '$#';

        if (preg_match($regex, $uri, $matches)) {
            array_shift($matches);
            return [
                'handler' => $handler,
                'params'  => $matches,
            ];
        }
    }

    return null;
}

/**
 * Dispatch route ke controller.
 */
function dispatch($routes)
{
    $uri = $_GET['url'] ?? '';
    $method = $_SERVER['REQUEST_METHOD'];

    // Middleware autentikasi
    require_login($uri);

    $matched = match_route($method, $uri, $routes);

    if (!$matched) {
        if ($method === 'POST') {
            // Fallback: coba cari route GET yang sama (form error)
            $matched = match_route('GET', $uri, $routes);
            if (!$matched) {
                abort(404, 'Route tidak ditemukan.');
            }
            set_flash('error', 'Metode request tidak valid.');
            redirect($uri ?: 'dashboard');
        }
        abort(404, 'Halaman tidak ditemukan.');
    }

    $controllerName = $matched['handler'][0];
    $action = $matched['handler'][1];
    $params = $matched['params'];

    $controllerFile = BASE_PATH . '/controllers/' . $controllerName . '.php';
    if (!file_exists($controllerFile)) {
        abort(500, 'Controller tidak ditemukan: ' . e($controllerName));
    }

    require_once $controllerFile;
    $controller = new $controllerName();
    $controller->$action(...$params);
}
