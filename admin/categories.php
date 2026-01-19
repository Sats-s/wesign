<?php
require_once '../config.php';

if(!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

$message = '';

// Handle delete
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    // Check if category has products
    $check_query = "SELECT COUNT(*) as count FROM products WHERE category_id = $id";
    $check_result = $conn->query($check_query);
    $product_count = $check_result->fetch_assoc()['count'];
    
    if($product_count > 0) {
        $message = '<div class="alert alert-danger">Tidak dapat menghapus kategori yang masih memiliki produk!</div>';
    } else {
        $delete_query = "DELETE FROM categories WHERE id = $id";
        if($conn->query($delete_query)) {
            $message = '<div class="alert alert-success">Kategori berhasil dihapus!</div>';
        } else {
            $message = '<div class="alert alert-danger">Gagal menghapus kategori.</div>';
        }
    }
}

// Handle add/edit
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $name = sanitize($_POST['name']);
    $description = sanitize($_POST['description']);
    
    // Handle image upload
    $image = '';
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if(in_array($ext, $allowed)) {
            $newname = 'cat_' . uniqid() . '.' . $ext;
            $upload_path = '../' . UPLOAD_PATH . $newname;
            
            if(move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                $image = $newname;
            }
        }
    }
    
    if($id > 0) {
        // Update
        $update_query = "UPDATE categories SET 
                        name = '$name',
                        description = '$description'";
        
        if($image) {
            $update_query .= ", image = '$image'";
        }
        
        $update_query .= " WHERE id = $id";
        
        if($conn->query($update_query)) {
            $message = '<div class="alert alert-success">Kategori berhasil diupdate!</div>';
        } else {
            $message = '<div class="alert alert-danger">Gagal mengupdate kategori.</div>';
        }
    } else {
        // Insert
        $insert_query = "INSERT INTO categories (name, description, image) 
                        VALUES ('$name', '$description', '$image')";
        
        if($conn->query($insert_query)) {
            $message = '<div class="alert alert-success">Kategori berhasil ditambahkan!</div>';
        } else {
            $message = '<div class="alert alert-danger">Gagal menambahkan kategori.</div>';
        }
    }
}

// Get categories
$categories_query = "SELECT c.*, COUNT(p.id) as product_count 
                    FROM categories c 
                    LEFT JOIN products p ON c.id = p.category_id 
                    GROUP BY c.id 
                    ORDER BY c.name";
$categories_result = $conn->query($categories_query);

// Get category for edit
$edit_category = null;
if(isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $edit_query = "SELECT * FROM categories WHERE id = $edit_id";
    $edit_result = $conn->query($edit_query);
    if($edit_result->num_rows > 0) {
        $edit_category = $edit_result->fetch_assoc();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori - Admin <?php echo SITE_NAME; ?></title>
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
                    <h1 class="h2">Kelola Kategori</h1>
                </div>

                <?php echo $message; ?>

                <!-- Add/Edit Form -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-<?php echo $edit_category ? 'edit' : 'plus'; ?> me-2"></i>
                            <?php echo $edit_category ? 'Edit Kategori' : 'Tambah Kategori Baru'; ?>
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="" enctype="multipart/form-data">
                            <input type="hidden" name="id" value="<?php echo $edit_category['id'] ?? ''; ?>">
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control" required value="<?php echo $edit_category['name'] ?? ''; ?>" placeholder="Contoh: Signage, Banner, Branding">
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label">Gambar Kategori</label>
                                    <input type="file" name="image" class="form-control" accept="image/*" onchange="previewImage(this, 'image-preview')">
                                    <small class="text-muted">Ukuran rekomendasi: 400x300px</small>
                                    <?php if($edit_category && $edit_category['image']): ?>
                                    <div class="mt-2">
                                        <img src="../<?php echo UPLOAD_PATH . $edit_category['image']; ?>" 
                                             id="image-preview" 
                                             class="rounded"
                                             style="max-width: 200px; max-height: 150px;">
                                    </div>
                                    <?php else: ?>
                                    <img id="image-preview" class="mt-2 rounded" style="max-width: 200px; max-height: 150px; display: none;">
                                    <?php endif; ?>
                                </div>
                                
                                <div class="col-12">
                                    <label class="form-label">Deskripsi <span class="text-danger">*</span></label>
                                    <textarea name="description" class="form-control" rows="3" required placeholder="Deskripsi singkat tentang kategori ini..."><?php echo $edit_category['description'] ?? ''; ?></textarea>
                                </div>
                            </div>
                            
                            <div class="mt-3">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i><?php echo $edit_category ? 'Update' : 'Simpan'; ?>
                                </button>
                                <?php if($edit_category): ?>
                                <a href="categories.php" class="btn btn-secondary">
                                    <i class="fas fa-times me-2"></i>Batal
                                </a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Categories List -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Daftar Kategori</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Gambar</th>
                                        <th>Nama Kategori</th>
                                        <th>Deskripsi</th>
                                        <th>Jumlah Produk</th>
                                        <th>Dibuat</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if($categories_result->num_rows > 0): ?>
                                        <?php while($category = $categories_result->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo $category['id']; ?></td>
                                            <td>
                                                <?php if($category['image']): ?>
                                                <img src="../<?php echo UPLOAD_PATH . $category['image']; ?>" 
                                                     style="width: 80px; height: 60px; object-fit: cover;" 
                                                     class="rounded">
                                                <?php else: ?>
                                                <div class="bg-secondary rounded d-flex align-items-center justify-content-center" 
                                                     style="width: 80px; height: 60px;">
                                                    <i class="fas fa-image text-white"></i>
                                                </div>
                                                <?php endif; ?>
                                            </td>
                                            <td><strong><?php echo $category['name']; ?></strong></td>
                                            <td><?php echo substr($category['description'], 0, 100); ?>...</td>
                                            <td>
                                                <span class="badge bg-info">
                                                    <?php echo $category['product_count']; ?> produk
                                                </span>
                                            </td>
                                            <td><?php echo date('d M Y', strtotime($category['created_at'])); ?></td>
                                            <td>
                                                <a href="?edit=<?php echo $category['id']; ?>" class="btn btn-sm btn-warning">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="?delete=<?php echo $category['id']; ?>" 
                                                   class="btn btn-sm btn-danger" 
                                                   onclick="return confirm('Hapus kategori ini? (Hanya bisa dihapus jika tidak ada produk)')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center">Belum ada kategori</td>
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