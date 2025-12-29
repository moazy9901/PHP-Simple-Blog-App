<?php
require_once '../inc/connect.php';

if (!isset($_GET['id'])) {
    header('Location: ../index.php');
    exit;
}
$id = intval($_GET['id']);

$query = "select * from posts where id = $id";
$result = mysqli_query($conn, $query);
if (mysqli_num_rows($result) == 1) {
    $oldImage = mysqli_fetch_assoc($result)["image"];
   if(isset($_POST["submit"])){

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
        $newImage = $oldImage;
    }
    if(empty($errors)){
        $query = "update posts set `title` = '$title' , `body`= '$body' , `image`='$newImage' where id = $id";
        $result = mysqli_query($conn, $query);
    
        if($result){
            if ($_FILES["image"] && $_FILES["image"]["error"] == 0) {
            unlink("../assets/images/postimage/$oldImage");
            move_uploaded_file($imageTmp, "../assets/images/postimage/$newImage");
            }
            $_SESSION["updated_success"] = "the post update successfully";
            header("location:../viewPost.php?id=$id");
        }
        else{
            $_SESSION["errors"] = ["faild when update post"];
            header("location:../editPost.php");
        }
    }else{
        $_SESSION["errors"] = $errors;
        header("location:../editPost.php");
    }
}else{
    header("location:../index.php");
}
} else {
    header("location:../index.php");
}
