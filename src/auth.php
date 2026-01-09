<?php
// src/auth.php

function registerUser($pdo, $username, $password) {
    // 1. Check if username exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    
    if ($stmt->fetch()) {
        return "Username already taken.";
    }

    // 2. Hash the password (SECURITY CRITICAL)
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // 3. Insert user
    $sql = "INSERT INTO users (username, password) VALUES (?, ?)";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute([$username, $hashedPassword])) {
        return "Registration successful!";
    }
    
    return "Error registering user.";
}
?>
