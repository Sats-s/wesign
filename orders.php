<?php
require_once 'config.php';

if(!isLoggedIn()) {
    redirect('login.php');
}

$user_id = getUserId();

// Get orders
$orders_query = "SELECT o.*, 
                 COUNT(oi.id) as item_count,
                 p.status as payment_status
                 FROM orders o
                 LEFT JOIN order_items oi ON o.id = oi.order_id
                 LEFT JOIN payments p ON o.id = p.order_id
                 WHERE o.user_id = $user_id
                 GROUP BY o.id
                 ORDER BY o.created_at DESC";
$orders_result = $conn->query($orders_query);

$status_badges = [
    'pending' => 'warning',
    'processing' => 'info',
    'completed' => 'success',
    'cancelled' => 'danger'
];

$payment_badges = [
    'unpaid' => 'danger',
    'paid' => 'success',
    'failed' => 'dark'
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container py-5">
        <h1 class="mb-4"><i class="fas fa-shopping-bag me-2"></i>Riwayat Pesanan</h1>

        <?php if($orders_result->num_rows > 0): ?>
        <div class="row g-4">
            <?php while($order = $orders_result->fetch_assoc()): ?>
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-3">
                                <h6 class="mb-1">Nomor Pesanan</h6>
                                <p class="mb-0"><strong><?php echo $order['order_number']; ?></strong></p>
                                <small class="text-muted">
                                    <i class="fas fa-calendar me-1"></i>
                                    <?php echo date('d M Y', strtotime($order['created_at'])); ?>
                                </small>
                            </div>
                            
                            <div class="col-md-2">
                                <h6 class="mb-1">Total</h6>
                                <p class="mb-0 text-primary"><strong><?php echo formatRupiah($order['total_amount']); ?></strong></p>
                                <small class="text-muted"><?php echo $order['item_count']; ?> item</small>
                            </div>
                            
                            <div class="col-md-2">
                                <h6 class="mb-1">Status Pesanan</h6>
                                <span class="badge bg-<?php echo $status_badges[$order['status']]; ?>">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                            </div>
                            
                            <div class="col-md-2">
                                <h6 class="mb-1">Pembayaran</h6>
                                <span class="badge bg-<?php echo $payment_badges[$order['payment_status']]; ?>">
                                    <?php echo ucfirst($order['payment_status']); ?>
                                </span>
                            </div>
                            
                            <div class="col-md-3 text-end">
                                <a href="order_detail.php?id=<?php echo $order['order_number']; ?>" class="btn btn-outline-primary btn-sm mb-2">
                                    <i class="fas fa-eye me-1"></i>Detail
                                </a>
                                
                                <?php if($order['payment_status'] == 'unpaid'): ?>
                                <a href="payment.php?order=<?php echo $order['order_number']; ?>" class="btn btn-success btn-sm mb-2">
                                    <i class="fas fa-credit-card me-1"></i>Bayar
                                </a>
                                <?php endif; ?>
                                
                                <?php if($order['status'] == 'pending'): ?>
                                <button class="btn btn-danger btn-sm mb-2" onclick="cancelOrder('<?php echo $order['order_number']; ?>')">
                                    <i class="fas fa-times me-1"></i>Batalkan
                                </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-5">
            <i class="fas fa-shopping-bag fa-5x text-muted mb-4"></i>
            <h3>Belum Ada Pesanan</h3>
            <p class="text-muted mb-4">Anda belum memiliki riwayat pesanan</p>
            <a href="catalog.php" class="btn btn-primary">
                <i class="fas fa-shopping-cart me-2"></i>Mulai Belanja
            </a>
        </div>
        <?php endif; ?>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function cancelOrder(orderNumber) {
            if(confirm('Apakah Anda yakin ingin membatalkan pesanan ini?')) {
                window.location.href = 'cancel_order.php?order=' + orderNumber;
            }
        }
    </script>
</body>
</html>