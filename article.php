<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

$slug = isset($_GET['slug']) ? trim((string) $_GET['slug']) : '';
$stmt = db()->prepare('SELECT * FROM news WHERE slug = ?');
$stmt->execute([$slug]);
$row = $stmt->fetch();

if (!$row) {
    http_response_code(404);
    $pageTitle = 'Не найдено';
    $pageDescription = 'Запрошенный материал не найден.';
    $pageRobots = 'noindex,follow';
    $navActive = 'news';
    require __DIR__ . '/includes/header.php';
    echo '<div class="container py-5 text-center"><h1 class="h3">Материал не найден</h1><p class="text-muted-fp"><a class="link-fp" href="' . e(asset_url('news.php')) . '">К новостям</a></p></div>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$pageTitle = $row['title'];
$pageDescription = $row['excerpt'];
$pageKeywords = 'новости фитнеса, здоровье, фитнес блог';
$ogType = 'article';
$ogImage = $row['image_path'] ? asset_url((string) $row['image_path']) : asset_url('assets/images/nutrition.jpg');
$navActive = 'news';
$img = $row['image_path'] ? asset_url($row['image_path']) : asset_url('assets/images/nutrition.jpg');
$dt = $row['created_at'] ? date('d.m.Y', strtotime($row['created_at'])) : '';

require __DIR__ . '/includes/header.php';
?>

<section class="py-5">
    <div class="container col-lg-8">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb text-muted-fp small">
                <li class="breadcrumb-item"><a class="text-reset text-decoration-none" href="<?= e(asset_url('index.php')) ?>">Главная</a></li>
                <li class="breadcrumb-item"><a class="text-reset text-decoration-none" href="<?= e(asset_url('news.php')) ?>">Новости</a></li>
                <li class="breadcrumb-item active text-accent" aria-current="page"><?= e($row['title']) ?></li>
            </ol>
        </nav>
        <time class="text-muted-fp" datetime="<?= e($row['created_at'] ?? '') ?>"><?= e($dt) ?></time>
        <h1 class="section-title mt-2 mb-4"><?= e($row['title']) ?></h1>
        <img class="img-cover mb-4" src="<?= e($img) ?>" alt="" loading="lazy" width="1200" height="500">
        <p class="lead text-muted-fp"><?= e($row['excerpt']) ?></p>
        <div class="article-body">
            <?= simple_markdown_to_html($row['body']) ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
