<?php
session_start();

include 'db.php';

$kebele_id = $_SESSION['kebele_id']; // make sure kebele_id is stored at login

// Overview counts
$total_members = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) total FROM kebele_members WHERE kebele_id=$kebele_id"
))['total'];

$approved_members = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) total FROM kebele_members 
     WHERE kebele_id=$kebele_id AND status='approved'"
))['total'];

$pending_members = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) total FROM kebele_members 
     WHERE kebele_id=$kebele_id AND status='pending'"
))['total'];

// Recent registrations
$recent_members = mysqli_query($conn,
    "SELECT full_name, gender, status, created_at 
     FROM kebele_members 
     WHERE kebele_id=$kebele_id
     ORDER BY created_at DESC
     LIMIT 5"
);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Kebele Admin Dashboard</title>
    <link rel="stylesheet" type="text/css" href="css/kebele_dashboard.css">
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
        <li><a href="kebele_dashboard.php" class="active">Dashboard</a></li>
        <li><a href="register_member.php">Register Kebele Member</a></li>
    <li><a href="manage_members.php">Manage Members</a></li>
    <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>
<div class="dashboard-cards">
    <div class="card">
        <h4>Total Members</h4>
        <p><?php echo $total_members; ?></p>
    </div>

    <div class="card">
        <h4>Approved</h4>
        <p><?php echo $approved_members; ?></p>
    </div>

    <div class="card">
        <h4>Pending</h4>
        <p><?php echo $pending_members; ?></p>
    </div>
</div>

<div class="table-box">
    <h3>Recent Registrations</h3>

    <table>
        <tr>
            <th>Full Name</th>
            <th>Gender</th>
            <th>Status</th>
            <th>Registered On</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($recent_members)) { ?>
        <tr>
            <td><?php echo htmlspecialchars($row['full_name']); ?></td>
            <td><?php echo htmlspecialchars($row['gender']); ?></td>
            <td><?php echo htmlspecialchars($row['status']); ?></td>
            <td><?php echo date("d M Y", strtotime($row['created_at'])); ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
