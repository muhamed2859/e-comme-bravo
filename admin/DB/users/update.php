
<?php

require_once __DIR__ . '/../auth/guard.php';

require "../connection.php"  ;

if ($_SERVER['REQUEST_METHOD'] == "GET"){
    header("location:../../users.php");
    exit();
}else{
    extract($_POST);
    $id= $_GET['id'];
    $errors =[];

if(empty($name)  || strlen($name)<3 || is_numeric($name)){
$errors['name'] = "plz enter valid name";
}
if(empty($email) || ! filter_var($email , FILTER_VALIDATE_EMAIL)){

$errors['email'] = "plz enter valid email";
}

if($gender != "male" && $gender != "female"){
    $errors[ 'gender'] = "plz enter valid gender";
}

$allow_roles =['user' , 'admin' ,'owner'];
if(! in_array($role , $allow_roles)){
     $errors[ 'role'] = "plz enter valid role";
}

$allow_phone = ['012' , '011' , '010' , '015'];
$phone_start = substr($phone , 0 , 3);

if(! in_array($phone_start , $allow_phone)){
     $errors[ 'phone'] = "plz enter valid phone";
}elseif(strlen($phone)  != 11){
    $errors[ 'phone'] = "plz enter valid phone";
}
elseif(! is_numeric($phone)){
    $errors[ 'phone'] = "plz enter correct phone";
}
elseif(empty($phone)){
     $errors[ 'phone'] = "plz enter your phone";
}

if (empty($errors)){


$query= "update  users set  `name`= '$name' , `email` = '$email' , `phone` = '$phone'  
,`role` = '$role' , `gender` = '$gender' where id =$id"; 



$run = mysqli_query($connection , $query);

if($run){
    header('location:../../users.php');
}
}
else{
    $_SESSION['errors']= $errors;
    header("location:../../users.php?user=edit&id=$id");
}

}

?>