<?php
// public/index.php

// Load dependencies
require_once '../config/database.php';
require_once '../src/auth.php';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // Call the backend logic function
    $message = registerUser($pdo, $username, $password);
}
?>

<!DOCTYPE html>
<html>
<head><title>PHP Backend</title></head>
<body>
    <h1>Register</h1>
    
    <?php if (isset($message)): ?>
        <p><strong><?= htmlspecialchars($message) ?></strong></p>
    <?php endif; ?>

    <form method="POST" action="">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Register</button>
    </form>
</body>
</html>
