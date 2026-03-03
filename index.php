<?php

declare(strict_types=1);

require_once __DIR__ . '/config/auth.php';
require_once __DIR__ . '/config/db.php';

requireLogin();

function safeCountQuery(string $sql, array $params = []): int
{
    try {
        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    } catch (Throwable $e) {
        return 0;
    }
}

$totalStudents = safeCountQuery('SELECT COUNT(*) FROM students');
$totalBenefits = safeCountQuery('SELECT COUNT(*) FROM student_benefits');
$mealsToday = safeCountQuery('SELECT COUNT(*) FROM meal_served WHERE DATE(served_at) = CURDATE()');

$dailyBenefitMeals = safeCountQuery(
    'SELECT COUNT(*)
     FROM meal_served ms
     INNER JOIN student_benefits sb ON sb.student_id = ms.student_id
     WHERE DATE(ms.served_at) = CURDATE()'
);

$pageTitle = 'Dashboard';
include __DIR__ . '/layouts/header.php';
?>
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h2 class="h6 text-muted">Всего учеников</h2>
                <p class="display-6 mb-0"><?= htmlspecialchars((string) $totalStudents, ENT_QUOTES, 'UTF-8') ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h2 class="h6 text-muted">Льготников</h2>
                <p class="display-6 mb-0"><?= htmlspecialchars((string) $totalBenefits, ENT_QUOTES, 'UTF-8') ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h2 class="h6 text-muted">Выдано питаний сегодня</h2>
                <p class="display-6 mb-0"><?= htmlspecialchars((string) $mealsToday, ENT_QUOTES, 'UTF-8') ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h2 class="h6 text-muted">Льготных выдач за день</h2>
                <p class="display-6 mb-0"><?= htmlspecialchars((string) $dailyBenefitMeals, ENT_QUOTES, 'UTF-8') ?></p>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <h3 class="h5">Статистика за день</h3>
        <ul class="mb-0">
            <li>Общее количество выдач: <?= htmlspecialchars((string) $mealsToday, ENT_QUOTES, 'UTF-8') ?></li>
            <li>Льготных выдач: <?= htmlspecialchars((string) $dailyBenefitMeals, ENT_QUOTES, 'UTF-8') ?></li>
            <li>Обычных выдач: <?= htmlspecialchars((string) max(0, $mealsToday - $dailyBenefitMeals), ENT_QUOTES, 'UTF-8') ?></li>
        </ul>
    </div>
</div>
<?php include __DIR__ . '/layouts/footer.php'; ?>
