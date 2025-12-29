<?php
session_start();
unset($_SESSION["currentUser"]);
$_SESSION["logout"] = "user logout success";
header("location:../index.php");