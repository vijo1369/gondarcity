<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'subcity_admin') {
    header("Location: index.php");
    exit();
}

$subcity_id = $_SESSION['subcity_id'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Approve Kebele Members</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="css/approve_members.css">
    <link rel="stylesheet" type="text/css" href="css/nav.css">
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
        <li><a href="subcity_dashboard.php" >Dashboard</a></li>
        <li><a href="approve_members.php" class="active">Approve kebele Members</a></li>
        <li><a href="subcity_members.php">View All Members</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>

<div class="container">
    <h2>Pending Kebele Member Approvals</h2>

    <table>
        <thead>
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
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        <?php
        $query = "
        SELECT 
            km.*, 
            k.kebele_number
        FROM kebele_members km
        JOIN kebeles k ON km.kebele_id = k.id
        WHERE 
            k.subcity_id = $subcity_id
            AND km.status = 'pending'
        ";

        $result = mysqli_query($conn, $query);

        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>{$row['id']}</td>";
            echo "<td>";
            if (!empty($row['photo'])) echo "<img src='uploads/{$row['photo']}' width='50'>";
            else echo "No Photo";
            echo "</td>";
            echo "<td>{$row['full_name']}</td>";
            echo "<td>{$row['gender']}</td>";
            echo "<td>{$row['phone']}</td>";
            echo "<td>{$row['address']}</td>";
            echo "<td>{$row['house_no']}</td>";
            echo "<td>{$row['birth_place']}</td>";
            echo "<td>{$row['education_status']}</td>";
            echo "<td>Kebele {$row['kebele_number']}</td>";
            echo "<td>
                    <a href='approve_action.php?id={$row['id']}&action=approved' class='action-btn approve'>Approve</a>
                    <a href='approve_action.php?id={$row['id']}&action=rejected' class='action-btn reject' onclick=\"return confirm('Reject this member?')\">Reject</a>
                  </td>";
            echo "</tr>";
        }
        ?>
        </tbody>
    </table>

</div>

</body>
</html>
