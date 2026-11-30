<?php
session_start();
require_once "../connection.php";

if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    header("Location: ../../../login.php");
    exit();
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$statement = mysqli_prepare($connection, "SELECT id, name, email, password, role FROM users WHERE email = ? AND role = 'user' LIMIT 1");
mysqli_stmt_bind_param($statement, "s", $email);
mysqli_stmt_execute($statement);
$result = mysqli_stmt_get_result($statement);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($statement);

if (!$user) {
    $_SESSION['email'] = "No user account was found with this email.";
    header("Location: ../../../login.php");
    exit();
}

if (!password_verify($password, $user['password'])) {
    $_SESSION['password'] = "The password is incorrect.";
    header("Location: ../../../login.php");
    exit();
}

session_regenerate_id(true);
unset($user['password']);
$_SESSION['login'] = $user;

header("Location: " . (($_POST['next'] ?? '') === 'cart.php' ? "../../../cart.php" : "../../../index.php"));
exit();
?>