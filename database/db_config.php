<?php
$host = 'localhost:3306';
$user = 'root';
$password = '';

$conn = mysqli_connect($host, $user, $password);

if (!$conn) {
    print("Connection failed: " . mysqli_connect_error());
    exit();
}
mysqli_set_charset($conn, "utf8mb4");

mysqli_select_db($conn, 'doctor') or die('erorr please try again bro !');



?>
