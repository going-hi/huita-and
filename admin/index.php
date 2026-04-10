<?php

declare(strict_types=1);

$adminTitle = 'Обзор';
$adminNav = 'dash';
require __DIR__ . '/includes/header.php';

$nNews = (int) db()->query('SELECT COUNT(*) FROM news')->fetchColumn();
$nProg = (int) db()->query('SELECT COUNT(*) FROM training_programs')->fetchColumn();
$nUsers = (int) db()->query('SELECT COUNT(*) FROM users')->fetchColumn();
?>

<div class="row g-3">
    <div class="col-md-4">
        <div class="p-4 rounded-fp" style="background:var(--fp-elevated);border:1px solid var(--fp-border);">
            <p class="text-muted-fp small mb-1">Новости</p>
            <p class="h2 mb-0 text-accent"><?= $nNews ?></p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="p-4 rounded-fp" style="background:var(--fp-elevated);border:1px solid var(--fp-border);">
            <p class="text-muted-fp small mb-1">Программы</p>
            <p class="h2 mb-0 text-accent"><?= $nProg ?></p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="p-4 rounded-fp" style="background:var(--fp-elevated);border:1px solid var(--fp-border);">
            <p class="text-muted-fp small mb-1">Пользователи</p>
            <p class="h2 mb-0 text-accent"><?= $nUsers ?></p>
        </div>
    </div>
</div>
<p class="text-muted-fp mt-4 mb-0">Добавляйте материалы в разделах «Новости» и «Программы». Изображения сохраняются в папку <code class="text-secondary">uploads/</code>.</p>

<?php require __DIR__ . '/includes/footer.php'; ?>
