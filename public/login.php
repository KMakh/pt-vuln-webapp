<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/Db.php';
require_once __DIR__ . '/../src/Auth.php';

$pageTitle = 'Login';
$auth = Auth::getInstance();

// Check if user is already logged in
if ($auth->isLoggedIn() && !isset($_GET['logout'])) {
    header('Location: /index.php');
    exit;
}

// Handle logout
if (isset($_GET['logout'])) {
    $auth->logout();
    $alertType = 'success';
    $alertMessage = 'You have been logged out successfully';
}

// Check for post-registration redirect
if (isset($_GET['registered'])) {
    $alertType = 'success';
    $alertMessage = 'Registration successful. Please log in.';
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Validate input
    $errors = [];
    
    if (empty($email)) {
        $errors[] = 'Email is required';
    }
    
    if (empty($password)) {
        $errors[] = 'Password is required';
    }
    
    if (empty($errors)) {
        $result = $auth->login($email, $password);
        
        if ($result['success']) {
            // Redirect based on user role
            if ($auth->isAdmin()) {
                header('Location: /admin/dashboard.php');
            } else {
                header('Location: /index.php');
            }
            exit;
        } else {
            $alertType = 'danger';
            $alertMessage = $result['message'];
        }
    } else {
        $alertType = 'danger';
        $alertMessage = implode('<br>', $errors);
    }
}

include __DIR__ . '/../templates/header.php';
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3>Login</h3>
                </div>
                <div class="card-body">
                    <form method="post" action="/login.php">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email address</label>
                            <input type="email" class="form-control" id="email" name="email" required 
                                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Login</button>
                    </form>
                    
                    <div class="mt-3">
                        <p>Don't have an account? <a href="/register.php">Register here</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>
