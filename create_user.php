<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'super_admin') {
    header("Location: index.php");
    exit();
}

$message = "";

if (isset($_POST['create'])) {

    $full_name = $_POST['full_name'];
    $username  = $_POST['username'];
    $password  = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role      = $_POST['role'];

    $subcity_id = NULL;
    $kebele_id  = NULL;

    /* ===============================
       CITY ADMIN
    =============================== */
    if ($role == 'city_admin') {

        $check = mysqli_query($conn, "SELECT id FROM users WHERE role='city_admin'");
        if (mysqli_num_rows($check) >= 1) {
            $message = "City Admin already exists!";
        }
    }

    /* ===============================
       SUB-CITY ADMIN
    =============================== */
    if ($role == 'subcity_admin') {

        if (empty($_POST['subcity_id'])) {
            $message = "Sub-City is required for Sub-City Admin!";
        } else {
            $subcity_id = $_POST['subcity_id'];
        }
    }

    /* ===============================
       KEBELE ADMIN
    =============================== */
    if ($role == 'kebele_admin') {

        if (empty($_POST['kebele_id'])) {
            $message = "Kebele is required for Kebele Admin!";
        } else {
            $kebele_id = $_POST['kebele_id'];

            // Automatically get sub-city from kebele
            $getSub = mysqli_query(
                $conn,
                "SELECT subcity_id FROM kebeles WHERE id='$kebele_id'"
            );

            if ($row = mysqli_fetch_assoc($getSub)) {
                $subcity_id = $row['subcity_id'];
            } else {
                $message = "Invalid Kebele selected!";
            }
        }
    }

    /* ===============================
       INSERT USER
    =============================== */
    if ($message == "") {

        $query = "INSERT INTO users 
        (full_name, username, password, role, subcity_id, kebele_id)
        VALUES (
            '$full_name',
            '$username',
            '$password',
            '$role',
            " . ($subcity_id ? $subcity_id : "NULL") . ",
            " . ($kebele_id ? $kebele_id : "NULL") . "
        )";

        if (mysqli_query($conn, $query)) {
            $message = "User created successfully!";
        } else {
            $message = "Error creating user!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create User</title>

    <script>
        function handleRoleChange() {
            var role = document.getElementById("role").value;

            var subcity = document.getElementById("subcity_section");
            var kebele  = document.getElementById("kebele_section");

            // Hide all first
            subcity.style.display = "none";
            kebele.style.display = "none";

            if (role === "subcity_admin") {
                subcity.style.display = "block";
            }

            if (role === "kebele_admin") {
                kebele.style.display = "block";
            }
        }
    </script>
        <link rel="stylesheet" href="css/create_user.css">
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
        <li><a href="create_user.php" class="active">Create User</a></li>
        <li><a href="manage_users.php">Manage Users</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>


<h2>Create New User (Super Admin)</h2>

<p><?php echo $message; ?></p>

<form method="POST">

    <label>Full Name:</label><br>
    <input type="text" name="full_name" required><br><br>

    <label>Username:</label><br>
    <input type="text" name="username" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <label>Role:</label><br>
    <select name="role" id="role" onchange="handleRoleChange()" required>
        <option value="">-- Select Role --</option>
        <option value="city_admin">City Admin</option>
        <option value="subcity_admin">Sub-City Admin</option>
        <option value="kebele_admin">Kebele Admin</option>
    </select><br><br>

    <!-- SUB-CITY -->
    <div id="subcity_section" style="display:none;">
        <label>Sub-City:</label><br>
        <select name="subcity_id">
            <option value="">-- Select Sub-City --</option>
            <?php
            $subs = mysqli_query($conn, "SELECT * FROM subcities");
            while ($row = mysqli_fetch_assoc($subs)) {
                echo "<option value='{$row['id']}'>{$row['subcity_name']}</option>";
            }
            ?>
        </select><br><br>
    </div>

    <!-- KEBELE -->
    <div id="kebele_section" style="display:none;">
        <label>Kebele:</label><br>
        <select name="kebele_id">
            <option value="">-- Select Kebele --</option>
            <?php
            $kebeles = mysqli_query($conn, "SELECT * FROM kebeles");
            while ($row = mysqli_fetch_assoc($kebeles)) {
                echo "<option value='{$row['id']}'>Kebele {$row['kebele_number']}</option>";
            }
            ?>
        </select><br><br>
    </div>

    <button type="submit" name="create">Create User</button>

</form>

<br>
<a href="super_dashboard.php">Back to Dashboard</a>

</body>
</html>
