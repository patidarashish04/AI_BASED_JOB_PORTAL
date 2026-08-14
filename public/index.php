<?php
declare(strict_types=1);

session_start();

error_reporting(E_ALL);
ini_set('display_errors', '0'); // flip to '1' only for local debugging

define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');

// Base URL derived from the script's location so the app works regardless
// of which folder it's checked out into under htdocs.
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
define('BASE_URL', rtrim($scriptDir, '/') . '/');

require_once ROOT_PATH . '/config/database.php';

spl_autoload_register(function (string $class): void {
    $searchPaths = [
        APP_PATH . '/core/',
        APP_PATH . '/controllers/',
        APP_PATH . '/models/',
        APP_PATH . '/helpers/',
        APP_PATH . '/engine/',
    ];

    foreach ($searchPaths as $path) {
        $file = $path . $class . '.php';
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});

require_once APP_PATH . '/core/App.php';

(new App())->run();
