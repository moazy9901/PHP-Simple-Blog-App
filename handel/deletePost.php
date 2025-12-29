<?php
require_once '../inc/connect.php';

if (! isset($_GET['id'])) {
    header('Location: ../index.php');
    exit;
}
$id = intval($_GET['id']);

$query = "select * from posts where id = $id";
$result = mysqli_query($conn, $query);
if (mysqli_num_rows($result) == 1) {
    $oldImage = mysqli_fetch_assoc($result)["image"];
    $query = "delete from posts where id = $id";
    $result = mysqli_query($conn, $query);
    if($result){
        unlink("../assets/images/postimage/$oldImage");
        $_SESSION["delete_success"] = "the post deleted successfully";
        header("location:../index.php");

    } else {
        $_SESSION["errors"] = ["faild when delete post"];
        header("location:../addPost.php");
    }
} else {
    $Mes = "no data founed";
}
