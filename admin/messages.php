<?php
require_once '../config.php';

if(!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

$message = '';

// Handle delete
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $delete_query = "DELETE FROM contact_messages WHERE id = $id";
    if($conn->query($delete_query)) {
        $message = '<div class="alert alert-success">Pesan berhasil dihapus!</div>';
    } else {
        $message = '<div class="alert alert-danger">Gagal menghapus pesan.</div>';
    }
}

// Handle mark as read
if(isset($_GET['read'])) {
    $id = (int)$_GET['read'];
    $update_query = "UPDATE contact_messages SET status = 'read' WHERE id = $id";
    $conn->query($update_query);
    $message = '<div class="alert alert-success">Pesan ditandai sebagai sudah dibaca!</div>';
}

// Handle mark as replied
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['mark_replied'])) {
    $id = (int)$_POST['message_id'];
    $update_query = "UPDATE contact_messages SET status = 'replied' WHERE id = $id";
    if($conn->query($update_query)) {
        $message = '<div class="alert alert-success">Pesan ditandai sebagai sudah dibalas!</div>';
    }
}

// Get filter
$status_filter = isset($_GET['status']) ? sanitize($_GET['status']) : '';
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

// Build query
$where = ["1=1"];
if($status_filter) {
    $where[] = "status = '$status_filter'";
}
if($search) {
    $where[] = "(name LIKE '%$search%' OR email LIKE '%$search%' OR subject LIKE '%$search%' OR message LIKE '%$search%')";
}
$where_clause = implode(' AND ', $where);

// Get messages
$messages_query = "SELECT * FROM contact_messages 
                  WHERE $where_clause 
                  ORDER BY 
                    CASE status 
                      WHEN 'unread' THEN 1 
                      WHEN 'read' THEN 2 
                      WHEN 'replied' THEN 3 
                    END,
                    created_at DESC";
$messages_result = $conn->query($messages_query);

// Get statistics
$total_messages = "SELECT COUNT(*) as count FROM contact_messages";
$total = $conn->query($total_messages)->fetch_assoc()['count'];

$unread_messages = "SELECT COUNT(*) as count FROM contact_messages WHERE status = 'unread'";
$unread = $conn->query($unread_messages)->fetch_assoc()['count'];

$read_messages = "SELECT COUNT(*) as count FROM contact_messages WHERE status = 'read'";
$read = $conn->query($read_messages)->fetch_assoc()['count'];

