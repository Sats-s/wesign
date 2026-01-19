<?php
require_once '../config.php';

if(!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

$message = '';

// Handle status update
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $order_id = (int)$_POST['order_id'];
    $status = sanitize($_POST['status']);
    $payment_status = sanitize($_POST['payment_status']);
    
    $update_query = "UPDATE orders SET status = '$status' WHERE id = $order_id";
    $conn->query($update_query);
    
    $update_payment = "UPDATE payments SET status = '$payment_status' WHERE order_id = $order_id";
    $conn->query($update_payment);
    
    $message = '<div class="alert alert-success">Status pesanan berhasil diupdate!</div>';
}

// Get filter
$status_filter = isset($_GET['status']) ? sanitize($_GET['status']) : '';
$payment_filter = isset($_GET['payment']) ? sanitize($_GET['payment']) : '';
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

// Build query
$where = ["1=1"];
if($status_filter) {
    $where[] = "o.status = '$status_filter'";
}
if($payment_filter) {
    $where[] = "o.payment_status = '$payment_filter'";
}
if($search) {
    $where[] = "(o.order_number LIKE '%$search%' OR u.full_name LIKE '%$search%' OR u.email LIKE '%$search%')";
}
$where_clause = implode(' AND ', $where);

// Get orders
$orders_query = "SELECT o.*, u.full_name, u.email, u.phone,
                 COUNT(oi.id) as item_count,
                 p.status as payment_status
                 FROM orders o
                 JOIN users u ON o.user_id = u.id
                 LEFT JOIN order_items oi ON o.id = oi.order_id
                 LEFT JOIN payments p ON o.id = p.order_id
                 WHERE $where_clause
                 GROUP BY o.id
                 ORDER BY o.created_at DESC";
$orders_result = $conn->query($orders_query);

// Get statistics
$total_orders = "SELECT COUNT(*) as count FROM orders";
$total = $conn->query($total_orders)->fetch_assoc()['count'];

$pending_orders = "SELECT COUNT(*) as count FROM orders WHERE status = 'pending'";
$pending = $conn->query($pending_orders)->fetch_assoc()['count'];

$completed_orders = "SELECT COUNT(*) as count FROM orders WHERE status = 'completed'";
$completed = $conn->query($completed_orders)->fetch_assoc()['count'];

