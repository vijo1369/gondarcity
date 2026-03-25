<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'kebele_admin') {
    header("Location: index.php");
    exit();
}

$message = "";

if (isset($_POST['register'])) {

    $full_name        = $_POST['full_name'];
    $gender           = $_POST['gender'];
    $phone            = $_POST['phone'];
    $address          = $_POST['address'];
    $house_no         = $_POST['house_no'];
    $birth_place      = $_POST['birth_place'];
    $education_status = $_POST['education_status'];

    $kebele_id = $_SESSION['kebele_id'];
    $admin_id  = $_SESSION['user_id'];

    /* ===============================
       PHOTO UPLOAD
    =============================== */
    $photo_name = NULL;

    if (!empty($_FILES['photo']['name'])) {

        $photo_name = time() . "_" . $_FILES['photo']['name'];
        $target = "uploads/" . $photo_name;

        if (!move_uploaded_file($_FILES['photo']['tmp_name'], $target)) {
            $message = "Photo upload failed!";
        }
    }

    /* ===============================
       INSERT MEMBER
    =============================== */
    if ($message == "") {

        $q = "INSERT INTO kebele_members 
        (full_name, gender, phone, photo, address, house_no, birth_place, education_status, kebele_id, registered_by)
        VALUES (
            '$full_name',
            '$gender',
            '$phone',
            " . ($photo_name ? "'$photo_name'" : "NULL") . ",
            '$address',
            '$house_no',
            '$birth_place',
            '$education_status',
            $kebele_id,
            $admin_id
        )";

        if (mysqli_query($conn, $q)) {
            $message = "Member registered successfully (status: pending)";
        } else {
            $message = "Error registering member!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register Kebele Member</title>
    <link rel="stylesheet" type="text/css" href="css/register_member.css">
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
        <li><a href="register_member.php" class="active">Register Kebele Member</a></li>
    <li><a href="manage_members.php">Manage Members</a></li>
    <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>
<div class="page-container">

    <div class="form-card">
        <h2>
            <i class="fas fa-user-plus"></i>
            Register Kebele Member
        </h2>

        <?php if ($message): ?>
            <div class="alert">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">

            <div class="form-grid">

                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="full_name" placeholder="Enter full name" required>
                </div>

                <div class="form-group">
                    <label>Gender</label>
                    <select name="gender" required>
                        <option value="">Select gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" name="phone" placeholder="+251...">
                </div>

                <div class="form-group">
                    <label>Address</label>
                    <input type="text" name="address" placeholder="Village / Area">
                </div>

                <div class="form-group">
                    <label>House Number</label>
                    <input type="text" name="house_no" placeholder="House No">
                </div>

                <div class="form-group">
                    <label>Birth Place</label>
                    <input type="text" name="birth_place" placeholder="Birth place">
                </div>

                <div class="form-group">
                    <label>Education Status</label>
                    <select name="education_status">
                        <option value="">Select education</option>
                        <option value="Illiterate">Illiterate</option>
                        <option value="Primary">Primary</option>
                        <option value="Secondary">Secondary</option>
                        <option value="Diploma">Diploma</option>
                        <option value="Degree">Degree</option>
                        <option value="Masters">Masters</option>
                        <option value="PhD">PhD</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Photo</label>
                    <input type="file" name="photo">
                </div>

            </div>

            <button type="submit" name="register" class="btn-submit">
                <i class="fas fa-save"></i>
                Register Member
            </button>

        </form>
    </div>

</div>

</body>
</html>
