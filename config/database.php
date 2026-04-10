<?php

declare(strict_types=1);

require_once __DIR__ . '/seed_data.php';

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    if (DB_DRIVER === 'mysql') {
        $pdo = connect_mysql_with_database_bootstrap();
        init_schema_mysql($pdo);
    } else {
        if (!is_dir(DATA_PATH)) {
            mkdir(DATA_PATH, 0755, true);
        }
        $pdo = new PDO('sqlite:' . DB_PATH, null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $pdo->exec('PRAGMA foreign_keys = ON;');
        init_schema_sqlite($pdo);
    }
    return $pdo;
}

/** Выражение для обновления поля updated_at / временной метки в SQL */
function sql_now_expr(): string
{
    return DB_DRIVER === 'mysql' ? 'CURRENT_TIMESTAMP' : "datetime('now')";
}

function connect_mysql_with_database_bootstrap(): PDO
{
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci',
    ];

    $dsnWithDatabase = sprintf(
        'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
        MYSQL_HOST,
        MYSQL_PORT,
        MYSQL_DATABASE
    );

    try {
        return new PDO($dsnWithDatabase, MYSQL_USER, MYSQL_PASSWORD, $options);
    } catch (PDOException $e) {
        // Автосоздание БД для случаев, когда сидер запускается на "пустом" MySQL.
        if (!str_contains($e->getMessage(), 'Unknown database')) {
            throw $e;
        }
    }

    if (!preg_match('/^[A-Za-z0-9_]+$/', MYSQL_DATABASE)) {
        throw new RuntimeException('MYSQL_DATABASE содержит недопустимые символы.');
    }

    $dsnWithoutDatabase = sprintf(
        'mysql:host=%s;port=%d;charset=utf8mb4',
        MYSQL_HOST,
        MYSQL_PORT
    );
    $bootstrapPdo = new PDO($dsnWithoutDatabase, MYSQL_USER, MYSQL_PASSWORD, $options);
    $bootstrapPdo->exec(
        'CREATE DATABASE IF NOT EXISTS `' . MYSQL_DATABASE . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'
    );

    return new PDO($dsnWithDatabase, MYSQL_USER, MYSQL_PASSWORD, $options);
}

function init_schema_sqlite(PDO $pdo): void
{
    $pdo->exec(<<<'SQL'
CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    email TEXT NOT NULL UNIQUE COLLATE NOCASE,
    password_hash TEXT NOT NULL,
    full_name TEXT NOT NULL DEFAULT '',
    role TEXT NOT NULL DEFAULT 'user' CHECK (role IN ('user', 'admin')),
    created_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS news (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    slug TEXT NOT NULL UNIQUE,
    excerpt TEXT NOT NULL DEFAULT '',
    body TEXT NOT NULL DEFAULT '',
    image_path TEXT,
    created_at TEXT NOT NULL DEFAULT (datetime('now')),
    updated_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS training_programs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    slug TEXT NOT NULL UNIQUE,
    summary TEXT NOT NULL DEFAULT '',
    body TEXT NOT NULL DEFAULT '',
    difficulty TEXT NOT NULL DEFAULT 'средний' CHECK (difficulty IN ('начальный', 'средний', 'продвинутый')),
    duration_weeks INTEGER NOT NULL DEFAULT 4,
    image_path TEXT,
    created_at TEXT NOT NULL DEFAULT (datetime('now')),
    updated_at TEXT NOT NULL DEFAULT (datetime('now'))
);
SQL);
    maybe_seed_empty_db($pdo);
}

function init_schema_mysql(PDO $pdo): void
{
    $pdo->exec(<<<'SQL'
CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    email VARCHAR(190) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(255) NOT NULL DEFAULT '',
    role VARCHAR(32) NOT NULL DEFAULT 'user',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email),
    CONSTRAINT chk_users_role CHECK (role IN ('user', 'admin'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS news (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(220) NOT NULL,
    excerpt VARCHAR(600) NOT NULL DEFAULT '',
    body MEDIUMTEXT NOT NULL,
    image_path VARCHAR(512) DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_news_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS training_programs (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(220) NOT NULL,
    summary VARCHAR(600) NOT NULL DEFAULT '',
    body MEDIUMTEXT NOT NULL,
    difficulty VARCHAR(32) NOT NULL DEFAULT 'средний',
    duration_weeks SMALLINT UNSIGNED NOT NULL DEFAULT 4,
    image_path VARCHAR(512) DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_training_programs_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL);
    // Старые БД из docker/init могли создать CHECK с кириллицей в неверной кодировке — сид падал с 3819
    try {
        $pdo->exec('ALTER TABLE training_programs DROP CONSTRAINT chk_programs_difficulty');
    } catch (PDOException $e) {
        // ограничения уже нет
    }
    maybe_seed_empty_db($pdo);
}

function maybe_seed_empty_db(PDO $pdo): void
{
    $count = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
    if ($count === 0) {
        $stmt = $pdo->prepare(
            'INSERT INTO users (email, password_hash, full_name, role) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([
            'admin@fitpulse.ru',
            password_hash('Admin123!', PASSWORD_DEFAULT),
            'Администратор',
            'admin',
        ]);
        seed_demo_content($pdo);
    }
}

function seed_demo_content(PDO $pdo): void
{
    $insN = $pdo->prepare(
        'INSERT INTO news (title, slug, excerpt, body, image_path) VALUES (?, ?, ?, ?, ?)'
    );
    foreach (get_seed_news() as $n) {
        $insN->execute([$n['title'], $n['slug'], $n['excerpt'], $n['body'], $n['image_path']]);
    }

    $insP = $pdo->prepare(
        'INSERT INTO training_programs (title, slug, summary, body, difficulty, duration_weeks, image_path) VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    foreach (get_seed_programs() as $p) {
        $insP->execute([
            $p['title'],
            $p['slug'],
            $p['summary'],
            $p['body'],
            $p['difficulty'],
            $p['duration_weeks'],
            $p['image_path'],
        ]);
    }
}
