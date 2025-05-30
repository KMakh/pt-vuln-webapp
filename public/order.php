<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/Db.php';
require_once __DIR__ . '/../src/Auth.php';
require_once __DIR__ . '/../src/Event.php';
require_once __DIR__ . '/../src/Order.php';

$pageTitle = 'Мои заказы';
$auth = Auth::getInstance();

// Check if user is logged in
if (!$auth->isLoggedIn()) {
    header('Location: ' . SITE_URL . '/login.php');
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
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h1 class="mb-0"><i class="fa-solid fa-ticket-alt me-2"></i> Мои билеты</h1>
                </div>
            </div>
        </div>
    </div>

    <?php if (!empty($userOrders)): ?>
        <div class="row">
            <?php foreach ($userOrders as $order): ?>
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <span
                                    class="badge bg-<?php echo $order['status'] === 'completed' ? 'success' : ($order['status'] === 'pending' ? 'warning' : 'secondary'); ?> me-2">
                                    <?php echo $order['status'] === 'completed' ? 'Подтвержден' : ($order['status'] === 'pending' ? 'Ожидание' : 'Отменен'); ?>
                                </span>
                                Заказ #<?php echo $order['id']; ?>
                            </h5>
                            <small class="text-muted">
                                <?php echo date('d.m.Y', strtotime($order['created_at'] ?? 'now')); ?>
                            </small>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-3">
                                <h5 class="card-title"><?php echo htmlspecialchars($order['event_title']); ?></h5>
                                <h5 class="text-primary fw-bold">
                                    <?php echo number_format($order['total_price'], 0, '.', ' '); ?> ₽</h5>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fa-solid fa-calendar-alt text-primary me-2"></i>
                                        <span><?php echo date('d.m.Y', strtotime($order['event_date'])); ?></span>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <i class="fa-solid fa-clock text-primary me-2"></i>
                                        <span><?php echo date('H:i', strtotime($order['event_date'])); ?></span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fa-solid fa-ticket-alt text-primary me-2"></i>
                                        <span>Билеты: <?php echo $order['tickets_count']; ?> шт.</span>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <i class="fa-solid fa-money-bill-wave text-primary me-2"></i>
                                        <span>За билет:
                                            <?php echo number_format($order['total_price'] / $order['tickets_count'], 0, '.', ' '); ?>
                                            ₽</span>
                                    </div>
                                </div>
                            </div>
                            <div class="text-end mb-3">
                                <a href="<?php echo SITE_URL; ?>/order-details.php?id=<?php echo $order['id']; ?>"
                                    class="btn btn-outline-primary btn-sm">
                                    <i class="fa-solid fa-eye me-1"></i> Подробнее
                                </a>
                            </div>

                            <?php if ($order['status'] === 'completed'): ?>
                                <div class="alert alert-success mt-3 mb-0 d-flex align-items-center" role="alert">
                                    <i class="fa-solid fa-check-circle me-2 fs-5"></i>
                                    <div>
                                        Билеты подтверждены! Покажите этот экран на входе или распечатайте билет из письма.
                                    </div>
                                </div>
                            <?php elseif ($order['status'] === 'pending'): ?>
                                <div class="alert alert-warning mt-3 mb-0 d-flex align-items-center" role="alert">
                                    <i class="fa-solid fa-clock me-2 fs-5"></i>
                                    <div>
                                        Заказ обрабатывается. Ожидайте подтверждения в ближайшее время.
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-secondary mt-3 mb-0 d-flex align-items-center" role="alert">
                                    <i class="fa-solid fa-ban me-2 fs-5"></i>
                                    <div>
                                        Заказ отменен. Если вы не отменяли заказ, пожалуйста, свяжитесь с нами.
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="card-footer">
                            <a href="<?php echo SITE_URL; ?>/event.php?id=<?php echo $order['event_id']; ?>"
                                class="btn btn-primary btn-sm">
                                <i class="fa-solid fa-info-circle me-1"></i> О мероприятии
                            </a>

                            <?php if ($order['status'] === 'completed'): ?>
                                <button class="btn btn-outline-primary btn-sm float-end"
                                    onclick="alert('Здесь будет функционал скачивания билета')">
                                    <i class="fa-solid fa-download me-1"></i> Скачать билет
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fa-solid fa-ticket-alt fs-1 text-secondary mb-3"></i>
                        <h5 class="mb-3">У вас пока нет заказов</h5>
                        <p class="text-muted mb-4">Найдите интересующее вас мероприятие и закажите билеты</p>
                        <a href="<?php echo SITE_URL; ?>/index.php" class="btn btn-primary">
                            <i class="fa-solid fa-calendar-days me-2"></i> Просмотреть мероприятия
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>
