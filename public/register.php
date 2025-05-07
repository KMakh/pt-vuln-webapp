<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/Db.php';
require_once __DIR__ . '/../src/Auth.php';

$pageTitle = 'Регистрация';
$auth = Auth::getInstance();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    // Validate input
    $errors = [];
    
    if (empty($email)) {
        $errors[] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format';
    }
    
    if (empty($password)) {
        $errors[] = 'Password is required';
    } elseif (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters';
    }
    
    if ($password !== $confirmPassword) {
        $errors[] = 'Passwords do not match';
    }
    
    if (empty($errors)) {
        $result = $auth->register($email, $password);
        
        if ($result['success']) {
            $alertType = 'success';
            $alertMessage = $result['message'];
            
            // Redirect to login page after successful registration
            header('Location: ' . SITE_URL . '/login.php?registered=1');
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
            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h3 class="mb-0 fw-bold"><i class="fa-solid fa-user-plus me-2"></i>Регистрация</h3>
                </div>
                <div class="card-body p-4">
                    <form method="post" action="<?php echo SITE_URL; ?>/register.php" class="needs-validation" novalidate>
                        <div class="mb-4">
                            <label for="email" class="form-label">Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="fa-solid fa-envelope"></i>
                                </span>
                                <input type="email" class="form-control" id="email" name="email" 
                                       placeholder="Введите ваш email" required 
                                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                            </div>
                            <div class="form-text">Мы никогда не передадим вашу электронную почту кому-либо еще.</div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="password" class="form-label">Пароль</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="fa-solid fa-lock"></i>
                                </span>
                                <input type="password" class="form-control" id="password" name="password" 
                                       placeholder="Создайте пароль" required>
                            </div>
                            <div class="progress mt-2" style="height: 5px;">
                                <div class="progress-bar bg-danger" role="progressbar" id="password-strength" style="width: 0%"></div>
                            </div>
                            <div class="form-text">Пароль должен содержать минимум 6 символов</div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="confirm_password" class="form-label">Подтверждение пароля</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="fa-solid fa-lock"></i>
                                </span>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                                       placeholder="Подтвердите пароль" required>
                            </div>
                            <div id="password-match" class="form-text"></div>
                        </div>
                        
                        <div class="mb-4 form-check">
                            <input type="checkbox" class="form-check-input" id="terms" required>
                            <label class="form-check-label" for="terms">
                                Я принимаю <a href="#">Условия использования</a> и <a href="#">Политику конфиденциальности</a>
                            </label>
                        </div>
                        
                        <div class="d-grid gap-2 mb-4">
                            <button type="submit" class="btn btn-primary py-2 fw-bold">
                                <i class="fa-solid fa-user-plus me-2"></i>Зарегистрироваться
                            </button>
                        </div>
                        
                        <div class="text-center">
                            <p class="mb-0">Уже есть аккаунт? <a href="<?php echo SITE_URL; ?>/login.php" class="text-primary fw-bold">Войти</a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirm_password');
    const passwordStrength = document.getElementById('password-strength');
    const passwordMatch = document.getElementById('password-match');
    
    // Проверка силы пароля
    password.addEventListener('input', function() {
        const value = password.value;
        let strength = 0;
        
        if (value.length >= 6) {
            strength += 20;
        }
        
        if (value.length >= 8) {
            strength += 20;
        }
        
        if (value.match(/[a-z]+/)) {
            strength += 20;
        }
        
        if (value.match(/[A-Z]+/)) {
            strength += 20;
        }
        
        if (value.match(/[0-9]+/)) {
            strength += 20;
        }
        
        passwordStrength.style.width = strength + '%';
        
        if (strength <= 40) {
            passwordStrength.className = 'progress-bar bg-danger';
        } else if (strength <= 80) {
            passwordStrength.className = 'progress-bar bg-warning';
        } else {
            passwordStrength.className = 'progress-bar bg-success';
        }
        
        // Проверяем совпадение паролей при вводе первого пароля
        if (confirmPassword.value.length > 0) {
            checkPasswordMatch();
        }
    });
    
    // Проверка совпадения паролей
    function checkPasswordMatch() {
        if (password.value === confirmPassword.value) {
            passwordMatch.textContent = 'Пароли совпадают';
            passwordMatch.className = 'form-text text-success';
            confirmPassword.setCustomValidity('');
        } else {
            passwordMatch.textContent = 'Пароли не совпадают';
            passwordMatch.className = 'form-text text-danger';
            confirmPassword.setCustomValidity('Пароли не совпадают');
        }
    }
    
    confirmPassword.addEventListener('input', checkPasswordMatch);
    
    // Валидация формы
    const form = document.querySelector('form');
    form.addEventListener('submit', function(event) {
        if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }
        form.classList.add('was-validated');
    });
});
</script>

<?php include __DIR__ . '/../templates/footer.php'; ?>
