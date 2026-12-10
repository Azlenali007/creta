<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$logDir = __DIR__ . '/storage/logs';
if (!is_dir($logDir)) {
    mkdir($logDir, 0755, true);
}
ini_set('log_errors', 1);
ini_set('error_log', $logDir . '/error.log');

set_exception_handler(function($e) {
    http_response_code(500);
    echo "<div style='background:#0f172a;color:#f87171;padding:32px;font-family:system-ui,sans-serif;margin:40px auto;max-width:650px;border-radius:16px;border:1px solid #ef4444;box-shadow:0 20px 25px -5px rgb(0 0 0 / 0.5);'>";
    echo "<h2 style='margin-top:0;color:#fca5a5;'>Nexus Gaming Platform - System Error</h2>";
    echo "<p><strong>Error:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p style='font-size:13px;color:#94a3b8;'>Please verify that the database is installed and configured correctly in <code>config/database.php</code>.</p>";
    echo "<div style='margin-top:20px;'><a href='/install/index.php' style='background:#4f46e5;color:white;padding:10px 20px;border-radius:8px;text-decoration:none;font-weight:bold;'>Run Installation Wizard</a></div>";
    echo "</div>";
    error_log($e->getMessage() . "\n" . $e->getTraceAsString());
});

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
