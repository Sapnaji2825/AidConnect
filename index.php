<?php
require_once __DIR__ . '/includes/auth.php';

$pageTitle = 'Home';
$stats = [
    'donors' => 0,
    'requests' => 0,
    'centers' => 0,
];

try {
    $stats['donors'] = (int) db()->query("SELECT COUNT(*) FROM donors WHERE availability_status = 'Available'")->fetchColumn();
    $stats['requests'] = (int) db()->query("SELECT COUNT(*) FROM material_requests WHERE status = 'Open'")->fetchColumn();
    $stats['centers'] = (int) db()->query('SELECT COUNT(*) FROM centers')->fetchColumn();
} catch (Throwable) {
    $stats = ['donors' => 0, 'requests' => 0, 'centers' => 0];
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="hero-section">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="badge rounded-pill text-bg-light mb-3">Material Donation Management System</span>
                <h1 class="display-4 fw-bold mb-3">Donate useful items. Support people who need them.</h1>
                <p class="lead mb-4">AidConnect helps people donate clothes, accessories, books, footwear, electronics, household items, toys, and other reusable materials through a simple PHP and MySQL platform.</p>
                <div class="d-flex flex-wrap gap-2">
                    <?php if (is_logged_in()): ?>
                        <a class="btn btn-danger btn-lg" href="logged_in.php"><i class="bi bi-speedometer2"></i> Go to Dashboard</a>
                        <a class="btn btn-light btn-lg" href="donor_register.php"><i class="bi bi-bag-heart"></i> Donate Items</a>
                    <?php else: ?>
                        <a class="btn btn-danger btn-lg" href="registration.php"><i class="bi bi-person-plus"></i> Join AidConnect</a>
                        <a class="btn btn-light btn-lg" href="login.php"><i class="bi bi-box-arrow-in-right"></i> Login</a>
                    <?php endif; ?>
                    <a class="btn btn-outline-light btn-lg" href="available_to_donate.php"><i class="bi bi-search"></i> Search Materials</a>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="row g-3">
                    <div class="col-6 col-lg-12">
                        <div class="hero-stat">
                            <div class="fs-2 fw-bold"><?php echo e($stats['donors']); ?></div>
                            <div class="small">Available item offers</div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-12">
                        <div class="hero-stat">
                            <div class="fs-2 fw-bold"><?php echo e($stats['requests']); ?></div>
                            <div class="small">Open item requests</div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="hero-stat">
                            <div class="fs-2 fw-bold"><?php echo e($stats['centers']); ?></div>
                            <div class="small">Collection centers</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <div class="row mb-4">
            <div class="col-lg-7">
                <h2 class="fw-bold">Everything needed for a material donation project</h2>
                <p class="text-muted mb-0">The app includes reusable PHP components, Bootstrap 5 UI, clean validation, prepared statements, and a real material-donation database schema.</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card p-4">
                    <span class="icon-box"><i class="bi bi-bag-heart"></i></span>
                    <h3 class="h5 fw-bold mt-3">Donate materials</h3>
                    <p class="text-muted mb-3">Authenticated users can list clothes, accessories, books, footwear, electronics, and other reusable items for donation.</p>
                    <a href="donor_register.php" class="fw-semibold">Open donation form <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card p-4">
                    <span class="icon-box blue"><i class="bi bi-search-heart"></i></span>
                    <h3 class="h5 fw-bold mt-3">Search and match</h3>
                    <p class="text-muted mb-3">Search available material offers by category and item name, then coordinate through collection centers and request records.</p>
                    <a href="available_to_donate.php" class="fw-semibold">Find materials <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card p-4">
                    <span class="icon-box teal"><i class="bi bi-kanban"></i></span>
                    <h3 class="h5 fw-bold mt-3">Admin dashboard</h3>
                    <p class="text-muted mb-3">Admins can view users, donations, requests, centers, and records with practical update and delete actions.</p>
                    <a href="dashboard.php" class="fw-semibold">Admin area <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="pb-5">
    <div class="container">
        <div class="surface-card p-4 p-lg-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <h2 class="fw-bold mb-2">Need clothes, books, accessories, or other supplies?</h2>
                    <p class="text-muted mb-lg-0">Create a request with the required category, item name, quantity, urgency, and collection center details. Matching materials can be found from the donation directory.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a class="btn btn-danger btn-lg" href="material_requests.php"><i class="bi bi-clipboard2-pulse"></i> Create Request</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
