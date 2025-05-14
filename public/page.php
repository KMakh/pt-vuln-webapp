<?php
// Include configuration
require_once __DIR__ . '/../config/config.php';

// Получаем имя страницы прямо из GET (по умолчанию about)
$pageName = $_GET['page'] ?? 'about';

// **Уязвимость LFI** — нет фильтрации, можно передать что угодно, например ../../etc/passwd
$pagePath = __DIR__ . '/pages/' . $pageName . '.php';

if (file_exists($pagePath)) {
    // Заголовок страницы
    $pageTitle = ucfirst(basename($pageName));
    include __DIR__ . '/../templates/header.php';

    // Подключаем контент из любого файла
    include $pagePath;

    include __DIR__ . '/../templates/footer.php';
} else {
    // Страница не найдена
    header('HTTP/1.0 404 Not Found');
    $pageTitle = 'Page Not Found';
    include __DIR__ . '/../templates/header.php';
    echo '<div class="container">
            <h1>404 - Page Not Found</h1>
            <p>The page you requested does not exist.</p>
          </div>';
    include __DIR__ . '/../templates/footer.php';
}
