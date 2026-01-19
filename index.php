<?php
require_once 'config.php';

// Get featured products
$featured_query = "SELECT * FROM products WHERE is_active = 1 ORDER BY created_at DESC LIMIT 8";
$featured_result = $conn->query($featured_query);

// Get categories
$categories_query = "SELECT * FROM categories ORDER BY name";
$categories_result = $conn->query($categories_query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Desain digital Terbaik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-3 fw-bold mb-4">WESIGN</h1>
                    <p class="lead mb-4">Kami menyuguhkan jasa desain digital lengkap untuk kebutuhan digital, dan branding bisnis Anda dengan kualitas terbaik dan harga kompetitif.</p>
                    <div class="d-flex gap-3">
                        <a href="catalog.php" class="btn btn-primary btn-lg">Lihat Katalog</a>
                        <a href="contact.php" class="btn btn-outline-light btn-lg">Hubungi Kami</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-5">Kategori Produk</h2>
            <div class="row g-4">
                <?php while($category = $categories_result->fetch_assoc()): ?>
                <div class="col-md-6 col-lg-3">
                    <div class="card category-card h-100">
                        <img src="<?php echo UPLOAD_PATH . ($category['image'] ?? 'default.jpg'); ?>" class="card-img-top" alt="<?php echo $category['name']; ?>">
                        <div class="card-body text-center">
                            <h5 class="card-title"><?php echo $category['name']; ?></h5>
                            <p class="card-text"><?php echo substr($category['description'], 0, 80); ?>...</p>
                            <a href="catalog.php?category=<?php echo $category['id']; ?>" class="btn btn-outline-primary">Lihat Produk</a>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <!-- Featured Products Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Produk Unggulan</h2>
            <div class="row g-4">
                <?php while($product = $featured_result->fetch_assoc()): ?>
                <div class="col-md-6 col-lg-3">
                    <div class="card product-card h-100">
                        <img src="<?php echo UPLOAD_PATH . ($product['image'] ?? 'default.jpg'); ?>" class="card-img-top" alt="<?php echo $product['name']; ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $product['name']; ?></h5>
                            <p class="card-text text-muted small"><?php echo substr($product['description'], 0, 60); ?>...</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h5 mb-0 text-primary"><?php echo formatRupiah($product['price']); ?></span>
                                <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-primary">Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            <div class="text-center mt-5">
                <a href="catalog.php" class="btn btn-primary btn-lg">Lihat Semua Produk</a>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-5">Mengapa Memilih WeSign?</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="text-center p-4">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-award fa-3x text-primary"></i>
                        </div>
                        <h4>Kualitas Terjamin</h4>
                        <p>Menggunakan bahan berkualitas tinggi dan teknologi terkini untuk hasil yang maksimal</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center p-4">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-clock fa-3x text-primary"></i>
                        </div>
                        <h4>Pengerjaan Cepat</h4>
                        <p>Proses produksi yang efisien dengan hasil tepat waktu sesuai kesepakatan</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center p-4">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-headset fa-3x text-primary"></i>
                        </div>
                        <h4>Layanan Cepat</h4>
                        <p>Tim kami yang selalu sedia service siap membantu Anda kapan saja untuk konsultasi dan pemesanan</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>