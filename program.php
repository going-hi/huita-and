<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

$slug = isset($_GET['slug']) ? trim((string) $_GET['slug']) : '';
$stmt = db()->prepare('SELECT * FROM training_programs WHERE slug = ?');
$stmt->execute([$slug]);
$row = $stmt->fetch();

if (!$row) {
    http_response_code(404);
    $pageTitle = 'Не найдено';
    $pageDescription = 'Запрошенная программа не найдена.';
    $pageRobots = 'noindex,follow';
    $navActive = 'programs';
    require __DIR__ . '/includes/header.php';
    echo '<div class="container py-5 text-center"><h1 class="h3">Программа не найдена</h1><p class="text-muted-fp"><a class="link-fp" href="' . e(asset_url('programs.php')) . '">К списку программ</a></p></div>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$pageTitle = $row['title'];
$pageDescription = $row['summary'];
$pageKeywords = 'программа тренировок, фитнес план, силовая программа';
$ogType = 'article';
$ogImage = $row['image_path'] ? asset_url((string) $row['image_path']) : asset_url('assets/images/program-start.jpg');
$navActive = 'programs';
$img = $row['image_path'] ? asset_url($row['image_path']) : asset_url('assets/images/program-start.jpg');

require __DIR__ . '/includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb text-muted-fp small">
                <li class="breadcrumb-item"><a class="text-reset text-decoration-none" href="<?= e(asset_url('index.php')) ?>">Главная</a></li>
                <li class="breadcrumb-item"><a class="text-reset text-decoration-none" href="<?= e(asset_url('programs.php')) ?>">Программы</a></li>
                <li class="breadcrumb-item active text-accent" aria-current="page"><?= e($row['title']) ?></li>
            </ol>
        </nav>
        <div class="row g-5">
            <div class="col-lg-5">
                <img class="img-cover shadow-lg" src="<?= e($img) ?>" alt="" loading="lazy" width="800" height="450">
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <span class="badge-diff"><?= e($row['difficulty']) ?></span>
                    <span class="stat-pill mb-0"><?= (int) $row['duration_weeks'] ?> недель</span>
                </div>
            </div>
            <div class="col-lg-7">
                <h1 class="section-title"><?= e($row['title']) ?></h1>
                <p class="lead text-muted-fp"><?= e($row['summary']) ?></p>
                <div class="article-body">
                    <?= simple_markdown_to_html($row['body']) ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
