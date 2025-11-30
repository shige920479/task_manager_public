<?php
namespace App\Services;

use App\Database\DateUpdate;
use App\Setup\resource\CreateTable;
use App\Setup\resource\Deletetable;
use App\Setup\resource\InsertAdminData;
use App\Setup\resource\InsertManagerData;
use App\Setup\resource\InsertMembersData;
use App\Setup\resource\InsertMessageData;
use App\Setup\resource\InsertTaskData;
use Carbon\Carbon;
use Exception;

class ResetService
{
  public function run()
  {
    try {
      Logger::setBatchLog("テーブルを削除", 'RESET');
      Deletetable::deleteAllTable();
      
      Logger::setBatchLog("テーブルを生成", 'RESET');
      CreateTable::adminTable();
      CreateTable::managerTable();
      CreateTable::memberTable();
      CreateTable::taskTable();
      CreateTable::messageTable();

      Logger::setBatchLog("ダミーデータを挿入", 'RESET');

      InsertAdminData::insertAdmin();
      InsertManagerData::insertManager();
      InsertMembersData::insertMembers();
      InsertTaskData::insertTasks();
      InsertMessageData::insertMessage();

      Logger::setBatchLog("taskテーブルの日付変換", 'RESET');
      DateUpdate::taskDateUpdate();

      Logger::setBatchLog("データベースリセット完了", 'RESET');

    } catch(\Throwable $e) {

      Logger::setBatchLog($e->getMessage(), 'RESET FAILED');
      return "Reset失敗 : " . $e->getMessage();
    }
  }


}