$unpaid_orders = "SELECT COUNT(*) as count FROM orders WHERE payment_status = 'unpaid'";
$unpaid = $conn->query($unpaid_orders)->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesanan - Admin <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-tachometer-alt me-2"></i>Admin Panel
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="../index.php"><i class="fas fa-home me-1"></i>Ke Website</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../logout.php"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block bg-light sidebar">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="products.php">
                                <i class="fas fa-box me-2"></i>Produk
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="orders.php">
                                <i class="fas fa-shopping-bag me-2"></i>Pesanan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="customers.php">
                                <i class="fas fa-users me-2"></i>Pelanggan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="categories.php">
                                <i class="fas fa-tags me-2"></i>Kategori
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="team.php">
                                <i class="fas fa-user-friends me-2"></i>Tim
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="messages.php">
                                <i class="fas fa-envelope me-2"></i>Pesan
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Kelola Pesanan</h1>
                </div>

                <?php echo $message; ?>

                <!-- Statistics -->
                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="text-muted">Total Pesanan</h6>
                                <h3><?php echo $total; ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-warning">
                            <div class="card-body">
                                <h6 class="text-muted">Pending</h6>
                                <h3 class="text-warning"><?php echo $pending; ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-success">
                            <div class="card-body">
                                <h6 class="text-muted">Selesai</h6>
                                <h3 class="text-success"><?php echo $completed; ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-danger">
                            <div class="card-body">
                                <h6 class="text-muted">Belum Bayar</h6>
                                <h3 class="text-danger"><?php echo $unpaid; ?></h3>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filters -->
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" action="" class="row g-3">
                            <div class="col-md-4">
                                <input type="text" name="search" class="form-control" placeholder="Cari order / pelanggan..." value="<?php echo $search; ?>">
                            </div>
                            <div class="col-md-3">
                                <select name="status" class="form-select">
                                    <option value="">Semua Status</option>
                                    <option value="pending" <?php echo $status_filter == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="processing" <?php echo $status_filter == 'processing' ? 'selected' : ''; ?>>Processing</option>
                                    <option value="completed" <?php echo $status_filter == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                    <option value="cancelled" <?php echo $status_filter == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select name="payment" class="form-select">
                                    <option value="">Semua Pembayaran</option>
                                    <option value="unpaid" <?php echo $payment_filter == 'unpaid' ? 'selected' : ''; ?>>Belum Bayar</option>
                                    <option value="paid" <?php echo $payment_filter == 'paid' ? 'selected' : ''; ?>>Sudah Bayar</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-filter me-2"></i>Filter
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Orders List -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Daftar Pesanan</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Order #</th>
                                        <th>Pelanggan</th>
                                        <th>Items</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Pembayaran</th>
                                        <th>Tanggal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if($orders_result->num_rows > 0): ?>
                                        <?php while($order = $orders_result->fetch_assoc()): ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo $order['order_number']; ?></strong><br>
                                                <small class="text-muted"><?php echo $order['payment_method']; ?></small>
                                            </td>
                                            <td>
                                                <?php echo $order['full_name']; ?><br>
                                                <small class="text-muted"><?php echo $order['email']; ?></small>
                                            </td>
                                            <td><?php echo $order['item_count']; ?> item</td>
                                            <td><strong><?php echo formatRupiah($order['total_amount']); ?></strong></td>
                                            <td>
                                                <span class="badge bg-<?php 
                                                    echo $order['status'] == 'completed' ? 'success' : 
                                                        ($order['status'] == 'cancelled' ? 'danger' : 
                                                        ($order['status'] == 'processing' ? 'info' : 'warning')); 
                                                ?>">
                                                    <?php echo ucfirst($order['status']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-<?php echo $order['payment_status'] == 'paid' ? 'success' : 'danger'; ?>">
                                                    <?php echo $order['payment_status'] == 'paid' ? 'Paid' : 'Unpaid'; ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('d M Y', strtotime($order['created_at'])); ?></td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-primary" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#orderModal<?php echo $order['id']; ?>">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </td>
                                        </tr>

                                        <!-- Order Detail Modal -->
                                        <div class="modal fade" id="orderModal<?php echo $order['id']; ?>" tabindex="-1">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Detail Pesanan - <?php echo $order['order_number']; ?></h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="row mb-3">
                                                            <div class="col-md-6">
                                                                <h6>Informasi Pelanggan</h6>
                                                                <p class="mb-1"><strong>Nama:</strong> <?php echo $order['full_name']; ?></p>
                                                                <p class="mb-1"><strong>Email:</strong> <?php echo $order['email']; ?></p>
                                                                <p class="mb-1"><strong>HP:</strong> <?php echo $order['phone']; ?></p>
                                                                <p class="mb-1"><strong>Alamat:</strong> <?php echo $order['shipping_address']; ?></p>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <h6>Informasi Pesanan</h6>
                                                                <p class="mb-1"><strong>Order #:</strong> <?php echo $order['order_number']; ?></p>
                                                                <p class="mb-1"><strong>Tanggal:</strong> <?php echo date('d M Y H:i', strtotime($order['created_at'])); ?></p>
                                                                <p class="mb-1"><strong>Total:</strong> <?php echo formatRupiah($order['total_amount']); ?></p>
                                                                <p class="mb-1"><strong>Metode:</strong> <?php echo strtoupper($order['payment_method']); ?></p>
                                                            </div>
                                                        </div>

                                                        <?php
                                                        // Get order items
                                                        $items_query = "SELECT oi.*, p.name, p.image 
                                                                       FROM order_items oi 
                                                                       JOIN products p ON oi.product_id = p.id 
                                                                       WHERE oi.order_id = {$order['id']}";
                                                        $items_result = $conn->query($items_query);
                                                        ?>

                                                        <h6 class="mb-3">Item Pesanan</h6>
                                                        <table class="table table-sm">
                                                            <thead>
                                                                <tr>
                                                                    <th>Produk</th>
                                                                    <th>Harga</th>
                                                                    <th>Qty</th>
                                                                    <th>Subtotal</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php while($item = $items_result->fetch_assoc()): ?>
                                                                <tr>
                                                                    <td><?php echo $item['name']; ?></td>
                                                                    <td><?php echo formatRupiah($item['price']); ?></td>
                                                                    <td><?php echo $item['quantity']; ?></td>
                                                                    <td><?php echo formatRupiah($item['subtotal']); ?></td>
                                                                </tr>
                                                                <?php endwhile; ?>
                                                            </tbody>
                                                        </table>

                                                        <?php if($order['notes']): ?>
                                                        <div class="alert alert-info">
                                                            <strong>Catatan:</strong> <?php echo $order['notes']; ?>
                                                        </div>
                                                        <?php endif; ?>

                                                        <form method="POST" action="">
                                                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                                            <div class="row g-3">
                                                                <div class="col-md-6">
                                                                    <label class="form-label">Status Pesanan</label>
                                                                    <select name="status" class="form-select" required>
                                                                        <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                                        <option value="processing" <?php echo $order['status'] == 'processing' ? 'selected' : ''; ?>>Processing</option>
                                                                        <option value="completed" <?php echo $order['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                                                        <option value="cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <label class="form-label">Status Pembayaran</label>
                                                                    <select name="payment_status" class="form-select" required>
                                                                        <option value="pending" <?php echo $order['payment_status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                                        <option value="success" <?php echo $order['payment_status'] == 'success' ? 'selected' : ''; ?>>Success</option>
                                                                        <option value="failed" <?php echo $order['payment_status'] == 'failed' ? 'selected' : ''; ?>>Failed</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <button type="submit" name="update_status" class="btn btn-success mt-3">
                                                                <i class="fas fa-save me-2"></i>Update Status
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="8" class="text-center">Tidak ada pesanan</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/main.js"></script>
</body>
</html>