<?php
require_once 'config.php';

if(!isLoggedIn()) {
    redirect('login.php');
}

$user_id = getUserId();
$message = '';

// Handle remove from cart
if(isset($_GET['remove'])) {
    $cart_id = (int)$_GET['remove'];
    $delete_query = "DELETE FROM cart WHERE id = $cart_id AND user_id = $user_id";
    $conn->query($delete_query);
    $message = '<div class="alert alert-success">Produk berhasil dihapus dari keranjang</div>';
}

// Handle update quantity
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_cart'])) {
    foreach($_POST['quantity'] as $cart_id => $quantity) {
        $cart_id = (int)$cart_id;
        $quantity = (int)$quantity;
        if($quantity > 0) {
            $update_query = "UPDATE cart SET quantity = $quantity WHERE id = $cart_id AND user_id = $user_id";
            $conn->query($update_query);
        }
    }
    $message = '<div class="alert alert-success">Keranjang berhasil diupdate</div>';
}

// Get cart items
$cart_query = "SELECT c.*, p.name, p.price, p.image, p.stock 
              FROM cart c 
              JOIN products p ON c.product_id = p.id 
              WHERE c.user_id = $user_id 
              ORDER BY c.created_at DESC";
$cart_result = $conn->query($cart_query);

$total = 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container py-5">
        <h1 class="mb-4"><i class="fas fa-shopping-cart me-2"></i>Keranjang Belanja</h1>
        
        <?php echo $message; ?>

        <?php if($cart_result->num_rows > 0): ?>
        <form method="POST" action="">
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Produk</th>
                                            <th>Harga</th>
                                            <th>Jumlah</th>
                                            <th>Subtotal</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while($item = $cart_result->fetch_assoc()): 
                                            $subtotal = $item['price'] * $item['quantity'];
                                            $total += $subtotal;
                                        ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <img src="<?php echo UPLOAD_PATH . ($item['image'] ?? 'default.jpg'); ?>" 
                                                         alt="<?php echo $item['name']; ?>" 
                                                         style="width: 80px; height: 80px; object-fit: cover;" 
                                                         class="me-3 rounded">
                                                    <div>
                                                        <h6 class="mb-1"><?php echo $item['name']; ?></h6>
                                                        <?php if($item['notes']): ?>
                                                            <small class="text-muted"><i class="fas fa-sticky-note me-1"></i><?php echo $item['notes']; ?></small>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="align-middle"><?php echo formatRupiah($item['price']); ?></td>
                                            <td class="align-middle">
                                                <input type="number" 
                                                       name="quantity[<?php echo $item['id']; ?>]" 
                                                       value="<?php echo $item['quantity']; ?>" 
                                                       min="1" 
                                                       max="<?php echo $item['stock']; ?>" 
                                                       class="form-control" 
                                                       style="width: 80px;">
                                            </td>
                                            <td class="align-middle fw-bold"><?php echo formatRupiah($subtotal); ?></td>
                                            <td class="align-middle">
                                                <a href="?remove=<?php echo $item['id']; ?>" 
                                                   class="btn btn-sm btn-danger" 
                                                   onclick="return confirm('Hapus produk ini dari keranjang?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                            
                            <div class="d-flex justify-content-between mt-3">
                                <a href="catalog.php" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>Lanjut Belanja
                                </a>
                                <button type="submit" name="update_cart" class="btn btn-primary">
                                    <i class="fas fa-sync me-2"></i>Update Keranjang
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Ringkasan Pesanan</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal</span>
                                <span><?php echo formatRupiah($total); ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Pajak (0%)</span>
                                <span>Rp 0</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between mb-3">
                                <strong>Total</strong>
                                <strong class="text-primary h4"><?php echo formatRupiah($total); ?></strong>
                            </div>
                            
                            <a href="checkout.php" class="btn btn-success w-100 btn-lg">
                                <i class="fas fa-credit-card me-2"></i>Checkout
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <?php else: ?>
        <div class="text-center py-5">
            <i class="fas fa-shopping-cart fa-5x text-muted mb-4"></i>
            <h3>Keranjang Anda Kosong</h3>
            <p class="text-muted mb-4">Belum ada produk dalam keranjang belanja Anda</p>
            <a href="catalog.php" class="btn btn-primary">
                <i class="fas fa-shopping-bag me-2"></i>Mulai Belanja
            </a>
        </div>
        <?php endif; ?>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>