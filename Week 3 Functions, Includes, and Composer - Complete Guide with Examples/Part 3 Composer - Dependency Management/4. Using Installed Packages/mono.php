<?php
// Require Composer's autoloader
require_once 'vendor/autoload.php';

use Monolog\Logger;
use Monolog\Handler\StreamHandler;

// Create a logger
$log = new Logger('my-app');
$log->pushHandler(new StreamHandler('app.log', Logger::DEBUG));

// Now use it
$log->info('Application started');
$log->warning('This is a warning message');
$log->error('An error occurred', ['user_id' => 123]);

echo "Logging complete! Check app.log file.<br>";
?>