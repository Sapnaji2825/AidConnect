<?php
require_once __DIR__ . '/includes/auth.php';

$viewer = current_user();

if ($viewer && !is_admin()) {
    redirect('logged_in.php');
}

$pageTitle = is_admin() ? 'Create User' : 'Create Account';
$errors = get_form_errors();
$old = get_old();

require_once __DIR__ . '/includes/header.php';
?>

<section class="auth-shell">
    <div class="container">
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-5">
                <div class="auth-visual d-flex flex-column justify-content-end">
                    <span class="badge text-bg-light align-self-start mb-3"><?php echo is_admin() ? 'Admin user creation' : 'New donor network'; ?></span>
                    <h1 class="fw-bold"><?php echo is_admin() ? 'Create a user account from the dashboard.' : 'Create your account and join the donation community.'; ?></h1>
                    <p class="mb-0"><?php echo is_admin() ? 'The new user can log in immediately with the password you set.' : 'After signup you can register as a donor, search matches, create requests, and manage records.'; ?></p>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="surface-card p-4 p-lg-5">
                    <h2 class="fw-bold mb-1"><?php echo is_admin() ? 'Create user' : 'Sign up'; ?></h2>
                    <p class="text-muted mb-4">Use a valid email and a password with at least 8 characters.</p>

                    <?php if ($errors): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form action="connect.php" method="post" class="row g-3">
                        <?php echo csrf_field(); ?>
                        <div class="col-md-6">
                            <label class="form-label" for="first_name">First name</label>
                            <input class="form-control" id="first_name" name="first_name" value="<?php echo old_value($old, 'first_name'); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="last_name">Last name</label>
                            <input class="form-control" id="last_name" name="last_name" value="<?php echo old_value($old, 'last_name'); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="date_of_birth">Date of birth</label>
                            <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" value="<?php echo old_value($old, 'date_of_birth'); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="gender">Gender</label>
                            <select class="form-select" id="gender" name="gender" required>
                                <option value="">Select gender</option>
                                <?php foreach (genders() as $gender): ?>
                                    <option value="<?php echo e($gender); ?>" <?php echo selected_value($old['gender'] ?? '', $gender); ?>><?php echo e($gender); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="phone">Phone</label>
                            <input class="form-control" id="phone" name="phone" value="<?php echo old_value($old, 'phone'); ?>" minlength="7" maxlength="30" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label" for="address">Address</label>
                            <input class="form-control" id="address" name="address" value="<?php echo old_value($old, 'address'); ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="zip_code">Zip code</label>
                            <input class="form-control" id="zip_code" name="zip_code" value="<?php echo old_value($old, 'zip_code'); ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="email">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?php echo old_value($old, 'email'); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="password">Password</label>
                            <input type="password" class="form-control" id="password" name="password" minlength="8" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="password_confirmation">Confirm password</label>
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" minlength="8" required>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                                <label class="form-check-label" for="terms">I confirm the information is accurate.</label>
                            </div>
                        </div>
                        <div class="col-12 d-grid">
                            <button class="btn btn-danger btn-lg" type="submit"><i class="bi bi-person-plus"></i> <?php echo is_admin() ? 'Create user' : 'Create account'; ?></button>
                        </div>
                        <?php if (is_admin()): ?>
                            <p class="mb-0 text-center text-muted"><a href="dashboard.php#users">Back to admin dashboard</a></p>
                        <?php else: ?>
                            <p class="mb-0 text-center text-muted">Already registered? <a href="login.php">Login now</a>.</p>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
