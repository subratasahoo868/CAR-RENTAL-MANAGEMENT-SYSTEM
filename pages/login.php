<?php
require_once __DIR__ . '/../includes/db.php';
$basePath    = '../';
$currentPage = 'login';
$pageTitle   = 'Customer Login - CAR RENTAL';

if (isUserLoggedIn()) {
    header('Location: user.php');
    exit;
}

$errorMsg   = '';
$successMsg = '';
if (isset($_GET['registered']) && $_GET['registered'] === '1') {
    $successMsg = 'Registration successful! Please log in with your email or mobile number.';
}

$identifier = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $errorMsg = 'Invalid security token. Please refresh and try again.';
    } else {
        $identifier = trim($_POST['identifier'] ?? '');
        $password   = $_POST['password'] ?? '';

        if ($identifier === '' || $password === '') {
            $errorMsg = 'Please enter both your email/mobile number and password.';
        } else {
            $stmt = $conn->prepare("SELECT id, full_name, email, mobile, password, account_status FROM users WHERE email = ? OR mobile = ? LIMIT 1");
            if ($stmt) {
                $stmt->bind_param('ss', $identifier, $identifier);
                $stmt->execute();
                $res = $stmt->get_result();
                if ($user = $res->fetch_assoc()) {
                    if ($user['account_status'] !== 'Active') {
                        $errorMsg = 'Your account is currently suspended. Please contact customer support.';
                    } elseif (password_verify($password, $user['password'])) {
                        session_regenerate_id(true);
                        $_SESSION['user_id']     = (int)$user['id'];
                        $_SESSION['user_name']   = $user['full_name'];
                        $_SESSION['user_email']  = $user['email'];
                        $_SESSION['user_mobile'] = $user['mobile'];
                        $_SESSION['role']        = 'user';
                        $stmt->close();
                        header('Location: user.php');
                        exit;
                    } else {
                        $errorMsg = 'Invalid email/mobile number or password.';
                    }
                } else {
                    $errorMsg = 'Invalid email/mobile number or password.';
                }
                $stmt->close();
            } else {
                $errorMsg = 'Database error occurred.';
            }
        }
    }
}

$csrfToken = generateCsrfToken();
$logoUrl   = 'https://static.vecteezy.com/system/resources/previews/010/318/439/non_2x/car-rental-logo-design-inspiration-vector.jpg';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="auth-section">
    <div class="container">
        <div class="auth-card">
            <div class="auth-logo-wrap">
                <img src="<?php echo e($logoUrl); ?>" alt="CAR RENTAL Logo">
            </div>
            <h1>Customer Login</h1>
            <p class="auth-subtitle">Sign in to access your dashboard, car details, and bookings.</p>

            <?php if ($successMsg !== ''): ?>
                <div class="alert alert-success"><?php echo e($successMsg); ?></div>
            <?php endif; ?>
            <?php if ($errorMsg !== ''): ?>
                <div class="alert alert-error"><?php echo e($errorMsg); ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">

                <div class="form-group">
                    <label for="identifier">Email or Mobile Number *</label>
                    <input type="text" id="identifier" name="identifier" class="form-control" required value="<?php echo e($identifier); ?>" placeholder="Enter email or mobile number">
                </div>

                <div class="form-group">
                    <label for="password">Password *</label>
                    <input type="password" id="password" name="password" class="form-control" required placeholder="Enter your password">
                </div>

                <button type="submit" class="btn btn-accent" style="width: 100%; margin-top: 6px;">Login</button>
            </form>

            <p style="text-align: center; margin-top: 18px; color: var(--text-muted);">
                Don't have an account? <a href="register.php" style="color: var(--accent); font-weight: bold;">Create Account</a>
            </p>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
