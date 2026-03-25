<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'super_admin') {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
    <link rel="stylesheet" type="text/css" href="css/manage_user.css">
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
        <li><a href="super_dashboard.php" >Dashboard</a></li>
        <li><a href="create_user.php">Create User</a></li>
        <li><a href="manage_users.php"  class="active">Manage Users</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>

<h2>Manage Users</h2>

<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Username</th>
        <th>Role</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

<?php
$query = "
SELECT users.*, subcities.subcity_name, kebeles.kebele_number
FROM users
LEFT JOIN subcities ON users.subcity_id = subcities.id
LEFT JOIN kebeles ON users.kebele_id = kebeles.id
";

$result = mysqli_query($conn, $query);

while ($row = mysqli_fetch_assoc($result)) {

    // Decide action text based on status
    if ($row['status'] == 'active') {
        $actionText = "Deactivate";
    } else {
        $actionText = "Activate";
    }

    echo "<tr>";
    echo "<td>{$row['id']}</td>";
    echo "<td>{$row['full_name']}</td>";
    echo "<td>{$row['username']}</td>";
    echo "<td>{$row['role']}</td>";
    echo "<td>{$row['status']}</td>";

    echo "<td>
        <a href='edit_user.php?id={$row['id']}'>Edit</a> |
        <a href='toggle_user.php?id={$row['id']}'>$actionText</a> |
        <a href='delete_user.php?id={$row['id']}'
           onclick=\"return confirm('Are you sure?')\">Delete</a>
    </td>";

    echo "</tr>";
}
?>
</table>


<br>
<a href="super_dashboard.php">Back to Dashboard</a>

</body>
</html>
