<?php
require_once '../config.php';

if(!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

// Build query
$where = "role = 'customer'";
if($search) {
    $where .= " AND (full_name LIKE '%$search%' OR email LIKE '%$search%' OR username LIKE '%$search%')";
}

// Get customers
$customers_query = "SELECT u.*, 
                   COUNT(DISTINCT o.id) as total_orders,
                   SUM(CASE WHEN o.payment_status = 'paid' THEN o.total_amount ELSE 0 END) as total_spent
                   FROM users u
                   LEFT JOIN orders o ON u.id = o.user_id
                   WHERE $where
                   GROUP BY u.id
                   ORDER BY u.created_at DESC";
$customers_result = $conn->query($customers_query);

// Statistics
$total_customers = "SELECT COUNT(*) as count FROM users WHERE role = 'customer'";
$total = $conn->query($total_customers)->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pelanggan - Admin <?php echo SITE_NAME; ?></title>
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
            <div class="collapse navbar-collapse">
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
                    <h1 class="h2">Kelola Pelanggan</h1>
                </div>

                <!-- Statistics -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="text-muted">Total Pelanggan</h6>
                                <h3><?php echo $total; ?></h3>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Search -->
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" action="" class="row g-3">
                            <div class="col-md-10">
                                <input type="text" name="search" class="form-control" placeholder="Cari pelanggan..." value="<?php echo $search; ?>">
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-search me-2"></i>Cari
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Customers List -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Daftar Pelanggan</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nama</th>
                                        <th>Email</th>
                                        <th>HP</th>
                                        <th>Total Pesanan</th>
                                        <th>Total Belanja</th>
                                        <th>Terdaftar</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if($customers_result->num_rows > 0): ?>
                                        <?php while($customer = $customers_result->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo $customer['id']; ?></td>
                                            <td>
                                                <strong><?php echo $customer['full_name']; ?></strong><br>
                                                <small class="text-muted">@<?php echo $customer['username']; ?></small>
                                            </td>
                                            <td><?php echo $customer['email']; ?></td>
                                            <td><?php echo $customer['phone'] ?: '-'; ?></td>
                                            <td>
                                                <span class="badge bg-primary"><?php echo $customer['total_orders']; ?> pesanan</span>
                                            </td>
                                            <td><strong><?php echo formatRupiah($customer['total_spent']); ?></strong></td>
                                            <td><?php echo date('d M Y', strtotime($customer['created_at'])); ?></td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-info text-white" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#customerModal<?php echo $customer['id']; ?>">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </td>
                                        </tr>

                                        <!-- Customer Detail Modal -->
                                        <div class="modal fade" id="customerModal<?php echo $customer['id']; ?>" tabindex="-1">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Detail Pelanggan</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="row mb-3">
                                                            <div class="col-md-6">
                                                                <h6>Informasi Pribadi</h6>
                                                                <p class="mb-1"><strong>Nama:</strong> <?php echo $customer['full_name']; ?></p>
                                                                <p class="mb-1"><strong>Username:</strong> <?php echo $customer['username']; ?></p>
                                                                <p class="mb-1"><strong>Email:</strong> <?php echo $customer['email']; ?></p>
                                                                <p class="mb-1"><strong>HP:</strong> <?php echo $customer['phone'] ?: '-'; ?></p>
                                                                <p class="mb-1"><strong>Alamat:</strong> <?php echo $customer['address'] ?: '-'; ?></p>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <h6>Statistik</h6>
                                                                <p class="mb-1"><strong>Total Pesanan:</strong> <?php echo $customer['total_orders']; ?></p>
                                                                <p class="mb-1"><strong>Total Belanja:</strong> <?php echo formatRupiah($customer['total_spent']); ?></p>
                                                                <p class="mb-1"><strong>Terdaftar:</strong> <?php echo date('d M Y', strtotime($customer['created_at'])); ?></p>
                                                            </div>
                                                        </div>

                                                        <?php
                                                        // Get recent orders
                                                        $recent_orders = "SELECT * FROM orders WHERE user_id = {$customer['id']} ORDER BY created_at DESC LIMIT 5";
                                                        $orders = $conn->query($recent_orders);
                                                        ?>

                                                        <h6 class="mb-3">Riwayat Pesanan Terbaru</h6>
                                                        <table class="table table-sm">
                                                            <thead>
                                                                <tr>
                                                                    <th>Order #</th>
                                                                    <th>Tanggal</th>
                                                                    <th>Total</th>
                                                                    <th>Status</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php if($orders->num_rows > 0): ?>
                                                                    <?php while($order = $orders->fetch_assoc()): ?>
                                                                    <tr>
                                                                        <td><?php echo $order['order_number']; ?></td>
                                                                        <td><?php echo date('d M Y', strtotime($order['created_at'])); ?></td>
                                                                        <td><?php echo formatRupiah($order['total_amount']); ?></td>
                                                                        <td><span class="badge bg-<?php echo $order['status'] == 'completed' ? 'success' : 'warning'; ?>"><?php echo $order['status']; ?></span></td>
                                                                    </tr>
                                                                    <?php endwhile; ?>
                                                                <?php else: ?>
                                                                    <tr>
                                                                        <td colspan="4" class="text-center">Belum ada pesanan</td>
                                                                    </tr>
                                                                <?php endif; ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="8" class="text-center">Tidak ada pelanggan</td>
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