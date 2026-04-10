<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

$sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_verify($_POST['_csrf'] ?? null)) {
    $sent = true;
}

$pageTitle = 'Контакты';
$pageDescription = 'Свяжитесь с редакцией FitPulse.';
$pageKeywords = 'контакты fitpulse, связь с редакцией';
$navActive = 'contacts';

require __DIR__ . '/includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-5">
                <p class="hero-kicker">Связь</p>
                <h1 class="section-title">Контакты</h1>
                <p class="section-sub">Демо-форма: сообщение не отправляется на почту, но вы увидите подтверждение отправки — так устроен учебный стенд.</p>
                <ul class="list-unstyled text-muted-fp">
                    <li class="mb-2">📧 hello@fitpulse.demo</li>
                    <li class="mb-2">📍 Москва, демо-офис</li>
                    <li>Пн–Пт, 10:00–18:00 (условно)</li>
                </ul>
                <img class="img-fluid rounded-fp mt-4 d-none d-lg-block shadow-lg" src="<?= e(asset_url('assets/images/hero-strength.jpg')) ?>" alt="" loading="lazy" width="600" height="400">
            </div>
            <div class="col-lg-7">
                <?php if ($sent) : ?>
                    <div class="alert alert-success auto-dismiss-alert" role="alert">Спасибо! Мы «получили» ваше сообщение (демо-режим).</div>
                <?php endif; ?>
                <div class="p-4 p-md-5 rounded-fp" style="background:var(--fp-surface);border:1px solid var(--fp-border);box-shadow:var(--fp-shadow);">
                    <form method="post" novalidate>
                        <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="cname" name="name" placeholder="Имя" required maxlength="120">
                            <label for="cname">Имя</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="email" class="form-control" id="cemail" name="email" placeholder="Email" required maxlength="190">
                            <label for="cemail">Email</label>
                        </div>
                        <div class="form-floating mb-4">
                            <textarea class="form-control" id="cmsg" name="message" placeholder="Сообщение" style="height:140px" required maxlength="4000"></textarea>
                            <label for="cmsg">Сообщение</label>
                        </div>
                        <button type="submit" class="btn btn-accent btn-lg w-100">Отправить</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
