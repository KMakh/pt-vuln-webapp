<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../src/Db.php';
require_once __DIR__ . '/../../src/Auth.php';
require_once __DIR__ . '/../../src/Event.php';
require_once __DIR__ . '/../../src/Order.php';

$pageTitle = 'Admin Dashboard';
$auth = Auth::getInstance();

// Check if user is logged in and is an admin
if (!$auth->isLoggedIn() || !$auth->isAdmin()) {
    header('Location: ' . SITE_URL . '/login.php');
    exit;
}

$eventManager = new Event();
$orderManager = new Order();

// Get all events
$events = $eventManager->getAllEvents();

// Get all orders
$orders = $orderManager->getAllOrders();

include __DIR__ . '/../../templates/header.php';
?>

<div class="container">
    <h1 class="mb-4">Admin Dashboard</h1>
    
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="m-0">Events Management</h5>
                    <a href="<?php echo SITE_URL; ?>/admin/add_event.php" class="btn btn-sm btn-primary">Add New Event</a>
                </div>
                <div class="card-body">
                    <p>Total Events: <strong><?php echo count($events); ?></strong></p>
                    <a href="#events-section" class="btn btn-outline-primary">Manage Events</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="m-0">Orders Statistics</h5>
                </div>
                <div class="card-body">
                    <p>Total Orders: <strong><?php echo count($orders); ?></strong></p>
                    <a href="#orders-section" class="btn btn-outline-primary">View Orders</a>
                </div>
            </div>
        </div>
    </div>
    
    <div id="events-section" class="mb-5">
        <h2>Events List</h2>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Date</th>
                        <th>Location</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($events as $event): ?>
                    <tr>
                        <td><?php echo $event['id']; ?></td>
                        <td><?php echo htmlspecialchars($event['title']); ?></td>
                        <td><?php echo date('d.m.Y H:i', strtotime($event['date'])); ?></td>
                        <td><?php echo htmlspecialchars($event['location']); ?></td>
                        <td><?php echo number_format($event['price'], 0, '.', ' '); ?> ₽</td>
                        <td>
                            <a href="<?php echo SITE_URL; ?>/event.php?id=<?php echo $event['id']; ?>" class="btn btn-sm btn-info">View</a>
                            <a href="<?php echo SITE_URL; ?>/admin/edit_event.php?id=<?php echo $event['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <div id="orders-section">
        <h2>Recent Orders</h2>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Event</th>
                        <th>Tickets</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><?php echo $order['id']; ?></td>
                        <td><?php echo htmlspecialchars($order['user_email']); ?></td>
                        <td><?php echo htmlspecialchars($order['event_title']); ?></td>
                        <td><?php echo $order['tickets_count']; ?></td>
                        <td><?php echo number_format($order['total_price'], 0, '.', ' '); ?> ₽</td>
                        <td>
                            <span class="badge bg-<?php echo $order['status'] === 'completed' ? 'success' : ($order['status'] === 'pending' ? 'warning' : 'secondary'); ?>">
                                <?php echo ucfirst($order['status']); ?>
                            </span>
                        </td>
                        <td>
                            <div class="btn-group">
                                <button type="button" class="btn btn-sm btn-primary dropdown-toggle" data-bs-toggle="dropdown">
                                    Update Status
                                </button>
                                <ul class="dropdown-menu">
                                    <li>
                                        <form method="post" action="<?php echo SITE_URL; ?>/admin/update_order_status.php">
                                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                            <input type="hidden" name="status" value="completed">
                                            <button type="submit" class="dropdown-item">Completed</button>
                                        </form>
                                    </li>
                                    <li>
                                        <form method="post" action="<?php echo SITE_URL; ?>/admin/update_order_status.php">
                                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                            <input type="hidden" name="status" value="pending">
                                            <button type="submit" class="dropdown-item">Pending</button>
                                        </form>
                                    </li>
                                    <li>
                                        <form method="post" action="<?php echo SITE_URL; ?>/admin/update_order_status.php">
                                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                            <input type="hidden" name="status" value="cancelled">
                                            <button type="submit" class="dropdown-item">Cancelled</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../templates/footer.php'; ?>
