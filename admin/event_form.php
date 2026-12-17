<?php
require_once __DIR__ . '/../functions/init.php';
require_admin();
$pdo = get_pdo();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
}

include __DIR__ . '/../partials/header.php';
?>

<form method="post">
    <input type="hidden" name="id" value="">
    <input type="text" name="title">
    <input type="text" name="event_date">
    <input type="text" name="location">
    <textarea name="description"></textarea>
    <button type="submit">Save</button>
</form>

<?php include __DIR__ . '/../partials/footer.php'; ?>