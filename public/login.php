<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/Db.php';
require_once __DIR__ . '/../src/Auth.php';

$pageTitle = 'Вход в систему';
$auth = Auth::getInstance();

// Check if user is already logged in
if ($auth->isLoggedIn() && !isset($_GET['logout'])) {
    header('Location: ' . SITE_URL . '/index.php');
    exit;
}

// Handle logout
if (isset($_GET['logout'])) {
    $auth->logout();
    $alertType = 'success';
    $alertMessage = 'Вы успешно вышли из системы';
}

// Check for post-registration redirect
if (isset($_GET['registered'])) {
    $alertType = 'success';
    $alertMessage = 'Регистрация прошла успешно. Пожалуйста, войдите в систему.';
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
                header('Location: ' . SITE_URL . '/admin/dashboard.php');
            } else {
                header('Location: ' . SITE_URL . '/index.php');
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
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h3 class="mb-0 fw-bold"><i class="fa-solid fa-sign-in-alt me-2"></i>Вход в систему</h3>
                </div>
                <div class="card-body p-4">
                    <form method="post" action="<?php echo SITE_URL; ?>/login.php">
                        <div class="mb-4">
                            <label for="email" class="form-label">Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="fa-solid fa-envelope"></i>
                                </span>
                                <input type="email" class="form-control" id="email" name="email" placeholder="Введите email" required 
                                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="password" class="form-label">Пароль</label>
                            <div class="input-group mb-2">
                                <span class="input-group-text bg-light">
                                    <i class="fa-solid fa-lock"></i>
                                </span>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Введите пароль" required>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="showPassword">
                                <label class="form-check-label small" for="showPassword">
                                    Показать пароль
                                </label>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">
                                <i class="fa-solid fa-sign-in-alt me-2"></i> Войти
                            </button>
                        </div>
                        
                        <div class="text-center">
                            <p class="mb-0">Нет аккаунта? <a href="<?php echo SITE_URL; ?>/register.php" class="text-primary fw-bold">Зарегистрироваться</a></p>
                        </div>
                    </form>
                </div>
                <div class="card-footer bg-light text-center py-3">
                    <div class="row">
                        <div class="col-6 border-end">
                            <a href="#" class="text-decoration-none d-flex justify-content-center align-items-center">
                                <i class="fa-brands fa-google me-2 text-danger"></i>
                                <span class="small">Google</span>
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="#" class="text-decoration-none d-flex justify-content-center align-items-center">
                                <i class="fa-brands fa-vk me-2 text-primary"></i>
                                <span class="small">ВКонтакте</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('showPassword').addEventListener('change', function() {
    const passwordInput = document.getElementById('password');
    passwordInput.type = this.checked ? 'text' : 'password';
});
</script>

<?php include __DIR__ . '/../templates/footer.php'; ?>
