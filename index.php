<?php
require_once __DIR__ . '/functions/init.php';
$pdo = get_pdo();
// SELECT statement to grab events only happening today or in the future
$statement = $pdo->prepare('SELECT id, title, event_date, location FROM events WHERE event_date >= CURDATE() ORDER BY event_date');
$statement->execute();
$events = $statement->fetchAll();

include __DIR__ . '/partials/header.php';
?>

<h1>New & Upcoming Events</h1>

<?php if (!$events): ?>
    <p>There are currently no upcoming events.</p>
<?php else: ?>
    <ul>
    <?php foreach ($events as $event): ?>
        <li>
            <a href="event.php?id=<?= (int)$event['id'] ?>"><?= e($event['title']) ?></a>
            <?= e(format_event_date($event['event_date'])) ?> at <?= e($event['location']) ?>
        </li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>

<?php include __DIR__ . '/partials/footer.php'; ?>