<?php
// filepath: c:\Users\herpe\PHP-non-binary-hack\public\order-details.php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/Db.php';
require_once __DIR__ . '/../src/Auth.php';
require_once __DIR__ . '/../src/Event.php';
require_once __DIR__ . '/../src/Order.php';

$pageTitle = 'Детали заказа';
$auth = Auth::getInstance();

// Check if user is logged in
if (!$auth->isLoggedIn()) {
    header('Location: ' . SITE_URL . '/login.php');
    exit;
}

$userId = $auth->getCurrentUserId();
$orderManager = new Order();

// IDOR vulnerability: No check if the order belongs to the current user
// Just directly fetching by ID allows any user to see any order details
$orderId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($orderId <= 0) {
    header('Location: ' . SITE_URL . '/order.php');
    exit;
}

// Vulnerable code: No validation if the order belongs to the current user
$order = $orderManager->getOrderById($orderId);

if (!$order) {
    $alertType = 'danger';
    $alertMessage = 'Order not found';
}

include __DIR__ . '/../templates/header.php';
?>

<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h1 class="mb-0"><i class="fa-solid fa-ticket-alt me-2"></i> Детали заказа
                        №<?php echo htmlspecialchars($orderId); ?></h1>
                </div>
            </div>
        </div>
    </div>

    <?php if (!empty($alertMessage)): ?>
        <div class="alert alert-<?php echo $alertType; ?>">
            <?php echo $alertMessage; ?>
        </div>
    <?php endif; ?>

    <?php if ($order): ?>
        <div class="row">
            <div class="col-12">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Информация о заказе</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-3 fw-bold">Номер заказа:</div>
                            <div class="col-md-9"><?php echo htmlspecialchars($order['id']); ?></div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-3 fw-bold">Событие:</div>
                            <div class="col-md-9"><?php echo htmlspecialchars($order['event_title']); ?></div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-3 fw-bold">Дата события:</div>
                            <div class="col-md-9">
                                <?php echo htmlspecialchars(date('d.m.Y H:i', strtotime($order['event_date']))); ?></div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-3 fw-bold">Пользователь:</div>
                            <div class="col-md-9"><?php echo htmlspecialchars($order['email']); ?></div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-3 fw-bold">Количество билетов:</div>
                            <div class="col-md-9"><?php echo htmlspecialchars($order['tickets_count']); ?></div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-3 fw-bold">Общая стоимость:</div>
                            <div class="col-md-9">
                                <?php echo htmlspecialchars(number_format($order['total_price'], 0, ',', ' ')); ?> руб.
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-3 fw-bold">Статус:</div>
                            <div class="col-md-9">
                                <?php if ($order['status'] == 'pending'): ?>
                                    <span class="badge bg-warning">Ожидает оплаты</span>
                                <?php elseif ($order['status'] == 'paid'): ?>
                                    <span class="badge bg-success">Оплачен</span>
                                <?php elseif ($order['status'] == 'cancelled'): ?>
                                    <span class="badge bg-danger">Отменен</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary"><?php echo htmlspecialchars($order['status']); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 text-end">
                        <a href="<?php echo SITE_URL; ?>/order.php" class="btn btn-secondary me-2">
                            <i class="fa-solid fa-arrow-left me-1"></i> Назад к списку заказов
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>
