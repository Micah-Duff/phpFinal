<?php
require_once __DIR__ . '/functions/init.php';
$pdo = get_pdo();
$errors = [];
$confirmation = '';
$name = '';
$email = '';

$eventId = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
$event = false;

// SELECT statement to fetch all relevant event info to display on registration form
if($eventId) {
    $statement = $pdo->prepare('SELECT id, title, event_date, location, description FROM events WHERE id = ? AND event_date >= CURDATE()');
    $statement->execute([$eventId]);
    $event = $statement->fetch();
}

if ($event && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    
    // Handle any missing or invalid information when registering
    if ($name === '') {
        $errors[] = 'A name is required.';
    }
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    // INSERT statement to add registration form data as record into registrations table
    if(!$errors) {
        $statement = $pdo->prepare('INSERT INTO registrations (event_id, name, email) VALUES (?, ?, ?)');
        $statement->execute([$event['id'], $name, $email]);
        $confirmation = 'Thanks, ' . $name . '! You are now regisistered to co-stream for ' . $event['title'] . '.';
        $name = '';
        $email = '';
    }
}

include __DIR__ . '/partials/header.php';
?>

<?php if(!$event): ?>
    <h1>No event found.</h1>
    <p>That event does not or no longer exists.</p>
<?php else: ?>
    <h1><?= e($event['title']) ?></h1>
    <p><?= e(format_event_date($event['event_date'])) ?> | <?= e($event['location']) ?></p>
    <p><?= e($event['description']) ?></p>

    <?php foreach ($errors as $error): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endforeach; ?>

    <?php if ($confirmation): ?>
        <p class="success"><?= e($confirmation) ?></p>
    <?php endif; ?>
    
    <h2>Register to Co-Stream this Event</h2>
    <form method="post">
        <label for="name">Twitch Username</label>
        <input type="text" id="name" name="name" value="<?= e($name) ?>">

        <label for="email">Email</label>
        <input type="text" id="email" name="email" value="<?= e($email) ?>">

        <button type="submit">Register</button>
    </form>
<?php endif; ?>

<?php include __DIR__ . '/partials/footer.php'; ?>