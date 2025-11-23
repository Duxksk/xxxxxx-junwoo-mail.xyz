<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "junwoo_email_auth";
$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) die("DB 연결 실패");
$conn->set_charset("utf8mb4");
?>