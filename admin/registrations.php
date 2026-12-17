<?php
require_once __DIR__ . '/../functions/init.php';
require_admin();
$pdo = get_pdo();
include __DIR__ . '/../partials/header.php';
?>

<h1>Registrations</h1>

<?php include __DIR__ . '/../partials/footer.php'; ?>