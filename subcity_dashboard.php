<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'subcity_admin') {
    header("Location: index.php");
    exit();
}

$subcity_id = $_SESSION['subcity_id'];

// Fetch statistics
$total_members = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM kebele_members km JOIN kebeles k ON km.kebele_id=k.id WHERE k.subcity_id=$subcity_id"))['total'];

$approved_members = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS approved FROM kebele_members km JOIN kebeles k ON km.kebele_id=k.id WHERE k.subcity_id=$subcity_id AND km.status='approved'"))['approved'];

$pending_members = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS pending FROM kebele_members km JOIN kebeles k ON km.kebele_id=k.id WHERE k.subcity_id=$subcity_id AND km.status='pending'"))['pending'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sub-City Admin Dashboard</title>
    <link rel="stylesheet" type="text/css" href="css/subcity_dashboard.css">
    <link rel="stylesheet" type="text/css" href="css/nav.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<nav class="navbar">
    <div class="logo-section">
        <div class="flag">
            <div class="flag-stripe green"></div>
            <div class="flag-stripe yellow"></div>
            <div class="flag-stripe red"></div>
            <div class="flag-emblem">
                <i class="fas fa-star"></i>
            </div>
        </div>
    </div><div><img src="Pst.svg.png" alt="" style="width: 50px; height: 50px; margin-left: 30px;"></div>
    <ul class="nav-links">
        <li><a href="subcity_dashboard.php" class="active">Dashboard</a></li>
        <li><a href="approve_members.php">Approve Kebele Members</a></li>
        <li><a href="subcity_members.php">View All Kebele Members</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>

<div class="container">
    <h2>Sub-City Admin Dashboard</h2>

    <div class="cards">
        <div class="card total">
            <i class="fas fa-users"></i>
            <div class="card-info">
                <h3><?php echo $total_members; ?></h3>
                <p>Total Members</p>
            </div>
        </div>

        <div class="card approved">
            <i class="fas fa-check-circle"></i>
            <div class="card-info">
                <h3><?php echo $approved_members; ?></h3>
                <p>Approved Members</p>
            </div>
        </div>

        <div class="card pending">
            <i class="fas fa-clock"></i>
            <div class="card-info">
                <h3><?php echo $pending_members; ?></h3>
                <p>Pending Approvals</p>
            </div>
        </div>
    </div>

    <div class="dashboard-actions">
        <a href="approve_members.php" class="action-btn"><i class="fas fa-check"></i> Approve Members</a>
        <a href="subcity_members.php" class="action-btn"><i class="fas fa-list"></i> View All Members</a>
    </div>
</div>

</body>
</html>
