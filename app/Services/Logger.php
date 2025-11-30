<?php
namespace App\Services;

use Carbon\Carbon;

class Logger
{
  public static function setBatchLog(string $message, string $label): void
  {
    $filePath = BASE_PATH . '/log/batch.log';
    $content = Carbon::now()->format('Y/m/d H:i:d') . " : [{$label}] " . $message;
    file_put_contents($filePath, $content . PHP_EOL, FILE_APPEND);
  }
}