<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

$rows = db()->query(
    'SELECT * FROM training_programs ORDER BY id DESC'
)->fetchAll();

$pageTitle = 'Программы тренировок';
$pageDescription = 'Циклы на несколько недель с понятной структурой нагрузки.';
$pageKeywords = 'программы тренировок, фитнес программа, силовые тренировки, выносливость';
$ogImage = asset_url('assets/images/program-mixed.jpg');
$navActive = 'programs';

require __DIR__ . '/includes/header.php';
?>

<section class="hero-section hero-section--short">
    <div class="hero-bg" style="background-image: url('<?= e(asset_url('assets/images/program-mixed.jpg')) ?>')"></div>
    <div class="hero-overlay"></div>
    <div class="container hero-content py-5">
        <p class="hero-kicker">Тренировочные циклы</p>
        <h1 class="hero-title">Программы под ваш ритм</h1>
        <p class="hero-lead mb-0">Выберите уровень и длительность — описание и шаблон недели всегда под рукой.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <?php foreach ($rows as $p) :
                $d = $p['difficulty'] ?? '';
                $badgeClass = 'badge-diff';
                if ($d === 'начальный') {
                    $badgeClass .= ' badge-diff--easy';
                } elseif ($d === 'продвинутый') {
                    $badgeClass .= ' badge-diff--hard';
                }
                $img = $p['image_path'] ? asset_url($p['image_path']) : asset_url('assets/images/program-start.jpg');
                ?>
                <div class="col-md-6 col-xl-4">
                    <article class="card-fp">
                        <div class="card-img-wrap" style="background-image:url('<?= e($img) ?>')"></div>
                        <div class="card-body">
                            <span class="<?= e($badgeClass) ?>"><?= e($d) ?></span>
                            <h2 class="h5 mt-3 mb-2"><a class="text-white text-decoration-none" href="<?= e(asset_url('program.php?slug=' . urlencode($p['slug']))) ?>"><?= e($p['title']) ?></a></h2>
                            <p class="text-muted-fp small mb-3"><?= e($p['summary']) ?></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted-fp small"><?= (int) $p['duration_weeks'] ?> нед.</span>
                                <a class="link-fp small" href="<?= e(asset_url('program.php?slug=' . urlencode($p['slug']))) ?>">Открыть →</a>
                            </div>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
        <?php if ($rows === []) : ?>
            <p class="text-center text-muted-fp py-5">Программы скоро появятся.</p>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
