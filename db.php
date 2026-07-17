<?php
$servername = "127.0.0.1";
$username = "root";
$password = ""; 
$dbname = "hospital_guidance_system_db";
$port = 3307; 

$conn = mysqli_connect($servername, $username, $password, $dbname, $port);

if (!$conn) {
    die("Connection failed:" . mysqli_connect_error());
}

// السطر السحري لحل مشكلة اختفاء أو تشوه الحروف العربية:
mysqli_set_charset($conn, "utf8mb4");
?>