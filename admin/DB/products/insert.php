<?php
require_once __DIR__ . '/../auth/guard.php';
require_once "../connection.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../../products.php?products=add");
    exit();
}

$name = trim($_POST['name'] ?? '');
$categoryId = filter_var($_POST['category_id'] ?? null, FILTER_VALIDATE_INT);
$price = filter_var($_POST['price'] ?? null, FILTER_VALIDATE_FLOAT);
$sale = filter_var($_POST['sale'] ?? 0, FILTER_VALIDATE_FLOAT);
$count = filter_var($_POST['count'] ?? null, FILTER_VALIDATE_INT);
$image = $_FILES['img'] ?? null;
$errors = [];

if ($name === '' || strlen($name) < 3 || strlen($name) > 55) {
    $errors['name'] = "Enter a product name with at least 3 characters.";
}
if (!$categoryId) {
    $errors['category_id'] = "Choose a category.";
} else {
    $categoryCheck = mysqli_prepare($connection, "SELECT id FROM categories WHERE id = ?");
    mysqli_stmt_bind_param($categoryCheck, "i", $categoryId);
    mysqli_stmt_execute($categoryCheck);
    $categoryResult = mysqli_stmt_get_result($categoryCheck);
    if (!mysqli_fetch_assoc($categoryResult)) {
        $errors['category_id'] = "Choose a valid category.";
    }
    mysqli_stmt_close($categoryCheck);
}
if ($price === false || $price <= 0) {
    $errors['price'] = "Enter a valid product price.";
}
if ($sale === false || $sale < 0 || $sale > 99) {
    $errors['sale'] = "Sale must be between 0 and 99.";
}
if ($count === false || $count < 0) {
    $errors['count'] = "Enter a valid stock quantity.";
}

$extension = strtolower(pathinfo($image['name'] ?? '', PATHINFO_EXTENSION));
$allowedExtensions = ['jpg', 'jpeg', 'png', 'svg', 'jfif'];
if (!$image || $image['error'] !== UPLOAD_ERR_OK || $image['size'] > 2 * 1024 * 1024 || !in_array($extension, $allowedExtensions, true)) {
    $errors['img'] = "Choose a valid image smaller than 2 MB.";
}

if ($errors) {
    $_SESSION['errors'] = $errors;
    header("Location: ../../products.php?products=add");
    exit();
}

$imageName = uniqid('', true) . '.' . $extension;
if (!move_uploaded_file($image['tmp_name'], "../../imges/" . $imageName)) {
    $_SESSION['errors'] = ['img' => "The image could not be uploaded."];
    header("Location: ../../products.php?products=add");
    exit();
}

$statement = mysqli_prepare(
    $connection,
    "INSERT INTO products (name, category_id, price, sale, `count`, img) VALUES (?, ?, ?, ?, ?, ?)"
);
mysqli_stmt_bind_param($statement, "siddis", $name, $categoryId, $price, $sale, $count, $imageName);

try {
    mysqli_stmt_execute($statement);
} catch (mysqli_sql_exception $exception) {
    error_log($exception->getMessage());
    unlink("../../imges/" . $imageName);
    $_SESSION['errors'] = ['database' => "The product could not be saved."];
    mysqli_stmt_close($statement);
    header("Location: ../../products.php?products=add");
    exit();
}

mysqli_stmt_close($statement);
header("Location: ../../products.php");
exit();
