<?php

declare(strict_types=1);
require_once __DIR__ . '/../config/auth.php';
requireRole(['admin']);
$pageTitle = 'Ученики';
include __DIR__ . '/../layouts/header.php';
?>
<div class="alert alert-info">Раздел CRUD «Ученики» будет добавлен на следующем этапе.</div>
<?php include __DIR__ . '/../layouts/footer.php'; ?>
