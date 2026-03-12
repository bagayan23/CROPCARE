<?php

$token = $_POST["token"];
$token_hash = hash("sha256", $token);

require 'db/config.php'; // Assumes $pdo is defined here

$stmt = $pdo->prepare("SELECT * FROM users WHERE reset_token_hash = :token_hash");
$stmt->execute([':token_hash' => $token_hash]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("Token not found");
}

if (strtotime($user["reset_token_expires_at"]) <= time()) {
    die("Token has expired");
}

// Step 2: Validate new password
if (strlen($_POST["password"]) < 8) {
    die("Password must be at least 8 characters");
}

if (!preg_match("/[a-z]/i", $_POST["password"])) {
    die("Password must contain at least one letter");
}

if (!preg_match("/[0-9]/", $_POST["password"])) {
    die("Password must contain at least one number");
}

if ($_POST["password"] !== $_POST["password_confirmation"]) {
    die("Passwords must match");
}

$password_hash = password_hash($_POST["password"], PASSWORD_DEFAULT);

// Step 3: Update password and clear token
$update = $pdo->prepare("UPDATE users 
                         SET password = :password, 
                             reset_token_hash = NULL, 
                             reset_token_expires_at = NULL 
                         WHERE user_id = :user_id");

$update->execute([
    ':password' => $password_hash,
    ':user_id' => $user["user_id"]
]);

header("Location: index.php?success");
exit;
