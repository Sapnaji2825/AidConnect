<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

$user = current_user();
$pageTitle = 'Donation Records';
$errors = [];

$offersStatement = db()->prepare('SELECT * FROM donors WHERE user_id = ? ORDER BY updated_at DESC');
$offersStatement->execute([$user['id']]);
$offers = $offersStatement->fetchAll();

$centers = db()->query('SELECT id, name, city FROM centers ORDER BY name')->fetchAll();
$requests = db()->query("SELECT id, recipient_name, category, item_name FROM material_requests WHERE status IN ('Open', 'Matched') ORDER BY request_time DESC")->fetchAll();

if (is_post()) {
    verify_csrf();

    if (!$offers) {
        set_flash('warning', 'Create a material donation offer before adding donation records.');
        redirect('donor_register.php');
    }

    $donorId = (int) ($_POST['donor_id'] ?? 0);
    $category = trim($_POST['category'] ?? '');
    $itemName = trim($_POST['item_name'] ?? '');
    $quantity = (int) ($_POST['quantity'] ?? 1);
    $donatedAt = trim($_POST['donated_at'] ?? '');
    $notes = trim($_POST['notes'] ?? '');
    $centerId = ($_POST['center_id'] ?? '') !== '' ? (int) $_POST['center_id'] : null;
    $requestId = ($_POST['material_request_id'] ?? '') !== '' ? (int) $_POST['material_request_id'] : null;

    $validOfferIds = array_map(static fn ($offer) => (int) $offer['id'], $offers);
    if (!in_array($donorId, $validOfferIds, true)) {
        $errors[] = 'Select one of your donation offers.';
    }

    if (!in_array($category, material_categories(), true)) {
        $errors[] = 'Select a valid material category.';
    }

    if ($itemName === '') {
        $errors[] = 'Item name is required.';
    }

    if ($quantity < 1 || $quantity > 500) {
        $errors[] = 'Quantity must be between 1 and 500.';
    }

    if ($donatedAt === '') {
        $errors[] = 'Donation date is required.';
    }

    if (!$errors) {
        $statement = db()->prepare(
            'INSERT INTO donation_records (donor_id, user_id, material_request_id, center_id, category, item_name, quantity, notes, donated_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $statement->execute([
            $donorId,
            $user['id'],
            $requestId,
            $centerId,
            $category,
            $itemName,
            $quantity,
            $notes,
            $donatedAt,
        ]);

        $updateOffer = db()->prepare("UPDATE donors SET availability_status = 'Delivered' WHERE id = ? AND user_id = ?");
        $updateOffer->execute([$donorId, $user['id']]);

        if ($requestId) {
            $update = db()->prepare("UPDATE material_requests SET status = 'Completed' WHERE id = ?");
            $update->execute([$requestId]);
        }

        set_flash('success', 'Donation record saved.');
        redirect('donation_record.php');
    }
}

$recordsStatement = db()->prepare(
    'SELECT donation_records.*, centers.name AS center_name, material_requests.recipient_name
     FROM donation_records
     LEFT JOIN centers ON centers.id = donation_records.center_id
     LEFT JOIN material_requests ON material_requests.id = donation_records.material_request_id
     WHERE donation_records.user_id = ?
     ORDER BY donation_records.donated_at DESC'
);
$recordsStatement->execute([$user['id']]);
$records = $recordsStatement->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <span class="badge text-bg-light mb-3">Donation history</span>
        <h1 class="fw-bold mb-2">Track material donation records.</h1>
        <p class="text-white-50 mb-0">Keep clean records for donated materials, centers, notes, and related requests.</p>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <?php if (!$offers): ?>
            <div class="surface-card p-5 text-center">
                <span class="icon-box mx-auto"><i class="bi bi-bag-heart"></i></span>
                <h2 class="h4 fw-bold mt-3">Create a donation offer first</h2>
                <p class="text-muted">Donation records are linked to a material offer for clean reporting.</p>
                <a class="btn btn-danger" href="donor_register.php">Open donation form</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="surface-card p-4">
                        <h2 class="h5 fw-bold mb-3">Add record</h2>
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
                            <div class="col-12">
                                <label class="form-label" for="donor_id">Donation offer</label>
                                <select class="form-select" id="donor_id" name="donor_id" required>
                                    <?php foreach ($offers as $offer): ?>
                                        <option value="<?php echo e($offer['id']); ?>">
                                            <?php echo e($offer['item_name'] . ' - Qty ' . $offer['quantity']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="category">Category</label>
                                <select class="form-select" id="category" name="category" required>
                                    <?php foreach (material_categories() as $category): ?>
                                        <option value="<?php echo e($category); ?>"><?php echo e($category); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="item_name">Item name</label>
                                <input class="form-control" id="item_name" name="item_name" value="<?php echo e($offers[0]['item_name']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="quantity">Quantity</label>
                                <input type="number" class="form-control" id="quantity" name="quantity" min="1" max="500" value="1" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="donated_at">Donation date</label>
                                <input type="date" class="form-control" id="donated_at" name="donated_at" value="<?php echo e(date('Y-m-d')); ?>" required>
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
                                <label class="form-label" for="material_request_id">Related request</label>
                                <select class="form-select" id="material_request_id" name="material_request_id">
                                    <option value="">No request selected</option>
                                    <?php foreach ($requests as $request): ?>
                                        <option value="<?php echo e($request['id']); ?>">
                                            #<?php echo e($request['id']); ?> - <?php echo e($request['recipient_name'] . ' needs ' . $request['item_name'] . ' (' . $request['category'] . ')'); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="notes">Notes</label>
                                <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
                            </div>
                            <div class="col-12 d-grid">
                                <button class="btn btn-danger" type="submit"><i class="bi bi-save"></i> Save record</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="surface-card p-4">
                        <h2 class="h5 fw-bold mb-3">My history</h2>
                        <?php if (!$records): ?>
                            <p class="text-muted mb-0">No donation records yet.</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Item</th>
                                            <th>Center</th>
                                            <th>Qty</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($records as $record): ?>
                                            <tr>
                                                <td><?php echo e(date('d M Y', strtotime($record['donated_at']))); ?></td>
                                                <td>
                                                    <?php echo e($record['item_name']); ?><br>
                                                    <span class="small text-muted"><?php echo e($record['category']); ?><?php echo $record['recipient_name'] ? ' for ' . e($record['recipient_name']) : ''; ?></span>
                                                </td>
                                                <td><?php echo e($record['center_name'] ?: 'Not selected'); ?></td>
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
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
