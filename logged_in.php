<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

$user = current_user();
$pageTitle = 'User Dashboard';

$offersStatement = db()->prepare(
    'SELECT donors.*, centers.name AS center_name
     FROM donors
     LEFT JOIN centers ON centers.id = donors.center_id
     WHERE donors.user_id = ?
     ORDER BY donors.updated_at DESC
     LIMIT 5'
);
$offersStatement->execute([$user['id']]);
$offers = $offersStatement->fetchAll();

$requestsStatement = db()->prepare(
    'SELECT *
     FROM material_requests
     WHERE user_id = ?
     ORDER BY request_time DESC
     LIMIT 5'
);
$requestsStatement->execute([$user['id']]);
$recentRequests = $requestsStatement->fetchAll();

$recordsStatement = db()->prepare(
    'SELECT *
     FROM donation_records
     WHERE user_id = ?
     ORDER BY donated_at DESC
     LIMIT 5'
);
$recordsStatement->execute([$user['id']]);
$recentRecords = $recordsStatement->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <div class="row align-items-center g-3">
            <div class="col-lg-8">
                <span class="badge text-bg-light mb-3">Member dashboard</span>
                <h1 class="fw-bold mb-2">Welcome, <?php echo e($user['first_name']); ?>.</h1>
                <p class="mb-0 text-white-50">Manage material offers, create item requests, search available donations, and keep donation history updated.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a class="btn btn-light" href="donor_register.php"><i class="bi bi-bag-heart"></i> Donate Items</a>
            </div>
        </div>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="metric-card p-4">
                    <span class="icon-box"><i class="bi bi-bag-heart"></i></span>
                    <h2 class="h5 fw-bold mt-3">Donation offers</h2>
                    <?php if ($offers): ?>
                        <p class="text-muted mb-2"><?php echo count($offers); ?> recent material offer<?php echo count($offers) === 1 ? '' : 's'; ?></p>
                        <span class="badge badge-success-soft">Ready to help</span>
                    <?php else: ?>
                        <p class="text-muted mb-3">You have not listed any material donations yet.</p>
                        <a href="donor_register.php" class="btn btn-outline-danger btn-sm">Add items</a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-md-4">
                <div class="metric-card p-4">
                    <span class="icon-box blue"><i class="bi bi-search"></i></span>
                    <h2 class="h5 fw-bold mt-3">Find materials</h2>
                    <p class="text-muted mb-3">Filter active donation offers by category and item name.</p>
                    <a href="available_to_donate.php" class="btn btn-outline-primary btn-sm">Search directory</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="metric-card p-4">
                    <span class="icon-box teal"><i class="bi bi-clipboard2-pulse"></i></span>
                    <h2 class="h5 fw-bold mt-3">Material requests</h2>
                    <p class="text-muted mb-3">Create and track requests for people or organizations.</p>
                    <a href="material_requests.php" class="btn btn-outline-success btn-sm">Open requests</a>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="surface-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h5 fw-bold mb-0">Recent requests</h2>
                        <a href="material_requests.php" class="small fw-semibold">View all</a>
                    </div>
                    <?php if (!$recentRequests): ?>
                        <p class="text-muted mb-0">No material requests yet.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-sm mb-0">
                                <thead>
                                    <tr>
                                        <th>Item</th>
                                        <th>Category</th>
                                        <th>Status</th>
                                        <th>Requested</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentRequests as $request): ?>
                                        <tr>
                                            <td><?php echo e($request['item_name']); ?></td>
                                            <td><?php echo e($request['category']); ?></td>
                                            <td><span class="badge badge-soft"><?php echo e($request['status']); ?></span></td>
                                            <td><?php echo e(date('d M Y', strtotime($request['request_time']))); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="surface-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h5 fw-bold mb-0">Donation records</h2>
                        <a href="donation_record.php" class="small fw-semibold">Manage</a>
                    </div>
                    <?php if (!$recentRecords): ?>
                        <p class="text-muted mb-0">No donation records yet.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-sm mb-0">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Item</th>
                                        <th>Category</th>
                                        <th>Qty</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentRecords as $record): ?>
                                        <tr>
                                            <td><?php echo e(date('d M Y', strtotime($record['donated_at']))); ?></td>
                                            <td><?php echo e($record['item_name']); ?></td>
                                            <td><?php echo e($record['category']); ?></td>
                                            <td><?php echo e($record['quantity']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
