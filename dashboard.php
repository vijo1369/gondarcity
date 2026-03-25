<?php
session_start();
include 'db.php';

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Fetch user info
$user_id = $_SESSION['user_id'];
$role    = $_SESSION['role'];
$subcity_id = $_SESSION['subcity_id'];
$kebele_id  = $_SESSION['kebele_id'];

// Fetch additional info based on role
$user_info = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id=$user_id"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - <?php echo htmlspecialchars($role); ?></title>
</head>
<body>

<h2>Welcome <?php echo htmlspecialchars($user_info['full_name']); ?> (<?php echo htmlspecialchars($role); ?>)</h2>

<ul>
    <?php if ($role == 'super_admin'): ?>
        <li><a href="create_user.php">Create User</a></li>
        <li><a href="manage_users.php">Manage Users</a></li>

    <?php elseif ($role == 'city_admin'): ?>
        <li><a href="view_all_members.php">View All Members</a></li>
        <li><a href="reports.php">Reports</a></li>

    <?php elseif ($role == 'subcity_admin'): ?>
        <li><a href="approve_members.php">Approve Kebele Members</a></li>
        <li><a href="view_subcity_members.php">View Subcity Members</a></li>

    <?php elseif ($role == 'kebele_admin'): ?>
        <li><a href="register_member.php">Register Member</a></li>
        <li><a href="manage_members.php">Manage Members</a></li>
    <?php endif; ?>

    <li><a href="logout.php">Logout</a></li>
</ul>

<!-- Optional Info Boxes -->
<h3>Quick Stats:</h3>
<ul>
    <?php
    if ($role == 'city_admin') {
        $total_members = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM kebele_members"))['total'];
        $approved      = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM kebele_members WHERE status='approved'"))['total'];
        $pending       = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM kebele_members WHERE status='pending'"))['total'];
        $rejected      = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM kebele_members WHERE status='rejected'"))['total'];

        echo "<li>Total Members: $total_members</li>";
        echo "<li>Approved: $approved</li>";
        echo "<li>Pending: $pending</li>";
        echo "<li>Rejected: $rejected</li>";
    }
    ?>
</ul>

</body>
</html>
