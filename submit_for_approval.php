<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'kebele_admin') {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

// Status already 'pending' by default, this confirms submission
mysqli_query($conn,
    "UPDATE kebele_members SET status='pending' WHERE id=$id"
);

header("Location: manage_members.php");
