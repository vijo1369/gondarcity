<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'city_admin') {
    header("Location: index.php");
    exit();
}
/* ===============================
   DOWNLOAD CSV REPORT
=============================== */
if (isset($_GET['download']) && $_GET['download'] === 'csv') {

    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="city_report.csv"');

    $output = fopen("php://output", "w");

    fputcsv($output, ['Level', 'Sub-City', 'Kebele', 'Total', 'Approved', 'Pending', 'Rejected']);

    // Sub-City report
    $subs = mysqli_query($conn, "SELECT * FROM subcities");
    while ($s = mysqli_fetch_assoc($subs)) {
        $id = $s['id'];

        $tot = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM kebele_members km JOIN kebeles k ON km.kebele_id=k.id WHERE k.subcity_id=$id"))['total'];
        $ap  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM kebele_members km JOIN kebeles k ON km.kebele_id=k.id WHERE k.subcity_id=$id AND status='approved'"))['total'];
        $pe  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM kebele_members km JOIN kebeles k ON km.kebele_id=k.id WHERE k.subcity_id=$id AND status='pending'"))['total'];
        $re  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM kebele_members km JOIN kebeles k ON km.kebele_id=k.id WHERE k.subcity_id=$id AND status='rejected'"))['total'];

        fputcsv($output, ['Sub-City', $s['subcity_name'], '-', $tot, $ap, $pe, $re]);
    }

    fclose($output);
    exit();
}


/* ===============================
   OVERALL COUNTS
=============================== */
$total = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) total FROM kebele_members"))['total'];

$approved = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) total FROM kebele_members WHERE status='approved'"))['total'];

$pending = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) total FROM kebele_members WHERE status='pending'"))['total'];

$rejected = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) total FROM kebele_members WHERE status='rejected'"))['total'];

/* ===============================
   SUB-CITY COUNTS
=============================== */
$subcities = mysqli_query($conn, "SELECT * FROM subcities ORDER BY subcity_name");

/* ===============================
   KEBELE COUNTS
=============================== */
$kebeles = mysqli_query($conn, "SELECT k.*, s.subcity_name 
                                FROM kebeles k
                                JOIN subcities s ON k.subcity_id=s.id
                                ORDER BY s.subcity_name, k.kebele_number");
?>

<!DOCTYPE html>
<html>
<head>
    <title>City Administration Report</title>
    <link rel="stylesheet" type="text/css" href="css/nav.css">
    <link rel="stylesheet" type="text/css" href="css/city_reports.css">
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
        <li><a href="city_dashboard.php" >Dashboard</a></li>
        <li><a href="view_all_members.php" >View All Members</a></li>
    <li><a href="city_reports.php" class="active">View City Reports</a></li>
    <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>

<h2 style="margin-left: 20px;">City Administration Report</h2> 
<div class="report-actions"></div> 
     <div class="summary"> <div class="card"><h4>Total Members</h4><p><?= $total ?></p></div> 
     <div class="card"><h4>Approved</h4><p><?= $approved ?></p></div> 
     <div class="card"><h4>Pending</h4><p><?= $pending ?></p></div> 
     <div class="card"><h4>Rejected</h4><p><?= $rejected ?></p></div> 
    </div>



<h2 style="margin-left: 20px;">Sub-City Wise Members</h3>
<input style="margin-left: 50px;" type="text" id="subSearch" placeholder="Search Sub-City..." onkeyup="filterSubCity()">




<table >
<tr>
    <th>Sub-City</th>
    <th>Total</th>
    <th>Approved</th>
    <th>Pending</th>
    <th>Rejected</th>
</tr>

<?php
while ($row = mysqli_fetch_assoc($subcities)) {
    $sub_id = $row['id'];
    $tot = mysqli_fetch_assoc(mysqli_query($conn, 
        "SELECT COUNT(*) total FROM kebele_members km
         JOIN kebeles k ON km.kebele_id=k.id
         WHERE k.subcity_id=$sub_id"))['total'];

    $appr = mysqli_fetch_assoc(mysqli_query($conn, 
        "SELECT COUNT(*) total FROM kebele_members km
         JOIN kebeles k ON km.kebele_id=k.id
         WHERE k.subcity_id=$sub_id AND km.status='approved'"))['total'];

    $pend = mysqli_fetch_assoc(mysqli_query($conn, 
        "SELECT COUNT(*) total FROM kebele_members km
         JOIN kebeles k ON km.kebele_id=k.id
         WHERE k.subcity_id=$sub_id AND km.status='pending'"))['total'];

    $rej = mysqli_fetch_assoc(mysqli_query($conn, 
        "SELECT COUNT(*) total FROM kebele_members km
         JOIN kebeles k ON km.kebele_id=k.id
         WHERE k.subcity_id=$sub_id AND km.status='rejected'"))['total'];

    echo "<tr>
        <td>{$row['subcity_name']}</td>
        <td>$tot</td>
        <td>$appr</td>
        <td>$pend</td>
        <td>$rej</td>
    </tr>";
}
?>
</table>
<div class="report-actions">
    <a href="?download=csv" class="download-btn">
        <i class="fa fa-download"></i> Download CSV
    </a>
</div>
<script>
function filterSubCity() {
    let input = document.getElementById("subSearch").value.toUpperCase();
    let table = document.querySelectorAll("table")[0];
    let rows = table.getElementsByTagName("tr");

    for (let i = 1; i < rows.length; i++) {
        let td = rows[i].getElementsByTagName("td")[0];
        rows[i].style.display =
            td && td.innerText.toUpperCase().includes(input) ? "" : "none";
    }
}

function filterKebele() {
    let input = document.getElementById("kebeleSearch").value.toUpperCase();
    let table = document.querySelectorAll("table")[1];
    let rows = table.getElementsByTagName("tr");

    for (let i = 1; i < rows.length; i++) {
        let txt = rows[i].innerText.toUpperCase();
        rows[i].style.display = txt.includes(input) ? "" : "none";
    }
}
</script>

</body>
</html>
