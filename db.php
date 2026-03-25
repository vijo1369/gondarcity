<?php
$host = "localhost";
$user = "root";
$pass = ""; // default WAMP password is empty
$db   = "city_administration_db";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
