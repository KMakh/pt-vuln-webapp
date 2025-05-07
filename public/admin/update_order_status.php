<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../src/Db.php';
require_once __DIR__ . '/../../src/Auth.php';
require_once __DIR__ . '/../../src/Order.php';

$auth = Auth::getInstance();

// Check if user is logged in and is an admin
if (!$auth->isLoggedIn() || !$auth->isAdmin()) {
    header('Location: ' . SITE_URL . '/login.php');
    exit;
}

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orderId = $_POST['order_id'] ?? null;
    $status = $_POST['status'] ?? null;
    
    // Validate input
    if ($orderId && in_array($status, ['pending', 'completed', 'cancelled'])) {
        $orderManager = new Order();
        $result = $orderManager->updateOrderStatus($orderId, $status);
        
        // Set alert message
        if ($result['success']) {
            $_SESSION['alert_type'] = 'success';
            $_SESSION['alert_message'] = $result['message'];
        } else {
            $_SESSION['alert_type'] = 'danger';
            $_SESSION['alert_message'] = $result['message'];
        }
    } else {
        $_SESSION['alert_type'] = 'danger';
        $_SESSION['alert_message'] = 'Invalid request parameters';
    }
}

// Redirect back to dashboard
header('Location: ' . SITE_URL . '/admin/dashboard.php');
exit;
?>
