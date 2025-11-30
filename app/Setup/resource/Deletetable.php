<?php
namespace App\Setup\resource;

use Exception;
use PDOException;

class Deletetable extends Database
{
  public static function deleteAllTable()
  {
    try {  
      $pdo = self::dbCon();

      $pdo->exec("SET FOREIGN_KEY_CHECKS=0");

      $sql = "DROP TABLE IF EXISTS message";
      $pdo->exec($sql);
      array_push($_SESSION['success'], 'messageテーブルを削除しました');
  
      $sql = "DROP TABLE IF EXISTS task";
      $pdo->exec($sql);
      array_push($_SESSION['success'], 'taskテーブルを削除しました');
      
      $sql = "DROP TABLE IF EXISTS admin";
      $pdo->exec($sql);
      array_push($_SESSION['success'], 'adminテーブルを削除しました');
      
      $sql = "DROP TABLE IF EXISTS manager";
      $pdo->exec($sql);
      array_push($_SESSION['success'], 'managerテーブルを削除しました');
      
      $sql = "DROP TABLE IF EXISTS member";
      $pdo->exec($sql);
      array_push($_SESSION['success'], 'memberテーブルを削除しました');

    } catch(PDOException $e) {
      throw new Exception('テーブルの削除に失敗しました : ' . $e->getMessage());

    } finally {
      $pdo->exec("SET FOREIGN_KEY_CHECKS=1");
      $pdo = null;
    }
  }
}