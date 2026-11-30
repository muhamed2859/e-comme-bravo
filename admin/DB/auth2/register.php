<?php
session_start();
require_once "../connection.php";

if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    header("Location: ../../../register.php");
    exit();
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm'] ?? '';
$gender = $_POST['gender'] ?? '';
$phone = trim($_POST['phone'] ?? '');
$errors = [];

if (strlen($name) < 3 || strlen($name) > 55 || is_numeric($name)) {
    $errors['name'] = "Enter a valid name.";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 55) {
    $errors['email'] = "Enter a valid email address.";
}
if (strlen($password) < 6) {
    $errors['password'] = "Password must contain at least 6 characters.";
}
if ($password !== $confirm) {
    $errors['confirm'] = "Passwords do not match.";
}
if ($gender !== "male" && $gender !== "female") {
    $errors['gender'] = "Choose a valid gender.";
}
if ($phone !== '' && !preg_match('/^\d{11}$/', $phone)) {
    $errors['phone'] = "Enter an 11-digit phone number or leave this field empty.";
}

if (!$errors) {
    $exists = mysqli_prepare($connection, "SELECT id FROM users WHERE email = ? LIMIT 1");
    mysqli_stmt_bind_param($exists, "s", $email);
    mysqli_stmt_execute($exists);
    $existsResult = mysqli_stmt_get_result($exists);
    if (mysqli_fetch_assoc($existsResult)) {
        $errors['email'] = "An account with this email already exists.";
    }
    mysqli_stmt_close($exists);
}

if ($errors) {
    $_SESSION['errors'] = $errors;
    header("Location: ../../../register.php");
    exit();
}

$passwordHash = password_hash($password, PASSWORD_DEFAULT);
$role = 'user';
$insert = mysqli_prepare(
    $connection,
    "INSERT INTO users (name, email, password, role, phone, gender) VALUES (?, ?, ?, ?, ?, ?)"
);
mysqli_stmt_bind_param($insert, "ssssss", $name, $email, $passwordHash, $role, $phone, $gender);

if (!mysqli_stmt_execute($insert)) {
    mysqli_stmt_close($insert);
    $_SESSION['errors'] = ['email' => "The account could not be created. Please try again."];
    header("Location: ../../../register.php");
    exit();
}

$_SESSION['login'] = [
    'id' => mysqli_insert_id($connection),
    'name' => $name,
    'email' => $email,
    'role' => $role,
];
mysqli_stmt_close($insert);
session_regenerate_id(true);
header("Location: ../../../index.php");
exit();
