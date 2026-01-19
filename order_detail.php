<?php
require_once 'config.php';

if(!isLoggedIn()) {
    redirect('login.php');
}

$order_number = isset($_GET['id']) ? sanitize($_GET['id']) : '';
$user_id = getUserId();

// Get order details
$order_query = "SELECT o.*, p.status as payment_status, p.transaction_id 
               FROM orders o 
               LEFT JOIN payments p ON o.id = p.order_id 
               WHERE o.order_number = '$order_number' AND o.user_id = $user_id";
$order_result = $conn->query($order_query);

if($order_result->num_rows == 0) {
    redirect('orders.php');
}

$order = $order_result->fetch_assoc();

// Get order items
$items_query = "SELECT oi.*, p.name, p.image 
               FROM order_items oi 
               JOIN products p ON oi.product_id = p.id 
               WHERE oi.order_id = {$order['id']}";
$items_result = $conn->query($items_query);

$status_info = [
    'pending' => ['color' => 'warning', 'icon' => 'clock', 'text' => 'Menunggu Konfirmasi'],
    'processing' => ['color' => 'info', 'icon' => 'cog', 'text' => 'Sedang Diproses'],
    'completed' => ['color' => 'success', 'icon' => 'check-circle', 'text' => 'Selesai'],
    'cancelled' => ['color' => 'danger', 'icon' => 'times-circle', 'text' => 'Dibatalkan']
];

$current_status = $status_info[$order['status']] ?? $status_info['pending'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container py-5">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
                <li class="breadcrumb-item"><a href="orders.php">Pesanan Saya</a></li>
                <li class="breadcrumb-item active"><?php echo $order['order_number']; ?></li>
            </ol>
        </nav>

        <div class="row g-4">
            <div class="col-lg-8">
                <!-- Order Status -->
                <div class="card mb-4">
                    <div class="card-header bg-<?php echo $current_status['color']; ?> text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-<?php echo $current_status['icon']; ?> me-2"></i>
                            Status Pesanan: <?php echo $current_status['text']; ?>
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Nomor Pesanan:</strong></p>
                                <p class="text-muted"><?php echo $order['order_number']; ?></p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Tanggal Pesanan:</strong></p>
                                <p class="text-muted"><?php echo date('d M Y H:i', strtotime($order['created_at'])); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Metode Pembayaran:</strong></p>
                                <p class="text-muted"><?php echo strtoupper($order['payment_method']); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Status Pembayaran:</strong></p>
                                <span class="badge bg-<?php echo $order['payment_status'] == 'paid' || $order['payment_status'] == 'success' ? 'success' : 'warning'; ?>">
                                    <?php echo ucfirst($order['payment_status']); ?>
                                </span>
                            </div>
                        </div>

                        <!-- Order Timeline -->
                        <hr>
                        <h6 class="mb-3">Timeline Pesanan</h6>
                        <div class="timeline">
                            <div class="timeline-item <?php echo in_array($order['status'], ['pending', 'processing', 'completed']) ? 'active' : ''; ?>">
                                <i class="fas fa-shopping-cart"></i>
                                <span>Pesanan Dibuat</span>
                                <small><?php echo date('d M Y H:i', strtotime($order['created_at'])); ?></small>
                            </div>
                            <div class="timeline-item <?php echo in_array($order['status'], ['processing', 'completed']) ? 'active' : ''; ?>">
                                <i class="fas fa-cog"></i>
                                <span>Sedang Diproses</span>
                            </div>
                            <div class="timeline-item <?php echo $order['status'] == 'completed' ? 'active' : ''; ?>">
                                <i class="fas fa-check-circle"></i>
                                <span>Pesanan Selesai</span>
                                <?php if($order['status'] == 'completed'): ?>
                                <small><?php echo date('d M Y H:i', strtotime($order['updated_at'])); ?></small>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-box me-2"></i>Item Pesanan</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Produk</th>
                                        <th>Harga</th>
                                        <th>Jumlah</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($item = $items_result->fetch_assoc()): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="<?php echo UPLOAD_PATH . ($item['image'] ?? 'default.jpg'); ?>" 
                                                     alt="<?php echo $item['name']; ?>" 
                                                     style="width: 60px; height: 60px; object-fit: cover;" 
                                                     class="me-3 rounded">
                                                <div>
                                                    <h6 class="mb-0"><?php echo $item['name']; ?></h6>
                                                    <?php if($item['notes']): ?>
                                                    <small class="text-muted">
                                                        <i class="fas fa-sticky-note me-1"></i><?php echo $item['notes']; ?>
                                                    </small>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td><?php echo formatRupiah($item['price']); ?></td>
                                        <td><?php echo $item['quantity']; ?></td>
                                        <td><strong><?php echo formatRupiah($item['subtotal']); ?></strong></td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>


                <?php if($order['notes']): ?>
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-sticky-note me-2"></i>Catatan Pesanan</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-0"><?php echo nl2br($order['notes']); ?></p>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <div class="col-lg-4">
                <!-- Order Summary -->
                <div class="card mb-4" style="top: 20px;">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Ringkasan Pesanan</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <span><?php echo formatRupiah($order['total_amount']); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Ongkir</span>
                            <span>Rp 0</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Pajak</span>
                            <span>Rp 0</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <strong>Total</strong>
                            <strong class="text-primary h4"><?php echo formatRupiah($order['total_amount']); ?></strong>
                        </div>

                        <?php if($order['payment_status'] == 'unpaid'): ?>
                        <a href="payment.php?order=<?php echo $order['order_number']; ?>" class="btn btn-success w-100 mb-2">
                            <i class="fas fa-credit-card me-2"></i>Bayar Sekarang
                        </a>
                        <?php endif; ?>

                        <?php if($order['status'] == 'pending'): ?>
                        <a href="cancel_order.php?order=<?php echo $order['order_number']; ?>" 
                           class="btn btn-danger w-100 mb-2"
                           onclick="return confirm('Batalkan pesanan ini?')">
                            <i class="fas fa-times me-2"></i>Batalkan Pesanan
                        </a>
                        <?php endif; ?>

                        <a href="orders.php" class="btn btn-outline-secondary w-100">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>

                        <hr>

                        <button onclick="window.print()" class="btn btn-outline-primary w-100">
                            <i class="fas fa-print me-2"></i>Cetak Invoice
                        </button>
                    </div>
                </div>

                <!-- Help -->
                <div class="card">
                    <div class="card-body text-center">
                        <i class="fas fa-headset fa-3x text-primary mb-3"></i>
                        <h6>Butuh Bantuan?</h6>
                        <p class="text-muted small mb-3">Hubungi customer service kami</p>
                        <a href="https://wa.me/+6281325879648 target="_blank" class="btn btn-success btn-sm">
                            <i class="fab fa-whatsapp me-2"></i>Chat WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>

    <style>
        .timeline {
            position: relative;
            padding: 20px 0;
        }
        .timeline-item {
            position: relative;
            padding-left: 40px;
            margin-bottom: 30px;
            color: #94a3b8;
        }
        .timeline-item i {
            position: absolute;
            left: 0;
            top: 0;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
        }
        .timeline-item.active {
            color: #1e293b;
        }
        .timeline-item.active i {
            background: #2563eb;
            color: white;
        }
        .timeline-item span {
            display: block;
            font-weight: 600;
            margin-bottom: 5px;
        }
        .timeline-item small {
            display: block;
            font-size: 12px;
        }
        @media print {
            .navbar, footer, .btn, .sticky-top {
                display: none !important;
            }
        }
    </style>
</body>
</html>