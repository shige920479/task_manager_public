<?php
define('APP_ENV', $_ENV["APP_ENV"]);
define('MEMBER', 'member');
define('MANAGER', 'manager');
define('ADMIN', 'admin');
define('LOG_DIR', './log/');
define('LOG_FILENAME', 'error.log');
define('LOG_FILEPATH', LOG_DIR . LOG_FILENAME);
define('BATCH_LOG_FILENAME', 'batch.log');
define('BATCH_LOG_FILEPATH', LOG_DIR . BATCH_LOG_FILENAME);
define('PATH', '/task_manager/');
define('APP_DIR', dirname(__DIR__) . "/");
define('SLACK_WEBHOOK_URL', $_ENV['SLACK_WEBHOOK_URL']);
