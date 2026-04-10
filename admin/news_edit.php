<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/bootstrap.php';
require_once dirname(__DIR__) . '/includes/upload.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$row = null;
if ($id > 0) {
    $stmt = db()->prepare('SELECT * FROM news WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if (!$row) {
        $id = 0;
    }
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_verify($_POST['_csrf'] ?? null)) {
    $title = trim((string) ($_POST['title'] ?? ''));
    $slugIn = trim((string) ($_POST['slug'] ?? ''));
    $excerpt = trim((string) ($_POST['excerpt'] ?? ''));
    $body = (string) ($_POST['body'] ?? '');
    $postId = (int) ($_POST['id'] ?? 0);

    if ($title === '') {
        $error = 'Укажите заголовок.';
    } else {
        $slug = $slugIn !== '' ? slugify($slugIn) : slugify($title);
        $slug = unique_news_slug(db(), $slug, $postId > 0 ? $postId : null);

        $imagePath = $row !== null ? ($row['image_path'] ?? null) : null;
        if (!empty($_FILES['image']['tmp_name'])) {
            $up = save_uploaded_image($_FILES['image']);
            if ($up) {
                $imagePath = $up;
            }
        }

        if ($postId > 0) {
            $stmt = db()->prepare(
                'UPDATE news SET title = ?, slug = ?, excerpt = ?, body = ?, image_path = ?, updated_at = ' . sql_now_expr() . ' WHERE id = ?'
            );
            $stmt->execute([$title, $slug, $excerpt, $body, $imagePath, $postId]);
        } else {
            $stmt = db()->prepare(
                'INSERT INTO news (title, slug, excerpt, body, image_path) VALUES (?, ?, ?, ?, ?)'
            );
            $stmt->execute([$title, $slug, $excerpt, $body, $imagePath]);
        }
        redirect('admin/news.php');
    }
}

$adminTitle = $id > 0 ? 'Редактировать новость' : 'Новая новость';
$adminNav = 'news';
require __DIR__ . '/includes/header.php';

$d = $row ?? [
    'title' => '',
    'slug' => '',
    'excerpt' => '',
    'body' => '',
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
            <label class="form-label text-muted-fp">Заголовок</label>
            <input type="text" name="title" class="form-control" required maxlength="200" value="<?= e($d['title']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label text-muted-fp">Slug (необязательно, из заголовка)</label>
            <input type="text" name="slug" class="form-control" maxlength="220" value="<?= e($d['slug']) ?>" placeholder="latin-slug">
        </div>
        <div class="mb-3">
            <label class="form-label text-muted-fp">Краткое описание</label>
            <textarea name="excerpt" class="form-control" rows="2" maxlength="500"><?= e($d['excerpt']) ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label text-muted-fp">Текст (поддержка ## заголовка, ###, списков -, **жирный**)</label>
            <textarea name="body" class="form-control font-monospace small" rows="14"><?= e($d['body']) ?></textarea>
        </div>
        <div class="mb-4">
            <label class="form-label text-muted-fp">Обложка (jpg, png, webp)</label>
            <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/webp">
            <?php if (!empty($d['image_path'])) : ?>
                <p class="small text-muted-fp mt-2 mb-0">Текущее: <a class="link-fp" href="<?= e(asset_url($d['image_path'])) ?>" target="_blank" rel="noopener">открыть</a></p>
            <?php endif; ?>
        </div>
        <button type="submit" class="btn btn-accent">Сохранить</button>
        <a class="btn btn-ghost border ms-2" href="<?= e(asset_url('admin/news.php')) ?>">Отмена</a>
    </form>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
