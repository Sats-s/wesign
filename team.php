<?php
require_once 'config.php';

// Get team members
$team_query = "SELECT * FROM team_members WHERE is_active = 1 ORDER BY display_order, id";
$team_result = $conn->query($team_query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tim Kami - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Hero Section -->
    <section class="page-hero bg-primary text-white">
        <div class="container text-center py-5">
            <h1 class="display-4 fw-bold mb-3">TIM KAMI</h1>
            <p class="lead">Kenali tim di balik WeSign</p>
        </div>
    </section>

    <!-- Team Section -->
    <section class="py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="mb-4">Diciptakan oleh Mahasiswa</h2>
                    <p class="lead text-muted">Tim kami terdiri dari profesional berpengalaman di bidang advertising, design, dan produksi signage yang siap memberikan layanan terbaik untuk kesuksesan bisnis Anda.</p>
                </div>
            </div>

            <?php if($team_result->num_rows > 0): ?>
            <div class="row g-4">
                <?php while($member = $team_result->fetch_assoc()): ?>
                <div class="col">
                    <div class="card team-card h-100 text-center">
                        <div class="card-body">
                            <div class="team-photo mb-3">
                                <?php if($member['photo']): ?>
                                <img src="<?php echo UPLOAD_PATH . $member['photo']; ?>" 
                                     alt="<?php echo $member['name']; ?>" 
                                     class="rounded-circle">
                                <?php else: ?>
                                <div class="team-placeholder rounded-circle">
                                    <i class="fas fa-user fa-4x text-muted"></i>
                                </div>
                                <?php endif; ?>
                            </div>
                            
                            <h5 class="mb-1"><?php echo $member['name']; ?></h5>
                            <p class="text-primary mb-3"><?php echo $member['position']; ?></p>
                            <p class="text-muted small"><?php echo $member['bio']; ?></p>
                            
                            <?php if($member['email'] || $member['phone']): ?>
                            <div class="team-contact mt-3">
                                <?php if($member['email']): ?>
                                <a href="mailto:<?php echo $member['email']; ?>" class="btn btn-sm btn-outline-primary me-1">
                                    <i class="fas fa-envelope"></i>
                                </a>
                                <?php endif; ?>
                                
                                <?php if($member['phone']): ?>
                                <a href="tel:<?php echo $member['phone']; ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-phone"></i>
                                </a>
                                <?php endif; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            <?php else: ?>
            <div class="alert alert-info text-center">
                Informasi tim sedang dalam proses update.
            </div>
            <?php endif; ?>
        </div>
    </section>


    <!-- Company Values -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-5">Kenapa Wesign?</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="text-center p-4">
                        <div class="value-icon mb-3">
                            <i class="fas fa-bullseye fa-3x text-primary"></i>
                        </div>
                        <h4>Excellence</h4>
                        <p class="text-muted">Kami berkomitmen untuk memberikan kualitas terbaik dalam setiap project</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center p-4">
                        <div class="value-icon mb-3">
                            <i class="fas fa-lightbulb fa-3x text-primary"></i>
                        </div>
                        <h4>Innovation</h4>
                        <p class="text-muted">Selalu berinovasi menggunakan teknologi dan metode terbaru</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center p-4">
                        <div class="value-icon mb-3">
                            <i class="fas fa-handshake fa-3x text-primary"></i>
                        </div>
                        <h4>Integrity</h4>
                        <p class="text-muted">Menjalankan bisnis dengan integritas dan transparansi</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>