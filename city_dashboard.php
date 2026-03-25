<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'city_admin') {
    header("Location: index.php");
    exit();
}

/* ===============================
   DB COUNTS
================================ */

// Total Sub-City Admins
$subcity_admins = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role='subcity_admin'")
)['total'];

// Total Kebele Admins
$kebele_admins = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role='kebele_admin'")
)['total'];

// Active Users
$active_users = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE status='active'")
)['total'];

// Inactive Users
$inactive_users = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE status='inactive'")
)['total'];
$recent_users = mysqli_query(
    $conn,
    "SELECT username, role, status, created_at 
     FROM users 
     ORDER BY created_at DESC 
     LIMIT 5"
);

?>


<!DOCTYPE html>
<html>
<head>
    <title>City Admin Dashboard</title>
    <link rel="stylesheet" type="text/css" href="css/city_dashboard.css">
    <link rel="stylesheet" type="text/css" href="css/nav.css">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<nav class="navbar">
     <!-- Background Elements -->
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
        <li><a href="city_dashboard.php" class="active">Dashboard</a></li>
        <li><a href="view_all_members.php">View All Kebele Members</a></li>
    <li><a href="city_reports.php">View City Reports</a></li>
    <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>
<h2>City Admin Dashboard</h2>

<div class="overview">
    <div class="card">
        <h3>Sub-City Admins</h3>
        <p><?php echo $subcity_admins; ?></p>
    </div>

    <div class="card">
        <h3>Kebele Admins</h3>
        <p><?php echo $kebele_admins; ?></p>
    </div>

    <div class="card">
        <h3>Active Users</h3>
        <p><?php echo $active_users; ?></p>
    </div>

    <div class="card">
        <h3>Inactive Users</h3>
        <p><?php echo $inactive_users; ?></p>
    </div>
</div>
<h3 style="margin-left:30px;">Recent User Activity</h3>

<table class="activity-table">
    <tr>
        <th>Username</th>
        <th>Role</th>
        <th>Status</th>
        <th>Created At</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($recent_users)) { ?>
    <tr>
        <td><?php echo htmlspecialchars($row['username']); ?></td>
        <td><?php echo htmlspecialchars($row['role']); ?></td>
        <td><?php echo htmlspecialchars($row['status']); ?></td>
        <td><?php echo htmlspecialchars($row['created_at']); ?></td>
    </tr>
    <?php } ?>
</table>


</body>
</html>
