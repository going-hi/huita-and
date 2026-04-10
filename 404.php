<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

http_response_code(404);

$pageTitle = 'Страница не найдена';
$pageDescription = 'Запрошенная страница не найдена или была перемещена.';
$pageRobots = 'noindex,follow';
$navActive = '';

require __DIR__ . '/includes/header.php';
?>

<section class="py-5">
    <div class="container py-5">
        <div class="mx-auto text-center" style="max-width: 760px;">
        <p class="hero-kicker">Ошибка 404</p>
        <h1 class="section-title mb-3">Страница не найдена</h1>
        <p class="section-sub mb-4 text-center">Проверьте адрес или вернитесь на главную страницу сайта.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a class="btn btn-accent px-4" href="<?= e(asset_url('index.php')) ?>">На главную</a>
            <a class="btn btn-ghost px-4" href="<?= e(asset_url('programs.php')) ?>">Смотреть программы</a>
        </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
