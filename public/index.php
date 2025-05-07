<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/Db.php';
require_once __DIR__ . '/../src/Event.php';

$pageTitle = 'Browse Events';

// Instantiate event manager
$eventManager = new Event();

// Get all events
$events = $eventManager->getAllEvents();

// Include header
include __DIR__ . '/../templates/header.php';
?>

<div class="container">
    <h1 class="mb-4">Upcoming Events</h1>
    
    <?php include __DIR__ . '/../templates/event_list.php'; ?>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>
