<?php
require_once 'config.php';

if(!isLoggedIn()) {
    redirect('login.php');
}

$user_id = getUserId();
$message = '';

// Handle profile update
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $full_name = sanitize($_POST['full_name']);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);
    
    $update_query = "UPDATE users SET full_name = '$full_name', phone = '$phone', address = '$address' WHERE id = $user_id";
    
    if($conn->query($update_query)) {
        $_SESSION['full_name'] = $full_name;
        $message = '<div class="alert alert-success">Profil berhasil diupdate!</div>';
    } else {
        $message = '<div class="alert alert-danger">Gagal mengupdate profil.</div>';
    }
}

// Handle password change
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Get current password from DB
    $user_query = "SELECT password FROM users WHERE id = $user_id";
    $user = $conn->query($user_query)->fetch_assoc();
    
    if(!password_verify($current_password, $user['password'])) {
        $message = '<div class="alert alert-danger">Password lama salah!</div>';
    } elseif($new_password !== $confirm_password) {
        $message = '<div class="alert alert-danger">Password baru tidak cocok!</div>';
    } elseif(strlen($new_password) < 6) {
        $message = '<div class="alert alert-danger">Password minimal 6 karakter!</div>';
    } else {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $update_password = "UPDATE users SET password = '$hashed_password' WHERE id = $user_id";
        
        if($conn->query($update_password)) {
            $message = '<div class="alert alert-success">Password berhasil diubah!</div>';
        } else {
            $message = '<div class="alert alert-danger">Gagal mengubah password.</div>';
        }
    }
}

// Get user data
$user_query = "SELECT * FROM users WHERE id = $user_id";
$user = $conn->query($user_query)->fetch_assoc();

// Get order statistics
$stats_query = "SELECT 
                COUNT(*) as total_orders,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_orders,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_orders
               FROM orders WHERE user_id = $user_id";
$stats = $conn->query($stats_query)->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container py-5">
        <?php echo $message; ?>
        
        <h1 class="mb-4"><i class="fas fa-user-circle me-2"></i>Profil Saya</h1>

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body text-center">
                        <div class="avatar-circle mb-3">
                            <i class="fas fa-user fa-5x text-primary"></i>
                        </div>
                        <h4><?php echo $user['full_name']; ?></h4>
                        <p class="text-muted"><?php echo $user['email']; ?></p>
                        <span class="badge bg-primary"><?php echo ucfirst($user['role']); ?></span>
                    </div>
                </div>

                <div class="card mt-4">
                    <div class="card-body">
                        <h6 class="mb-3">Statistik Pesanan</h6>
                        <div class="d-flex justify-content-between mb-2">
                            <span><i class="fas fa-shopping-bag me-2 text-primary"></i>Total Pesanan</span>
                            <strong><?php echo $stats['total_orders']; ?></strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span><i class="fas fa-check-circle me-2 text-success"></i>Selesai</span>
                            <strong><?php echo $stats['completed_orders']; ?></strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span><i class="fas fa-clock me-2 text-warning"></i>Pending</span>
                            <strong><?php echo $stats['pending_orders']; ?></strong>
                        </div>
                        
                        <hr>
                        
                        <a href="orders.php" class="btn btn-outline-primary w-100">
                            <i class="fas fa-history me-2"></i>Riwayat Pesanan
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Profil</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Username</label>
                                    <input type="text" class="form-control" value="<?php echo $user['username']; ?>" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" value="<?php echo $user['email']; ?>" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Nama Lengkap</label>
                                    <input type="text" name="full_name" class="form-control" value="<?php echo $user['full_name']; ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Nomor HP</label>
                                    <input type="tel" name="phone" class="form-control" value="<?php echo $user['phone']; ?>">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Alamat</label>
                                    <textarea name="address" class="form-control" rows="3"><?php echo $user['address']; ?></textarea>
                                </div>
                            </div>
                            
                            <button type="submit" name="update_profile" class="btn btn-primary mt-3">
                                <i class="fas fa-save me-2"></i>Simpan Perubahan
                            </button>
                        </form>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-lock me-2"></i>Ubah Password</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label class="form-label">Password Lama</label>
                                <input type="password" name="current_password" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password Baru</label>
                                <input type="password" name="new_password" class="form-control" required>
                                <small class="text-muted">Minimal 6 karakter</small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Konfirmasi Password Baru</label>
                                <input type="password" name="confirm_password" class="form-control" required>
                            </div>
                            
                            <button type="submit" name="change_password" class="btn btn-warning">
                                <i class="fas fa-key me-2"></i>Ubah Password
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>