<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'super_admin') {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

$user = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT status FROM users WHERE id=$id")
);

$new_status = ($user['status'] == 'active') ? 'inactive' : 'active';

mysqli_query($conn,
    "UPDATE users SET status='$new_status' WHERE id=$id"
);

header("Location: manage_users.php");
