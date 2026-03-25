<?php
session_start();
include 'db.php'; // make sure this file connects to your database

// Security: Only super admin can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'super_admin') {
    header("Location: index.php");
    exit();
}

// --- 1. Fetch user statistics ---
$total_users      = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users"))['total'];
$city_admins      = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role='city_admin'"))['total'];
$subcity_admins   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role='subcity_admin'"))['total'];
$kebele_admins    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role='kebele_admin'"))['total'];

// --- 2. Fetch recent users ---
$recent_users = mysqli_query($conn, "SELECT username, role, created_at FROM users ORDER BY created_at DESC LIMIT 5");

// --- 3. Fetch users for search/filter (optional) ---
$search = $_GET['search'] ?? '';
$search_sql = "";
if (!empty($search)) {
    $search_safe = mysqli_real_escape_string($conn, $search);
    $search_sql = "WHERE username LIKE '%$search_safe%' OR role LIKE '%$search_safe%'";
}
$all_users = mysqli_query($conn, "SELECT id, username, role, status FROM users $search_sql ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Super Admin Dashboard</title>
      <link rel="stylesheet" href="css/dashboard.css">
      <link rel="stylesheet" type="text/css" href="css/nav.css">
      
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
     
</head>
<body>
    <nav class="navbar">
     <!-- Background Elements -->
    <div class="logo-section" >
                    <div class="flag">
                        <div class="flag-stripe green"></div>
                        <div class="flag-stripe yellow"></div>
                        <div class="flag-stripe red"></div>
                        <div class="flag-emblem">
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>
                <div><img src="Pst.svg.png" alt="" style="width: 50px; height: 50px; margin-left: 30px;"></div>

    <ul class="nav-links">
        <li><a href="super_dashboard.php" class="active">Dashboard</a></li>
        <li><a href="create_user.php">Create User</a></li>
        <li><a href="manage_users.php">Manage Users</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>

<div class="container">
    <h1>Welcome, Super Admin</h1>
</div>

<hr>

<h2>Statistics</h2>
<ul style=" display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    list-style: none;
    margin-bottom: 30px;">
    <li  style="background: white;
    padding: 15px;
    border-left: 5px solid #0b2c4a;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    font-weight: 500;">Total Users: <?php echo $total_users; ?></li>
    <li style="background: white;
    padding: 15px;
    border-left: 5px solid #0b2c4a;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    font-weight: 500;">City Admins: <?php echo $city_admins; ?></li>
    <li style="background: white;
    padding: 15px;
    border-left: 5px solid #0b2c4a;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    font-weight: 500;">Sub-City Admins: <?php echo $subcity_admins; ?></li>
    <li style="background: white;
    padding: 15px;
    border-left: 5px solid #0b2c4a;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    font-weight: 500;">Kebele Admins: <?php echo $kebele_admins; ?></li>
</ul>

<hr>

<h2>Recent User Registrations</h2>
<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>Username</th>
        <th>Role</th>
        <th>Registered At</th>
    </tr>
    <?php while ($user = mysqli_fetch_assoc($recent_users)) { ?>
    <tr>
        <td><?php echo htmlspecialchars($user['username']); ?></td>
        <td><?php echo htmlspecialchars($user['role']); ?></td>
        <td><?php echo htmlspecialchars($user['created_at']); ?></td>
    </tr>
    <?php } ?>
</table>

<hr>

<h2>All Users <?php if (!empty($search)) echo "(Filtered)"; ?></h2>
<form method="GET">
    <input type="text" name="search" placeholder="Search username or role" value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit">Search</button>
    <a href="super_dashboard.php">Reset</a>
</form>

<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Role</th>
        <th>Status</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($all_users)) { ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo htmlspecialchars($row['username']); ?></td>
        <td><?php echo htmlspecialchars($row['role']); ?></td>
        <td><?php echo htmlspecialchars($row['status']); ?></td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
