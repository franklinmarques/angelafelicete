<?php

use App\Services\ContainerBuilder;
use App\Services\CSRF_Protect;
use App\Services\Request;
use App\Services\Session;

error_reporting(E_ALL);
ini_set('display_errors', ($_ENV['APP_ENVIRONMENT'] ?? '') == 'production' ? 0 : 1);
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: *');
header('Access-Control-Allow-Headers: *');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Max-Age: 86400');
setlocale(LC_TIME, 'pt_BR.UTF-8');
date_default_timezone_set('America/Sao_Paulo');

define('BASE_URL', $_ENV['APP_URL'] ?? 'https://www.angelafelicete.com.br/');
const ADMIN_URL = BASE_URL . 'admin' . '/';
const APP_CUIDADOR_URL = BASE_URL . 'cuidador' . '/';

define('SELF_PAGE', preg_replace('/^\//', '', $_SERVER['PHP_SELF']));

$dbhost = $_ENV['DB_HOST'] ?? '50.6.138.41';
$dbname = $_ENV['DB_NAME'] ?? 'felice88_angela';
$dbuser = $_ENV['DB_USER'] ?? 'felice88_angeladmi';
$dbpass = $_ENV['DB_PASS'] ?? 'mhfuberab@314'; // 'g6P7ygy3C9uberab@314';

$config = [
    'pdo' => [PDO::class => ["mysql:host=$dbhost;dbname=$dbname;charset=utf8", $dbuser, $dbpass]],
    'request' => Request::class,
    'session' => Session::class,
    'csrf' => CSRF_Protect::class,
];

ContainerBuilder::build($config);
