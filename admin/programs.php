<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete' && csrf_verify($_POST['_csrf'] ?? null)) {
    $id = (int) ($_POST['id'] ?? 0);
    if ($id > 0) {
        db()->prepare('DELETE FROM training_programs WHERE id = ?')->execute([$id]);
    }
    redirect('admin/programs.php');
}

$adminTitle = 'Программы тренировок';
$adminNav = 'programs';
require __DIR__ . '/includes/header.php';

$rows = db()->query('SELECT id, title, slug, difficulty, duration_weeks, created_at FROM training_programs ORDER BY id DESC')->fetchAll();
?>

<div class="mb-3">
    <a class="btn btn-accent" href="<?= e(asset_url('admin/program_edit.php')) ?>">+ Добавить программу</a>
</div>

<div class="table-responsive rounded-fp border border-secondary border-opacity-25">
    <table class="table table-dark-custom table-hover mb-0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Уровень</th>
                <th>Недель</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $r) : ?>
                <tr>
                    <td><?= (int) $r['id'] ?></td>
                    <td><?= e($r['title']) ?></td>
                    <td><?= e($r['difficulty']) ?></td>
                    <td><?= (int) $r['duration_weeks'] ?></td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-ghost border" href="<?= e(asset_url('admin/program_edit.php?id=' . (int) $r['id'])) ?>">Изм.</a>
                        <form method="post" class="d-inline" onsubmit="return confirm('Удалить программу?');">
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
    <p class="text-muted-fp mt-3">Пока нет программ.</p>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
