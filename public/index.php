<?php

use SportOase\Kernel;

require_once dirname(__DIR__).'/vendor/autoload.php';

// Load .env files manually if they exist
if (file_exists(dirname(__DIR__).'/.env')) {
    $dotenv = new \Symfony\Component\Dotenv\Dotenv();
    $dotenv->loadEnv(dirname(__DIR__).'/.env');
}

$kernel = new Kernel($_SERVER['APP_ENV'] ?? 'dev', (bool) ($_SERVER['APP_DEBUG'] ?? true));
$request = \Symfony\Component\HttpFoundation\Request::createFromGlobals();
$response = $kernel->handle($request);
$response->send();
$kernel->terminate($request, $response);
