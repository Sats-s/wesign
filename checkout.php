<?php
require_once 'config.php';

if(!isLoggedIn()) {
    redirect('login.php');
}

$user_id = getUserId();

// Check if cart is empty
$cart_check = "SELECT COUNT(*) as count FROM cart WHERE user_id = $user_id";
$cart_count = $conn->query($cart_check)->fetch_assoc()['count'];

if($cart_count == 0) {
    redirect('cart.php');
}

// Get cart items with total
$cart_query = "SELECT c.*, p.name, p.price, p.stock 
              FROM cart c 
              JOIN products p ON c.product_id = p.id 
              WHERE c.user_id = $user_id";
$cart_result = $conn->query($cart_query);

$total = 0;
$cart_items = [];
while($item = $cart_result->fetch_assoc()) {
    $total += $item['price'] * $item['quantity'];
    $cart_items[] = $item;
}

// Get user info
$user_query = "SELECT * FROM users WHERE id = $user_id";
$user = $conn->query($user_query)->fetch_assoc();

// Handle order submission
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['place_order'])) {
    $shipping_address = sanitize($_POST['shipping_address']);
    $payment_method = sanitize($_POST['payment_method']);
    $notes = sanitize($_POST['notes'] ?? '');
    
    // Generate order number
    $order_number = generateOrderNumber();
    
    // Create order
    $order_query = "INSERT INTO orders (user_id, order_number, total_amount, payment_method, shipping_address, notes) 
                   VALUES ($user_id, '$order_number', $total, '$payment_method', '$shipping_address', '$notes')";
    
    if($conn->query($order_query)) {
        $order_id = $conn->insert_id;
        
        // Insert order items
        foreach($cart_items as $item) {
            $subtotal = $item['price'] * $item['quantity'];
            $item_query = "INSERT INTO order_items (order_id, product_id, quantity, price, subtotal, notes) 
                          VALUES ($order_id, {$item['product_id']}, {$item['quantity']}, {$item['price']}, $subtotal, '{$item['notes']}')";
            $conn->query($item_query);
            
            // Update stock
            $update_stock = "UPDATE products SET stock = stock - {$item['quantity']} WHERE id = {$item['product_id']}";
            $conn->query($update_stock);
        }
        
        // Create payment record
        $payment_query = "INSERT INTO payments (order_id, payment_method, amount) 
                         VALUES ($order_id, '$payment_method', $total)";
        $conn->query($payment_query);
        
        // Clear cart
        $clear_cart = "DELETE FROM cart WHERE user_id = $user_id";
        $conn->query($clear_cart);
        
        // Redirect to payment page
        redirect("payment.php?order=$order_number");
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container py-5">
        <h1 class="mb-4"><i class="fas fa-credit-card me-2"></i>Checkout</h1>

        <form method="POST" action="">
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-user me-2"></i>Informasi Pembeli</h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Nama Lengkap</label>
                                    <input type="text" class="form-control" value="<?php echo $user['full_name']; ?>" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" value="<?php echo $user['email']; ?>" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Nomor HP</label>
                                    <input type="text" class="form-control" value="<?php echo $user['phone']; ?>" readonly>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-wallet me-2"></i>Metode Pembayaran</h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-check payment-option">
                                        <input class="form-check-input" type="radio" name="payment_method" value="dana" id="dana" required>
                                        <label class="form-check-label w-100" for="dana">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-mobile-alt fa-2x text-primary me-3"></i>
                                                <div>
                                                    <strong>E-Money</strong>
                                                    <p class="mb-0 small text-muted">Pembayaran via E-Money</p>
                                                </div>
                                            </div>
                                        </label>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-sticky-note me-2"></i>Catatan Pesanan (Opsional)</h5>
                        </div>
                        <div class="card-body">
                            <textarea name="notes" class="form-control" rows="3" placeholder="Tambahkan catatan untuk pesanan Anda..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card sticky-top" style="top: 20px;">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Ringkasan Pesanan</h5>
                        </div>
                        <div class="card-body">
                            <div class="order-summary">
                                <?php foreach($cart_items as $item): ?>
                                <div class="d-flex justify-content-between mb-2">
                                    <div>
                                        <small><?php echo $item['name']; ?></small><br>
                                        <small class="text-muted"><?php echo $item['quantity']; ?>x <?php echo formatRupiah($item['price']); ?></small>
                                    </div>
                                    <div class="text-end">
                                        <small><?php echo formatRupiah($item['price'] * $item['quantity']); ?></small>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            
                            <hr>
                            
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal</span>
                                <span><?php echo formatRupiah($total); ?></span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between mb-4">
                                <strong>Total Pembayaran</strong>
                                <strong class="text-primary h4"><?php echo formatRupiah($total); ?></strong>
                            </div>
                            
                            <button type="submit" name="place_order" class="btn btn-success w-100 btn-lg mb-2">
                                <i class="fas fa-check-circle me-2"></i>Buat Pesanan
                            </button>
                            <a href="cart.php" class="btn btn-outline-secondary w-100">
                                <i class="fas fa-arrow-left me-2"></i>Kembali ke Keranjang
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>