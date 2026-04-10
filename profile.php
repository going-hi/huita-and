<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

require_login();

$user = current_user();
$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_verify($_POST['_csrf'] ?? null)) {
    $action = (string) ($_POST['action'] ?? 'profile');
    if ($action === 'profile') {
        $name = trim((string) ($_POST['full_name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        if (mb_strlen($name) < 2) {
            $err = 'Имя — минимум 2 символа.';
        } elseif ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $err = 'Некорректный email.';
        } else {
            $stmt = db()->prepare('SELECT id FROM users WHERE LOWER(email) = LOWER(?) AND id != ?');
            $stmt->execute([$email, $user['id']]);
            if ($stmt->fetch()) {
                $err = 'Этот email уже занят.';
            } else {
                $stmt = db()->prepare('UPDATE users SET full_name = ?, email = ? WHERE id = ?');
                $stmt->execute([$name, $email, $user['id']]);
                $msg = 'Профиль обновлён.';
                $user = current_user();
            }
        }
    } elseif ($action === 'password') {
        $cur = (string) ($_POST['current_password'] ?? '');
        $p1 = (string) ($_POST['new_password'] ?? '');
        $p2 = (string) ($_POST['new_password2'] ?? '');
        $stmt = db()->prepare('SELECT password_hash FROM users WHERE id = ?');
        $stmt->execute([$user['id']]);
        $hash = (string) $stmt->fetchColumn();
        if (!password_verify($cur, $hash)) {
            $err = 'Текущий пароль неверен.';
        } elseif (strlen($p1) < 8) {
            $err = 'Новый пароль — минимум 8 символов.';
        } elseif ($p1 !== $p2) {
            $err = 'Новые пароли не совпадают.';
        } else {
            $stmt = db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
            $stmt->execute([password_hash($p1, PASSWORD_DEFAULT), $user['id']]);
            $msg = 'Пароль изменён.';
        }
    }
} else {
    $stmt = db()->prepare('SELECT full_name, email, role, created_at FROM users WHERE id = ?');
    $stmt->execute([$user['id']]);
    $user = $stmt->fetch() ?: $user;
}

$pageTitle = 'Профиль';
$pageDescription = 'Управление профилем пользователя FitPulse.';
$pageRobots = 'noindex,follow';
$navActive = 'profile';
require __DIR__ . '/includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <h1 class="section-title mb-4">Профиль</h1>
        <?php if ($msg !== '') : ?>
            <div class="alert alert-success auto-dismiss-alert col-lg-8"><?= e($msg) ?></div>
        <?php endif; ?>
        <?php if ($err !== '') : ?>
            <div class="alert alert-danger col-lg-8"><?= e($err) ?></div>
        <?php endif; ?>
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="p-4 rounded-fp h-100" style="background:var(--fp-surface);border:1px solid var(--fp-border);">
                    <h2 class="h5 mb-3">Данные</h2>
                    <form method="post">
                        <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="action" value="profile">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="pname" name="full_name" value="<?= e($user['full_name'] ?? '') ?>" required maxlength="120">
                            <label for="pname">Имя</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="email" class="form-control" id="pemail" name="email" value="<?= e($user['email'] ?? '') ?>" required maxlength="190">
                            <label for="pemail">Email</label>
                        </div>
                        <p class="text-muted-fp small">Роль: <strong class="text-white"><?= e($user['role'] ?? '') ?></strong>
                            <?php if (!empty($user['created_at'])) : ?>
                                · с <?= e(date('d.m.Y', strtotime((string) $user['created_at']))) ?>
                            <?php endif; ?>
                        </p>
                        <button type="submit" class="btn btn-accent">Сохранить</button>
                    </form>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="p-4 rounded-fp h-100" style="background:var(--fp-surface);border:1px solid var(--fp-border);">
                    <h2 class="h5 mb-3">Смена пароля</h2>
                    <form method="post">
                        <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="action" value="password">
                        <div class="form-floating mb-3">
                            <input type="password" class="form-control" id="pcur" name="current_password" required autocomplete="current-password">
                            <label for="pcur">Текущий пароль</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="password" class="form-control" id="pn1" name="new_password" required minlength="8" autocomplete="new-password">
                            <label for="pn1">Новый пароль</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="password" class="form-control" id="pn2" name="new_password2" required minlength="8" autocomplete="new-password">
                            <label for="pn2">Повтор</label>
                        </div>
                        <button type="submit" class="btn btn-ghost border">Обновить пароль</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
