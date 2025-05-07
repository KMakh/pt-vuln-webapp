<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/Db.php';
require_once __DIR__ . '/../src/Event.php';

// Get event ID from URL
$eventId = $_GET['id'] ?? null;

if (!$eventId) {
    header('Location: ' . SITE_URL . '/index.php');
    exit;
}

$eventManager = new Event();
$event = $eventManager->getEventById($eventId);

if (!$event) {
    $alertType = 'danger';
    $alertMessage = 'Event not found';
    include __DIR__ . '/../templates/header.php';
    echo "<div class='container'><p>Event not found. <a href='" . SITE_URL . "/index.php'>Return to events list</a></p></div>";
    include __DIR__ . '/../templates/footer.php';
    exit;
}

$pageTitle = $event['title'];

include __DIR__ . '/../templates/header.php';
include __DIR__ . '/../templates/event_detail.php';
include __DIR__ . '/../templates/footer.php';
?>
