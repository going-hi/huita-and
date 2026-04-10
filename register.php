<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

if (current_user()) {
    redirect('index.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['_csrf'] ?? null)) {
        $error = 'Сессия устарела. Обновите страницу.';
    } else {
        $email = trim((string) ($_POST['email'] ?? ''));
        $name = trim((string) ($_POST['full_name'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $password2 = (string) ($_POST['password2'] ?? '');

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Укажите корректный email.';
        } elseif (mb_strlen($name) < 2) {
            $error = 'Имя — минимум 2 символа.';
        } elseif (strlen($password) < 8) {
            $error = 'Пароль — не менее 8 символов.';
        } elseif ($password !== $password2) {
            $error = 'Пароли не совпадают.';
        } else {
            $stmt = db()->prepare('SELECT id FROM users WHERE LOWER(email) = LOWER(?)');
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $error = 'Такой email уже зарегистрирован.';
            } else {
                $stmt = db()->prepare(
                    'INSERT INTO users (email, password_hash, full_name, role) VALUES (?, ?, ?, ?)'
                );
                $stmt->execute([
                    $email,
                    password_hash($password, PASSWORD_DEFAULT),
                    $name,
                    'user',
                ]);
                login_user((int) db()->lastInsertId());
                redirect('index.php');
            }
        }
    }
}

$pageTitle = 'Регистрация';
$pageDescription = 'Создание аккаунта FitPulse.';
$pageRobots = 'noindex,follow';
$navActive = '';
require __DIR__ . '/includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <h1 class="section-title mb-4">Регистрация</h1>
                <?php if ($error !== '') : ?>
                    <div class="alert alert-danger"><?= e($error) ?></div>
                <?php endif; ?>
                <div class="p-4 rounded-fp" style="background:var(--fp-surface);border:1px solid var(--fp-border);">
                    <form method="post">
                        <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="rname" name="full_name" required maxlength="120" autocomplete="name">
                            <label for="rname">Имя</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="email" class="form-control" id="remail" name="email" required maxlength="190" autocomplete="username">
                            <label for="remail">Email</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="password" class="form-control" id="rpass" name="password" required minlength="8" autocomplete="new-password">
                            <label for="rpass">Пароль</label>
                        </div>
                        <div class="form-floating mb-4">
                            <input type="password" class="form-control" id="rpass2" name="password2" required minlength="8" autocomplete="new-password">
                            <label for="rpass2">Повтор пароля</label>
                        </div>
                        <button type="submit" class="btn btn-accent w-100 btn-lg">Создать аккаунт</button>
                    </form>
                    <p class="text-center text-muted-fp small mt-3 mb-0">Уже есть аккаунт? <a class="link-fp" href="<?= e(asset_url('login.php')) ?>">Вход</a></p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
