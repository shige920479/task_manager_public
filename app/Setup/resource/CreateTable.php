<?php
namespace App\Setup\resource;

use Exception;

class CreateTable extends Database
{
  public static function memberTable(): void
  {
    try {
      $pdo = self::dbCon();
      $sql = "CREATE table member (
              id INT PRIMARY KEY AUTO_INCREMENT,
              name VARCHAR(50) NOT NULL,
              email VARCHAR(50) NOT NULL UNIQUE,
              password VARCHAR(255) NOT NULL,
              created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
              updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
              )";
      $pdo->query($sql);

      $pdo = null;
      array_push($_SESSION['success'], 'memberテーブルを作成しました') ;

     } catch(\PDOException $e) {
      $pdo = null;
      throw new \Exception("memberテーブルの作成に失敗 : " . $e->getMessage());
     }
  }
  public static function managerTable(): void
  {
   try {
     $pdo = self::dbCon();
     $sql = "CREATE table manager (
             id INT PRIMARY KEY AUTO_INCREMENT,
             name VARCHAR(50) NOT NULL,
             email VARCHAR(50) NOT NULL,
             password VARCHAR(255) NOT NULL,
             created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
             updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
             )";
     $pdo->query($sql);

     $pdo = null;
     array_push($_SESSION['success'], 'managerテーブルを作成しました') ;

    } catch(\PDOException $e) {
      $pdo = null;
      throw new \Exception("managerテーブルの作成に失敗 : " . $e->getMessage());
    }
 }
  public static function adminTable(): void
  {
   try {
     $pdo = self::dbCon();
     $sql = "CREATE table admin (
             id INT PRIMARY KEY AUTO_INCREMENT,
             name VARCHAR(50) NOT NULL,
             email VARCHAR(50) NOT NULL,
             password VARCHAR(255) NOT NULL,
             created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
             updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
             )";
     $pdo->query($sql);

     $pdo = null;
     array_push($_SESSION['success'], 'adminテーブルを作成しました') ;

    } catch(\PDOException $e) {
      $pdo = null;
      throw new \Exception("adminテーブルの作成に失敗 : " . $e->getMessage());
    }
 }

  public static function taskTable(): void
   {
     try {
      $pdo = self::dbCon();
      $sql = "CREATE table task (
              id INT PRIMARY KEY AUTO_INCREMENT,
              member_id INT NOT NULL,
              priority INT NOT NULL,
              category VARCHAR(50) NOT NULL,
              theme VARCHAR(50) NOT NULL ,
              content VARCHAR(255) NOT NULL,
              deadline DATE NOT NULL,
              msg_flag INT DEFAULT 0,
              mg_to_mem INT DEFAULT 0,
              mem_to_mg INT DEFAULT 0,
              del_flag INT DEFAULT 0,
              created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
              updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
              FOREIGN KEY (member_id) REFERENCES member(id) ON DELETE CASCADE
              )";
      $pdo->query($sql);

      $pdo = null;
      array_push($_SESSION['success'], 'taskテーブルを作成しました') ;

     } catch(\PDOException $e) {
      $pdo = null;
      throw new \Exception("taskテーブルの作成に失敗 : " . $e->getMessage());
     }
  }
  public static function messageTable(): void
  {
    try {
     $pdo = self::dbCon();
     $sql = "CREATE table message (
             id INT PRIMARY KEY AUTO_INCREMENT,
             task_id INT NOT NULL,
             comment VARCHAR(255) NOT NULL,
             sender INT DEFAULT 0,
             created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
             updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
             FOREIGN KEY (task_id) REFERENCES task(id) ON DELETE CASCADE
             )";
     $pdo->query($sql);

     $pdo = null;
     array_push($_SESSION['success'], 'messageテーブルを作成しました') ;

    } catch(\PDOException $e) {
      $pdo = null;
      throw new \Exception("messageテーブルの作成に失敗 : " . $e->getMessage());
    }
 }

}