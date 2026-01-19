<?php
require_once '../config.php';

if(!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

$message = '';

// Handle delete
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $delete_query = "DELETE FROM team_members WHERE id = $id";
    if($conn->query($delete_query)) {
        $message = '<div class="alert alert-success">Anggota tim berhasil dihapus!</div>';
    } else {
        $message = '<div class="alert alert-danger">Gagal menghapus anggota tim.</div>';
    }
}

// Handle toggle active
if(isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    $toggle_query = "UPDATE team_members SET is_active = NOT is_active WHERE id = $id";
    $conn->query($toggle_query);
    $message = '<div class="alert alert-success">Status berhasil diubah!</div>';
}

// Handle add/edit
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $name = sanitize($_POST['name']);
    $position = sanitize($_POST['position']);
    $bio = sanitize($_POST['bio']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $display_order = (int)$_POST['display_order'];
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    // Handle image upload
    $photo = '';
    if(isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['photo']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if(in_array($ext, $allowed)) {
            $newname = 'team_' . uniqid() . '.' . $ext;
            $upload_path = '../' . UPLOAD_PATH . $newname;
            
            if(move_uploaded_file($_FILES['photo']['tmp_name'], $upload_path)) {
                $photo = $newname;
            }
        }
    }
    
    if($id > 0) {
        // Update
        $update_query = "UPDATE team_members SET 
                        name = '$name',
                        position = '$position',
                        bio = '$bio',
                        email = '$email',
                        phone = '$phone',
                        display_order = $display_order,
                        is_active = $is_active";
        
        if($photo) {
            $update_query .= ", photo = '$photo'";
        }
        
        $update_query .= " WHERE id = $id";
        
        if($conn->query($update_query)) {
            $message = '<div class="alert alert-success">Anggota tim berhasil diupdate!</div>';
        } else {
            $message = '<div class="alert alert-danger">Gagal mengupdate anggota tim.</div>';
        }
    } else {
        // Insert
        $insert_query = "INSERT INTO team_members (name, position, photo, bio, email, phone, display_order, is_active) 
                        VALUES ('$name', '$position', '$photo', '$bio', '$email', '$phone', $display_order, $is_active)";
        
        if($conn->query($insert_query)) {
            $message = '<div class="alert alert-success">Anggota tim berhasil ditambahkan!</div>';
        } else {
            $message = '<div class="alert alert-danger">Gagal menambahkan anggota tim.</div>';
        }
    }
}

// Get team members
$team_query = "SELECT * FROM team_members ORDER BY display_order, id";
$team_result = $conn->query($team_query);

