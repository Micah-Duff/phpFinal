<?php
require_once __DIR__ . '/../functions/init.php';
require_admin();
$pdo = get_pdo();

// SELECT statment to get all events past and present
$events = $pdo->query('SELECT id, title, event_date FROM events ORDER BY event_date')->fetchAll();

$filterId = filter_var($_GET['event_id'] ?? '', FILTER_VALIDATE_INT);
$selected = false;
// Prepares SELECT statement to get event info if user selects specific event to filter to CSV
if ($filterId) {
    $statement = $pdo->prepare('SELECT id, title, event_date FROM events WHERE id = ?');
    $statement->execute([$filterId]);
    $selected = $statement->fetch();
}

$notice = '';
if (($_GET['event_id'] ?? '') !== '' && !$selected) {
    $notice = 'That event does not exist, all current registrations are shown.';
}

$sql = 'SELECT e.id AS event_id, e.title, e.event_date, r.name, r.email FROM events e INNER JOIN registrations r ON r.event_id = e.id';
$params = [];
if ($selected){
    $sql .= ' WHERE e.id = ?';
    $params[] = $selected['id'];
}
$sql .= ' ORDER BY e.event_date, e.title, r.name';

$statement = $pdo->prepare($sql);
$statement->execute($params);

$grouped = [];
foreach ($statement->fetchAll() as $row) {
    $grouped[$row['event_id']]['title'] = $row['title'];
    $grouped[$row['event_id']]['date'] = $row['event_date'];
    $grouped[$row['event_id']]['people'][] = $row;
}

include __DIR__ . '/../partials/header.php';
?>

<h1>Registrations</h1>

<?php if ($notice): ?>
    <p class="error"><?= e($notice) ?></p>
<?php endif; ?>

<!-- Form to select event to filter into  CSV format -->
<form method="get">
    <label for="event_id">Event</label>
    <select name="event_id" id="event_id">
        <option value="">All events</option>
        <?php foreach ($events as $option): ?>
            <option value="<?= (int)$option['id'] ?>" <?= ($selected && $selected['id'] == $option['id']) ? 'selected' : '' ?>>
                <?= e($option['title']) ?> (<?= e(format_event_date($option['event_date'])) ?>)
            </option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Filter</button>
</form>

<?php if ($selected): ?>
    <p><a href="export_registrations.php?event_id=<?= (int)$selected['id'] ?>">Download CSV</a></p>
<?php endif; ?>

<!-- Handling for is no person has registered for selected event -->
<?php if (!$grouped): ?>
    <?php if ($selected): ?>
        <p>No one has registered for <?= e($selected['title']) ?> yet.</p>
    <?php else: ?>
        <p>No registrations yet.</p>
    <?php endif; ?>
<?php endif; ?>

<?php foreach ($grouped as $group): ?>
    <h2><?= e($group['title']) ?>(<?= e(format_event_date($group['date'])) ?>)</h2>
    <ul>
    <?php foreach ($group['people'] as $person): ?>
        <li><?= e($person['name']) ?>(<?= e($person['email']) ?>)</li>
    <?php endforeach; ?>
    </ul>
<?php endforeach; ?>

<?php include __DIR__ . '/../partials/footer.php'; ?>