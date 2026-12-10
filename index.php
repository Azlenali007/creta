<?php
session_start();

$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$requestUri = rtrim($requestUri, '/');
if ($requestUri === '') $requestUri = '/';

// Check if installed
$installed = file_exists(__DIR__ . '/install/installed.lock');
if (!$installed && !str_starts_with($requestUri, '/install')) {
    header('Location: /install/index.php');
    exit;
}

if ($installed && str_starts_with($requestUri, '/install')) {
    header('Location: /');
    exit;
}

// Routes mapping
switch ($requestUri) {
    case '/':
    case '/index.php':
        require __DIR__ . '/app/Views/public/home.php';
        break;
    case '/games':
        require __DIR__ . '/app/Views/public/games.php';
        break;
    case '/about':
        require __DIR__ . '/app/Views/public/about.php';
        break;
    case '/contact':
        require __DIR__ . '/app/Views/public/contact.php';
        break;
    case '/terms':
        require __DIR__ . '/app/Views/public/terms.php';
        break;
    case '/privacy':
        require __DIR__ . '/app/Views/public/privacy.php';
        break;
    case '/login':
        require __DIR__ . '/user/login.php';
        break;
    case '/register':
        require __DIR__ . '/user/register.php';
        break;
    default:
        if (str_starts_with($requestUri, '/admin')) {
            $subPath = substr($requestUri, 6);
            if ($subPath === '' || $subPath === '/') {
                require __DIR__ . '/admin/dashboard.php';
            } else {
                $file = __DIR__ . '/admin' . $subPath;
                if (file_exists($file) && !is_dir($file)) {
                    require $file;
                } elseif (file_exists($file . '.php')) {
                    require $file . '.php';
                } else {
                    http_response_code(404);
                    echo "404 Admin Page Not Found";
                }
            }
        } elseif (str_starts_with($requestUri, '/user')) {
            $subPath = substr($requestUri, 5);
            if ($subPath === '' || $subPath === '/') {
                require __DIR__ . '/user/dashboard.php';
            } else {
                $file = __DIR__ . '/user' . $subPath;
                if (file_exists($file) && !is_dir($file)) {
                    require $file;
                } elseif (file_exists($file . '.php')) {
                    require $file . '.php';
                } else {
                    http_response_code(404);
                    echo "404 User Page Not Found";
                }
            }
        } elseif (str_starts_with($requestUri, '/install')) {
            require __DIR__ . '/install/index.php';
        } else {
            http_response_code(404);
            echo "404 Page Not Found";
        }
        break;
}
