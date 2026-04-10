<?php

declare(strict_types=1);

/**
 * Демо-данные для сидера и первого запуска (пустая БД).
 *
 * @return array<int, array{title:string, slug:string, excerpt:string, body:string, image_path:string}>
 */
function get_seed_news(): array
{
    return [
        [
            'title' => 'Как восстановиться после интенсивной недели',
            'slug' => 'vosstanovlenie-posle-nedeli',
            'excerpt' => 'Сон, питание и лёгкая активность — три столпа, которые не стоит игнорировать.',
            'body' => "## Восстановление\n\nУделите **7–9 часов сну**, добавьте белок в каждый приём пищи и 1–2 дня лёгкой кардио-активности или йоги. Избегайте максимальных весов, пока субъективное самочувствие не улучшится.",
            'image_path' => 'assets/images/hero-recovery.jpg',
        ],
        [
            'title' => 'Почему сила важнее только кардио',
            'slug' => 'sila-i-kardio',
            'excerpt' => 'Сочетание силовых и аэробных нагрузок снижает риски и улучшает качество жизни.',
            'body' => "Рекомендации ВОЗ: **не менее 150 минут** умеренного аэробного режима и **2 дня силовых** в неделю. Такой баланс поддерживает кости, суставы и метаболизм.",
            'image_path' => 'assets/images/hero-strength.jpg',
        ],
    ];
}

/**
 * @return array<int, array{title:string, slug:string, summary:string, body:string, difficulty:string, duration_weeks:int, image_path:string}>
 */
function get_seed_programs(): array
{
    return [
        [
            'title' => 'Старт: 4 недели для базы',
            'slug' => 'start-4-nedeli',
            'summary' => 'Три тренировки в неделю, акцент на технике и привычке.',
            'body' => "### Понедельник — всё тело\n- Присед 3×8\n- Жим лёжа 3×8\n- Тяга в наклоне 3×10\n\n### Среда — акцент на ноги и кор\n- Выпады 3×10\n- Планка 3×40 с\n- Румынская тяга 3×10\n\n### Пятница — верх и выносливость\n- Подтягивания/тяга 4×по возможности\n- Армейский жим 3×10\n- Велотренажёр 15 мин",
            'difficulty' => 'начальный',
            'duration_weeks' => 4,
            'image_path' => 'assets/images/program-start.jpg',
        ],
        [
            'title' => 'Сила + выносливость',
            'slug' => 'sila-vynoslivost',
            'summary' => 'Смешанный цикл для тех, кто уже тренируется 3+ месяца.',
            'body' => "### Блок A (сила)\nКлассические базовые движения, прогрессия нагрузки понедельно.\n\n### Блок B (кондиционирование)\nИнтервалы на гребле или дорожке 6×2 мин работа / 1 мин отдых после силового дня.",
            'difficulty' => 'средний',
            'duration_weeks' => 6,
            'image_path' => 'assets/images/program-mixed.jpg',
        ],
    ];
}
