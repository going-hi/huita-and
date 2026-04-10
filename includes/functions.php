<?php

declare(strict_types=1);

function e(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

function redirect(string $path): never
{
    $path = ltrim($path, '/');
    $base = rtrim(BASE_URL, '/');
    $url = ($base === '' ? '/' : $base . '/') . $path;
    header('Location: ' . $url);
    exit;
}

function slugify(string $text): string
{
    $map = [
        'а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'g', 'д' => 'd', 'е' => 'e', 'ё' => 'yo',
        'ж' => 'zh', 'з' => 'z', 'и' => 'i', 'й' => 'j', 'к' => 'k', 'л' => 'l', 'м' => 'm',
        'н' => 'n', 'о' => 'o', 'п' => 'p', 'р' => 'r', 'с' => 's', 'т' => 't', 'у' => 'u',
        'ф' => 'f', 'х' => 'h', 'ц' => 'c', 'ч' => 'ch', 'ш' => 'sh', 'щ' => 'sch', 'ъ' => '',
        'ы' => 'y', 'ь' => '', 'э' => 'e', 'ю' => 'yu', 'я' => 'ya',
    ];
    $text = mb_strtolower($text, 'UTF-8');
    $text = strtr($text, $map);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';
    $text = trim($text, '-');
    return $text !== '' ? $text : 'item-' . bin2hex(random_bytes(4));
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

function csrf_verify(?string $token): bool
{
    return is_string($token) && isset($_SESSION['_csrf']) && hash_equals($_SESSION['_csrf'], $token);
}

/** Конвертирует упрощённый markdown (заголовки ##, ###, **жирный**) в безопасный HTML */
function simple_markdown_to_html(string $md): string
{
    $lines = preg_split("/\r\n|\n|\r/", $md) ?: [];
    $html = [];
    $inList = false;
    foreach ($lines as $line) {
        if (preg_match('/^### (.+)$/', $line, $m)) {
            if ($inList) {
                $html[] = '</ul>';
                $inList = false;
            }
            $html[] = '<h3>' . e($m[1]) . '</h3>';
            continue;
        }
        if (preg_match('/^## (.+)$/', $line, $m)) {
            if ($inList) {
                $html[] = '</ul>';
                $inList = false;
            }
            $html[] = '<h2>' . e($m[1]) . '</h2>';
            continue;
        }
        if (preg_match('/^- (.+)$/', $line, $m)) {
            if (!$inList) {
                $html[] = '<ul class="article-list">';
                $inList = true;
            }
            $html[] = '<li>' . inline_bold(e($m[1])) . '</li>';
            continue;
        }
        if (trim($line) === '') {
            if ($inList) {
                $html[] = '</ul>';
                $inList = false;
            }
            continue;
        }
        if ($inList) {
            $html[] = '</ul>';
            $inList = false;
        }
        $html[] = '<p>' . inline_bold(e($line)) . '</p>';
    }
    if ($inList) {
        $html[] = '</ul>';
    }
    return implode("\n", $html);
}

function inline_bold(string $escaped): string
{
    return preg_replace('/\*\*(.+?)\*\*/u', '<strong>$1</strong>', $escaped) ?? $escaped;
}

function asset_url(string $path): string
{
    if ($path === '' || str_starts_with($path, 'http')) {
        return $path;
    }
    return BASE_URL . '/' . ltrim($path, '/');
}

function unique_news_slug(PDO $pdo, string $base, ?int $excludeId = null): string
{
    $slug = $base;
    $i = 0;
    while (true) {
        $q = 'SELECT id FROM news WHERE slug = ?';
        $params = [$slug];
        if ($excludeId !== null) {
            $q .= ' AND id != ?';
            $params[] = $excludeId;
        }
        $stmt = $pdo->prepare($q);
        $stmt->execute($params);
        if (!$stmt->fetch()) {
            return $slug;
        }
        $i++;
        $slug = $base . '-' . $i;
    }
}

function unique_program_slug(PDO $pdo, string $base, ?int $excludeId = null): string
{
    $slug = $base;
    $i = 0;
    while (true) {
        $q = 'SELECT id FROM training_programs WHERE slug = ?';
        $params = [$slug];
        if ($excludeId !== null) {
            $q .= ' AND id != ?';
            $params[] = $excludeId;
        }
        $stmt = $pdo->prepare($q);
        $stmt->execute($params);
        if (!$stmt->fetch()) {
            return $slug;
        }
        $i++;
        $slug = $base . '-' . $i;
    }
}
