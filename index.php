<?php
session_start();
include 'db.php';

if (isset($_POST['login'])) {

    // === 1. Input sanitization ===
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Prevent empty inputs
    if (empty($username) || empty($password)) {
        $error = "Please enter username and password";
    } else {

        // === 2. Prepared statement to prevent SQL injection ===
        $stmt = $conn->prepare("SELECT id, username, password, role, subcity_id, kebele_id, status 
                                FROM users 
                                WHERE username = ? AND status='active' LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // === 3. Verify password securely ===
            if (password_verify($password, $user['password'])) {

                // === 4. Regenerate session ID to prevent session fixation ===
                session_regenerate_id(true);

                $_SESSION['user_id']   = $user['id'];
                $_SESSION['role']      = $user['role'];
                $_SESSION['subcity_id'] = $user['subcity_id'];
                $_SESSION['kebele_id']  = $user['kebele_id'];

                // === 5. Role-based redirection ===
                switch ($user['role']) {
                    case 'super_admin':
                        header("Location: super_dashboard.php");
                        break;
                    case 'city_admin':
                        header("Location: city_dashboard.php");
                        break;
                    case 'subcity_admin':
                        header("Location: subcity_dashboard.php");
                        break;
                    case 'kebele_admin':
                        header("Location: kebele_dashboard.php");
                        break;
                    default:
                        $error = "Unknown user role";
                }
                exit();

            } else {
                $error = "Invalid username or password";
            }

        } else {
            $error = "Invalid username or password";
        }

        $stmt->close();
    }
}
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gondar City Administration System - Login</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Background Elements -->
    <div class="background-flag">
        <div class="flag-stripe green"></div>
        <div class="flag-stripe yellow"></div>
        <div class="flag-stripe red"></div>
        <div class="flag-emblem">
            <i class="fas fa-star"></i>
        </div>
    </div>
    
    <!-- Main Login Container -->
    <div class="container">
        <div class="login-card">
            <!-- Header Section -->
            <div class="header">
                <div class="logo-section">
                    <div class="flag">
                        <div class="flag-stripe green"></div>
                        <div class="flag-stripe yellow"></div>
                        <div class="flag-stripe red"></div>
                        <div class="flag-emblem">
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>
                <div><img src="Pst.svg.png" alt="" style="width: 70px; height: 50px;"></div>
                <div class="title-section">
                    <h1>Gondar City Administration</h1>
                    <h2>Prosperity Party Member System</h2>
                    <p class="motto">Unity • Progress • Prosperity</p>
                </div>
            </div>
            
            <!-- Error Message -->
            <?php if (!empty($error)): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?php echo htmlspecialchars($error); ?></span>
                </div>
            <?php endif; ?>
            
            <!-- Login Form -->
            <div class="form-section">
                <h3><i class="fas fa-sign-in-alt"></i> System Login</h3>
                
                <form method="POST" autocomplete="off" id="loginForm">
                    <div class="form-group">
                        <label for="username">
                            <i class="fas fa-user-circle"></i> Username
                        </label>
                        <input type="text" 
                               id="username" 
                               name="username" 
                               required 
                               placeholder="Enter your username"
                               value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                               autocomplete="username">
                    </div>
                    
                    <div class="form-group">
                        <label for="password">
                            <i class="fas fa-lock"></i> Password
                        </label>
                        <div class="password-wrapper">
                            <input type="password" 
                                   id="password" 
                                   name="password" 
                                   required 
                                   placeholder="Enter your password"
                                   autocomplete="current-password">
                            <button type="button" class="toggle-password" id="togglePassword" aria-label="Show password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="form-options">
                        <div class="remember-me">
                            <input type="checkbox" id="remember" name="remember">
                            <label for="remember">Remember me</label>
                        </div>
                        
                        <div class="role-info">
                            <i class="fas fa-info-circle"></i>
                            <span>Login with your assigned role</span>
                        </div>
                    </div>
                    
                    <button type="submit" name="login" class="btn-login">
                        <i class="fas fa-sign-in-alt"></i> Access System
                    </button>
                </form>
                <br>
            
            
            <!-- Footer -->
            <div class="footer">
                <p class="copyright">© 2026 Gondar City Administration System </p>
                
                <p class="support">
                    <i class="fas fa-headset"></i> 
                    Support: +251-XXX-XXX-XXX | admin@gondar.gov.et
                </p>
            </div>
        </div>
    </div>

    <script>
        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const icon = this.querySelector('i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.className = 'fas fa-eye-slash';
                this.setAttribute('aria-label', 'Hide password');
            } else {
                passwordInput.type = 'password';
                icon.className = 'fas fa-eye';
                this.setAttribute('aria-label', 'Show password');
            }
        });

        // Load saved username from localStorage
        document.addEventListener('DOMContentLoaded', function() {
            const savedUsername = localStorage.getItem('remembered_username');
            const rememberCheckbox = document.getElementById('remember');
            
            if (savedUsername) {
                document.getElementById('username').value = savedUsername;
                rememberCheckbox.checked = true;
            }
            
            // Save username when checkbox is checked
            rememberCheckbox.addEventListener('change', function() {
                const username = document.getElementById('username').value;
                if (this.checked && username) {
                    localStorage.setItem('remembered_username', username);
                } else {
                    localStorage.removeItem('remembered_username');
                }
            });
            
            // Auto-focus on username field
            document.getElementById('username').focus();
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl+Enter to submit form
            if (e.ctrlKey && e.key === 'Enter') {
                document.getElementById('loginForm').submit();
            }
            
            // Escape to clear form
            if (e.key === 'Escape') {
                document.getElementById('username').value = '';
                document.getElementById('password').value = '';
                document.getElementById('username').focus();
            }
        });
    </script>
</body>
</html>