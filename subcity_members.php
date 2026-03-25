<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'subcity_admin') {
    header("Location: index.php");
    exit();
}

$subcity_id = $_SESSION['subcity_id'];

// Handle search/filter
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$status_filter = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : '';
$kebele_filter = isset($_GET['kebele']) ? intval($_GET['kebele']) : 0;

// Build query
$query = "SELECT km.*, k.kebele_number 
          FROM kebele_members km 
          JOIN kebeles k ON km.kebele_id = k.id 
          WHERE k.subcity_id = $subcity_id";

if ($search != '') {
    $query .= " AND km.full_name LIKE '%$search%'";
}

if ($status_filter != '') {
    $query .= " AND km.status='$status_filter'";
}

if ($kebele_filter != 0) {
    $query .= " AND k.id=$kebele_filter";
}

$query .= " ORDER BY km.id DESC";

$result = mysqli_query($conn, $query);

// Fetch all kebeles for filter dropdown
$kebeles_res = mysqli_query($conn, "SELECT id, kebele_number FROM kebeles WHERE subcity_id = $subcity_id ORDER BY kebele_number");
$kebeles = mysqli_fetch_all($kebeles_res, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sub-City Kebele Members</title>
    <link rel="stylesheet" type="text/css" href="css/subcity_members.css">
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
        <li><a href="subcity_dashboard.php">Dashboard</a></li>
        <li><a href="approve_members.php">Approve Kebele Members</a></li>
        <li><a href="subcity_members.php" class="active">View All Kebele Members</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>

<div class="container">
    <h2>All Kebele Members in Your Sub-City</h2>

    <!-- Search & Filter Form -->
    <form method="GET" class="filter-form">
        <input type="text" name="search" placeholder="Search by name..." value="<?php echo htmlspecialchars($search); ?>">

        <select name="kebele">
            <option value="0">All Kebeles</option>
            <?php foreach ($kebeles as $k): ?>
                <option value="<?php echo $k['id']; ?>" <?php if($kebele_filter==$k['id']) echo 'selected'; ?>>
                    Kebele <?php echo $k['kebele_number']; ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select name="status">
            <option value="">All Statuses</option>
            <option value="approved" <?php if($status_filter=='approved') echo 'selected'; ?>>Approved</option>
            <option value="pending" <?php if($status_filter=='pending') echo 'selected'; ?>>Pending</option>
            <option value="rejected" <?php if($status_filter=='rejected') echo 'selected'; ?>>Rejected</option>
        </select>

        <button type="submit"><i class="fas fa-search"></i> Search</button>
        <a href="subcity_members.php" class="reset-btn"><i class="fas fa-sync"></i> Reset</a>
    </form>

    <!-- Members Table -->
    <table>
        <tr>
            <th>ID</th>
            <th>Photo</th>
            <th>Full Name</th>
            <th>Gender</th>
            <th>Phone</th>
            <th>Address</th>
            <th>House No</th>
            <th>Birth Place</th>
            <th>Education</th>
            <th>Kebele</th>
            <th>Status</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td>
                    <?php if(!empty($row['photo'])): ?>
                        <img src="uploads/<?php echo $row['photo']; ?>" width="60">
                    <?php else: ?>
                        No Photo
                    <?php endif; ?>
                </td>
                <td><?php echo $row['full_name']; ?></td>
                <td><?php echo $row['gender']; ?></td>
                <td><?php echo $row['phone']; ?></td>
                <td><?php echo $row['address']; ?></td>
                <td><?php echo $row['house_no']; ?></td>
                <td><?php echo $row['birth_place']; ?></td>
                <td><?php echo $row['education_status']; ?></td>
                <td>Kebele <?php echo $row['kebele_number']; ?></td>
                <td class="status-<?php echo strtolower($row['status']); ?>">
                    <?php echo ucfirst($row['status']); ?>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
