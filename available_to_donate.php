<?php
require_once __DIR__ . '/includes/auth.php';

$pageTitle = 'Find Materials';
$category = trim($_GET['category'] ?? '');
$itemName = trim($_GET['item_name'] ?? '');

$conditions = ["donors.availability_status = 'Available'", "users.status = 'Active'"];
$params = [];

if ($category !== '' && in_array($category, material_categories(), true)) {
    $conditions[] = 'donors.category = ?';
    $params[] = $category;
}

if ($itemName !== '') {
    $conditions[] = 'donors.item_name LIKE ?';
    $params[] = '%' . $itemName . '%';
}

$sql = 'SELECT donors.*, users.first_name, users.last_name, users.email, users.phone, users.address, users.zip_code, centers.name AS center_name, centers.city AS center_city
        FROM donors
        INNER JOIN users ON users.id = donors.user_id
        LEFT JOIN centers ON centers.id = donors.center_id
        WHERE ' . implode(' AND ', $conditions) . '
        ORDER BY donors.updated_at DESC';

$statement = db()->prepare($sql);
$statement->execute($params);
$donors = $statement->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <span class="badge text-bg-light mb-3">Search materials</span>
        <h1 class="fw-bold mb-2">Find available clothes, accessories, books, and other donated items.</h1>
        <p class="text-white-50 mb-0">Use filters to quickly find matching material offers with contact and collection center information.</p>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <div class="surface-card p-4 mb-4">
            <form method="get" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label" for="category">Category</label>
                    <select class="form-select" id="category" name="category">
                        <option value="">All categories</option>
                        <?php foreach (material_categories() as $cat): ?>
                            <option value="<?php echo e($cat); ?>" <?php echo selected_value($category, $cat); ?>><?php echo e($cat); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="item_name">Item name</label>
                    <input class="form-control" id="item_name" name="item_name" value="<?php echo e($itemName); ?>" placeholder="Example: jacket, bag, textbook">
                </div>
                <div class="col-md-4 d-grid d-md-flex gap-2">
                    <button class="btn btn-danger" type="submit"><i class="bi bi-search"></i> Search</button>
                    <a class="btn btn-outline-secondary" href="available_to_donate.php">Reset</a>
                </div>
            </form>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h4 fw-bold mb-0"><?php echo count($donors); ?> material offer<?php echo count($donors) === 1 ? '' : 's'; ?> found</h2>
            <?php if (is_logged_in()): ?>
                <a class="btn btn-outline-danger btn-sm" href="material_requests.php"><i class="bi bi-plus-circle"></i> Create request</a>
            <?php endif; ?>
        </div>

        <?php if (!$donors): ?>
            <div class="surface-card p-5 text-center">
                <span class="icon-box mx-auto"><i class="bi bi-search"></i></span>
                <h3 class="h5 fw-bold mt-3">No matching materials found</h3>
                <p class="text-muted mb-0">Try a different category or item name, or add a new donation offer.</p>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($donors as $donor): ?>
                    <div class="col-md-6 col-xl-4">
                        <div class="donor-card p-4">
                            <div class="d-flex justify-content-between align-items-start gap-3">
                                <div>
                                    <h3 class="h5 fw-bold mb-1"><?php echo e($donor['item_name']); ?></h3>
                                    <p class="text-muted small mb-0">Offered by <?php echo e($donor['first_name'] . ' ' . $donor['last_name']); ?></p>
                                </div>
                                <span class="badge badge-success-soft"><?php echo e($donor['availability_status']); ?></span>
                            </div>
                            <hr>
                            <div class="row g-3 small">
                                <div class="col-6">
                                    <span class="text-muted d-block">Category</span>
                                    <strong><?php echo e($donor['category']); ?></strong>
                                </div>
                                <div class="col-6">
                                    <span class="text-muted d-block">Quantity</span>
                                    <strong><?php echo e($donor['quantity']); ?></strong>
                                </div>
                                <div class="col-6">
                                    <span class="text-muted d-block">Condition</span>
                                    <strong><?php echo e($donor['condition_status']); ?></strong>
                                </div>
                                <div class="col-6">
                                    <span class="text-muted d-block">Transfer</span>
                                    <strong><?php echo e($donor['pickup_method']); ?></strong>
                                </div>
                            </div>
                            <?php if ($donor['description']): ?>
                                <p class="text-muted small mt-3 mb-0"><?php echo e($donor['description']); ?></p>
                            <?php endif; ?>
                            <div class="mt-3 small">
                                <div><i class="bi bi-building text-danger"></i> <?php echo e($donor['center_name'] ?: 'No center selected'); ?><?php echo $donor['center_city'] ? ' - ' . e($donor['center_city']) : ''; ?></div>
                                <div><i class="bi bi-telephone text-danger"></i> <?php echo e($donor['phone']); ?></div>
                                <div><i class="bi bi-envelope text-danger"></i> <?php echo e($donor['email']); ?></div>
                                <div><i class="bi bi-geo-alt text-danger"></i> <?php echo e($donor['address'] . ' - ' . $donor['zip_code']); ?></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
