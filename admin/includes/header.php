<?php
declare(strict_types=1);
/** @var string $adminTitle */
require_once dirname(__DIR__, 2) . '/bootstrap.php';
require_admin();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($adminTitle ?? 'Админ') ?> — <?= e(SITE_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link rel="stylesheet" href="<?= e(asset_url('assets/css/style.css')) ?>">
</head>
<body class="theme-body admin-shell">
<div class="container-fluid">
    <div class="row">
        <aside class="col-lg-2 admin-sidebar py-4 px-3">
            <div class="d-flex align-items-center gap-2 mb-4 px-2">
                <span class="brand-mark brand-mark--sm"></span>
                <strong class="text-white">Админ</strong>
            </div>
            <nav class="nav flex-column gap-1">
                <a class="nav-link<?= ($adminNav ?? '') === 'dash' ? ' active' : '' ?>" href="<?= e(asset_url('admin/index.php')) ?>">Обзор</a>
                <a class="nav-link<?= ($adminNav ?? '') === 'news' ? ' active' : '' ?>" href="<?= e(asset_url('admin/news.php')) ?>">Новости</a>
                <a class="nav-link<?= ($adminNav ?? '') === 'programs' ? ' active' : '' ?>" href="<?= e(asset_url('admin/programs.php')) ?>">Программы</a>
                <hr class="border-secondary opacity-25">
                <a class="nav-link" href="<?= e(asset_url('index.php')) ?>" target="_blank" rel="noopener">На сайт ↗</a>
                <a class="nav-link text-warning" href="<?= e(asset_url('logout.php')) ?>">Выход</a>
            </nav>
        </aside>
        <div class="col-lg-10 py-4 px-3 px-lg-5">
            <h1 class="h3 mb-4 text-white"><?= e($adminTitle ?? '') ?></h1>
