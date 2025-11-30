<?php
namespace App\Database;

use App\Database\DbConnect;
use Carbon\Carbon;
use Exception;

class DateUpdate extends DbConnect
{
  public static function taskDateUpdate()
  {
    try {
      $pdo = self::db_connect();
      $sql = "SELECT MIN(deadline) as mindate FROM task";
      $stmt = $pdo->prepare($sql);
      $stmt->execute();
      $baseDate = $stmt->fetchColumn();
  
      $baseDate = Carbon::parse($baseDate);
      $today = Carbon::today();
      $diffDays = $today->diffInDays($baseDate, true);
      $resetDate = (int)floor($diffDays / 7) * 7 - 14;

      $sql = "UPDATE task SET deadline = DATE_ADD(deadline, INTERVAL $resetDate DAY)";
      $stmt = $pdo->prepare($sql);
      $stmt->execute();

    } catch(\PDOException $e) {
      throw new Exception('Taskの日付変換に失敗 : ' . $e->getMessage());
      
    } finally {
      list($pdo, $stmt) = [null, null];
    }
  }
}