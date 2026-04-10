<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

$rows = db()->query(
    'SELECT * FROM news ORDER BY created_at DESC'
)->fetchAll();

$pageTitle = 'Новости';
$pageDescription = 'Материалы о здоровье, трендах и практических советах.';
$pageKeywords = 'новости фитнеса, здоровье, восстановление, тренировки, fitpulse';
$ogImage = asset_url('assets/images/nutrition.jpg');
$navActive = 'news';

require __DIR__ . '/includes/header.php';
?>

<section class="hero-section hero-section--short">
    <div class="hero-bg" style="background-image: url('<?= e(asset_url('assets/images/nutrition.jpg')) ?>')"></div>
    <div class="hero-overlay"></div>
    <div class="container hero-content py-5">
        <p class="hero-kicker">Блог и новости</p>
        <h1 class="hero-title">Актуально и по делу</h1>
        <p class="hero-lead mb-0">Короткие заметки без воды: восстановление, режим, разбор мифов.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <?php foreach ($rows as $n) :
                $img = $n['image_path'] ? asset_url($n['image_path']) : asset_url('assets/images/hero-recovery.jpg');
                $dt = $n['created_at'] ? date('d.m.Y', strtotime($n['created_at'])) : '';
                ?>
                <div class="col-md-6 col-xl-4">
                    <article class="card-fp">
                        <div class="card-img-wrap" style="background-image:url('<?= e($img) ?>')"></div>
                        <div class="card-body">
                            <time class="text-muted-fp small"><?= e($dt) ?></time>
                            <h2 class="h5 mt-2 mb-2"><a class="text-white text-decoration-none" href="<?= e(asset_url('article.php?slug=' . urlencode($n['slug']))) ?>"><?= e($n['title']) ?></a></h2>
                            <p class="text-muted-fp small mb-3"><?= e($n['excerpt']) ?></p>
                            <a class="link-fp small" href="<?= e(asset_url('article.php?slug=' . urlencode($n['slug']))) ?>">Читать →</a>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
        <?php if ($rows === []) : ?>
            <p class="text-center text-muted-fp py-5">Новостей пока нет.</p>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
