<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../src/Db.php';
require_once __DIR__ . '/../../src/Auth.php';

$auth = Auth::getInstance();

// Check if user is logged in and is an admin
if (!$auth->isLoggedIn() || !$auth->isAdmin()) {
    header('Location: ' . SITE_URL . '/login.php');
    exit;
}

$pageTitle = 'Check Remote Image';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $imageUrl = $_POST['image_url'] ?? '';
    
    // Basic URL validation
    if (!filter_var($imageUrl, FILTER_VALIDATE_URL)) {
        $alertType = 'danger';
        $alertMessage = 'Invalid URL format';
    } else {
        try {
            // Set timeout to avoid hanging
            $context = stream_context_create([
                'http' => [
                    'timeout' => 5,
                ],
            ]);
            
            // Try to fetch headers only
            $headers = get_headers($imageUrl, 1, $context);
            
            if ($headers === false) {
                $alertType = 'danger';
                $alertMessage = 'Could not connect to the URL';
            } else {
                // Check if it's an image
                $contentType = $headers['Content-Type'] ?? '';
                if (is_array($contentType)) {
                    $contentType = end($contentType);
                }
                
                if (strpos($contentType, 'image/') === 0) {
                    $alertType = 'success';
                    $alertMessage = 'Valid image URL. Content type: ' . $contentType;
                    $validImageUrl = $imageUrl;
                } else {
                    $alertType = 'warning';
                    $alertMessage = 'URL does not point to an image. Content type: ' . $contentType;
                }
            }
        } catch (Exception $e) {
            $alertType = 'danger';
            $alertMessage = 'Error checking URL: ' . $e->getMessage();
        }
    }
}

include __DIR__ . '/../../templates/header.php';
?>

<div class="container">
    <h1 class="mb-4">Check Remote Image</h1>
    
    <div class="card mb-4">
        <div class="card-body">
            <form method="post" action="<?php echo SITE_URL; ?>/admin/check_image.php">
                <div class="mb-3">
                    <label for="image_url" class="form-label">Image URL</label>
                    <input type="url" class="form-control" id="image_url" name="image_url" required
                           value="<?php echo isset($imageUrl) ? htmlspecialchars($imageUrl) : ''; ?>">
                    <div class="form-text">Enter the URL of an image to validate if it's a real image.</div>
                </div>
                
                <button type="submit" class="btn btn-primary">Check Image</button>
            </form>
        </div>
    </div>
    
    <?php if (isset($validImageUrl)): ?>
    <div class="card">
        <div class="card-header">
            <h5>Image Preview</h5>
        </div>
        <div class="card-body text-center">
            <img src="<?php echo htmlspecialchars($validImageUrl); ?>" class="img-fluid" alt="Remote image" style="max-height: 400px;">
        </div>
    </div>
    <?php endif; ?>
    
    <div class="mt-3">
        <a href="<?php echo SITE_URL; ?>/admin/dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
    </div>
</div>

<?php include __DIR__ . '/../../templates/footer.php'; ?>
