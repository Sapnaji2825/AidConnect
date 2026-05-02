<?php
require_once __DIR__ . '/includes/auth.php';
require_admin();

$admin = current_user();
$pageTitle = 'Admin Dashboard';

if (is_post()) {
    verify_csrf();

    $action = $_POST['action'] ?? '';

    if ($action === 'update_user_status') {
        $userId = (int) ($_POST['user_id'] ?? 0);
        $status = $_POST['status'] ?? 'Active';

        if (in_array($status, ['Active', 'Inactive'], true) && $userId !== (int) $admin['id']) {
            $statement = db()->prepare('UPDATE users SET status = ? WHERE id = ?');
            $statement->execute([$status, $userId]);
            set_flash('success', 'User status updated.');
        }
        redirect('dashboard.php#users');
    }

    if ($action === 'delete_user') {
        $userId = (int) ($_POST['user_id'] ?? 0);

        if ($userId !== (int) $admin['id']) {
            $statement = db()->prepare("DELETE FROM users WHERE id = ? AND role <> 'admin'");
            $statement->execute([$userId]);
            set_flash('success', 'User deleted.');
        }
        redirect('dashboard.php#users');
    }

    if ($action === 'update_donor_status') {
        $donorId = (int) ($_POST['donor_id'] ?? 0);
        $status = $_POST['availability_status'] ?? 'Available';

        if (in_array($status, donor_statuses(), true)) {
            $statement = db()->prepare('UPDATE donors SET availability_status = ? WHERE id = ?');
            $statement->execute([$status, $donorId]);
            set_flash('success', 'Donation offer status updated.');
        }
        redirect('dashboard.php#donations');
    }

    if ($action === 'delete_donor') {
        $donorId = (int) ($_POST['donor_id'] ?? 0);
        $statement = db()->prepare('DELETE FROM donors WHERE id = ?');
        $statement->execute([$donorId]);
        set_flash('success', 'Donation offer deleted.');
        redirect('dashboard.php#donations');
    }

    if ($action === 'update_request_status') {
        $requestId = (int) ($_POST['request_id'] ?? 0);
        $status = $_POST['status'] ?? 'Open';

        if (in_array($status, request_statuses(), true)) {
            $statement = db()->prepare('UPDATE material_requests SET status = ? WHERE id = ?');
            $statement->execute([$status, $requestId]);
            set_flash('success', 'Request status updated.');
        }
        redirect('dashboard.php#requests');
    }

    if ($action === 'delete_request') {
        $requestId = (int) ($_POST['request_id'] ?? 0);
        $statement = db()->prepare('DELETE FROM material_requests WHERE id = ?');
        $statement->execute([$requestId]);
        set_flash('success', 'Request deleted.');
        redirect('dashboard.php#requests');
    }

    if ($action === 'save_center') {
        $centerId = (int) ($_POST['center_id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $contactPerson = trim($_POST['contact_person'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $state = trim($_POST['state'] ?? '');
        $zipCode = trim($_POST['zip_code'] ?? '');

        if ($name && $phone && $address && $city && $state && $zipCode) {
            if ($centerId > 0) {
                $statement = db()->prepare(
                    'UPDATE centers SET name = ?, contact_person = ?, phone = ?, email = ?, address = ?, city = ?, state = ?, zip_code = ? WHERE id = ?'
                );
                $statement->execute([$name, $contactPerson, $phone, $email, $address, $city, $state, $zipCode, $centerId]);
                set_flash('success', 'Collection center updated.');
            } else {
                $statement = db()->prepare(
                    'INSERT INTO centers (name, contact_person, phone, email, address, city, state, zip_code)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
                );
                $statement->execute([$name, $contactPerson, $phone, $email, $address, $city, $state, $zipCode]);
                set_flash('success', 'Collection center added.');
            }
        } else {
            set_flash('danger', 'Center name, phone, address, city, state, and zip code are required.');
        }

        redirect('dashboard.php#centers');
    }

    if ($action === 'delete_center') {
        $centerId = (int) ($_POST['center_id'] ?? 0);
        $statement = db()->prepare('DELETE FROM centers WHERE id = ?');
        $statement->execute([$centerId]);
        set_flash('success', 'Collection center deleted.');
        redirect('dashboard.php#centers');
    }
}

$counts = db()->query(
    "SELECT
        (SELECT COUNT(*) FROM users WHERE role = 'user') AS users_count,
        (SELECT COUNT(*) FROM donors) AS donors_count,
        (SELECT COUNT(*) FROM material_requests WHERE status = 'Open') AS open_requests_count,
        (SELECT COUNT(*) FROM donation_records) AS records_count"
)->fetch();

$users = db()->query(
    "SELECT users.*, TIMESTAMPDIFF(YEAR, users.date_of_birth, CURDATE()) AS age,
        (SELECT COUNT(*) FROM donors WHERE donors.user_id = users.id) AS offer_count
     FROM users
     ORDER BY users.created_at DESC"
)->fetchAll();

$donors = db()->query(
    'SELECT donors.*, users.first_name, users.last_name, users.email, users.phone, centers.name AS center_name
     FROM donors
     INNER JOIN users ON users.id = donors.user_id
     LEFT JOIN centers ON centers.id = donors.center_id
     ORDER BY donors.updated_at DESC'
)->fetchAll();

$requests = db()->query(
    'SELECT material_requests.*, users.first_name, users.last_name, centers.name AS center_name
     FROM material_requests
     INNER JOIN users ON users.id = material_requests.user_id
     LEFT JOIN centers ON centers.id = material_requests.center_id
     ORDER BY material_requests.request_time DESC'
)->fetchAll();

$centers = db()->query('SELECT * FROM centers ORDER BY name')->fetchAll();

$records = db()->query(
    'SELECT donation_records.*, users.first_name, users.last_name, centers.name AS center_name, material_requests.recipient_name
     FROM donation_records
     INNER JOIN users ON users.id = donation_records.user_id
     LEFT JOIN centers ON centers.id = donation_records.center_id
     LEFT JOIN material_requests ON material_requests.id = donation_records.material_request_id
     ORDER BY donation_records.donated_at DESC'
)->fetchAll();

$editCenter = null;
if (isset($_GET['edit_center'])) {
    $statement = db()->prepare('SELECT * FROM centers WHERE id = ? LIMIT 1');
    $statement->execute([(int) $_GET['edit_center']]);
    $editCenter = $statement->fetch() ?: null;
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <span class="badge text-bg-light mb-3">Admin dashboard</span>
        <h1 class="fw-bold mb-2">Manage the material donation system.</h1>
        <p class="text-white-50 mb-0">View users, material offers, requests, collection centers, and donation records from one place.</p>
    </div>
</section>

<section class="py-4">
    <div class="container">
        <div class="row g-3">
            <div class="col-sm-6 col-xl-3">
                <div class="metric-card p-4">
                    <span class="icon-box blue"><i class="bi bi-people"></i></span>
                    <div class="fs-2 fw-bold mt-3"><?php echo e($counts['users_count']); ?></div>
                    <div class="text-muted">Registered users</div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="metric-card p-4">
                    <span class="icon-box"><i class="bi bi-bag-heart"></i></span>
                    <div class="fs-2 fw-bold mt-3"><?php echo e($counts['donors_count']); ?></div>
                    <div class="text-muted">Material offers</div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="metric-card p-4">
                    <span class="icon-box teal"><i class="bi bi-clipboard2-pulse"></i></span>
                    <div class="fs-2 fw-bold mt-3"><?php echo e($counts['open_requests_count']); ?></div>
                    <div class="text-muted">Open requests</div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="metric-card p-4">
                    <span class="icon-box"><i class="bi bi-journal-check"></i></span>
                    <div class="fs-2 fw-bold mt-3"><?php echo e($counts['records_count']); ?></div>
                    <div class="text-muted">Donation records</div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="pb-5" id="users">
    <div class="container">
        <div class="surface-card p-4 mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h2 class="h4 fw-bold mb-0">Users</h2>
                <a class="btn btn-outline-danger btn-sm" href="registration.php"><i class="bi bi-person-plus"></i> Create user</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Age</th>
                            <th>Offers</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $row): ?>
                            <tr>
                                <td>
                                    <strong><?php echo e($row['first_name'] . ' ' . $row['last_name']); ?></strong><br>
                                    <span class="small text-muted"><?php echo e($row['phone']); ?></span>
                                </td>
                                <td><?php echo e($row['email']); ?></td>
                                <td><?php echo e($row['age']); ?></td>
                                <td><?php echo e($row['offer_count']); ?></td>
                                <td><span class="badge <?php echo $row['role'] === 'admin' ? 'text-bg-dark' : 'badge-soft'; ?>"><?php echo e($row['role']); ?></span></td>
                                <td>
                                    <form method="post" class="d-flex gap-2">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="action" value="update_user_status">
                                        <input type="hidden" name="user_id" value="<?php echo e($row['id']); ?>">
                                        <select class="form-select form-select-sm" name="status" <?php echo (int) $row['id'] === (int) $admin['id'] ? 'disabled' : ''; ?>>
                                            <option value="Active" <?php echo selected_value($row['status'], 'Active'); ?>>Active</option>
                                            <option value="Inactive" <?php echo selected_value($row['status'], 'Inactive'); ?>>Inactive</option>
                                        </select>
                                        <?php if ((int) $row['id'] !== (int) $admin['id']): ?>
                                            <button class="btn btn-outline-primary btn-sm" type="submit">Save</button>
                                        <?php endif; ?>
                                    </form>
                                </td>
                                <td class="text-end">
                                    <?php if ($row['role'] !== 'admin'): ?>
                                        <form method="post" onsubmit="return confirm('Delete this user and related records?');">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="action" value="delete_user">
                                            <input type="hidden" name="user_id" value="<?php echo e($row['id']); ?>">
                                            <button class="btn btn-outline-danger btn-sm" type="submit"><i class="bi bi-trash"></i></button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="surface-card p-4 mb-4" id="donations">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h2 class="h4 fw-bold mb-0">Material offers</h2>
                <a class="btn btn-outline-primary btn-sm" href="available_to_donate.php"><i class="bi bi-search"></i> Search page</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Donor</th>
                            <th>Item</th>
                            <th>Category</th>
                            <th>Center</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($donors as $donor): ?>
                            <tr>
                                <td>
                                    <strong><?php echo e($donor['first_name'] . ' ' . $donor['last_name']); ?></strong><br>
                                    <span class="small text-muted"><?php echo e($donor['email']); ?>, <?php echo e($donor['phone']); ?></span>
                                </td>
                                <td><?php echo e($donor['item_name']); ?><br><span class="small text-muted">Qty <?php echo e($donor['quantity']); ?>, <?php echo e($donor['condition_status']); ?></span></td>
                                <td><?php echo e($donor['category']); ?></td>
                                <td><?php echo e($donor['center_name'] ?: 'Not selected'); ?></td>
                                <td>
                                    <form method="post" class="d-flex gap-2">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="action" value="update_donor_status">
                                        <input type="hidden" name="donor_id" value="<?php echo e($donor['id']); ?>">
                                        <select class="form-select form-select-sm" name="availability_status">
                                            <?php foreach (donor_statuses() as $status): ?>
                                                <option value="<?php echo e($status); ?>" <?php echo selected_value($donor['availability_status'], $status); ?>><?php echo e($status); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button class="btn btn-outline-primary btn-sm" type="submit">Save</button>
                                    </form>
                                </td>
                                <td class="text-end">
                                    <form method="post" onsubmit="return confirm('Delete this donation offer?');">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="action" value="delete_donor">
                                        <input type="hidden" name="donor_id" value="<?php echo e($donor['id']); ?>">
                                        <button class="btn btn-outline-danger btn-sm" type="submit"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="surface-card p-4 mb-4" id="requests">
            <h2 class="h4 fw-bold mb-3">Material requests</h2>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Recipient</th>
                            <th>Requested by</th>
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
                                <td><?php echo e($request['first_name'] . ' ' . $request['last_name']); ?></td>
                                <td><?php echo e($request['item_name']); ?><br><span class="small text-muted"><?php echo e($request['category']); ?>, <?php echo e($request['request_type']); ?>, Qty <?php echo e($request['quantity']); ?></span></td>
                                <td><?php echo e($request['center_name'] ?: 'Not selected'); ?></td>
                                <td>
                                    <form method="post" class="d-flex gap-2">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="action" value="update_request_status">
                                        <input type="hidden" name="request_id" value="<?php echo e($request['id']); ?>">
                                        <select class="form-select form-select-sm" name="status">
                                            <?php foreach (request_statuses() as $status): ?>
                                                <option value="<?php echo e($status); ?>" <?php echo selected_value($request['status'], $status); ?>><?php echo e($status); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button class="btn btn-outline-primary btn-sm" type="submit">Save</button>
                                    </form>
                                </td>
                                <td class="text-end">
                                    <form method="post" onsubmit="return confirm('Delete this request?');">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="action" value="delete_request">
                                        <input type="hidden" name="request_id" value="<?php echo e($request['id']); ?>">
                                        <button class="btn btn-outline-danger btn-sm" type="submit"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="row g-4 mb-4" id="centers">
            <div class="col-lg-4">
                <div class="surface-card p-4">
                    <h2 class="h5 fw-bold mb-3"><?php echo $editCenter ? 'Edit collection center' : 'Add collection center'; ?></h2>
                    <form method="post" class="row g-3">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="action" value="save_center">
                        <input type="hidden" name="center_id" value="<?php echo e($editCenter['id'] ?? 0); ?>">
                        <div class="col-12">
                            <label class="form-label" for="name">Center name</label>
                            <input class="form-control" id="name" name="name" value="<?php echo e($editCenter['name'] ?? ''); ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="contact_person">Contact person</label>
                            <input class="form-control" id="contact_person" name="contact_person" value="<?php echo e($editCenter['contact_person'] ?? ''); ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="phone">Phone</label>
                            <input class="form-control" id="phone" name="phone" value="<?php echo e($editCenter['phone'] ?? ''); ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="email">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?php echo e($editCenter['email'] ?? ''); ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="address">Address</label>
                            <input class="form-control" id="address" name="address" value="<?php echo e($editCenter['address'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="city">City</label>
                            <input class="form-control" id="city" name="city" value="<?php echo e($editCenter['city'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="state">State</label>
                            <input class="form-control" id="state" name="state" value="<?php echo e($editCenter['state'] ?? ''); ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="zip_code">Zip code</label>
                            <input class="form-control" id="zip_code" name="zip_code" value="<?php echo e($editCenter['zip_code'] ?? ''); ?>" required>
                        </div>
                        <div class="col-12 d-grid">
                            <button class="btn btn-danger" type="submit"><i class="bi bi-save"></i> Save center</button>
                        </div>
                        <?php if ($editCenter): ?>
                            <div class="col-12 d-grid">
                                <a class="btn btn-outline-secondary" href="dashboard.php#centers">Cancel edit</a>
                            </div>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="surface-card p-4">
                    <h2 class="h4 fw-bold mb-3">Collection centers</h2>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Location</th>
                                    <th>Contact</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($centers as $center): ?>
                                    <tr>
                                        <td><strong><?php echo e($center['name']); ?></strong><br><span class="small text-muted"><?php echo e($center['address']); ?></span></td>
                                        <td><?php echo e($center['city'] . ', ' . $center['state']); ?><br><span class="small text-muted"><?php echo e($center['zip_code']); ?></span></td>
                                        <td><?php echo e($center['phone']); ?><br><span class="small text-muted"><?php echo e($center['email']); ?></span></td>
                                        <td class="text-end">
                                            <div class="d-inline-flex gap-2">
                                                <a class="btn btn-outline-primary btn-sm" href="dashboard.php?edit_center=<?php echo e($center['id']); ?>#centers"><i class="bi bi-pencil"></i></a>
                                                <form method="post" onsubmit="return confirm('Delete this collection center? Offers and records will keep their data but lose this center link.');">
                                                    <?php echo csrf_field(); ?>
                                                    <input type="hidden" name="action" value="delete_center">
                                                    <input type="hidden" name="center_id" value="<?php echo e($center['id']); ?>">
                                                    <button class="btn btn-outline-danger btn-sm" type="submit"><i class="bi bi-trash"></i></button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="surface-card p-4" id="records">
            <h2 class="h4 fw-bold mb-3">Donation records</h2>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Donor</th>
                            <th>Item</th>
                            <th>Center</th>
                            <th>Related recipient</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($records as $record): ?>
                            <tr>
                                <td><?php echo e(date('d M Y', strtotime($record['donated_at']))); ?></td>
                                <td><?php echo e($record['first_name'] . ' ' . $record['last_name']); ?></td>
                                <td><?php echo e($record['item_name']); ?><br><span class="small text-muted"><?php echo e($record['category']); ?>, Qty <?php echo e($record['quantity']); ?></span></td>
                                <td><?php echo e($record['center_name'] ?: 'Not selected'); ?></td>
                                <td><?php echo e($record['recipient_name'] ?: 'N/A'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
