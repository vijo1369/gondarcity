<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    
    // Basic validation
    if (empty($username)) {
        header("Location: index.php?error=Please enter username");
        exit();
    }
    
    // Check if user exists
    $stmt = $conn->prepare("SELECT id, email FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        // In a real application, you would:
        // 1. Generate a reset token
        // 2. Save it to database with expiration
        // 3. Send email to user
        // 4. Show success message
        
        // For demo purposes, redirect with success
        header("Location: index.php?success=1");
    } else {
        header("Location: index.php?error=User not found");
    }
    exit();
}
?>