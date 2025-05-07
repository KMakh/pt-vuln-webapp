<?php
class Order {
    private $db;
    
    public function __construct() {
        $this->db = Db::getInstance();
    }
    
    public function createOrder($userId, $eventId, $ticketsCount) {
        // Get event details to calculate total price
        $event = $this->db->fetch("SELECT price FROM events WHERE id = ?", [$eventId]);
        
        if (!$event) {
            return ['success' => false, 'message' => 'Event not found'];
        }
        
        $totalPrice = $event['price'] * $ticketsCount;
        
        try {
            $this->db->query(
                "INSERT INTO orders (user_id, event_id, tickets_count, total_price, status) 
                 VALUES (?, ?, ?, ?, 'pending')",
                [$userId, $eventId, $ticketsCount, $totalPrice]
            );
            
            $orderId = $this->db->lastInsertId();
            return [
                'success' => true, 
                'message' => 'Order created successfully', 
                'order_id' => $orderId
            ];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error creating order: ' . $e->getMessage()];
        }
    }
    
    public function getUserOrders($userId) {
        return $this->db->fetchAll(
            "SELECT o.*, e.title as event_title, e.date as event_date 
             FROM orders o
             JOIN events e ON o.event_id = e.id
             WHERE o.user_id = ?
             ORDER BY o.id DESC",
            [$userId]
        );
    }
    
    public function getOrderById($orderId) {
        return $this->db->fetch(
            "SELECT o.*, e.title as event_title, e.date as event_date, u.email 
             FROM orders o
             JOIN events e ON o.event_id = e.id
             JOIN users u ON o.user_id = u.id
             WHERE o.id = ?",
            [$orderId]
        );
    }
    
    public function updateOrderStatus($orderId, $status) {
        try {
            $this->db->query(
                "UPDATE orders SET status = ? WHERE id = ?",
                [$status, $orderId]
            );
            
            return ['success' => true, 'message' => 'Order status updated successfully'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error updating order: ' . $e->getMessage()];
        }
    }
    
    public function getAllOrders() {
        return $this->db->fetchAll(
            "SELECT o.*, e.title as event_title, u.email as user_email
             FROM orders o
             JOIN events e ON o.event_id = e.id
             JOIN users u ON o.user_id = u.id
             ORDER BY o.id DESC"
        );
    }
}
?>
