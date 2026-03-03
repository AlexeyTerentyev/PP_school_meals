<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';

$user = currentUser();
$pageTitle = $pageTitle ?? 'Питание в школе';
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container-fluid">
        <a class="navbar-brand" href="/index.php">Питание в школе</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Переключить навигацию">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <?php if ($user): ?>
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="/index.php">Dashboard</a></li>

                    <?php if (isAdmin()): ?>
                        <li class="nav-item"><a class="nav-link" href="/pages/students.php">Ученики</a></li>
                        <li class="nav-item"><a class="nav-link" href="/pages/classes.php">Классы</a></li>
                        <li class="nav-item"><a class="nav-link" href="/pages/benefit_categories.php">Категории льгот</a></li>
                        <li class="nav-item"><a class="nav-link" href="/pages/student_benefits.php">Назначение льгот</a></li>
                    <?php endif; ?>

                    <li class="nav-item"><a class="nav-link" href="/pages/meal_served.php">Ввод питания</a></li>
                    <li class="nav-item"><a class="nav-link" href="/reports/attendance.php">Отчет посещаемости</a></li>
                    <li class="nav-item"><a class="nav-link" href="/reports/benefits.php">Отчет по льготам</a></li>
                    <li class="nav-item"><a class="nav-link" href="/reports/products.php">Отчет продукты</a></li>
                </ul>
                <span class="navbar-text text-white me-3">
                    <?= htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($user['role'], ENT_QUOTES, 'UTF-8') ?>)
                </span>
                <a class="btn btn-outline-light btn-sm" href="/logout.php">Выйти</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<div class="container">
