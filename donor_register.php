<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

$user = current_user();
$pageTitle = 'Donate Items';
$errors = [];

$centers = db()->query('SELECT id, name, city FROM centers ORDER BY name')->fetchAll();

$editId = (int) ($_GET['edit'] ?? 0);
$donor = null;
if ($editId > 0) {
    $statement = db()->prepare('SELECT * FROM donors WHERE id = ? AND user_id = ? LIMIT 1');
    $statement->execute([$editId, $user['id']]);
    $donor = $statement->fetch() ?: null;
}

$prefill = [
    'category' => $donor['category'] ?? '',
    'item_name' => $donor['item_name'] ?? '',
    'quantity' => (string) ($donor['quantity'] ?? 1),
    'condition_status' => $donor['condition_status'] ?? 'Good',
    'pickup_method' => $donor['pickup_method'] ?? 'Drop-off',
    'center_id' => (string) ($donor['center_id'] ?? ''),
    'description' => (string) ($donor['description'] ?? ''),
    'availability_status' => $donor['availability_status'] ?? 'Available',
];

if (!$donor && isset($_GET['request_id'])) {
    $requestStatement = db()->prepare('SELECT category, item_name FROM material_requests WHERE id = ? LIMIT 1');
    $requestStatement->execute([(int) $_GET['request_id']]);
    $request = $requestStatement->fetch();

    if ($request) {
        $prefill['category'] = $request['category'];
        $prefill['item_name'] = $request['item_name'];
    }
}

if (is_post()) {
    verify_csrf();

    $action = $_POST['action'] ?? 'save';

    if ($action === 'delete') {
        $donorId = (int) ($_POST['donor_id'] ?? 0);
        $statement = db()->prepare('DELETE FROM donors WHERE id = ? AND user_id = ?');
        $statement->execute([$donorId, $user['id']]);
        set_flash('success', 'Donation offer deleted.');
        redirect('donor_register.php');
    }

    $donorId = (int) ($_POST['donor_id'] ?? 0);
    $category = trim($_POST['category'] ?? '');
    $itemName = trim($_POST['item_name'] ?? '');
    $quantity = (int) ($_POST['quantity'] ?? 1);
    $conditionStatus = trim($_POST['condition_status'] ?? 'Good');
    $pickupMethod = trim($_POST['pickup_method'] ?? 'Drop-off');
    $centerId = ($_POST['center_id'] ?? '') !== '' ? (int) $_POST['center_id'] : null;
    $description = trim($_POST['description'] ?? '');
    $availabilityStatus = trim($_POST['availability_status'] ?? 'Available');

    if (!in_array($category, material_categories(), true)) {
        $errors[] = 'Select a valid material category.';
    }

    if ($itemName === '') {
        $errors[] = 'Item name is required.';
    }

    if ($quantity < 1 || $quantity > 500) {
        $errors[] = 'Quantity must be between 1 and 500.';
    }

    if (!in_array($conditionStatus, item_conditions(), true)) {
        $errors[] = 'Select a valid item condition.';
    }

    if (!in_array($pickupMethod, pickup_methods(), true)) {
        $errors[] = 'Select a valid pickup method.';
    }

    if (!in_array($availabilityStatus, donor_statuses(), true)) {
        $errors[] = 'Select a valid availability status.';
    }

    if (!$errors) {
        if ($donorId > 0) {
            $statement = db()->prepare(
                'UPDATE donors
                 SET center_id = ?, category = ?, item_name = ?, quantity = ?, condition_status = ?, pickup_method = ?, description = ?, availability_status = ?
                 WHERE id = ? AND user_id = ?'
            );
            $statement->execute([
                $centerId,
                $category,
                $itemName,
                $quantity,
                $conditionStatus,
                $pickupMethod,
                $description,
                $availabilityStatus,
                $donorId,
                $user['id'],
            ]);
            set_flash('success', 'Donation offer updated successfully.');
        } else {
            $statement = db()->prepare(
                'INSERT INTO donors (user_id, center_id, category, item_name, quantity, condition_status, pickup_method, description, availability_status)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $statement->execute([
                $user['id'],
                $centerId,
                $category,
                $itemName,
                $quantity,
                $conditionStatus,
                $pickupMethod,
                $description,
                $availabilityStatus,
            ]);
            set_flash('success', 'Donation offer created successfully.');
        }

        redirect('donor_register.php');
    }

    $prefill = [
        'category' => $category,
        'item_name' => $itemName,
        'quantity' => (string) $quantity,
        'condition_status' => $conditionStatus,
        'pickup_method' => $pickupMethod,
        'center_id' => (string) ($centerId ?? ''),
        'description' => $description,
        'availability_status' => $availabilityStatus,
    ];
}

