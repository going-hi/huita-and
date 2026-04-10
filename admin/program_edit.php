<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/bootstrap.php';
require_once dirname(__DIR__) . '/includes/upload.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$row = null;
if ($id > 0) {
    $stmt = db()->prepare('SELECT * FROM training_programs WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if (!$row) {
        $id = 0;
    }
}

$error = '';
$allowedDiff = ['начальный', 'средний', 'продвинутый'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_verify($_POST['_csrf'] ?? null)) {
    $title = trim((string) ($_POST['title'] ?? ''));
    $slugIn = trim((string) ($_POST['slug'] ?? ''));
    $summary = trim((string) ($_POST['summary'] ?? ''));
    $body = (string) ($_POST['body'] ?? '');
    $difficulty = (string) ($_POST['difficulty'] ?? 'средний');
    $weeks = (int) ($_POST['duration_weeks'] ?? 4);
    $postId = (int) ($_POST['id'] ?? 0);

    if (!in_array($difficulty, $allowedDiff, true)) {
        $difficulty = 'средний';
    }
    if ($weeks < 1) {
        $weeks = 1;
    }
    if ($weeks > 52) {
        $weeks = 52;
    }

    if ($title === '') {
        $error = 'Укажите название.';
    } else {
        $slug = $slugIn !== '' ? slugify($slugIn) : slugify($title);
        $slug = unique_program_slug(db(), $slug, $postId > 0 ? $postId : null);

        $imagePath = $row !== null ? ($row['image_path'] ?? null) : null;
        if (!empty($_FILES['image']['tmp_name'])) {
            $up = save_uploaded_image($_FILES['image']);
            if ($up) {
                $imagePath = $up;
            }
        }

        if ($postId > 0) {
            $stmt = db()->prepare(
                'UPDATE training_programs SET title = ?, slug = ?, summary = ?, body = ?, difficulty = ?, duration_weeks = ?, image_path = ?, updated_at = ' . sql_now_expr() . ' WHERE id = ?'
            );
            $stmt->execute([$title, $slug, $summary, $body, $difficulty, $weeks, $imagePath, $postId]);
        } else {
            $stmt = db()->prepare(
                'INSERT INTO training_programs (title, slug, summary, body, difficulty, duration_weeks, image_path) VALUES (?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([$title, $slug, $summary, $body, $difficulty, $weeks, $imagePath]);
        }
        redirect('admin/programs.php');
    }
}

$adminTitle = $id > 0 ? 'Редактировать программу' : 'Новая программа';
$adminNav = 'programs';
require __DIR__ . '/includes/header.php';

$d = $row ?? [
    'title' => '',
    'slug' => '',
    'summary' => '',
    'body' => '',
    'difficulty' => 'средний',
    'duration_weeks' => 4,
    'image_path' => null,
];
?>

<?php if ($error !== '') : ?>
    <div class="alert alert-danger"><?= e($error) ?></div>
<?php endif; ?>

<div class="mx-auto" style="max-width:820px;">
    <form method="post" enctype="multipart/form-data" class="rounded-fp p-4" style="background:var(--fp-surface);border:1px solid var(--fp-border);">
        <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="id" value="<?= $id ?>">
        <div class="mb-3">
            <label class="form-label text-muted-fp">Название</label>
            <input type="text" name="title" class="form-control" required maxlength="200" value="<?= e($d['title']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label text-muted-fp">Slug</label>
            <input type="text" name="slug" class="form-control" maxlength="220" value="<?= e($d['slug']) ?>">
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label text-muted-fp">Сложность</label>
                <select name="difficulty" class="form-select">
                    <?php foreach ($allowedDiff as $ad) : ?>
                        <option value="<?= e($ad) ?>"<?= ($d['difficulty'] ?? '') === $ad ? ' selected' : '' ?>><?= e($ad) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label text-muted-fp">Длительность (недель)</label>
                <input type="number" name="duration_weeks" class="form-control" min="1" max="52" value="<?= (int) ($d['duration_weeks'] ?? 4) ?>">
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label text-muted-fp">Краткое описание</label>
            <textarea name="summary" class="form-control" rows="2" maxlength="600"><?= e($d['summary']) ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label text-muted-fp">План / текст (##, ###, -, **)</label>
            <textarea name="body" class="form-control font-monospace small" rows="16"><?= e($d['body']) ?></textarea>
        </div>
        <div class="mb-4">
            <label class="form-label text-muted-fp">Обложка</label>
            <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/webp">
            <?php if (!empty($d['image_path'])) : ?>
                <p class="small text-muted-fp mt-2 mb-0">Текущее: <a class="link-fp" href="<?= e(asset_url($d['image_path'])) ?>" target="_blank" rel="noopener">открыть</a></p>
            <?php endif; ?>
        </div>
        <button type="submit" class="btn btn-accent">Сохранить</button>
        <a class="btn btn-ghost border ms-2" href="<?= e(asset_url('admin/programs.php')) ?>">Отмена</a>
    </form>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
