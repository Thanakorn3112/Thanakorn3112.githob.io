<?php
$servername = "localhost";
$username = "root";
$password = "12345678";
$dbname = "hotelproject";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

//ตั้งเวลาให้เป็นประเทศไทย
date_default_timezone_set("Asia/Bangkok");

//ตั้งค่าให้อ่านภาษาไทยได้
mysqli_set_charset($conn, "utf8");

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