// Get member for edit
$edit_member = null;
if(isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $edit_query = "SELECT * FROM team_members WHERE id = $edit_id";
    $edit_result = $conn->query($edit_query);
    if($edit_result->num_rows > 0) {
        $edit_member = $edit_result->fetch_assoc();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Tim - Admin <?php echo SITE_NAME; ?></title>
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
                    <h1 class="h2">Kelola Tim</h1>
                </div>

                <?php echo $message; ?>

                <!-- Add/Edit Form -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-<?php echo $edit_member ? 'edit' : 'plus'; ?> me-2"></i>
                            <?php echo $edit_member ? 'Edit Anggota Tim' : 'Tambah Anggota Tim Baru'; ?>
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="" enctype="multipart/form-data">
                            <input type="hidden" name="id" value="<?php echo $edit_member['id'] ?? ''; ?>">
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control" required value="<?php echo $edit_member['name'] ?? ''; ?>" placeholder="Contoh: Budi Santoso">
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label">Posisi/Jabatan <span class="text-danger">*</span></label>
                                    <input type="text" name="position" class="form-control" required value="<?php echo $edit_member['position'] ?? ''; ?>" placeholder="Contoh: CEO & Founder">
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" value="<?php echo $edit_member['email'] ?? ''; ?>" placeholder="email@wesign.com">
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label">Nomor HP</label>
                                    <input type="tel" name="phone" class="form-control" value="<?php echo $edit_member['phone'] ?? ''; ?>" placeholder="08123456789">
                                </div>
                                
                                <div class="col-md-3">
                                    <label class="form-label">Urutan Tampil</label>
                                    <input type="number" name="display_order" class="form-control" value="<?php echo $edit_member['display_order'] ?? '0'; ?>" min="0">
                                    <small class="text-muted">Angka kecil tampil duluan</small>
                                </div>
                                
                                <div class="col-md-3">
                                    <label class="form-label">Status</label>
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" 
                                               <?php echo (!$edit_member || $edit_member['is_active']) ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="is_active">
                                            Aktif (Tampil di website)
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label">Foto Anggota Tim</label>
                                    <input type="file" name="photo" class="form-control" accept="image/*" onchange="previewImage(this, 'image-preview')">
                                    <small class="text-muted">Ukuran rekomendasi: 300x300px (persegi)</small>
                                    <?php if($edit_member && $edit_member['photo']): ?>
                                    <div class="mt-2">
                                        <img src="../<?php echo UPLOAD_PATH . $edit_member['photo']; ?>" 
                                             id="image-preview" 
                                             class="rounded-circle"
                                             style="width: 150px; height: 150px; object-fit: cover;">
                                    </div>
                                    <?php else: ?>
                                    <img id="image-preview" class="mt-2 rounded-circle" style="width: 150px; height: 150px; object-fit: cover; display: none;">
                                    <?php endif; ?>
                                </div>
                                
                                <div class="col-12">
                                    <label class="form-label">Bio/Deskripsi <span class="text-danger">*</span></label>
                                    <textarea name="bio" class="form-control" rows="3" required placeholder="Bio singkat tentang anggota tim..."><?php echo $edit_member['bio'] ?? ''; ?></textarea>
                                </div>
                            </div>
                            
                            <div class="mt-3">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i><?php echo $edit_member ? 'Update' : 'Simpan'; ?>
                                </button>
                                <?php if($edit_member): ?>
                                <a href="team.php" class="btn btn-secondary">
                                    <i class="fas fa-times me-2"></i>Batal
                                </a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Team List -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Daftar Anggota Tim</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-4">
                            <?php if($team_result->num_rows > 0): ?>
                                <?php while($member = $team_result->fetch_assoc()): ?>
                                <div class="col-md-6 col-lg-4">
                                    <div class="card h-100 <?php echo !$member['is_active'] ? 'border-danger' : ''; ?>">
                                        <div class="card-body text-center">
                                            <?php if($member['photo']): ?>
                                            <img src="../<?php echo UPLOAD_PATH . $member['photo']; ?>" 
                                                 alt="<?php echo $member['name']; ?>" 
                                                 class="rounded-circle mb-3"
                                                 style="width: 120px; height: 120px; object-fit: cover;">
                                            <?php else: ?>
                                            <div class="bg-secondary rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                                 style="width: 120px; height: 120px;">
                                                <i class="fas fa-user fa-3x text-white"></i>
                                            </div>
                                            <?php endif; ?>
                                            
                                            <h5 class="mb-1"><?php echo $member['name']; ?></h5>
                                            <p class="text-primary mb-2"><?php echo $member['position']; ?></p>
                                            
                                            <?php if(!$member['is_active']): ?>
                                            <span class="badge bg-danger mb-2">Nonaktif</span>
                                            <?php else: ?>
                                            <span class="badge bg-success mb-2">Aktif</span>
                                            <?php endif; ?>
                                            
                                            <p class="text-muted small mb-2"><?php echo substr($member['bio'], 0, 80); ?>...</p>
                                            
                                            <?php if($member['email'] || $member['phone']): ?>
                                            <div class="mb-3">
                                                <?php if($member['email']): ?>
                                                <small class="d-block"><i class="fas fa-envelope me-1"></i><?php echo $member['email']; ?></small>
                                                <?php endif; ?>
                                                <?php if($member['phone']): ?>
                                                <small class="d-block"><i class="fas fa-phone me-1"></i><?php echo $member['phone']; ?></small>
                                                <?php endif; ?>
                                            </div>
                                            <?php endif; ?>
                                            
                                            <div class="btn-group w-100">
                                                <a href="?edit=<?php echo $member['id']; ?>" class="btn btn-sm btn-warning">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                <a href="?toggle=<?php echo $member['id']; ?>" 
                                                   class="btn btn-sm btn-<?php echo $member['is_active'] ? 'secondary' : 'success'; ?>">
                                                    <i class="fas fa-<?php echo $member['is_active'] ? 'eye-slash' : 'eye'; ?>"></i>
                                                    <?php echo $member['is_active'] ? 'Hide' : 'Show'; ?>
                                                </a>
                                                <a href="?delete=<?php echo $member['id']; ?>" 
                                                   class="btn btn-sm btn-danger" 
                                                   onclick="return confirm('Hapus anggota tim ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <div class="col-12">
                                    <div class="alert alert-info text-center">
                                        Belum ada anggota tim. Tambahkan anggota tim pertama Anda!
                                    </div>
                                </div>
                            <?php endif; ?>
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