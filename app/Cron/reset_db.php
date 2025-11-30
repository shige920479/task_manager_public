<?php
date_default_timezone_set('Asia/Tokyo');
if (! defined('BATH_PATH')) define('BASE_PATH', realpath(__DIR__ . '/../../'));
require BASE_PATH . '/vendor/autoload.php';

use Dotenv\Dotenv;
$dotenv = Dotenv::createImmutable(BASE_PATH);
$dotenv->load();

require BASE_PATH . '/app/config/config.php';
require BASE_PATH . '/app/Services/helper.php';

use App\Services\ResetService;
use App\Services\SlackNotifier;

$resetService = new ResetService();
$notifier = new SlackNotifier();

$result = $resetService->run() ?? '';
$notifier->send($result);

if(! empty($result)) {
  echo "RESET FAILED\n";
  echo $result . PHP_EOL;
} else {
  echo "RESET SUCCESS\n";
}
