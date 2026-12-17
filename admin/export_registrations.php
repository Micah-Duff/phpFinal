<?php
require_once __DIR__ . '/../functions/init.php';
require_admin();
$pdo = get_pdo();

$eventId = filter_var($_GET['event_id'] ?? '', FILTER_VALIDATE_INT);
$event = false;
// SELECT statement to get event info based on id passed in the url
if ($eventId) {
    $statement = $pdo->prepare('SELECT id FROM events WHERE id = ?');
    $statement->execute([$eventId]);
    $event = $statement->fetch();
}

if (!$event) {
    header('Location: registrations.php');
    exit;
}

// SELECT statement to get each person who registered in selected event
$statement = $pdo->prepare('SELECT name, email, registered_at FROM registrations WHERE event_id = ? ORDER BY name');
$statement->execute([$event['id']]);

// Specify file type and name format
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="registrations-event-' . $event['id'] . '.csv"');

// Write to CSV
$out = fopen('php://output', 'w');
fputcsv($out, ['Name', 'Email', 'Registered At'], ',', '"', '');
foreach ($statement->fetchAll() as $row) {
    fputcsv($out, [$row['name'], $row['email'], $row['registered_at']], ',', '"', '');
}
fclose($out);