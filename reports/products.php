<?php

declare(strict_types=1);
require_once __DIR__ . '/../config/auth.php';
requireRole(['admin', 'operator']);
$pageTitle = 'Отчет норма/факт/% по продуктам';
include __DIR__ . '/../layouts/header.php';
?>
<div class="alert alert-info">Отчет по продуктам будет добавлен на следующем этапе.</div>
<?php include __DIR__ . '/../layouts/footer.php'; ?>
