<?php
declare(strict_types=1);
date_default_timezone_set('Asia/Tokyo');
define('BASE_PATH', realpath(__DIR__));
require_once BASE_PATH . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

require_once BASE_PATH . '/app/config/config.php';
require_once BASE_PATH . '/app/Services/GetRequest.php';
require_once BASE_PATH . '/app/Services/helper.php';

if(APP_ENV === 'production') {
  ini_set('display_errors', '0');
  ini_set('log_errors', '1');
  ini_set('error_log', BASE_PATH . '/app/log/error.log');
} 

$routes = [
  PATH => 'MemberLogin',
  PATH . 'dashboard' => 'MemberController',
  PATH . 'managerLogin' => 'ManagerLogin',
  PATH . 'manager_dashboard' => 'ManagerController',
  PATH . 'account' => 'MemberAccount',
  PATH . 'error' => 'ErrorController',
  PATH . 'admin' => 'AdminController',
];

$path = parse_url($_SERVER['REQUEST_URI'] , PHP_URL_PATH);

if(isset($routes[$path])) {
  $controller_name = $routes[$path];
  require "app/Controller/{$controller_name}.php";
} else {
  http_response_code(404);
  echo 'page_not_found';
}