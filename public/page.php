<?php
// Include configuration
require_once __DIR__ . '/../config/config.php';

// Получаем имя страницы из GET (по умолчанию about)
$pageName = $_GET['page'] ?? 'about';

$filePath = '';

// --- УЛУЧШЕННАЯ ЛОГИКА ДЛЯ РЕАЛИСТИЧНОЙ АТАКИ ---
if (strpos($pageName, 'php://') === 0) {
    // Если это атака с PHP-фильтром, используем путь как есть.
    // Это позволяет `include` правильно распознать stream wrapper.
    $filePath = $pageName;
} else {
    // В противном случае, это обычная страница или path traversal.
    // Собираем путь, как и раньше, относительно папки /pages/.
    $filePath = __DIR__ . '/pages/' . $pageName . '.php';
}


// Условие `file_exists` не будет мешать `php://filter`, так как
// `include` все равно попытается его обработать.
if (file_exists($filePath) || strpos($filePath, 'php://') === 0) {
    $pageTitle = ucfirst(basename($pageName));
    include __DIR__ . '/../templates/header.php';

    // Простое и уязвимое подключение файла.
    // Теперь оно корректно обработает и обычные страницы, и php://filter.
    include $filePath;

    include __DIR__ . '/../templates/footer.php';
} else {
    // Страница не найдена
    header('HTTP/1.0 404 Not Found');
    $pageTitle = 'Page Not Found';
    include __DIR__ . '/../templates/header.php';
    echo '<div class="container">
            <h1>404 - Page Not Found</h1>
            <p>The page you requested does not exist or is not accessible.</p>
          </div>';
    include __DIR__ . '/../templates/footer.php';
}