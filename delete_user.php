<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'super_admin') {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

// Prevent deleting super admin
$user = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT role FROM users WHERE id=$id")
);

if ($user['role'] != 'super_admin') {
    mysqli_query($conn, "DELETE FROM users WHERE id=$id");
}

header("Location: manage_users.php");
