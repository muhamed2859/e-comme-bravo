<?php
require_once __DIR__ . '/../auth/guard.php';
require_once "../connection.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../../categories.php");
    exit();
}

$name = trim($_POST['name'] ?? '');
$description = trim($_POST['description'] ?? '');

if ($name === '' || strlen($name) > 120) {
    $_SESSION['category_error'] = "Enter a category name (up to 120 characters).";
    header("Location: ../../categories.php");
    exit();
}

$statement = mysqli_prepare($connection, "INSERT INTO categories (name, description) VALUES (?, ?)");
mysqli_stmt_bind_param($statement, "ss", $name, $description);

try {
    mysqli_stmt_execute($statement);
} catch (mysqli_sql_exception $exception) {
    if ($exception->getCode() === 1062) {
        $_SESSION['category_error'] = "A category with this name already exists.";
    } else {
        error_log($exception->getMessage());
        $_SESSION['category_error'] = "The category could not be saved.";
    }
}

mysqli_stmt_close($statement);
header("Location: ../../categories.php");
exit();
