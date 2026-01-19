<?php
require_once 'config.php';

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$message = '';

// Handle add to cart
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_to_cart'])) {
    if(!isLoggedIn()) {
        redirect('login.php');
    }
    
    $quantity = (int)$_POST['quantity'];
    $notes = sanitize($_POST['notes'] ?? '');
    $user_id = getUserId();
    
    // Check if product already in cart
    $check_query = "SELECT * FROM cart WHERE user_id = $user_id AND product_id = $product_id";
    $check_result = $conn->query($check_query);
    
    if($check_result->num_rows > 0) {
        // Update quantity
        $update_query = "UPDATE cart SET quantity = quantity + $quantity WHERE user_id = $user_id AND product_id = $product_id";
        $conn->query($update_query);
    } else {
        // Insert new
        $insert_query = "INSERT INTO cart (user_id, product_id, quantity, notes) VALUES ($user_id, $product_id, $quantity, '$notes')";
        $conn->query($insert_query);
    }
    
    $message = '<div class="alert alert-success">Produk berhasil ditambahkan ke keranjang!</div>';
}

// Get product details
$product_query = "SELECT p.*, c.name as category_name 
                 FROM products p 
                 LEFT JOIN categories c ON p.category_id = c.id 
                 WHERE p.id = $product_id AND p.is_active = 1";
$product_result = $conn->query($product_query);

if($product_result->num_rows == 0) {
    redirect('catalog.php');
}

$product = $product_result->fetch_assoc();

// Get related products
$related_query = "SELECT * FROM products 
                 WHERE category_id = {$product['category_id']} 
                 AND id != $product_id 
                 AND is_active = 1 
                 LIMIT 4";
$related_result = $conn->query($related_query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product['name']; ?> - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container py-5">
        <?php echo $message; ?>
        
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
                <li class="breadcrumb-item"><a href="catalog.php">Katalog</a></li>
                <li class="breadcrumb-item active"><?php echo $product['name']; ?></li>
            </ol>
        </nav>

        <div class="row g-4">
            <div class="col-lg-6">
                <img src="<?php echo UPLOAD_PATH . ($product['image'] ?? 'default.jpg'); ?>" 
                     class="img-fluid rounded shadow" alt="<?php echo $product['name']; ?>">
            </div>
            
            <div class="col-lg-6">
                <span class="badge bg-primary mb-2"><?php echo $product['category_name']; ?></span>
                <h1 class="mb-3"><?php echo $product['name']; ?></h1>
                <h2 class="text-primary mb-4"><?php echo formatRupiah($product['price']); ?></h2>
                
                <div class="mb-4">
                    <h5>Deskripsi Produk</h5>
                    <p><?php echo nl2br($product['description']); ?></p>
                </div>
                
                <div class="mb-4">
                    <h5>Informasi Stok</h5>
                    <?php if($product['stock'] > 0): ?>
                        <span class="badge bg-success"><i class="fas fa-check me-1"></i>Tersedia (<?php echo $product['stock']; ?> unit)</span>
                    <?php else: ?>
                        <span class="badge bg-danger"><i class="fas fa-times me-1"></i>Stok Habis</span>
                    <?php endif; ?>
                </div>

                <?php if($product['stock'] > 0): ?>
                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label">Jumlah</label>
                        <input type="number" name="quantity" class="form-control" value="1" min="1" max="<?php echo $product['stock']; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Catatan (Opsional)</label>
                        <textarea name="notes" class="form-control" rows="3" placeholder="Tambahkan catatan khusus untuk produk ini..."></textarea>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" name="add_to_cart" class="btn btn-primary btn-lg">
                            <i class="fas fa-cart-plus me-2"></i>Tambah ke Keranjang
                        </button>
                        <a href="catalog.php" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali ke Katalog
                        </a>
                    </div>
                </form>
                <?php else: ?>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>Produk ini sedang tidak tersedia
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>