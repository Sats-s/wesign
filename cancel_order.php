<?php
require_once 'config.php';

if(!isLoggedIn()) {
    redirect('login.php');
}

$order_number = isset($_GET['order']) ? sanitize($_GET['order']) : '';
$user_id = getUserId();

// Verify order belongs to user and can be cancelled
$order_query = "SELECT * FROM orders WHERE order_number = '$order_number' AND user_id = $user_id AND status = 'pending'";
$order_result = $conn->query($order_query);

if($order_result->num_rows == 0) {
    $_SESSION['error'] = 'Pesanan tidak dapat dibatalkan.';
    redirect('orders.php');
}

$order = $order_result->fetch_assoc();

// Get order items to restore stock
$items_query = "SELECT * FROM order_items WHERE order_id = {$order['id']}";
$items_result = $conn->query($items_query);

// Begin transaction
$conn->begin_transaction();

try {
    // Update order status
    $update_order = "UPDATE orders SET status = 'cancelled' WHERE id = {$order['id']}";
    $conn->query($update_order);
    
    // Restore stock for each item
    while($item = $items_result->fetch_assoc()) {
        $update_stock = "UPDATE products SET stock = stock + {$item['quantity']} WHERE id = {$item['product_id']}";
        $conn->query($update_stock);
    }
    
    // Commit transaction
    $conn->commit();
    
    $_SESSION['success'] = 'Pesanan berhasil dibatalkan.';
    redirect('orders.php');
    
} catch (Exception $e) {
    // Rollback on error
    $conn->rollback();
    $_SESSION['error'] = 'Gagal membatalkan pesanan.';
    redirect('orders.php');
}
?>