<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/Db.php';
require_once __DIR__ . '/../src/Auth.php';
require_once __DIR__ . '/../src/Event.php';
require_once __DIR__ . '/../src/Order.php';

$pageTitle = 'Order Confirmation';
$auth = Auth::getInstance();

// Check if user is logged in
if (!$auth->isLoggedIn()) {
    header('Location: /login.php');
    exit;
}

$userId = $auth->getCurrentUserId();
$eventManager = new Event();
$orderManager = new Order();

// Process order submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $eventId = $_POST['event_id'] ?? null;
    $ticketsCount = intval($_POST['tickets_count'] ?? 0);
    
    // Validation
    $errors = [];
    if (!$eventId) {
        $errors[] = 'Event ID is required';
    }
    
    if ($ticketsCount <= 0 || $ticketsCount > 10) {
        $errors[] = 'Invalid number of tickets';
    }
    
    if (empty($errors)) {
        // Get event details
        $event = $eventManager->getEventById($eventId);
        
        if (!$event) {
            $errors[] = 'Event not found';
        } else {
            // Create order
            $result = $orderManager->createOrder($userId, $eventId, $ticketsCount);
            
            if ($result['success']) {
                $orderId = $result['order_id'];
                $alertType = 'success';
                $alertMessage = 'Order placed successfully! Your order ID is: ' . $orderId;
            } else {
                $alertType = 'danger';
                $alertMessage = $result['message'];
            }
        }
    } else {
        $alertType = 'danger';
        $alertMessage = implode('<br>', $errors);
    }
}

// Get user's orders
$userOrders = $orderManager->getUserOrders($userId);

include __DIR__ . '/../templates/header.php';
?>

<div class="container">
    <h1 class="mb-4">Your Orders</h1>
    
    <?php if (!empty($userOrders)): ?>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Event</th>
                        <th>Date</th>
                        <th>Tickets</th>
                        <th>Price</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($userOrders as $order): ?>
                    <tr>
                        <td><?php echo $order['id']; ?></td>
                        <td><a href="/event.php?id=<?php echo $order['event_id']; ?>"><?php echo htmlspecialchars($order['event_title']); ?></a></td>
                        <td><?php echo date('d.m.Y H:i', strtotime($order['event_date'])); ?></td>
                        <td><?php echo $order['tickets_count']; ?></td>
                        <td><?php echo number_format($order['total_price'], 0, '.', ' '); ?> ₽</td>
                        <td>
                            <span class="badge bg-<?php echo $order['status'] === 'completed' ? 'success' : ($order['status'] === 'pending' ? 'warning' : 'secondary'); ?>">
                                <?php echo ucfirst($order['status']); ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info">
            You haven't placed any orders yet. <a href="/index.php">Browse events</a> to book tickets.
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>
