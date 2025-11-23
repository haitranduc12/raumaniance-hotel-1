<?php
$server = "localhost";
$username = "root";
$password = "";
$database = "test"; 
$conn = mysqli_connect($server, $username, $password, $database);
mysqli_query($conn, "SET NAMES 'utf8'");
if (!$conn) {
    die("Kết nối thất bại: " . mysqli_connect_error());
}
?>