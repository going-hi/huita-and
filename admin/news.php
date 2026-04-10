<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete' && csrf_verify($_POST['_csrf'] ?? null)) {
    $id = (int) ($_POST['id'] ?? 0);
    if ($id > 0) {
        db()->prepare('DELETE FROM news WHERE id = ?')->execute([$id]);
    }
    redirect('admin/news.php');
}

$adminTitle = 'Новости';
$adminNav = 'news';
require __DIR__ . '/includes/header.php';

$rows = db()->query('SELECT id, title, slug, created_at FROM news ORDER BY id DESC')->fetchAll();
?>

<div class="mb-3">
    <a class="btn btn-accent" href="<?= e(asset_url('admin/news_edit.php')) ?>">+ Добавить новость</a>
</div>

<div class="table-responsive rounded-fp border border-secondary border-opacity-25">
    <table class="table table-dark-custom table-hover mb-0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Заголовок</th>
                <th>Slug</th>
                <th>Дата</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $r) : ?>
                <tr>
                    <td><?= (int) $r['id'] ?></td>
                    <td><?= e($r['title']) ?></td>
                    <td><code class="text-secondary"><?= e($r['slug']) ?></code></td>
                    <td class="text-muted-fp small"><?= e($r['created_at'] ?? '') ?></td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-ghost border" href="<?= e(asset_url('admin/news_edit.php?id=' . (int) $r['id'])) ?>">Изм.</a>
                        <form method="post" class="d-inline" onsubmit="return confirm('Удалить запись?');">
                            <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                            <button type="submit" class="btn btn-sm btn-outline-danger">Удал.</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php if ($rows === []) : ?>
    <p class="text-muted-fp mt-3">Пусто — добавьте первую новость.</p>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
