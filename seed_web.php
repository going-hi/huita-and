<?php

declare(strict_types=1);

/**
 * Тестовый сидер через браузер.
 *
 * Пример: http://localhost:8088/seed_web.php?key=testseed (порт как в docker-compose ports)
 * Полный сброс демо + пароль админа: ...&force=1
 *
 * На продакшене удалите файл или задайте SEED_WEB_KEY в окружении и держите ключ в секрете.
 */

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/includes/seed_runner.php';

header('Content-Type: text/html; charset=UTF-8');

$expectedKey = getenv('SEED_WEB_KEY') !== false && getenv('SEED_WEB_KEY') !== ''
    ? (string) getenv('SEED_WEB_KEY')
    : 'testseed';

$givenKey = isset($_GET['key']) ? (string) $_GET['key'] : '';

if (!hash_equals($expectedKey, $givenKey)) {
    http_response_code(403);
    echo '<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><title>Сидер</title></head><body>';
    echo '<p>403 — укажите ключ: <code>seed_web.php?key=…</code></p>';
    echo '<p>По умолчанию ключ <code>testseed</code> (или переменная окружения <code>SEED_WEB_KEY</code>).</p>';
    echo '</body></html>';
    exit;
}

$force = isset($_GET['force']) && $_GET['force'] !== '' && $_GET['force'] !== '0';

try {
    $lines = run_database_seed(db(), $force);
} catch (Throwable $e) {
    http_response_code(500);
    echo '<pre style="color:#c00;">Ошибка: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES | ENT_HTML5, 'UTF-8') . '</pre>';
    echo '<pre>' . htmlspecialchars($e->getTraceAsString(), ENT_QUOTES | ENT_HTML5, 'UTF-8') . '</pre>';
    exit;
}

echo '<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">';
echo '<title>Сидер — готово</title>';
echo '<style>body{font-family:system-ui,sans-serif;background:#0c1116;color:#e8eef4;padding:1.5rem;line-height:1.5;} code{background:#1a2430;padding:2px 6px;border-radius:4px;} pre{background:#141c24;padding:1rem;border-radius:8px;overflow:auto;border:1px solid #2a3544;}</style>';
echo '</head><body>';
echo '<h1>База заполнена</h1>';
echo '<pre>';
foreach ($lines as $line) {
    echo htmlspecialchars($line, ENT_QUOTES | ENT_HTML5, 'UTF-8') . "\n";
}
echo '</pre>';
echo '<p><a href="index.php" style="color:#3dd6c6;">На главную</a></p>';
echo '<p style="color:#8b9aab;font-size:0.9rem;">Удалите seed_web.php перед выкладкой на прод.</p>';
echo '</body></html>';
