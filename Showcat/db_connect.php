<?php
$host = "localhost";
$db = "it67040233118";
$pass = "S4D9R0I1";
$dbname = "it67040233118";

$conn =new mysqli($host, $db, $pass, $dbname);
mysqli_set_charset($conn, "utf8");

if(!$conn){
    die("เชื่อมต่อฐานข้อมูลไม่สำเร็จ" . mysqli_connect_error());
}
?>
