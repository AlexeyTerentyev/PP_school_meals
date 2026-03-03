<?php

declare(strict_types=1);
require_once __DIR__ . '/../config/auth.php';
requireRole(['admin']);
$pageTitle = 'Назначение льгот';
include __DIR__ . '/../layouts/header.php';
?>
<div class="alert alert-info">Раздел «Назначение льгот» будет добавлен на следующем этапе.</div>
<?php include __DIR__ . '/../layouts/footer.php'; ?>
