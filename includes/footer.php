</main>
<footer class="site-footer mt-auto">
    <div class="container py-5">
        <div class="row g-4 align-items-start">
            <div class="col-md-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="brand-mark brand-mark--sm" aria-hidden="true"></span>
                    <strong class="text-white"><?= e(SITE_NAME) ?></strong>
                </div>
                <p class="text-footer mb-0">Советы по питанию, программы тренировок и обзор научных данных — без перегруза и догм.</p>
            </div>
            <div class="col-md-4">
                <h6 class="text-uppercase small text-accent mb-3">Разделы</h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="<?= e(asset_url('programs.php')) ?>">Программы</a></li>
                    <li><a href="<?= e(asset_url('news.php')) ?>">Новости</a></li>
                    <li><a href="<?= e(asset_url('research.php')) ?>">Исследования</a></li>
                    <li><a href="<?= e(asset_url('contacts.php')) ?>">Контакты</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h6 class="text-uppercase small text-accent mb-3">Контакт</h6>
                <p class="text-footer mb-1">hello@fitpulse.demo</p>
                <p class="text-footer mb-0">Москва, демо-домен</p>
            </div>
        </div>
        <hr class="border-secondary border-opacity-25 my-4">
        <p class="text-center text-footer small mb-0">© <?= date('Y') ?> <?= e(SITE_NAME) ?>. Учебный проект на PHP.</p>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script src="<?= e(asset_url('assets/js/main.js')) ?>"></script>
</body>
</html>
