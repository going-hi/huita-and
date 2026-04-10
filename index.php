<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

$programs = db()->query(
    'SELECT title, slug, summary, difficulty, duration_weeks, image_path FROM training_programs ORDER BY id DESC LIMIT 3'
)->fetchAll();

$news = db()->query(
    'SELECT title, slug, excerpt, image_path, created_at FROM news ORDER BY created_at DESC LIMIT 3'
)->fetchAll();

$pageTitle = 'Главная';
$pageDescription = 'Здоровье, тренировки и научный подход без лишнего шума.';
$pageKeywords = 'fitpulse, фитнес, тренировки, программы тренировок, здоровье, спортивная наука';
$ogImage = asset_url('assets/images/hero-main.jpg');
$navActive = 'home';

require __DIR__ . '/includes/header.php';
?>

<section class="hero-section">
    <div class="hero-bg" style="background-image: url('<?= e(asset_url('assets/images/hero-main.jpg')) ?>')"></div>
    <div class="hero-overlay"></div>
    <div class="container hero-content">
        <p class="hero-kicker">Движение · Сон · Питание</p>
        <h1 class="hero-title">Соберите свою форму осознанно</h1>
        <p class="hero-lead">Программы с прогрессией, дайджест исследований и новости индустрии — в одном спокойном пространстве.</p>
        <div class="d-flex flex-wrap gap-3">
            <a class="btn btn-accent btn-lg px-4" href="<?= e(asset_url('programs.php')) ?>">Смотреть программы</a>
            <a class="btn btn-ghost btn-lg px-4" href="<?= e(asset_url('research.php')) ?>">Исследования</a>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4 align-items-center mb-5">
            <div class="col-lg-6">
                <h2 class="section-title">Почему FitPulse</h2>
                <p class="section-sub mb-0">Мы не обещаем «результат за 7 дней». Зато помогаем выстроить привычки и понимать, что стоит за рекомендациями.</p>
            </div>
            <div class="col-lg-6">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="stat-pill w-100"><strong>Недели</strong> чёткой структуры</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="stat-pill w-100"><strong>Фокус</strong> на технике</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="p-4 rounded-fp h-100" style="background:var(--fp-surface);border:1px solid var(--fp-border);">
                    <div class="feature-icon">◈</div>
                    <h3 class="h5 fw-semibold mb-2">Программы</h3>
                    <p class="text-muted-fp mb-0">Готовые циклы на 4–8 недель с разгрузками и понятной нагрузкой.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 rounded-fp h-100" style="background:var(--fp-surface);border:1px solid var(--fp-border);">
                    <div class="feature-icon">◎</div>
                    <h3 class="h5 fw-semibold mb-2">Новости</h3>
                    <p class="text-muted-fp mb-0">Сжатые материалы о трендах, гаджетах и исследованиях.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 rounded-fp h-100" style="background:var(--fp-surface);border:1px solid var(--fp-border);">
                    <div class="feature-icon">✧</div>
                    <h3 class="h5 fw-semibold mb-2">Наука</h3>
                    <p class="text-muted-fp mb-0">Как читать мета-анализы и что реально значит p-value для вашей тренировки.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5" style="background:rgba(0,0,0,0.2);">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
            <div>
                <h2 class="section-title mb-1">Программы</h2>
                <p class="section-sub mb-0">Подборка для разного уровня подготовки</p>
            </div>
            <a class="link-fp" href="<?= e(asset_url('programs.php')) ?>">Все программы →</a>
        </div>
        <div class="row g-4">
            <?php foreach ($programs as $p) :
                $d = $p['difficulty'] ?? '';
                $badgeClass = 'badge-diff';
                if ($d === 'начальный') {
                    $badgeClass .= ' badge-diff--easy';
                } elseif ($d === 'продвинутый') {
                    $badgeClass .= ' badge-diff--hard';
                }
                $img = $p['image_path'] ? asset_url($p['image_path']) : asset_url('assets/images/program-start.jpg');
                ?>
                <div class="col-md-4">
                    <article class="card-fp">
                        <div class="card-img-wrap" style="background-image:url('<?= e($img) ?>')"></div>
                        <div class="card-body">
                            <span class="<?= e($badgeClass) ?>"><?= e($d) ?></span>
                            <h3 class="h5 mt-3 mb-2"><a class="text-white text-decoration-none" href="<?= e(asset_url('program.php?slug=' . urlencode($p['slug']))) ?>"><?= e($p['title']) ?></a></h3>
                            <p class="text-muted-fp small mb-3"><?= e($p['summary']) ?></p>
                            <span class="text-muted-fp small"><?= (int) $p['duration_weeks'] ?> нед.</span>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
            <div>
                <h2 class="section-title mb-1">Свежие материалы</h2>
                <p class="section-sub mb-0">Новости и заметки редакции</p>
            </div>
            <a class="link-fp" href="<?= e(asset_url('news.php')) ?>">Все новости →</a>
        </div>
        <div class="row g-4">
            <?php foreach ($news as $n) :
                $img = $n['image_path'] ? asset_url($n['image_path']) : asset_url('assets/images/nutrition.jpg');
                $dt = $n['created_at'] ? date('d.m.Y', strtotime($n['created_at'])) : '';
                ?>
                <div class="col-md-4">
                    <article class="card-fp">
                        <div class="card-img-wrap" style="background-image:url('<?= e($img) ?>')"></div>
                        <div class="card-body">
                            <time class="text-muted-fp small" datetime="<?= e($n['created_at'] ?? '') ?>"><?= e($dt) ?></time>
                            <h3 class="h5 mt-2 mb-2"><a class="text-white text-decoration-none" href="<?= e(asset_url('article.php?slug=' . urlencode($n['slug']))) ?>"><?= e($n['title']) ?></a></h3>
                            <p class="text-muted-fp small mb-0"><?= e($n['excerpt']) ?></p>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="py-5 mb-3">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6 order-lg-2">
                <img class="img-fluid rounded-fp shadow-lg" src="<?= e(asset_url('assets/images/yoga.jpg')) ?>" alt="Растяжка и восстановление" loading="lazy" width="1200" height="800">
            </div>
            <div class="col-lg-6 order-lg-1">
                <h2 class="section-title">Восстановление — часть прогресса</h2>
                <p class="section-sub">Планируйте сон, лёгкую активность и дни без зала так же серьёзно, как рабочие подходы.</p>
                <a class="btn btn-accent" href="<?= e(asset_url('register.php')) ?>">Создать аккаунт</a>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
