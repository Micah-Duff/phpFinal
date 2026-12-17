<?php
require_once __DIR__ . '/functions/init.php';
$pdo = get_pdo();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // SELECT statement to check login against admins in database
    $statement = $pdo->prepare('SELECT id, password_hash FROM admins WHERE username = ?');
    $statement->execute([$username]);
    $admin = $statement->fetch();

    if ($admin && password_verify($password, $admin['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $admin['id'];
        set_flash('Successfully logged in.');
        header('Location: ' . BASE_URL . '/admin/index.php');
        exit;
    }
    $error = 'Invalid username or password. Try again.';
}

include __DIR__ . '/partials/header.php';
?>

<h1>Admin Login Portal</h1>

<?php if ($error): ?>
    <p class="error"><?= e($error) ?></p>
<?php endif; ?>

<form method="post">
    <label for="username">Username</label>
    <input type="text" id="username" name="username">

    <label for="passowrd">Password</label>
    <input type="password" id="password" name="password">
    
    <button type="submit">Log in</button>
</form>

<?php include __DIR__ . '/partials/footer.php'; ?>