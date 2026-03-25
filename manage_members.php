<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'kebele_admin') {
    header("Location: index.php");
    exit();
}

$kebele_id = $_SESSION['kebele_id'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Kebele Members</title>
    <link rel="stylesheet" type="text/css" href="css/manage_members.css">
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
        <li><a href="kebele_dashboard.php" >Dashboard</a></li>
        <li><a href="register_member.php">Register Kebele Member</a></li>
    <li><a href="manage_members.php" class="active">Manage Members</a></li>
    <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>

<h2>My Kebele Members</h2>
<div class="page-container">

    <div class="table-card">

        <div class="table-header">
            <h2><i class="fas fa-users"></i> My Kebele Members</h2>

            <input
                type="text"
                id="searchInput"
                placeholder="Search members..."
                onkeyup="filterTable()"
            >
        </div>

        <div class="table-responsive">
            <table id="membersTable">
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
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                <?php
                $res = mysqli_query(
                    $conn,
                    "SELECT * FROM kebele_members WHERE kebele_id = $kebele_id"
                );

                while ($row = mysqli_fetch_assoc($res)) {

                    echo "<tr>";

                    echo "<td>{$row['id']}</td>";

                    if (!empty($row['photo'])) {
                        echo "<td><img src='uploads/{$row['photo']}' class='member-photo'></td>";
                    } else {
                        echo "<td><div class='no-photo'>N/A</div></td>";
                    }

                    echo "<td>{$row['full_name']}</td>";
                    echo "<td>{$row['gender']}</td>";
                    echo "<td>{$row['phone']}</td>";
                    echo "<td>{$row['address']}</td>";
                    echo "<td>{$row['house_no']}</td>";
                    echo "<td>{$row['birth_place']}</td>";
                    echo "<td>{$row['education_status']}</td>";

                    $statusClass = $row['status'] === 'approved' ? 'status-approved' : 'status-pending';
                    echo "<td><span class='status-badge $statusClass'>{$row['status']}</span></td>";

                    echo "<td>
                        <a href='edit_member.php?id={$row['id']}' class='btn-edit'>
                            <i class='fas fa-edit'></i>
                        </a>
                    </td>";

                    echo "</tr>";
                }
                ?>
                </tbody>
            </table>
        </div>

    </div>
</div>
<script>
function filterTable() {
    const input = document.getElementById("searchInput");
    const filter = input.value.toLowerCase();
    const table = document.getElementById("membersTable");
    const rows = table.getElementsByTagName("tr");

    for (let i = 1; i < rows.length; i++) {
        let text = rows[i].innerText.toLowerCase();
        rows[i].style.display = text.includes(filter) ? "" : "none";
    }
}
</script>


</body>
</html>
