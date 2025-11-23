<?php
require "db.php";
session_start();
$email=$_POST['email']??null;
$code=$_POST['code']??null;

$stmt=$conn->prepare("SELECT * FROM email_codes WHERE email=? AND code=? ORDER BY id DESC LIMIT 1");
$stmt->bind_param("ss",$email,$code);
$stmt->execute();
$r=$stmt->get_result()->fetch_assoc();

if($r){
    if(strtotime($r['expires_at'])<time()){ echo json_encode(["status"=>"error","message"=>"만료됨"]); exit; }

    $stmt2=$conn->prepare("INSERT INTO users(email) VALUES (?) ON DUPLICATE KEY UPDATE email=email");
    $stmt2->bind_param("s",$email);
    $stmt2->execute();

    $_SESSION['tmp_email']=$email;
    echo json_encode(["status"=>"success"]);
} else echo json_encode(["status"=>"error","message"=>"코드불일치"]);
?>