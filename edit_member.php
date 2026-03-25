<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'kebele_admin') {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

// Fetch member
$member = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM kebele_members WHERE id = $id")
);

// Prevent editing after approval
if (!$member || $member['status'] != 'pending') {
    header("Location: manage_members.php");
    exit();
}

if (isset($_POST['update'])) {

    $full_name        = $_POST['full_name'];
    $gender           = $_POST['gender'];
    $phone            = $_POST['phone'];
    $address          = $_POST['address'];
    $house_no         = $_POST['house_no'];
    $birth_place      = $_POST['birth_place'];
    $education_status = $_POST['education_status'];

    /* ===============================
       PHOTO UPDATE (OPTIONAL)
    =============================== */
    $photo_sql = "";

    if (!empty($_FILES['photo']['name'])) {

        $photo_name = time() . "_" . $_FILES['photo']['name'];
        $target = "uploads/" . $photo_name;

        if (move_uploaded_file($_FILES['photo']['tmp_name'], $target)) {

            // Delete old photo if exists
            if (!empty($member['photo']) && file_exists("uploads/" . $member['photo'])) {
                unlink("uploads/" . $member['photo']);
            }

            $photo_sql = ", photo='$photo_name'";
        }
    }

    /* ===============================
       UPDATE MEMBER
    =============================== */
    mysqli_query($conn,
        "UPDATE kebele_members SET
            full_name='$full_name',
            gender='$gender',
            phone='$phone',
            address='$address',
            house_no='$house_no',
            birth_place='$birth_place',
            education_status='$education_status'
            $photo_sql
         WHERE id = $id"
    );

    header("Location: manage_members.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Member</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="css/edit_member.css">
</head>

<body>



<div class="container">
    <h2><i class="fas fa-user-edit"></i> Edit Member</h2>

    <form method="POST" enctype="multipart/form-data">
        <label>Full Name:</label>
        <input type="text" name="full_name" value="<?php echo $member['full_name']; ?>" required>

        <label>Gender:</label>
        <select name="gender" required>
            <option value="Male" <?php if($member['gender']=='Male') echo 'selected'; ?>>Male</option>
            <option value="Female" <?php if($member['gender']=='Female') echo 'selected'; ?>>Female</option>
        </select>

        <label>Phone:</label>
        <input type="text" name="phone" value="<?php echo $member['phone']; ?>">

        <label>Address:</label>
        <input type="text" name="address" value="<?php echo $member['address']; ?>">

        <label>House Number:</label>
        <input type="text" name="house_no" value="<?php echo $member['house_no']; ?>">

        <label>Birth Place:</label>
        <input type="text" name="birth_place" value="<?php echo $member['birth_place']; ?>">

        <label>Education Status:</label>
        <select name="education_status">
            <option value="">-- Select --</option>
            <option value="Illiterate" <?php if($member['education_status']=='Illiterate') echo 'selected'; ?>>Illiterate</option>
            <option value="Primary" <?php if($member['education_status']=='Primary') echo 'selected'; ?>>Primary</option>
            <option value="Secondary" <?php if($member['education_status']=='Secondary') echo 'selected'; ?>>Secondary</option>
            <option value="Diploma" <?php if($member['education_status']=='Diploma') echo 'selected'; ?>>Diploma</option>
            <option value="Degree" <?php if($member['education_status']=='Degree') echo 'selected'; ?>>Degree</option>
            <option value="Masters" <?php if($member['education_status']=='Masters') echo 'selected'; ?>>Masters</option>
            <option value="PhD" <?php if($member['education_status']=='PhD') echo 'selected'; ?>>PhD</option>
        </select>

        <div class="current-photo">
            <label>Current Photo:</label><br>
            <?php
            if (!empty($member['photo'])) {
                echo "<img src='uploads/{$member['photo']}'><br>";
            } else {
                echo "No Photo<br>";
            }
            ?>
        </div>

        <label>Change Photo (optional):</label>
        <input type="file" name="photo">

        <button type="submit" name="update">Update Member</button>
    </form>

    <a href="manage_members.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Members</a>
</div>

</body>
</html>
