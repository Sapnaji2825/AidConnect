<?php
require_once __DIR__ . '/includes/auth.php';
require_admin();

if (is_post()) {
    verify_csrf();
    $userId = (int) ($_POST['user_id'] ?? 0);
    $currentUser = current_user();

    if ($userId && $userId !== (int) $currentUser['id']) {
        $statement = db()->prepare("DELETE FROM users WHERE id = ? AND role <> 'admin'");
        $statement->execute([$userId]);
        set_flash('success', 'User deleted.');
    }

    redirect('dashboard.php#users');
}

$legacyId = (int) ($_GET['REGISTRATION_ID'] ?? $_GET['id'] ?? 0);

if (!$legacyId) {
    redirect('dashboard.php#users');
}

$pageTitle = 'Delete User';
require_once __DIR__ . '/includes/header.php';
?>

<section class="section-pad">
    <div class="container">
        <div class="surface-card p-4 p-lg-5 mx-auto" style="max-width: 560px;">
            <h1 class="h3 fw-bold">Delete user?</h1>
            <p class="text-muted">This action removes the user and related donor, request, and donation data. Admin accounts cannot be deleted here.</p>
            <form method="post" class="d-flex gap-2">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="user_id" value="<?php echo e($legacyId); ?>">
                <button class="btn btn-danger" type="submit">Delete user</button>
                <a class="btn btn-outline-secondary" href="dashboard.php#users">Cancel</a>
            </form>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
