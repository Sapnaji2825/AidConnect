<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

$user = current_user();
$pageTitle = 'Material Requests';
$errors = [];

$centers = db()->query('SELECT id, name, city FROM centers ORDER BY name')->fetchAll();

if (is_post()) {
    verify_csrf();
    $action = $_POST['action'] ?? 'create_request';

    if ($action === 'delete_request') {
        $requestId = (int) ($_POST['request_id'] ?? 0);
        $statement = db()->prepare("DELETE FROM material_requests WHERE id = ? AND user_id = ? AND status IN ('Open', 'Cancelled')");
        $statement->execute([$requestId, $user['id']]);
        set_flash('success', 'Request removed.');
        redirect('material_requests.php');
    }

    $recipientName = trim($_POST['recipient_name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $itemName = trim($_POST['item_name'] ?? '');
    $requestType = trim($_POST['request_type'] ?? 'Normal');
    $quantity = (int) ($_POST['quantity'] ?? 1);
    $centerId = ($_POST['center_id'] ?? '') !== '' ? (int) $_POST['center_id'] : null;
    $phone = trim($_POST['phone'] ?? $user['phone']);
    $address = trim($_POST['address'] ?? $user['address']);
    $zipCode = trim($_POST['zip_code'] ?? $user['zip_code']);

    if ($recipientName === '') {
        $errors[] = 'Recipient or organization name is required.';
    }

    if (!in_array($category, material_categories(), true)) {
        $errors[] = 'Select a valid material category.';
    }

    if ($itemName === '') {
        $errors[] = 'Item name is required.';
    }

    if (!in_array($requestType, request_types(), true)) {
        $errors[] = 'Select a valid request type.';
    }

    if ($quantity < 1 || $quantity > 500) {
        $errors[] = 'Quantity must be between 1 and 500.';
    }

    if ($phone === '' || $address === '' || $zipCode === '') {
        $errors[] = 'Phone, address, and zip code are required.';
    }

    if (!$errors) {
        $statement = db()->prepare(
            'INSERT INTO material_requests (user_id, center_id, recipient_name, category, item_name, request_type, quantity, phone, address, zip_code)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $statement->execute([
            $user['id'],
            $centerId,
            $recipientName,
            $category,
            $itemName,
            $requestType,
            $quantity,
            $phone,
            $address,
            $zipCode,
        ]);
        set_flash('success', 'Material request created successfully.');
        redirect('material_requests.php');
    }
}

$statement = db()->prepare(
    'SELECT material_requests.*, centers.name AS center_name
     FROM material_requests
     LEFT JOIN centers ON centers.id = material_requests.center_id
     WHERE material_requests.user_id = ?
     ORDER BY material_requests.request_time DESC'
);
$statement->execute([$user['id']]);
$requests = $statement->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <span class="badge text-bg-light mb-3">Material requests</span>
        <h1 class="fw-bold mb-2">Create and track material requests.</h1>
        <p class="text-white-50 mb-0">Request clothes, accessories, books, footwear, electronics, or other usable items.</p>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="surface-card p-4">
                    <h2 class="h5 fw-bold mb-3">New request</h2>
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
                        <input type="hidden" name="action" value="create_request">
                        <div class="col-12">
                            <label class="form-label" for="recipient_name">Recipient / organization</label>
                            <input class="form-control" id="recipient_name" name="recipient_name" value="<?php echo e($user['first_name'] . ' ' . $user['last_name']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="category">Category</label>
                            <select class="form-select" id="category" name="category" required>
                                <option value="">Select category</option>
                                <?php foreach (material_categories() as $category): ?>
                                    <option value="<?php echo e($category); ?>"><?php echo e($category); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="item_name">Item name</label>
                            <input class="form-control" id="item_name" name="item_name" placeholder="Example: school bags" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="request_type">Urgency</label>
                            <select class="form-select" id="request_type" name="request_type" required>
                                <?php foreach (request_types() as $type): ?>
                                    <option value="<?php echo e($type); ?>"><?php echo e($type); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="quantity">Quantity</label>
                            <input type="number" class="form-control" id="quantity" name="quantity" min="1" max="500" value="1" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="center_id">Collection center</label>
                            <select class="form-select" id="center_id" name="center_id">
                                <option value="">No center selected</option>
                                <?php foreach ($centers as $center): ?>
                                    <option value="<?php echo e($center['id']); ?>"><?php echo e($center['name'] . ' - ' . $center['city']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="phone">Contact phone</label>
                            <input class="form-control" id="phone" name="phone" value="<?php echo e($user['phone']); ?>" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label" for="address">Address</label>
                            <input class="form-control" id="address" name="address" value="<?php echo e($user['address']); ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="zip_code">Zip code</label>
                            <input class="form-control" id="zip_code" name="zip_code" value="<?php echo e($user['zip_code']); ?>" required>
                        </div>
                        <div class="col-12 d-grid">
                            <button class="btn btn-danger" type="submit"><i class="bi bi-plus-circle"></i> Submit request</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="surface-card p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h5 fw-bold mb-0">My requests</h2>
                        <a class="btn btn-outline-primary btn-sm" href="available_to_donate.php"><i class="bi bi-search"></i> Search materials</a>
                    </div>
                    <?php if (!$requests): ?>
                        <p class="text-muted mb-0">No requests created yet.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>Recipient</th>
                                        <th>Need</th>
                                        <th>Center</th>
                                        <th>Status</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($requests as $request): ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo e($request['recipient_name']); ?></strong><br>
                                                <span class="small text-muted"><?php echo e(date('d M Y', strtotime($request['request_time']))); ?></span>
                                            </td>
                                            <td><?php echo e($request['item_name']); ?><br><span class="small text-muted"><?php echo e($request['category']); ?>, <?php echo e($request['request_type']); ?>, Qty <?php echo e($request['quantity']); ?></span></td>
                                            <td><?php echo e($request['center_name'] ?: 'Not selected'); ?></td>
                                            <td><span class="badge badge-soft"><?php echo e($request['status']); ?></span></td>
                                            <td class="text-end">
                                                <?php if (in_array($request['status'], ['Open', 'Cancelled'], true)): ?>
                                                    <form method="post" onsubmit="return confirm('Delete this request?');">
                                                        <?php echo csrf_field(); ?>
                                                        <input type="hidden" name="action" value="delete_request">
                                                        <input type="hidden" name="request_id" value="<?php echo e($request['id']); ?>">
                                                        <button class="btn btn-outline-danger btn-sm" type="submit"><i class="bi bi-trash"></i></button>
                                                    </form>
                                                <?php endif; ?>
                                            </td>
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
