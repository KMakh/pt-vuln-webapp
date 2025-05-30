<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Event Booking System'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --primary-color: #4f46e5;
            --primary-dark: #3730a3;
            --secondary-color: #f97316;
            --light-bg: #f9fafb;
            --dark-text: #1f2937;
            --light-text: #f9fafb;
            --gray-text: #6b7280;
            --card-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        body {
            font-family: 'Montserrat', sans-serif;
            color: var(--dark-text);
            background-color: var(--light-bg);
            padding-top: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar {
            background-color: #ffffff !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 15px 0;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--primary-color) !important;
        }

        .navbar-nav .nav-link {
            font-weight: 500;
            color: var(--dark-text) !important;
            padding: 10px 15px !important;
            transition: all 0.3s ease;
            border-radius: 5px;
        }

        .navbar-nav .nav-link:hover {
            background-color: rgba(79, 70, 229, 0.05);
            color: var(--primary-color) !important;
        }

        .navbar-nav .active {
            color: var(--primary-color) !important;
            background-color: rgba(79, 70, 229, 0.1);
        }

        .hero-section {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            padding: 80px 0;
            margin-bottom: 40px;
            text-align: center;
        }

        .hero-section h1 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .hero-section p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto 30px;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            padding: 10px 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .btn-secondary {
            background-color: #fff;
            border-color: #e5e7eb;
            color: var(--dark-text);
            padding: 10px 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background-color: #f3f4f6;
            border-color: #e5e7eb;
            color: var(--primary-color);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .btn-success {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
            padding: 10px 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-success:hover {
            background-color: #ea580c;
            border-color: #ea580c;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .event-card {
            margin-bottom: 30px;
            border: none;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease;
        }

        .event-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--card-shadow);
        }

        .card-header {
            background-color: #fff;
            border-bottom: 1px solid #e5e7eb;
            padding: 15px 20px;
        }

        .card-body {
            padding: 20px;
        }

        .footer {
            margin-top: auto !important;
            padding: 40px 0;
            background-color: #1f2937;
            color: #f9fafb;
        }

        .footer a {
            color: #e5e7eb;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .footer a:hover {
            color: #fff;
            text-decoration: underline;
        }

        .alert {
            border-radius: 8px;
            border: none;
            padding: 15px 20px;
            font-weight: 500;
            margin-bottom: 30px;
        }

        .form-control {
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            font-size: 1rem;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.25);
        }

        .form-label {
            font-weight: 500;
            margin-bottom: 8px;
        }

        .badge {
            padding: 8px 12px;
            font-weight: 600;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-radius: 6px;
        }

        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .container {
            padding: 0 20px;
            margin-bottom: 30px;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand" href="<?php echo SITE_URL; ?>/index.php">
                <i class="fa-solid fa-ticket me-2"></i>
                EventWave
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>"
                            href="<?php echo SITE_URL; ?>/index.php">
                            <i class="fa-solid fa-calendar-days me-1"></i> События
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo isset($_GET['page']) && $_GET['page'] == 'about' ? 'active' : ''; ?>"
                            href="<?php echo SITE_URL; ?>/page.php?page=about">
                            <i class="fa-solid fa-circle-info me-1"></i> О нас
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo isset($_GET['page']) && $_GET['page'] == 'faq' ? 'active' : ''; ?>"
                            href="<?php echo SITE_URL; ?>/page.php?page=faq">
                            <i class="fa-solid fa-question-circle me-1"></i> FAQ
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo isset($_GET['page']) && $_GET['page'] == 'documents' ? 'active' : ''; ?>"
                            href="<?php echo SITE_URL; ?>/page.php?page=documents">
                            <i class="fa-solid fa-file-lines me-1"></i> Документы
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo isset($_GET['page']) && $_GET['page'] == 'contacts' ? 'active' : ''; ?>"
                            href="<?php echo SITE_URL; ?>/page.php?page=contacts">
                            <i class="fa-solid fa-envelope me-1"></i> Контакты
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1): ?>
                            <li class="nav-item">
                                <a class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], '/admin/') !== false ? 'active' : ''; ?>"
                                    href="<?php echo SITE_URL; ?>/admin/dashboard.php">
                                    <i class="fa-solid fa-gauge me-1"></i> Админ-панель
                                </a>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'order.php' ? 'active' : ''; ?>"
                                href="<?php echo SITE_URL; ?>/order.php">
                                <i class="fa-solid fa-ticket me-1"></i> Мои билеты
                            </a>
                        </li>
                        <li class="nav-item">
                            <span class="nav-link">
                                <i class="fa-solid fa-user me-1"></i>
                                <?php echo htmlspecialchars($_SESSION['email']); ?>
                            </span>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo SITE_URL; ?>/login.php?logout=1">
                                <i class="fa-solid fa-sign-out-alt me-1"></i> Выход
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'login.php' ? 'active' : ''; ?>"
                                href="<?php echo SITE_URL; ?>/login.php">
                                <i class="fa-solid fa-sign-in-alt me-1"></i> Вход
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'register.php' ? 'active' : ''; ?>"
                                href="<?php echo SITE_URL; ?>/register.php">
                                <i class="fa-solid fa-user-plus me-1"></i> Регистрация
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <?php if (basename($_SERVER['PHP_SELF']) == 'index.php'): ?>
        <div class="hero-section">
            <div class="container">
                <h1>Найдите лучшие события в городе</h1>
                <p>Покупайте билеты онлайн и посещайте самые популярные мероприятия и концерты</p>
                <a href="#events" class="btn btn-light btn-lg">
                    <i class="fa-solid fa-ticket me-2"></i> Смотреть события
                </a>
            </div>
        </div>
    <?php endif; ?>

    <div class="container fade-in">
        <?php if (isset($alertMessage) && isset($alertType)): ?>
            <div class="alert alert-<?php echo $alertType; ?> alert-dismissible fade show" role="alert">
                <?php echo $alertMessage; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['alert_type']) && isset($_SESSION['alert_message'])): ?>
            <div class="alert alert-<?php echo $_SESSION['alert_type']; ?> alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['alert_message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php
            unset($_SESSION['alert_type']);
            unset($_SESSION['alert_message']);
        endif; ?>
