<?php
require_once __DIR__ . '/../includes/db.php';

if (isAdminLoggedIn()) {
    header('Location: admin.php');
    exit;
}

$basePath   = '../';
$errorMsg   = '';
$identifier = '';
$logoUrl    = 'https://static.vecteezy.com/system/resources/previews/010/318/439/non_2x/car-rental-logo-design-inspiration-vector.jpg';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $errorMsg = 'Invalid security token. Please refresh and try again.';
    } else {
        $identifier = trim($_POST['identifier'] ?? '');
        $password   = $_POST['password'] ?? '';

        if ($identifier === '' || $password === '') {
            $errorMsg = 'Please enter admin username/email and password.';
        } else {
            $stmt = $conn->prepare("SELECT id, username, email, password FROM admins WHERE email = ? OR username = ? LIMIT 1");
            if ($stmt) {
                $stmt->bind_param('ss', $identifier, $identifier);
                $stmt->execute();
                $res = $stmt->get_result();
                if ($admin = $res->fetch_assoc()) {
                    if ($password === $admin['password']) {
                        session_regenerate_id(true);
                        $_SESSION['admin_id']       = (int)$admin['id'];
                        $_SESSION['admin_username'] = $admin['username'];
                        $_SESSION['admin_email']    = $admin['email'];
                        $_SESSION['role']           = 'admin';
                        $stmt->close();
                        header('Location: admin.php');
                        exit;
                    } else {
                        $errorMsg = 'Invalid admin credentials.';
                    }
                } else {
                    $errorMsg = 'Invalid admin credentials.';
                }
                $stmt->close();
            } else {
                $errorMsg = 'Database error occurred.';
            }
        }
    }
}

$csrfToken = generateCsrfToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - CAR RENTAL</title>
    <link rel="stylesheet" href="<?php echo e($basePath); ?>static/css/style.css">
</head>
<body>
<section class="auth-section" style="min-height: 100vh;">
    <div class="container">
        <div class="auth-card">
            <div class="auth-logo-wrap">
                <img src="<?php echo e($logoUrl); ?>" alt="CAR RENTAL Logo">
            </div>
            <h1>Admin Portal Login</h1>
            <p class="auth-subtitle">Authorized administrators only. Unauthorized access is prohibited.</p>

            <?php if ($errorMsg !== ''): ?>
                <div class="alert alert-error"><?php echo e($errorMsg); ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
                <div class="form-group">
                    <label for="identifier">Admin Email or Username *</label>
                    <input type="text" id="identifier" name="identifier" class="form-control" required value="<?php echo e($identifier); ?>" placeholder="Enter admin email or username">
                </div>
                <div class="form-group">
                    <label for="password">Password *</label>
                    <input type="password" id="password" name="password" class="form-control" required placeholder="Enter admin password">
                </div>
                <button type="submit" class="btn btn-accent" style="width: 100%; margin-top: 6px;">Login to Admin Dashboard</button>
            </form>

            <p style="text-align: center; margin-top: 18px;">
                <a href="<?php echo e($basePath); ?>index.php" style="color: var(--navy); font-weight: bold;">&larr; Return to Public Website</a>
            </p>
        </div>
    </div>
</section>
</body>
</html>
