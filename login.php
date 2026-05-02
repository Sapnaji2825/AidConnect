<?php
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    redirect(is_admin() ? 'dashboard.php' : 'logged_in.php');
}

$pageTitle = 'Login';
require_once __DIR__ . '/includes/header.php';
?>

<section class="auth-shell">
    <div class="container">
        <div class="row g-4 align-items-stretch justify-content-center">
            <div class="col-lg-5">
                <div class="auth-visual d-flex flex-column justify-content-end">
                    <span class="badge text-bg-light align-self-start mb-3">Secure access</span>
                    <h1 class="fw-bold">Welcome back.</h1>
                    <p class="mb-0">Login to donate materials, request useful items, or manage the admin dashboard.</p>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="surface-card p-4 p-lg-5 h-100">
                    <h2 class="fw-bold mb-1">Login</h2>
                    <p class="text-muted mb-4">Use your registered email and password.</p>
                    <form action="connect_login.php" method="post" class="row g-3">
                        <?php echo csrf_field(); ?>
                        <div class="col-12">
                            <label class="form-label" for="email">Email address</label>
                            <input type="email" class="form-control" id="email" name="email" required autofocus>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="password">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <div class="col-12 d-grid">
                            <button class="btn btn-danger btn-lg" type="submit"><i class="bi bi-box-arrow-in-right"></i> Login</button>
                        </div>
                        <p class="mb-0 text-center text-muted">New here? <a href="registration.php">Create an account</a>.</p>
                    </form>
                    <div class="alert alert-info mt-4 mb-0 small">
                        Sample admin login after importing SQL:<br>
                        <strong>admin@aidconnect.local</strong> / <strong>password</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
