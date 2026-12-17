<?php
require_once __DIR__ . '/../functions/init.php';
require_admin();
$pdo = get_pdo();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $deleteId = filter_var($_POST['delete_id'] ?? '', FILTER_VALIDATE_INT);
    // Statements to delete all registrations tied to an event first, then clearing the database of said event
    if ($deleteId) {
        $statement = $pdo->prepare('DELETE FROM registrations WHERE event_id = ?');
        $statement->execute([$deleteId]);
        $statement = $pdo->prepare('DELETE FROM events WHERE id = ?');
        $statement->execute([$deleteId]);
        set_flash('Event deleted.');
    }
    header('Location: ' . BASE_URL . '/index.php');
}

$message = get_flash();
$events = $pdo->query('SELECT id, title, event_date, location FROM events ORDER BY event_date')->fetchAll();

include __DIR__ . '/../partials/header.php';
?>

<h1>Admin Dashboard</h1>
<p><?= e($message) ?></p>

<p><a href="event_form.php">Add Event</a></p>

<table>
    <tr>
        <th>Title</th>
        <th>Date</th>
        <th>Location</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($events as $event): ?>
        <tr>
            <td><?= e($event['title']) ?></td>
            <td><?= e(format_event_date($event['event_date'])) ?></td>
            <td><?= e($event['location']) ?></td>
            <td>
                <a href="event_form.php?id=<?= (int)$event['id'] ?>"></a>
                <form method="post" onsubmit="return confirm('Delete this event?');">
                    <input type="hidden" name="delete_id" value="<?= (int)$event['id'] ?>">
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
<?php include __DIR__ . '/../partials/footer.php'; ?>