<?php
/**
 * Login Page
 * 
 * Authenticates users against users table
 * Sets $_SESSION['user'] and $_SESSION['role']
 * Redirects admin to admin panel, users to homepage
 * 
 * Test credentials:
 * Admin: admin@travel.com / admin123
 * User: john@example.com / pass123
 */

session_start();
require_once('../config/db.php');

// Redirect if already logged in
if (isset($_SESSION['user'])) {
    if ($_SESSION['role'] === 'admin') {
        header('Location: ../admin/packages/read.php');
    } else {
        header('Location: ../index.php');
    }
    exit();
}

$errors = [];

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // Validation
    if (empty($email)) {
        $errors[] = 'Email is required.';
    }
    
    if (empty($password)) {
        $errors[] = 'Password is required.';
    }
    
    // Query database for user
    if (empty($errors)) {
        $login_query = "SELECT id, name, email, password, role FROM users WHERE email = '" . $conn->real_escape_string($email) . "'";
        $result = $conn->query($login_query);
        
        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            // Check password (plain text comparison for student project)
            if ($password === $user['password']) {
                // Login successful - set session
                $_SESSION['user'] = $user['name'];
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];
                
                // Redirect based on role
                if ($user['role'] === 'admin') {
                    header('Location: ../admin/packages/read.php');
                } else {
                    header('Location: ../index.php');
                }
                exit();
            } else {
                $errors[] = 'Invalid email or password.';
            }
        } else {
            $errors[] = 'Invalid email or password.';
        }
    }
}

include_once('../includes/header.php');
?>

<?php include_once('../includes/navbar.php'); ?>

<section style="padding: 4rem 2rem; min-height: 80vh;">
    <div style="max-width: 500px; margin: 0 auto;">
        <h1 style="text-align: center; margin-bottom: 0.5rem;">Login</h1>
        <p style="text-align: center; color: #6b7280; margin-bottom: 2rem;">Welcome back to Voyagely</p>
        
        <?php if (!empty($errors)): ?>
            <div style="background-color: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem; border-left: 4px solid #dc2626;">
                <strong>Login failed:</strong>
                <ul style="margin-top: 0.5rem;">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <!-- Demo Credentials Box -->
        <div style="background: #eff6ff; border: 1px solid #bfdbfe; padding: 1rem; border-radius: 0.5rem; margin-bottom: 2rem; font-size: 0.9rem;">
            <strong>Demo Credentials:</strong>
            <p><strong>Admin:</strong> admin@travel.com / admin123</p>
            <p style="margin-bottom: 0;"><strong>User:</strong> john@example.com / pass123</p>
        </div>
        
        <form method="POST" action="login.php" novalidate>
            <div class="form-group">
                <label for="email">Email Address *</label>
                <input type="email" id="email" name="email" required aria-label="Enter your email address"
                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
            </div>
            
            <div class="form-group">
                <label for="password">Password *</label>
                <input type="password" id="password" name="password" required aria-label="Enter your password">
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-bottom: 1rem;">Login</button>
            
            <p style="text-align: center; color: #6b7280;">
                Don't have an account? <a href="signup.php">Sign up here</a>
            </p>
        </form>
    </div>
</section>

<?php include_once('../includes/footer.php'); ?>