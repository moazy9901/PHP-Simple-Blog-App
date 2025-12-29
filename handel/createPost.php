<?php
require_once "../inc/connect.php";

if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["submit"])){

    if (isset($_SESSION['currentUser'])){
        $id = $_SESSION['currentUser'];
    }
    $title = trim(htmlspecialchars($_POST["title"]));
    $body = trim( htmlspecialchars($_POST["body"]));
    $errors = [];
    
    //title
    if(empty($title)){
        $errors[] = "the title is required";
    }
    elseif(strlen($title) < 3){
        $errors[] = "the title length must be > 3 char ";
    }
   
    //body
    if(empty($body)){
        $errors[] = "the body is required";
    }
    elseif(strlen($body) < 5 || strlen($body) > 100){
        $errors[] = "the body length must be > 5 char and < 100 ";
    }

    if($_FILES["image"] && $_FILES["image"]["error"] == 0 ){
        $image = $_FILES["image"];
        $imageName = $image["name"];
        $imageTmp = $image["tmp_name"];
        $imageSize = $image["size"] / (1024 * 1024);
        $ext = pathinfo($imageName, PATHINFO_EXTENSION);
        $newImage = uniqid().".".$ext;

        if ($imageSize > 2) {
            $errors[] = "the image size must be less than 2MB ";
        } elseif (! in_array(strtolower($ext) , ['png' , 'jpg' , 'jpeg'])) {
            $errors[] = "the image type not supported";
        }
    }
    else{
        $newImage = null;
    }
    if(empty($errors)){
        $query = "insert into posts(`title` , `body` , `image` , `user_id` , `created_at`) values ('$title' , '$body' , '$newImage' , '$id' , now())";
        $result = mysqli_query($conn, $query);
    
        if($result){
            if ($_FILES["image"] && $_FILES["image"]["error"] == 0) {
            move_uploaded_file($imageTmp, "../assets/images/postimage/$newImage");
            }
            header("location:../index.php");
            $_SESSION["create_success"] = "the post creaded successfully";
        }
        else{
            header("location:../addPost.php");
            $_SESSION["errors"] = ["faild when creade post"];
        }
    }else{
        $_SESSION["errors"] = $errors;
        header("location:../addPost.php");
    }
}else{
    header("location:../index.php");
}