$offersStatement = db()->prepare(
    'SELECT donors.*, centers.name AS center_name
     FROM donors
     LEFT JOIN centers ON centers.id = donors.center_id
     WHERE donors.user_id = ?
     ORDER BY donors.updated_at DESC'
);
$offersStatement->execute([$user['id']]);
$offers = $offersStatement->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <span class="badge text-bg-light mb-3">Material donation</span>
        <h1 class="fw-bold mb-2"><?php echo $donor ? 'Update donation offer' : 'Donate clothes, accessories, books, and more'; ?></h1>
        <p class="text-white-50 mb-0">List reusable materials so people and organizations can request them.</p>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="surface-card p-4">
                    <h2 class="h5 fw-bold">Your account</h2>
                    <dl class="mb-0">
                        <dt class="small text-muted">Name</dt>
                        <dd><?php echo e($user['first_name'] . ' ' . $user['last_name']); ?></dd>
                        <dt class="small text-muted">Phone</dt>
                        <dd><?php echo e($user['phone']); ?></dd>
                        <dt class="small text-muted">Email</dt>
                        <dd><?php echo e($user['email']); ?></dd>
                        <dt class="small text-muted">Address</dt>
                        <dd class="mb-0"><?php echo e($user['address']); ?></dd>
                    </dl>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="surface-card p-4 p-lg-5">
                    <?php if ($errors): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="post" class="row g-3">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="action" value="save">
                        <input type="hidden" name="donor_id" value="<?php echo e($donor['id'] ?? 0); ?>">
                        <div class="col-md-6">
                            <label class="form-label" for="category">Category</label>
                            <select class="form-select" id="category" name="category" required>
                                <option value="">Select category</option>
                                <?php foreach (material_categories() as $category): ?>
                                    <option value="<?php echo e($category); ?>" <?php echo selected_value($prefill['category'], $category); ?>><?php echo e($category); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="item_name">Item name</label>
                            <input class="form-control" id="item_name" name="item_name" value="<?php echo e($prefill['item_name']); ?>" placeholder="Example: winter jackets, school bags" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="quantity">Quantity</label>
                            <input type="number" min="1" max="500" class="form-control" id="quantity" name="quantity" value="<?php echo e($prefill['quantity']); ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="condition_status">Condition</label>
                            <select class="form-select" id="condition_status" name="condition_status" required>
                                <?php foreach (item_conditions() as $condition): ?>
                                    <option value="<?php echo e($condition); ?>" <?php echo selected_value($prefill['condition_status'], $condition); ?>><?php echo e($condition); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="pickup_method">Transfer method</label>
                            <select class="form-select" id="pickup_method" name="pickup_method" required>
                                <?php foreach (pickup_methods() as $method): ?>
                                    <option value="<?php echo e($method); ?>" <?php echo selected_value($prefill['pickup_method'], $method); ?>><?php echo e($method); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="availability_status">Availability</label>
                            <select class="form-select" id="availability_status" name="availability_status" required>
                                <?php foreach (donor_statuses() as $status): ?>
                                    <option value="<?php echo e($status); ?>" <?php echo selected_value($prefill['availability_status'], $status); ?>><?php echo e($status); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="center_id">Collection center</label>
                            <select class="form-select" id="center_id" name="center_id">
                                <option value="">No center selected</option>
                                <?php foreach ($centers as $center): ?>
                                    <option value="<?php echo e($center['id']); ?>" <?php echo selected_value($prefill['center_id'], (string) $center['id']); ?>>
                                        <?php echo e($center['name'] . ' - ' . $center['city']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="description">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="4" placeholder="Mention sizes, color, usable condition, pickup timing, or other notes."><?php echo e($prefill['description']); ?></textarea>
                        </div>
                        <div class="col-12 d-grid d-md-flex gap-2">
                            <button class="btn btn-danger btn-lg" type="submit"><i class="bi bi-check2-circle"></i> Save donation offer</button>
                            <a class="btn btn-outline-secondary btn-lg" href="available_to_donate.php">View material directory</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="surface-card p-4 mt-4">
            <h2 class="h5 fw-bold mb-3">My donation offers</h2>
            <?php if (!$offers): ?>
                <p class="text-muted mb-0">No material donation offers yet.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Category</th>
                                <th>Qty</th>
                                <th>Condition</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($offers as $offer): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo e($offer['item_name']); ?></strong><br>
                                        <span class="small text-muted"><?php echo e($offer['center_name'] ?: 'No center selected'); ?></span>
                                    </td>
                                    <td><?php echo e($offer['category']); ?></td>
                                    <td><?php echo e($offer['quantity']); ?></td>
                                    <td><?php echo e($offer['condition_status']); ?></td>
                                    <td><span class="badge badge-success-soft"><?php echo e($offer['availability_status']); ?></span></td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-2">
                                            <a class="btn btn-outline-primary btn-sm" href="donor_register.php?edit=<?php echo e($offer['id']); ?>"><i class="bi bi-pencil"></i></a>
                                            <form method="post" onsubmit="return confirm('Delete this donation offer?');">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="donor_id" value="<?php echo e($offer['id']); ?>">
                                                <button class="btn btn-outline-danger btn-sm" type="submit"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
