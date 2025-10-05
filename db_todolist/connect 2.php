<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "db_todolist"; // เปลี่ยนตามชื่อฐานข้อมูลของคุณ

$conn = new mysqli($servername, $username, $password, $database);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
