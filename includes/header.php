<?php
declare(strict_types=1);
/** @var string $pageTitle */
/** @var string|null $pageDescription */

$u = current_user();
$navActive = $navActive ?? '';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? SITE_NAME) ?> — <?= e(SITE_NAME) ?></title>
    <?php if (!empty($pageDescription)) : ?>
        <meta name="description" content="<?= e($pageDescription) ?>">
    <?php endif; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,700;1,9..144,500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="<?= e(asset_url('assets/css/style.css')) ?>">
</head>
<body class="theme-body">
<header class="site-header sticky-top">
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="<?= e(asset_url('index.php')) ?>">
                <span class="brand-mark" aria-hidden="true"></span>
                <span class="brand-text"><?= e(SITE_NAME) ?></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Меню">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                    <li class="nav-item"><a class="nav-link<?= $navActive === 'home' ? ' active' : '' ?>" href="<?= e(asset_url('index.php')) ?>">Главная</a></li>
                    <li class="nav-item"><a class="nav-link<?= $navActive === 'programs' ? ' active' : '' ?>" href="<?= e(asset_url('programs.php')) ?>">Программы</a></li>
                    <li class="nav-item"><a class="nav-link<?= $navActive === 'news' ? ' active' : '' ?>" href="<?= e(asset_url('news.php')) ?>">Новости</a></li>
                    <li class="nav-item"><a class="nav-link<?= $navActive === 'research' ? ' active' : '' ?>" href="<?= e(asset_url('research.php')) ?>">Исследования</a></li>
                    <li class="nav-item"><a class="nav-link<?= $navActive === 'contacts' ? ' active' : '' ?>" href="<?= e(asset_url('contacts.php')) ?>">Контакты</a></li>
                    <?php if ($u) : ?>
                        <li class="nav-item"><a class="nav-link<?= $navActive === 'profile' ? ' active' : '' ?>" href="<?= e(asset_url('profile.php')) ?>">Профиль</a></li>
                        <?php if (($u['role'] ?? '') === 'admin') : ?>
                            <li class="nav-item"><a class="nav-link text-warning" href="<?= e(asset_url('admin/index.php')) ?>">Админ</a></li>
                        <?php endif; ?>
                        <li class="nav-item ms-lg-2"><a class="btn btn-outline-light btn-sm px-3" href="<?= e(asset_url('logout.php')) ?>">Выход</a></li>
                    <?php else : ?>
                        <li class="nav-item ms-lg-2"><a class="btn btn-ghost btn-sm px-3" href="<?= e(asset_url('login.php')) ?>">Вход</a></li>
                        <li class="nav-item"><a class="btn btn-accent btn-sm px-3" href="<?= e(asset_url('register.php')) ?>">Регистрация</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
</header>
<main class="site-main">
