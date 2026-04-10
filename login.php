<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

if (current_user()) {
    redirect('index.php');
}

$error = '';
$redirect = isset($_GET['redirect']) ? trim((string) $_GET['redirect']) : '';
if ($redirect !== '' && !preg_match('#^[a-zA-Z0-9/_\\-]+\\.php$#', $redirect)) {
    $redirect = '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['_csrf'] ?? null)) {
        $error = 'Сессия устарела. Обновите страницу.';
    } else {
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $r = trim((string) ($_POST['redirect'] ?? ''));
        if ($r !== '' && preg_match('#^[a-zA-Z0-9/_\\-]+\\.php$#', $r)) {
            $redirect = $r;
        }
        $stmt = db()->prepare('SELECT id, password_hash FROM users WHERE LOWER(email) = LOWER(?)');
        $stmt->execute([$email]);
        $u = $stmt->fetch();
        if ($u && password_verify($password, $u['password_hash'])) {
            login_user((int) $u['id']);
            redirect($redirect !== '' ? $redirect : 'index.php');
        }
        $error = 'Неверный email или пароль.';
    }
}

$pageTitle = 'Вход';
$pageDescription = 'Вход в личный кабинет FitPulse.';
$pageRobots = 'noindex,follow';
$navActive = '';
require __DIR__ . '/includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <h1 class="section-title mb-2">Вход</h1>
                <p class="text-muted-fp mb-4">Админ: <span class="text-white">admin@fitpulse.ru</span> / <span class="text-white">Admin123!</span></p>
                <?php if ($error !== '') : ?>
                    <div class="alert alert-danger"><?= e($error) ?></div>
                <?php endif; ?>
                <div class="p-4 rounded-fp" style="background:var(--fp-surface);border:1px solid var(--fp-border);">
                    <form method="post">
                        <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="redirect" value="<?= e($redirect) ?>">
                        <div class="form-floating mb-3">
                            <input type="email" class="form-control" id="lemail" name="email" required autocomplete="username" maxlength="190">
                            <label for="lemail">Email</label>
                        </div>
                        <div class="form-floating mb-4">
                            <input type="password" class="form-control" id="lpass" name="password" required autocomplete="current-password">
                            <label for="lpass">Пароль</label>
                        </div>
                        <button type="submit" class="btn btn-accent w-100 btn-lg">Войти</button>
                    </form>
                    <p class="text-center text-muted-fp small mt-3 mb-0">Нет аккаунта? <a class="link-fp" href="<?= e(asset_url('register.php')) ?>">Регистрация</a></p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
