<?php



// test_password.php
require_once "classes/User.php";
$user = new User();

// Get a known user's hash from database
$testEmail = "alaba@gmail.com";
$testPass = "1234";

$result = $user->user_login($testEmail, $testPass);
echo "<pre>Login result: ";
var_dump($result);
echo "</pre>";


// test_password.php


session_start(); // Add this
$user = new User();

// Test credentials
$testEmail = "alaba@gmail.com"; // Replace with actual test email
$testPass = "1234";      // Replace with actual password

echo "<h2>Password Verification Test</h2>";
echo "<pre>Testing with:\nEmail: $testEmail\nPassword: $testPass\n\n";

// 1. First check if user exists
$sql = "SELECT * FROM users WHERE user_email = ?";
$stmt = $user->conn->prepare($sql);
$stmt->execute([$testEmail]);
$record = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$record) {
    die("ERROR: No user found with email: $testEmail");
}

echo "User found in database:\n";
print_r($record);

// 2. Verify password directly
echo "\nPassword verification:\n";
echo "Stored hash: ".$record['user_password']."\n";
echo "Password verify result: ". (password_verify($testPass, $record['user_password']) ? 'SUCCESS' : 'FAILURE');

// verify_hash.php
require_once "classes/User.php";
$user = new User();

$testPass = "1234"; // The known correct password
$hashed = password_hash($testPass, PASSWORD_DEFAULT);

echo "New hash for '$testPass':\n$hashed\n";
echo "Verification: ". (password_verify($testPass, $hashed) ? 'Works' : 'Fails');

$res = $user->insert_user(
   "Alaba Nelson",
    "alaba@gmail.com",
    "1234", // Password
    "09072346570",
    "clients"
);

echo $res;
?>

