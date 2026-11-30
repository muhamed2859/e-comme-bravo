<?php
require_once __DIR__ . '/../auth/guard.php';

$id = $_GET['id'];


require "../connection.php";

$query1 = "select * from products where id =$id";
$run1 = mysqli_query($connection , $query1);
$product = mysqli_fetch_assoc($run1);
$img_name = $product['img'];
unlink("../../imges/$img_name");






$query = "delete from products where id =$id";
$run = mysqli_query($connection , $query);
header("location:../../products.php");






?>