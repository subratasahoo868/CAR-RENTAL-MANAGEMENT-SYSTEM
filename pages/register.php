<?php
require_once __DIR__ . '/../includes/db.php';
$basePath    = '../';
$currentPage = 'register';
$pageTitle   = 'Create Account - CAR RENTAL';

if (isUserLoggedIn()) {
    header('Location: user.php');
    exit;
}

$errorMsg = '';
$fullName = '';
$email    = '';
$mobile   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $errorMsg = 'Invalid security token. Please refresh and try again.';
    } else {
        $fullName        = trim($_POST['full_name'] ?? '');
        $email           = trim($_POST['email'] ?? '');
        $mobile          = trim($_POST['mobile'] ?? '');
        $password        = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if ($fullName === '' || $email === '' || $mobile === '' || $password === '' || $confirmPassword === '') {
            $errorMsg = 'All fields are required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errorMsg = 'Please provide a valid email address.';
        } elseif (!preg_match('/^[0-9+\-\s]{7,15}$/', $mobile)) {
            $errorMsg = 'Please enter a valid mobile number (7 to 15 digits).';
        } elseif (strlen($password) < 6) {
            $errorMsg = 'Password must be at least 6 characters long.';
        } elseif ($password !== $confirmPassword) {
            $errorMsg = 'Password and Confirm Password do not match.';
        } else {
            // Check duplicate email or mobile
            $checkStmt = $conn->prepare("SELECT id, email, mobile FROM users WHERE email = ? OR mobile = ? LIMIT 1");
            if ($checkStmt) {
                $checkStmt->bind_param('ss', $email, $mobile);
                $checkStmt->execute();
                $res = $checkStmt->get_result();
                if ($row = $res->fetch_assoc()) {
                    if (strcasecmp($row['email'], $email) === 0) {
                        $errorMsg = 'An account with this email address already exists.';
                    } else {
                        $errorMsg = 'An account with this mobile number already exists.';
                    }
                } else {
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                    $insertStmt = $conn->prepare("INSERT INTO users (full_name, email, mobile, password) VALUES (?, ?, ?, ?)");
                    if ($insertStmt) {
                        $insertStmt->bind_param('ssss', $fullName, $email, $mobile, $hashedPassword);
                        if ($insertStmt->execute()) {
                            $insertStmt->close();
                            $checkStmt->close();
                            header('Location: login.php?registered=1');
                            exit;
                        } else {
                            $errorMsg = 'Registration failed. Please try again.';
                        }
                        $insertStmt->close();
                    }
                }
                $checkStmt->close();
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
            <h1>Create Your Account</h1>
            <p class="auth-subtitle">Register as a customer to view car details and submit booking requests.</p>

            <?php if ($errorMsg !== ''): ?>
                <div class="alert alert-error"><?php echo e($errorMsg); ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">

                <div class="form-group">
                    <label for="full_name">Full Name *</label>
                    <input type="text" id="full_name" name="full_name" class="form-control" required value="<?php echo e($fullName); ?>" placeholder="Enter your full name">
                </div>

                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" class="form-control" required value="<?php echo e($email); ?>" placeholder="Enter your email address">
                </div>

                <div class="form-group">
                    <label for="mobile">Mobile Number *</label>
                    <input type="text" id="mobile" name="mobile" class="form-control" required value="<?php echo e($mobile); ?>" placeholder="Enter your mobile number">
                </div>

                <div class="form-group">
                    <label for="password">Password *</label>
                    <input type="password" id="password" name="password" class="form-control" required minlength="6" placeholder="Minimum 6 characters">
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm Password *</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" required minlength="6" placeholder="Re-enter your password">
                </div>

                <button type="submit" class="btn btn-accent" style="width: 100%; margin-top: 6px;">Create Account</button>
            </form>

            <p style="text-align: center; margin-top: 18px; color: var(--text-muted);">
                Already have an account? <a href="login.php" style="color: var(--accent); font-weight: bold;">Login here</a>
            </p>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
