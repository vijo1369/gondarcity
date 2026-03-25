<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'city_admin') {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Kebele Members</title>
    <link rel="stylesheet" type="text/css" href="css/view_all_members.css">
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
                    <div>
                </div><img src="Pst.svg.png" alt="" style="width: 50px; height: 50px; margin-left: 30px;"></div>

    <ul class="nav-links">
        <li><a href="city_dashboard.php" >Dashboard</a></li>
        <li><a href="view_all_members.php" class="active">View All Members</a></li>
    <li><a href="city_reports.php">View City Reports</a></li>
    <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>
<h2>All Registered Kebele Members (City Admin)</h2>
<div class="table-controls">
    <input type="text" id="searchInput" placeholder="Search member, phone, kebele, sub-city...">

    <select id="statusFilter">
        <option value="">All Status</option>
        <option value="active">Active</option>
        <option value="inactive">Inactive</option>
        <option value="pending">Pending</option>
    </select>
</div>

<table id="membersTable">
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
    <th>Kebele</th>
    <th>Sub-City</th>
</tr>

<?php
$query = "
SELECT 
    km.id,
    km.full_name,
    km.gender,
    km.phone,
    km.photo,
    km.address,
    km.house_no,
    km.birth_place,
    km.education_status,
    km.status,
    k.kebele_number,
    s.subcity_name
FROM kebele_members km
JOIN kebeles k ON km.kebele_id = k.id
JOIN subcities s ON k.subcity_id = s.id
ORDER BY s.subcity_name, k.kebele_number, km.full_name
";

$result = mysqli_query($conn, $query);

while ($row = mysqli_fetch_assoc($result)) {

    echo "<tr>";

    echo "<td>{$row['id']}</td>";

    // Photo
    if (!empty($row['photo'])) {
        echo "<td><img src='uploads/{$row['photo']}' width='60'></td>";
    } else {
        echo "<td>No Photo</td>";
    }

    echo "<td>{$row['full_name']}</td>";
    echo "<td>{$row['gender']}</td>";
    echo "<td>{$row['phone']}</td>";
    echo "<td>{$row['address']}</td>";
    echo "<td>{$row['house_no']}</td>";
    echo "<td>{$row['birth_place']}</td>";
    echo "<td>{$row['education_status']}</td>";
    echo "<td>{$row['status']}</td>";
    echo "<td>Kebele {$row['kebele_number']}</td>";
    echo "<td>{$row['subcity_name']}</td>";

    echo "</tr>";
}
?>
</table>

<script>
const searchInput = document.getElementById("searchInput");
const statusFilter = document.getElementById("statusFilter");
const table = document.getElementById("membersTable");
const rows = table.getElementsByTagName("tr");

function filterTable() {
    const search = searchInput.value.toLowerCase();
    const status = statusFilter.value.toLowerCase();

    for (let i = 1; i < rows.length; i++) {
        const rowText = rows[i].innerText.toLowerCase();
        const rowStatus = rows[i].querySelector(".status")?.innerText.toLowerCase();

        let show = true;

        if (search && !rowText.includes(search)) show = false;
        if (status && rowStatus !== status) show = false;

        rows[i].style.display = show ? "" : "none";
    }
}

searchInput.addEventListener("keyup", filterTable);
statusFilter.addEventListener("change", filterTable);
</script>

</body>
</html>
