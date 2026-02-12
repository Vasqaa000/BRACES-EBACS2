<?php
/**
 * Bootstrap file - replaces vendor/autoload.php
 * Loads custom autoloader, env variables, and vendor libraries
 */

// Load custom autoloader
require __DIR__ . '/Autoloader.php';
$autoloader = new Autoloader();
$autoloader->addNamespace('App', __DIR__ . '/../app');
$autoloader->register();

// Load environment variables
require __DIR__ . '/EnvLoader.php';
EnvLoader::createAndLoad(__DIR__ . '/..');

// Load vendor libraries (mPDF, PHPMailer, Google API, etc.)
// Note: vendor folder must exist with libraries, but Composer is not needed
$vendorAutoload = __DIR__ . '/../vendor/autoload.php';
if (file_exists($vendorAutoload)) {
    require $vendorAutoload;
}
