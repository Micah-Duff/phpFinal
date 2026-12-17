<?php
require_once __DIR__ . '/../functions/init.php';
require_admin();
$pdo = get_pdo();
$errors = [];
$event = ['id' => '', 'title' => '', 'event_date' => '', 'location' => '', 'description' => ''];

$editId = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if($editId) {
    // SELECT statement to verify desired ID to edit exists
    $statement = $pdo->prepare('SELECT id, title, event_date, location, description FROM events WHERE id = ?');
    $statement->execute([$editId]);
    $found = $statement->fetch();
    if(!$found) {
        set_flash('Event does not exist.');
        header('Location: index.php');
        exit;
    }
    $event = $found;
    $event['event_date'] = date('Y-m-d\TH:i', strtotime($found['event_date']));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event['title'] = trim($_POST['title'] ?? '');
    $event['event_date'] = trim($_POST['event_date'] ?? '');
    $event['location'] = trim($_POST['location'] ?? '');
    $event['description'] = trim($_POST['description'] ?? '');

    if ($event['title'] === '') {
        $errors[] = 'Title is required.';
    }
    if ($event['location'] === '') {
        $errors[] = 'Location is required.';
    }
    $parsed = DateTime::createFromFormat('Y-m-d\TH:i', $event['event_date']);
    if (!$parsed || $parsed->format('Y-m-d\TH:i') !== $event['event_date']) {
        $errors[] = 'Enter a valid date and time.';
    }

    if (!$errors) {
        $dbDate = $parsed->format('Y-m-d H:i:s');
        // Statements to either update existing event record or insert event data into a new record
        if ($event['id']) {
            $statement = $pdo->prepare('UPDATE events SET title = ?, event_date = ?, location = ?, description = ? WHERE id = ?');
            $statement->execute([$event['title'], $dbDate, $event['location'], $event['description'], $event['id']]);
        } else {
            $statement = $pdo->prepare('INSERT INTO events (title, event_date, location, description) VALUES(?, ?, ?, ?)');
            $statement->execute([$event['title'], $dbDate, $event['location'], $event['description']]);
        }
        set_flash('Event saved.');
        header('Location: index.php');
        exit;
    }
}

include __DIR__ . '/../partials/header.php';
?>

<h1><?= $event['id'] ? 'Edit' : 'Add' ?> Event</h1>

<?php foreach($errors as $error): ?>
    <p class="error"><?= e($error) ?></p>
<?php endforeach; ?>

<form method="post">
    <label for="title">Event Title</label>
    <input type="text" id="title" name="title" value="<?= e($event['title']) ?>">

    <label for="event_date">Date & Time</label>
    <input type="datetime-local" id="event_date" name="event_date" value="<?= e($event['event_date']) ?>">

    <label for="location">Location</label>
    <input type="text" id="location" name="location" value="<?= e($event['location']) ?>">
    
    <label for="description">Description</label>
    <textarea id="description" name="description"><?= e($event['description']) ?></textarea>
    
    <button type="submit">Save</button>
</form>

<?php include __DIR__ . '/../partials/footer.php'; ?>