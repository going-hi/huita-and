<?php

declare(strict_types=1);

/** Базовый URL сайта (без завершающего слэша) — при необходимости измените под свой хост */
define('BASE_URL', getenv('BASE_URL') !== false ? (string) getenv('BASE_URL') : '');

define('ROOT_PATH', dirname(__DIR__));
define('DATA_PATH', ROOT_PATH . '/data');
define('UPLOAD_PATH', ROOT_PATH . '/uploads');
define('DB_DRIVER', 'mysql');
define('MYSQL_HOST', (string) (getenv('MYSQL_HOST') ?: 'localhost'));
define('MYSQL_PORT', (int) (getenv('MYSQL_PORT') ?: 3306));
define('MYSQL_DATABASE', (string) (getenv('MYSQL_DATABASE') ?: 'andren0q_huk'));
define('MYSQL_USER', (string) (getenv('MYSQL_USER') ?: 'andren0q_huk'));
define('MYSQL_PASSWORD', (string) (getenv('MYSQL_PASSWORD') ?: 'andren0q_log'));

define('SITE_NAME', 'FitPulse');
define('SESSION_NAME', 'fitpulse_sess');
