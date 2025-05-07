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
    <style>
        body { padding-top: 20px; }
        .event-card { margin-bottom: 20px; }
        .footer { margin-top: 50px; padding: 20px 0; background-color: #f8f9fa; }
    </style>
</head>
<body>
    <div class="container">
        <header class="mb-4">
            <nav class="navbar navbar-expand-lg navbar-light bg-light">
                <div class="container-fluid">
                    <a class="navbar-brand" href="/index.php">Events Booking</a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav me-auto">
                            <li class="nav-item">
                                <a class="nav-link" href="/index.php">Events</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/page.php?page=about">About</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/page.php?page=faq">FAQ</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/page.php?page=contacts">Contacts</a>
                            </li>
                        </ul>
                        <ul class="navbar-nav">
                            <?php if (isset($_SESSION['user_id'])): ?>
                                <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1): ?>
                                <li class="nav-item">
                                    <a class="nav-link" href="/admin/dashboard.php">Admin Panel</a>
                                </li>
                                <?php endif; ?>
                                <li class="nav-item">
                                    <span class="nav-link">Hello, <?php echo htmlspecialchars($_SESSION['email']); ?></span>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="/login.php?logout=1">Logout</a>
                                </li>
                            <?php else: ?>
                                <li class="nav-item">
                                    <a class="nav-link" href="/login.php">Login</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="/register.php">Register</a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </nav>
        </header>

        <?php if (isset($alertMessage) && isset($alertType)): ?>
        <div class="alert alert-<?php echo $alertType; ?> alert-dismissible fade show" role="alert">
            <?php echo $alertMessage; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php endif; ?>
