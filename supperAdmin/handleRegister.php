<?php

require_once "../inc/connect.php";


if(isset($_POST["submit"])) {

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];
$phone = $_POST['phone'];
$errors = [];
    //name validation
    if (empty($name)) {
        $errors[] = "the name is required";
    } elseif (strlen($name) < 3) {
        $errors[] = "the name length must be > 3 char ";
    }

    //email

    if(empty($email)) {
        $errors[] = "the email is required";
    }
    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "the email must be valid";
    }

    //password

    if(empty($password)) {
        $errors = "the password is reqired";
    } elseif (strlen($password) < 6) {
        $errors[] = "the name length must be > 5 char ";
    }
    if(empty($phone)) {
        $errors[] = "the phone is required";
    }
    elseif(strlen($phone) < 11){
        $errors[] = "the phone must be valid";
    }

    if(empty($errors)) {
        $hashPassword = password_hash($password , PASSWORD_DEFAULT);
        $query = "insert into users(`name`,`email`,`password`,`phone`,`created_at`) values ('$name','$email','$hashPassword','$phone',now())";
        $result = mysqli_query($conn , $query);
        if($result){
            $_SESSION["insert_success"] = "the user inserted successed";
            header("location:login.php");
        }
    }else{
        $_SESSION["errors"] = $errors;
        header("location:register.php");
    }




}else{
    $_SESSION["unauth"] = "you are not auth";
    header("location:register.php");
}