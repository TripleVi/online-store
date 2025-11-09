<?php
// config.php (project root)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

// DB settings
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'product_db');
define('DB_USER', 'root');
define('DB_PASS', '');

define('BASE_URL', '/online-store/'); // ensure trailing slash
define('UPLOAD_DIR', __DIR__ . '/uploads');
define('UPLOAD_MAX_SIZE', 2 * 1024 * 1024); // 2 MB
$allowedImageTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];

// Simple autoloader (Controllers & Models)
spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/app/controllers/' . $class . '.php',
        __DIR__ . '/app/models/' . $class . '.php'
    ];
    foreach ($paths as $p) if (file_exists($p)) require_once $p;
});

function getPDO()
{
    static $pdo = null;
    if ($pdo) return $pdo;

    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (PDOException $e) {
        die("Database connection error: " . $e->getMessage());
    }

    return $pdo;
}