$replied_messages = "SELECT COUNT(*) as count FROM contact_messages WHERE status = 'replied'";
$replied = $conn->query($replied_messages)->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Masuk - Admin <?php echo SITE_NAME; ?></title>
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
                    <h1 class="h2">
                        <i class="fas fa-envelope me-2"></i>Pesan Masuk
                        <?php if($unread > 0): ?>
                        <span class="badge bg-danger"><?php echo $unread; ?> baru</span>
                        <?php endif; ?>
                    </h1>
                </div>

                <?php echo $message; ?>

                <!-- Statistics -->
                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="text-muted">Total Pesan</h6>
                                <h3><?php echo $total; ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-danger">
                            <div class="card-body">
                                <h6 class="text-muted">Belum Dibaca</h6>
                                <h3 class="text-danger"><?php echo $unread; ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-info">
                            <div class="card-body">
                                <h6 class="text-muted">Sudah Dibaca</h6>
                                <h3 class="text-info"><?php echo $read; ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-success">
                            <div class="card-body">
                                <h6 class="text-muted">Sudah Dibalas</h6>
                                <h3 class="text-success"><?php echo $replied; ?></h3>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filters -->
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" action="" class="row g-3">
                            <div class="col-md-6">
                                <input type="text" name="search" class="form-control" placeholder="Cari pesan..." value="<?php echo $search; ?>">
                            </div>
                            <div class="col-md-4">
                                <select name="status" class="form-select">
                                    <option value="">Semua Status</option>
                                    <option value="unread" <?php echo $status_filter == 'unread' ? 'selected' : ''; ?>>Belum Dibaca</option>
                                    <option value="read" <?php echo $status_filter == 'read' ? 'selected' : ''; ?>>Sudah Dibaca</option>
                                    <option value="replied" <?php echo $status_filter == 'replied' ? 'selected' : ''; ?>>Sudah Dibalas</option>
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

                <!-- Messages List -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Daftar Pesan</h5>
                    </div>
                    <div class="card-body">
                        <?php if($messages_result->num_rows > 0): ?>
                            <div class="list-group">
                                <?php while($msg = $messages_result->fetch_assoc()): ?>
                                <div class="list-group-item <?php echo $msg['status'] == 'unread' ? 'bg-light' : ''; ?>">
                                    <div class="d-flex w-100 justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <div class="d-flex align-items-center mb-2">
                                                <h6 class="mb-0 me-3">
                                                    <?php if($msg['status'] == 'unread'): ?>
                                                    <i class="fas fa-envelope text-danger me-2"></i>
                                                    <?php else: ?>
                                                    <i class="fas fa-envelope-open text-muted me-2"></i>
                                                    <?php endif; ?>
                                                    <?php echo $msg['name']; ?>
                                                </h6>
                                                <span class="badge bg-<?php 
                                                    echo $msg['status'] == 'unread' ? 'danger' : 
                                                        ($msg['status'] == 'replied' ? 'success' : 'info'); 
                                                ?>">
                                                    <?php 
                                                        echo $msg['status'] == 'unread' ? 'Baru' : 
                                                            ($msg['status'] == 'replied' ? 'Dibalas' : 'Dibaca'); 
                                                    ?>
                                                </span>
                                            </div>
                                            
                                            <p class="mb-1">
                                                <i class="fas fa-tag me-2 text-primary"></i>
                                                <strong>Subjek:</strong> <?php echo $msg['subject']; ?>
                                            </p>
                                            
                                            <p class="mb-1 text-muted">
                                                <i class="fas fa-envelope me-2"></i><?php echo $msg['email']; ?>
                                                <?php if($msg['phone']): ?>
                                                <i class="fas fa-phone ms-3 me-2"></i><?php echo $msg['phone']; ?>
                                                <?php endif; ?>
                                            </p>
                                            
                                            <p class="mb-2"><?php echo nl2br(substr($msg['message'], 0, 150)); ?>
                                                <?php if(strlen($msg['message']) > 150): ?>
                                                ... <a href="#" data-bs-toggle="modal" data-bs-target="#messageModal<?php echo $msg['id']; ?>">Baca selengkapnya</a>
                                                <?php endif; ?>
                                            </p>
                                            
                                            <small class="text-muted">
                                                <i class="fas fa-clock me-1"></i>
                                                <?php echo date('d M Y, H:i', strtotime($msg['created_at'])); ?>
                                            </small>
                                        </div>
                                        
                                        <div class="ms-3">
                                            <div class="btn-group-vertical">
                                                <?php if($msg['status'] == 'unread'): ?>
                                                <a href="?read=<?php echo $msg['id']; ?>" class="btn btn-sm btn-info text-white mb-1" title="Tandai Dibaca">
                                                    <i class="fas fa-check"></i>
                                                </a>
                                                <?php endif; ?>
                                                
                                                <button type="button" class="btn btn-sm btn-primary mb-1" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#messageModal<?php echo $msg['id']; ?>"
                                                        title="Lihat Detail">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                
                                                <a href="mailto:<?php echo $msg['email']; ?>?subject=Re: <?php echo urlencode($msg['subject']); ?>" 
                                                   class="btn btn-sm btn-success mb-1"
                                                   title="Balas via Email">
                                                    <i class="fas fa-reply"></i>
                                                </a>
                                                
                                                <a href="?delete=<?php echo $msg['id']; ?>" 
                                                   class="btn btn-sm btn-danger" 
                                                   onclick="return confirm('Hapus pesan ini?')"
                                                   title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Message Detail Modal -->
                                <div class="modal fade" id="messageModal<?php echo $msg['id']; ?>" tabindex="-1">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Detail Pesan</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <strong>Dari:</strong> <?php echo $msg['name']; ?>
                                                </div>
                                                <div class="mb-3">
                                                    <strong>Email:</strong> 
                                                    <a href="mailto:<?php echo $msg['email']; ?>"><?php echo $msg['email']; ?></a>
                                                </div>
                                                <?php if($msg['phone']): ?>
                                                <div class="mb-3">
                                                    <strong>HP:</strong> 
                                                    <a href="tel:<?php echo $msg['phone']; ?>"><?php echo $msg['phone']; ?></a>
                                                    <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $msg['phone']); ?>" 
                                                       class="btn btn-sm btn-success ms-2" target="_blank">
                                                        <i class="fab fa-whatsapp me-1"></i>WhatsApp
                                                    </a>
                                                </div>
                                                <?php endif; ?>
                                                <div class="mb-3">
                                                    <strong>Subjek:</strong> <?php echo $msg['subject']; ?>
                                                </div>
                                                <div class="mb-3">
                                                    <strong>Tanggal:</strong> <?php echo date('d M Y, H:i', strtotime($msg['created_at'])); ?>
                                                </div>
                                                <hr>
                                                <div class="mb-3">
                                                    <strong>Pesan:</strong>
                                                    <div class="border rounded p-3 mt-2 bg-light">
                                                        <?php echo nl2br($msg['message']); ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <form method="POST" action="" class="d-inline">
                                                    <input type="hidden" name="message_id" value="<?php echo $msg['id']; ?>">
                                                    <button type="submit" name="mark_replied" class="btn btn-success">
                                                        <i class="fas fa-check me-2"></i>Tandai Sudah Dibalas
                                                    </button>
                                                </form>
                                                <a href="mailto:<?php echo $msg['email']; ?>?subject=Re: <?php echo urlencode($msg['subject']); ?>" 
                                                   class="btn btn-primary">
                                                    <i class="fas fa-reply me-2"></i>Balas via Email
                                                </a>
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endwhile; ?>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info text-center">
                                <i class="fas fa-inbox fa-3x mb-3"></i>
                                <h5>Tidak ada pesan</h5>
                                <p class="mb-0">Belum ada pesan masuk dari pelanggan</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/main.js"></script>
</body>
</html>