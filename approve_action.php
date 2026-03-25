<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'subcity_admin') {
    header("Location: index.php");
    exit();
}

$member_id = $_GET['id'];
$action    = $_GET['action']; // approved or rejected
$admin_id = $_SESSION['user_id'];

// Update member status
mysqli_query($conn,
    "UPDATE kebele_members SET status='$action' WHERE id=$member_id"
);

// Log decision
mysqli_query($conn,
    "INSERT INTO approval_logs (member_id, approved_by, decision)
     VALUES ($member_id, $admin_id, '$action')"
);

header("Location: approve_members.php");
