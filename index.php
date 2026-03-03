<?php
$meals = [
    [
        'day' => 'Понедельник',
        'breakfast' => 'Овсяная каша, яблоко, чай',
        'lunch' => 'Борщ, куриная котлета с гречкой, компот',
        'allergens' => 'Глютен, молоко'
    ],
    [
        'day' => 'Вторник',
        'breakfast' => 'Творожная запеканка, банан, какао',
        'lunch' => 'Суп с фрикадельками, рыба с рисом, морс',
        'allergens' => 'Молоко, рыба'
    ],
    [
        'day' => 'Среда',
        'breakfast' => 'Омлет, цельнозерновой хлеб, чай',
        'lunch' => 'Щи, тефтели с картофельным пюре, компот',
        'allergens' => 'Яйцо, глютен'
    ],
    [
        'day' => 'Четверг',
        'breakfast' => 'Сырники со сметаной, ягоды, чай',
        'lunch' => 'Овощной суп, плов с индейкой, кисель',
        'allergens' => 'Молоко, глютен'
    ],
    [
        'day' => 'Пятница',
        'breakfast' => 'Пшённая каша, груша, какао',
        'lunch' => 'Куриный суп, макароны с говядиной, компот',
        'allergens' => 'Глютен'
    ]
];

$selectedDay = $_GET['day'] ?? 'Все дни';
$allowedDays = array_merge(['Все дни'], array_column($meals, 'day'));
if (!in_array($selectedDay, $allowedDays, true)) {
    $selectedDay = 'Все дни';
}

$filteredMeals = $selectedDay === 'Все дни'
    ? $meals
    : array_values(array_filter($meals, fn($meal) => $meal['day'] === $selectedDay));
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Школьное питание</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <main class="container">
        <h1>Меню школьной столовой</h1>
        <p class="subtitle">Пример сайта на PHP без использования SQL.</p>

        <form method="get" class="filter-form">
            <label for="day">Показать меню на день:</label>
            <select id="day" name="day" onchange="this.form.submit()">
                <?php foreach ($allowedDays as $day): ?>
                    <option value="<?= htmlspecialchars($day) ?>" <?= $day === $selectedDay ? 'selected' : '' ?>>
                        <?= htmlspecialchars($day) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <noscript><button type="submit">Показать</button></noscript>
        </form>

        <section class="cards">
            <?php foreach ($filteredMeals as $meal): ?>
                <article class="card">
                    <h2><?= htmlspecialchars($meal['day']) ?></h2>
                    <p><strong>Завтрак:</strong> <?= htmlspecialchars($meal['breakfast']) ?></p>
                    <p><strong>Обед:</strong> <?= htmlspecialchars($meal['lunch']) ?></p>
                    <p><strong>Аллергены:</strong> <?= htmlspecialchars($meal['allergens']) ?></p>
                </article>
            <?php endforeach; ?>
        </section>
    </main>
</body>
</html>
