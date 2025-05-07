<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../src/Db.php';
require_once __DIR__ . '/../../src/Auth.php';
require_once __DIR__ . '/../../src/Event.php';

$pageTitle = 'Edit Event';
$auth = Auth::getInstance();

// Check if user is logged in and is an admin
if (!$auth->isLoggedIn() || !$auth->isAdmin()) {
    header('Location: ' . SITE_URL . '/login.php');
    exit;
}

// Get event ID from URL
$eventId = $_GET['id'] ?? null;

if (!$eventId) {
    header('Location: ' . SITE_URL . '/admin/dashboard.php');
    exit;
}

$eventManager = new Event();
$event = $eventManager->getEventById($eventId);

if (!$event) {
    $alertType = 'danger';
    $alertMessage = 'Event not found';
    include __DIR__ . '/../../templates/header.php';
    echo "<div class='container'><p>Event not found. <a href='" . SITE_URL . "/admin/dashboard.php'>Return to dashboard</a></p></div>";
    include __DIR__ . '/../../templates/footer.php';
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect form data
    $eventData = [
        'title' => $_POST['title'] ?? '',
        'description' => $_POST['description'] ?? '',
        'date' => $_POST['date'] ?? '',
        'price' => floatval($_POST['price'] ?? 0),
        'location' => $_POST['location'] ?? '',
    ];
    
    // Validate input
    $errors = [];
    
    if (empty($eventData['title'])) {
        $errors[] = 'Title is required';
    }
    
    if (empty($eventData['description'])) {
        $errors[] = 'Description is required';
    }
    
    if (empty($eventData['date'])) {
        $errors[] = 'Date is required';
    }
    
    if ($eventData['price'] <= 0) {
        $errors[] = 'Price must be greater than 0';
    }
    
    if (empty($eventData['location'])) {
        $errors[] = 'Location is required';
    }
    
    if (empty($errors)) {
        // Update event
        $result = $eventManager->updateEvent($eventId, $eventData);
        
        if ($result['success']) {
            $alertType = 'success';
            $alertMessage = $result['message'];
        } else {
            $alertType = 'danger';
            $alertMessage = $result['message'];
        }
        
        // Refresh event data
        $event = $eventManager->getEventById($eventId);
    } else {
        $alertType = 'danger';
        $alertMessage = implode('<br>', $errors);
    }
}

include __DIR__ . '/../../templates/header.php';
?>

<div class="container">
    <h1 class="mb-4">Edit Event</h1>
    
    <div class="card">
        <div class="card-body">
            <form method="post" action="<?php echo SITE_URL; ?>/admin/edit_event.php?id=<?php echo $eventId; ?>">
                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" class="form-control" id="title" name="title" required
                           value="<?php echo htmlspecialchars($event['title']); ?>">
                </div>
                
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="5" required><?php echo htmlspecialchars($event['description']); ?></textarea>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="date" class="form-label">Date and Time</label>
                        <input type="datetime-local" class="form-control" id="date" name="date" required
                               value="<?php echo date('Y-m-d\TH:i', strtotime($event['date'])); ?>">
                    </div>
                    
                    <div class="col-md-4">
                        <label for="price" class="form-label">Price (₽)</label>
                        <input type="number" class="form-control" id="price" name="price" min="0" step="0.01" required
                               value="<?php echo $event['price']; ?>">
                    </div>
                    
                    <div class="col-md-4">
                        <label for="location" class="form-label">Location</label>
                        <input type="text" class="form-control" id="location" name="location" required
                               value="<?php echo htmlspecialchars($event['location']); ?>">
                    </div>
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="<?php echo SITE_URL; ?>/admin/dashboard.php" class="btn btn-secondary">Cancel</a>
                    <div>
                        <a href="<?php echo SITE_URL; ?>/event.php?id=<?php echo $eventId; ?>" class="btn btn-info me-2">View Event</a>
                        <button type="submit" class="btn btn-primary">Update Event</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../templates/footer.php'; ?>
