<?php
date_default_timezone_set('Africa/Cairo');

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "fleet_management";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("فشل الاتصال: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");
?>