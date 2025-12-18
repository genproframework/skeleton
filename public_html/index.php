<?php
/**
 * GenPro Framework - Entry Point
 */

declare(strict_types=1);

// Define application root
define('GP_APPROOT', dirname(__DIR__));

// Autoload
require_once GP_APPROOT . '/vendor/autoload.php';

// Load configuration
require_once GP_APPROOT . '/src/configs/app.php';

// Bootstrap application
$app = new \GenProFramework\Core\Application();
$app->run();
