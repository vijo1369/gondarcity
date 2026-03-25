<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'super_admin') {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

$user = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM users WHERE id=$id")
);

if (isset($_POST['update'])) {

    $full_name = $_POST['full_name'];
    $username  = $_POST['username'];

    mysqli_query($conn,
        "UPDATE users SET 
         full_name='$full_name',
         username='$username'
         WHERE id=$id"
    );

    header("Location: manage_users.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <link rel="stylesheet" type="text/css" href="css/edit_user.css">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="edit-container">
    <h2>Edit User</h2>

    <form method="POST">
        <label>Full Name:</label>
        <input type="text" name="full_name" value="<?php echo $user['full_name']; ?>" required>

        <label>Username:</label>
        <input type="text" name="username" value="<?php echo $user['username']; ?>" required>

        <button type="submit" name="update">Update</button>
    </form>

    <a href="manage_users.php" class="back-link">Back</a>
</div>

</body>
</html>
