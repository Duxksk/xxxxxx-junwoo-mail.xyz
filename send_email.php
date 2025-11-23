<?php
require "db.php";
require "vendor/autoload.php"; // PHPMailer via Composer

use PHPMailer\PHPMailer\PHPMailer;

$email = $_POST['email'] ?? null;
if (!$email) { echo json_encode(["status"=>"error"]); exit; }

$code = rand(100000,999999);
$expires = date("Y-m-d H:i:s", time()+180);

$stmt=$conn->prepare("INSERT INTO email_codes(email,code,expires_at) VALUES (?,?,?)");
$stmt->bind_param("sss",$email,$code,$expires);
$stmt->execute();

$mail = new PHPMailer(true);
$mail->isSMTP();
$mail->Host = "smtp.gmail.com";
$mail->SMTPAuth = true;
$mail->Username = "YOUR_GMAIL@gmail.com";
$mail->Password = "GOOGLE_APP_PASSWORD";
$mail->SMTPSecure = "tls";
$mail->Port = 587;
$mail->setFrom("YOUR_GMAIL@gmail.com","Junwoo TEMP");
$mail->addAddress($email);
$mail->Subject = "인증번호: $code";
$mail->Body = "당신의 인증번호는 $code 입니다.";
$mail->send();

echo json_encode(["status"=>"success"]);
?>