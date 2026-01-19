<?php
require_once 'config.php';

if(!isLoggedIn()) {
    redirect('login.php');
}

$order_number = isset($_GET['order']) ? sanitize($_GET['order']) : '';
$user_id = getUserId();

// Get order details
$order_query = "SELECT o.*, p.transaction_id, p.status as payment_status 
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

// Handle payment confirmation
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirm_payment'])) {
    $payment_proof = ''; // In real implementation, handle file upload
    
    $update_payment = "UPDATE payments SET status = 'pending' WHERE order_id = {$order['id']}";
    $conn->query($update_payment);
    
    $update_order = "UPDATE orders SET payment_status = 'paid' WHERE id = {$order['id']}";
    $conn->query($update_order);
    
    $message = '<div class="alert alert-success">Bukti Upload Pembayaran Berhasil Pesanan Anda akan segera diverifikasi dan Segera diproses.</div>';
}

// Payment instructions based on method
$payment_instructions = [
    'dana' => [
        'title' => 'DANA',
        'number' => '0813-2587-9648 ',
        'name' => 'WeSign Official',
        'steps' => [
            'Buka aplikasi E-Wallet kamu',
            'Pilih menu Transfer',
            'Masukkan nomor tujuan: 0813-2587-9648',
            'Masukkan nominal: ' . formatRupiah($order['total_amount']),
            'Konfirmasi pembayaran',
            'Screenshot bukti transfer dan upload di bawah'
        ]
    ],
    'gopay' => [
        'title' => 'GoPay',
        'number' => '0812-3456-7890',
        'name' => 'Naufal Rifqi Satria',
        'steps' => [
            'Buka aplikasi Gojek',
            'Pilih menu GoPay',
            'Pilih Transfer',
            'Masukkan nomor: 0812-3456-7890',
            'Masukkan nominal: ' . formatRupiah($order['total_amount']),
            'Konfirmasi transfer',
            'Screenshot bukti dan upload'
        ]
    ],
    'ovo' => [
        'title' => 'OVO',
        'number' => '0812-3456-7890',
        'name' => 'Naufal Rifqi Satria',
        'steps' => [
            'Buka aplikasi OVO',
            'Pilih Transfer',
            'Pilih ke Sesama OVO',
            'Masukkan nomor: 0812-3456-7890',
            'Masukkan jumlah: ' . formatRupiah($order['total_amount']),
            'Konfirmasi',
            'Upload screenshot bukti'
        ]
    ],
    'transfer' => [
        'title' => 'Transfer Bank',
        'number' => '1234567890',
        'bank' => 'Bank BCA',
        'name' => 'PT WeSign Indonesia',
        'steps' => [
            'Transfer ke rekening BCA: 1234567890',
            'Atas nama: Naufal Rifqi Satria',
            'Nominal: ' . formatRupiah($order['total_amount']),
            'Simpan bukti transfer',
            'Upload bukti transfer di form bawah'
        ]
    ]
];

$payment_info = $payment_instructions[$order['payment_method']] ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container py-5">
        <?php echo $message ?? ''; ?>
        
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-check-circle me-2"></i>Pesanan Berhasil Dibuat!</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-0">Nomor Pesanan: <strong><?php echo $order['order_number']; ?></strong></p>
                        <p class="mb-0">Status: <span class="badge bg-warning">Menunggu Pembayaran</span></p>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-wallet me-2"></i>Instruksi Pembayaran - <?php echo $payment_info['title']; ?></h5>
                    </div>
                    <div class="card-body">
                        <?php if($order['payment_method'] == 'transfer'): ?>
                        <div class="alert alert-info">
                            <strong>Rekening Tujuan:</strong><br>
                            Bank: <?php echo $payment_info['bank']; ?><br>
                            Nomor: <?php echo $payment_info['number']; ?><br>
                            Atas Nama: <?php echo $payment_info['name']; ?>
                        </div>
                        <?php else: ?>
                        <div class="alert alert-info">
                            <strong>Nomor Tujuan:</strong> <?php echo $payment_info['number']; ?><br>
                            <strong>Atas Nama:</strong> <?php echo $payment_info['name']; ?>
                        </div>
                        <?php endif; ?>

                        <h6 class="mb-3">Langkah-langkah Pembayaran:</h6>
                        <ol>
                            <?php foreach($payment_info['steps'] as $step): ?>
                            <li class="mb-2"><?php echo $step; ?></li>
                            <?php endforeach; ?>
                        </ol>

                        <div class="alert alert-warning mt-4">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Penting:</strong> Transfer sesuai nominal <strong><?php echo formatRupiah($order['total_amount']); ?></strong>
                        </div>
                    </div>
                </div>

                <?php if($order['payment_status'] != 'paid'): ?>
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-upload me-2"></i>Upload Bukti Pembayaran</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Upload Screenshot/Foto Bukti Transfer</label>
                                <input type="file" name="payment_proof" class="form-control" accept="image/*" required>
                                <small class="text-muted">Format: JPG, PNG, PDF (Max 2MB)</small>
                            </div>
                            
                            <button type="submit" name="confirm_payment" class="btn btn-success">
                                <i class="fas fa-check me-2"></i>Konfirmasi Pembayaran
                            </button>
                        </form>
                    </div>
                </div>
                <?php else: ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i>Pembayaran telah dikonfirmasi dan sedang diverifikasi.
                </div>
                <?php endif; ?>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Detail Pesanan</h5>
                    </div>
                    <div class="card-body">
                        <h6>Produk yang Dibeli:</h6>
                        <?php while($item = $items_result->fetch_assoc()): ?>
                        <div class="d-flex mb-3">
                            <img src="<?php echo UPLOAD_PATH . ($item['image'] ?? 'default.jpg'); ?>" 
                                 alt="<?php echo $item['name']; ?>" 
                                 style="width: 60px; height: 60px; object-fit: cover;" 
                                 class="me-2 rounded">
                            <div class="flex-grow-1">
                                <small class="d-block"><?php echo $item['name']; ?></small>
                                <small class="text-muted"><?php echo $item['quantity']; ?>x <?php echo formatRupiah($item['price']); ?></small>
                            </div>
                        </div>
                        <?php endwhile; ?>
                        
                        <hr>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <strong>Total:</strong>
                            <strong class="text-primary"><?php echo formatRupiah($order['total_amount']); ?></strong>
                        </div>
                        
                        <a href="orders.php" class="btn btn-outline-primary w-100 mt-3">
                            <i class="fas fa-list me-2"></i>Lihat Semua Pesanan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>