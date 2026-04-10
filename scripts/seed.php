#!/usr/bin/env php
<?php

declare(strict_types=1);

/**
 * Сидер БД: админ + демо-новости и программы.
 *
 * Использование:
 *   php scripts/seed.php           — добавить только отсутствующие записи (по slug), создать админа при отсутствии
 *   php scripts/seed.php --force  — очистить news и training_programs, заново залить демо; сбросить пароль админа
 *
 * Из браузера: откройте seed_web.php?key=testseed (см. seed_web.php).
 */

chdir(dirname(__DIR__));

require_once dirname(__DIR__) . '/bootstrap.php';
require_once dirname(__DIR__) . '/includes/seed_runner.php';

$argv = $_SERVER['argv'] ?? [];
$force = in_array('--force', $argv, true);

foreach (run_database_seed(db(), $force) as $line) {
    fwrite(STDOUT, $line . "\n");
}
