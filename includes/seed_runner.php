<?php

declare(strict_types=1);

/**
 * Общая логика сидера. Требуется загруженный bootstrap (config + database + seed_demo_content + get_seed_*).
 *
 * @return list<string> сообщения для вывода
 */
function run_database_seed(PDO $pdo, bool $force): array
{
    $lines = [];

    if ($force) {
        if (DB_DRIVER === 'mysql') {
            $pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
            $pdo->exec('TRUNCATE TABLE news');
            $pdo->exec('TRUNCATE TABLE training_programs');
            $pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
        } else {
            $pdo->exec('DELETE FROM news');
            $pdo->exec('DELETE FROM training_programs');
        }
        $lines[] = 'Таблицы news и training_programs очищены (--force).';
    }

    $adminEmail = 'admin@fitpulse.ru';
    $stmt = $pdo->prepare('SELECT id FROM users WHERE LOWER(email) = LOWER(?)');
    $stmt->execute([$adminEmail]);
    if (!$stmt->fetch()) {
        $ins = $pdo->prepare('INSERT INTO users (email, password_hash, full_name, role) VALUES (?, ?, ?, ?)');
        $ins->execute([
            $adminEmail,
            password_hash('Admin123!', PASSWORD_DEFAULT),
            'Администратор',
            'admin',
        ]);
        $lines[] = "Создан администратор: {$adminEmail} / Admin123!";
    } elseif ($force) {
        $upd = $pdo->prepare('UPDATE users SET password_hash = ?, role = ?, full_name = ? WHERE LOWER(email) = LOWER(?)');
        $upd->execute([
            password_hash('Admin123!', PASSWORD_DEFAULT),
            'admin',
            'Администратор',
            $adminEmail,
        ]);
        $lines[] = "Обновлён администратор: {$adminEmail} / Admin123!";
    }

    if ($force) {
        seed_demo_content($pdo);
        $lines[] = 'Демо-данные (новости и программы) загружены заново.';
    } else {
        $addedN = 0;
        $insN = $pdo->prepare(
            'INSERT INTO news (title, slug, excerpt, body, image_path) VALUES (?, ?, ?, ?, ?)'
        );
        foreach (get_seed_news() as $n) {
            $chk = $pdo->prepare('SELECT id FROM news WHERE slug = ?');
            $chk->execute([$n['slug']]);
            if (!$chk->fetch()) {
                $insN->execute([$n['title'], $n['slug'], $n['excerpt'], $n['body'], $n['image_path']]);
                $addedN++;
            }
        }
        $addedP = 0;
        $insP = $pdo->prepare(
            'INSERT INTO training_programs (title, slug, summary, body, difficulty, duration_weeks, image_path) VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        foreach (get_seed_programs() as $p) {
            $chk = $pdo->prepare('SELECT id FROM training_programs WHERE slug = ?');
            $chk->execute([$p['slug']]);
            if (!$chk->fetch()) {
                $insP->execute([
                    $p['title'],
                    $p['slug'],
                    $p['summary'],
                    $p['body'],
                    $p['difficulty'],
                    $p['duration_weeks'],
                    $p['image_path'],
                ]);
                $addedP++;
            }
        }
        $lines[] = "Добавлено новых новостей: {$addedN}, новых программ: {$addedP}.";
    }

    $lines[] = 'Сидер завершён.';
    $lines[] = 'Драйвер БД: ' . DB_DRIVER;

    return $lines;
}
