<?php

require_once "../inc/connect.php";



if (isset($_POST["submit"])) {

    $email = $_POST['email'];
    $password = $_POST['password'];
    $errors = [];
   
    //email

    if (empty($email)) {
        $errors[] = "the email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "the email must be valid";
    }

    //password

    if (empty($password)) {
        $errors[] = "the password is reqired";
    } elseif (strlen($password) < 6) {
        $errors[] = "the name length must be > 5 char ";
    }

    if (empty($errors)) {
        $query = "select * from users where email = '$email'";
        $result = mysqli_query($conn, $query);
        if (mysqli_num_rows($result) == 1) {
            $user = mysqli_fetch_assoc($result);
            $userPass = $user["password"];
            $userName = $user["name"];
            $userid = $user["id"];
            if(password_verify($password,$userPass )) {
                $_SESSION["wellcome"] = "wellcome $userName";
                $_SESSION["currentUser"] = $userid ;
                header("location:../index.php");
            } else {
                $_SESSION["invalid"] = "invaild email or passwor";
                header("location:login.php");
            }
        }
        else{
            $_SESSION["invalid"] = "invaild email or passwor";
            header("location:login.php");
        }
    } 
    
    
    else {
        $_SESSION["errors"] = $errors;
        header("location:login.php");
    }
} else {
    $_SESSION["unauth"] = "you are not auth";
    header("location:login.php");
}
