<?php
require "db.php";
session_start();
$email=$_POST['email'];
$name=$_POST['name'];
$nick=$_POST['nickname'];
$pass=password_hash($_POST['password'],PASSWORD_DEFAULT);

$stmt=$conn->prepare("UPDATE users SET name=?,nickname=?,password=? WHERE email=?");
$stmt->bind_param("ssss",$name,$nick,$pass,$email);
$stmt->execute();
$_SESSION['user']=$email;
header("Location: home.php");
?>