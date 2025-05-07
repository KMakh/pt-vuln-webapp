<?php
// Include configuration
require_once __DIR__ . '/../config/config.php';

// Get the page name from the URL
$pageName = isset($_GET['page']) ? $_GET['page'] : 'about';

// Security: Ensure the page name only contains allowed characters
if (!preg_match('/^[a-zA-Z0-9_-]+$/', $pageName)) {
    $pageName = 'about'; // Default to about page if invalid characters
}

// Path to the requested page file
$pagePath = __DIR__ . '/pages/' . $pageName . '.php';

// Check if the file exists
if (file_exists($pagePath)) {
    // Include the header
    $pageTitle = ucfirst($pageName);
    include __DIR__ . '/../templates/header.php';
    
    // Include the requested page content
    include $pagePath;
    
    // Include the footer
    include __DIR__ . '/../templates/footer.php';
} else {
    // Page not found, show 404
    header('HTTP/1.0 404 Not Found');
    $pageTitle = 'Page Not Found';
    include __DIR__ . '/../templates/header.php';
    
    echo '<div class="container">
            <div class="alert alert-danger">
                <h1>404 - Page Not Found</h1>
                <p>The page you requested does not exist.</p>
                <p><a href="/index.php" class="btn btn-primary">Return to Homepage</a></p>
            </div>
          </div>';
    
    include __DIR__ . '/../templates/footer.php';
}
?>
