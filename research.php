<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

$pageTitle = 'Исследования в мире спорта';
$pageDescription = 'Как наука объясняет перетренированность, адаптацию и эффект плацебо.';
$pageKeywords = 'исследования фитнеса, спортивная наука, сон и тренировки, метаанализ';
$ogImage = asset_url('assets/images/research-lab.jpg');
$navActive = 'research';

require __DIR__ . '/includes/header.php';
?>

<section class="hero-section hero-section--short">
    <div class="hero-bg" style="background-image: url('<?= e(asset_url('assets/images/research-lab.jpg')) ?>')"></div>
    <div class="hero-overlay"></div>
    <div class="container hero-content py-5">
        <p class="hero-kicker">Эвиденс-бейзд</p>
        <h1 class="hero-title">Исследования и здравый смысл</h1>
        <p class="hero-lead mb-0">Подборка тем, которые часто обсуждают в научных журналах и что из этого брать в зал.</p>
    </div>
</section>

<section class="py-5">
    <div class="container col-xl-10">
        <div class="row g-5">
            <div class="col-lg-6">
                <article class="p-4 rounded-fp h-100" style="background:var(--fp-surface);border:1px solid var(--fp-border);">
                    <h2 class="h4 mb-3" style="font-family:var(--fp-display);">Объём и частота силовых</h2>
                    <p class="text-muted-fp">Мета-анализы чаще показывают: для гипертрофии важен суммарный недельный объём работы вблизи отказа, при этом разбиение на 2–3 сессии в неделю даёт сопоставимый эффект при адекватном восстановлении.</p>
                    <p class="text-muted-fp mb-0"><strong class="text-white">Практика:</strong> проще добавить один качественный подход или упражнение, чем гнаться за «идеальным сплитом».</p>
                </article>
            </div>
            <div class="col-lg-6">
                <article class="p-4 rounded-fp h-100" style="background:var(--fp-surface);border:1px solid var(--fp-border);">
                    <h2 class="h4 mb-3" style="font-family:var(--fp-display);">Сон и метаболизм</h2>
                    <p class="text-muted-fp">Хроническое недосыпание ухудшает чувствительность к инсулину, повышает тягу к калорийно плотной пище и снижает координацию — то есть бьёт и по телировке, и по безопасности.</p>
                    <p class="text-muted-fp mb-0"><strong class="text-white">Практика:</strong> 7–9 часов как базовый минимум для тех, кто тренируется регулярно.</p>
                </article>
            </div>
            <div class="col-lg-6">
                <article class="p-4 rounded-fp h-100" style="background:var(--fp-surface);border:1px solid var(--fp-border);">
                    <h2 class="h4 mb-3" style="font-family:var(--fp-display);">Кардио и долголетие</h2>
                    <p class="text-muted-fp">Когортные работы связывают как умеренную аэробную активность, так и силовой тренинг с более низкой сердечно-сосудистой и общей смертностью по сравнению с полной пассивностью.</p>
                    <p class="text-muted-fp mb-0"><strong class="text-white">Практика:</strong> сочетайте ходьбу/вело/греблю с силовыми 2 раза в неделю минимум.</p>
                </article>
            </div>
            <div class="col-lg-6">
                <article class="p-4 rounded-fp h-100" style="background:var(--fp-surface);border:1px solid var(--fp-border);">
                    <h2 class="h4 mb-3" style="font-family:var(--fp-display);">Персонализация и n=1</h2>
                    <p class="text-muted-fp">Среднее по исследованию не заменяет самонаблюдение: ваш сон, стресс и биомеханика уникальны. Научные выводы — ориентир, дневник тренировок и самочувствия — инструмент проверки.</p>
                    <p class="text-muted-fp mb-0"><strong class="text-white">Практика:</strong> меняйте одну переменную за раз и отмечайте эффект через 2–3 недели.</p>
                </article>
            </div>
        </div>
        <div class="text-center mt-5">
            <p class="text-muted-fp small mb-0">Материал носит ознакомительный характер и не заменяет консультацию врача.</p>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
