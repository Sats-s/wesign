<?php
require_once 'config.php';

$message = '';

// Handle contact form submission
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_message'])) {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone'] ?? '');
    $subject = sanitize($_POST['subject']);
    $message_text = sanitize($_POST['message']);
    
    if(empty($name) || empty($email) || empty($subject) || empty($message_text)) {
        $message = '<div class="alert alert-danger">Semua field harus diisi!</div>';
    } else {
        $insert_query = "INSERT INTO contact_messages (name, email, phone, subject, message) 
                        VALUES ('$name', '$email', '$phone', '$subject', '$message_text')";
        
        if($conn->query($insert_query)) {
            $message = '<div class="alert alert-success">Pesan berhasil dikirim! Kami akan segera menghubungi Anda.</div>';
            $_POST = []; // Clear form
        } else {
            $message = '<div class="alert alert-danger">Gagal mengirim pesan. Silakan coba lagi.</div>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hubungi Kami - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Hero Section -->
    <section class="page-hero bg-primary text-white">
        <div class="container text-center py-5">
            <h1 class="display-4 fw-bold mb-3">Hubungi Kami</h1>
            <p class="lead">Kami siap membantu mewujudkan kebutuhan advertising & signage Anda</p>
        </div>
    </section>

    <!-- Contact Info Section -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <div class="card text-center h-100">
                        <div class="card-body">
                            <div class="contact-icon mb-3">
                                <i class="fas fa-map-marker-alt fa-3x text-primary"></i>
                            </div>
                            <h5>Website</h5>
                            <p class="text-muted mb-0"></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center h-100">
                        <div class="card-body">
                            <div class="contact-icon mb-3">
                                <i class="fas fa-phone fa-3x text-primary"></i>
                            </div>
                            <h5>Telepon</h5>
                            <p class="text-muted mb-0">
                                +62 813-2587-9648<br>
                                <small>(Senin - Sabtu, 08:00 - 17:00)</small>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center h-100">
                        <div class="card-body">
                            <div class="contact-icon mb-3">
                                <i class="fas fa-envelope fa-3x text-primary"></i>
                            </div>
                            <h5>Email</h5>
                            <p class="text-muted mb-0">
                                sats.270306@gmail.com<br>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <?php echo $message; ?>

            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="fas fa-paper-plane me-2"></i>Kirim Pesan</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="">
                                <div class="mb-3">
                                    <label class="form-label">Nama <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control" required value="<?php echo $_POST['name'] ?? ''; ?>">
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control" required value="<?php echo $_POST['email'] ?? ''; ?>">
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Nomor Telepon</label>
                                    <input type="tel" name="phone" class="form-control" value="<?php echo $_POST['phone'] ?? ''; ?>">
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Subjek <span class="text-danger">*</span></label>
                                    <select name="subject" class="form-select" required>
                                        <option value="">Pilih Subjek</option>
                                        <option value="Informasi Produk">Informasi Produk</option>
                                        <option value="Konsultasi Project">Konsultasi Project</option>
                                        <option value="Penawaran Harga">Penawaran Harga</option>
                                        <option value="Keluhan">Keluhan</option>
                                        <option value="Career">Karir</option>
                                        <option value="Lainnya">Lainnya</option>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Pesan <span class="text-danger">*</span></label>
                                    <textarea name="message" class="form-control" rows="5" required><?php echo $_POST['message'] ?? ''; ?></textarea>
                                </div>
                                
                                <button type="submit" name="send_message" class="btn btn-primary w-100">
                                    <i class="fas fa-paper-plane me-2"></i>Kirim Pesan
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card mb-4">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0"><i class="fab fa-whatsapp me-2"></i>WhatsApp Support</h5>
                        </div>
                        <div class="card-body text-center">
                            <p class="mb-3">Butuh respons cepat? Chat langsung dengan kami via WhatsApp!</p>
                            <a href="https://wa.me/+6281325879648" target="_blank" class="btn btn-success btn-lg">
                                <i class="fab fa-whatsapp me-2"></i>Chat WhatsApp
                            </a>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-clock me-2"></i>Jam Operasional</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-borderless mb-0">
                                <tr>
                                    <td><strong>Senin - Jumat</strong></td>
                                    <td class="text-end">08:00 - 17:00 WIB</td>
                                </tr>
                                <tr>
                                    <td><strong>Minggu & Libur</strong></td>
                                    <td class="text-end text-danger">Tutup</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-share-alt me-2"></i>Media Sosial</h5>
                        </div>
                        <div class="card-body text-center">
                            <a href="#" class="btn btn-outline-primary me-2 mb-2"><i class="fab fa-facebook fa-lg"></i></a>
                            <a href="#" class="btn btn-outline-danger me-2 mb-2"><i class="fab fa-instagram fa-lg"></i></a>
                            <a href="#" class="btn btn-outline-info me-2 mb-2"><i class="fab fa-twitter fa-lg"></i></a>
                            <a href="#" class="btn btn-outline-dark me-2 mb-2"><i class="fab fa-tiktok fa-lg"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>