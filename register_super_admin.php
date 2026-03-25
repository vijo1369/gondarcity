<?php
include 'db.php';

$message = "";

// Check if super admin already exists
$check = mysqli_query($conn, "SELECT id FROM users WHERE role='super_admin'");

if (mysqli_num_rows($check) > 0) {
    die("Super Admin already exists. Delete this file.");
}

if (isset($_POST['register'])) {

    $full_name = $_POST['full_name'];
    $username  = $_POST['username'];
    $password  = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $query = "INSERT INTO users 
        (full_name, username, password, role, status)
        VALUES 
        ('$full_name', '$username', '$password', 'super_admin', 'active')";

    if (mysqli_query($conn, $query)) {
        $message = "Super Admin created successfully. You can now log in.";
    } else {
        $message = "Error creating Super Admin.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register Super Admin</title>
</head>
<body>

<h2>Super Admin Registration (One-Time)</h2>

<p><?php echo $message; ?></p>

<form method="POST">
    <label>Full Name:</label><br>
    <input type="text" name="full_name" required><br><br>

    <label>Username:</label><br>
    <input type="text" name="username" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit" name="register">Create Super Admin</button>
</form>

</body>
</html>
