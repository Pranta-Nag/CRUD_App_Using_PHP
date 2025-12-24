<?php
$server = "localhost";
$user = "root";
$pass = "";
$db = "studentinformation";

$connection = mysqli_connect($server, $user, $pass, $db);

if (!$connection) {
    die("Database Connection Failed: " . mysqli_connect_error());
}
?>
