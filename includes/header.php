<?php
if (!isset($basePath)) {
    $basePath = getBasePath();
}
$currentPage = $currentPage ?? basename($_SERVER['PHP_SELF'], '.php');
$pageTitle = $pageTitle ?? 'CAR RENTAL - Reliable Car Rental Services';
$logoUrl = 'https://static.vecteezy.com/system/resources/previews/010/318/439/non_2x/car-rental-logo-design-inspiration-vector.jpg';
$userLoggedIn = isUserLoggedIn();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e($basePath); ?>static/css/style.css">
    <link rel="stylesheet" href="<?php echo e($basePath); ?>static/css/style.css">
</head>

<body data-logged-in="<?php echo $userLoggedIn ? '1' : '0'; ?>" data-base-path="<?php echo e($basePath); ?>">

    <header class="site-header">
        <div class="container nav-container">
            <a href="<?php echo e($basePath); ?>index.php" class="brand-link">
                <img src="<?php echo e($logoUrl); ?>" alt="CAR RENTAL Logo" class="brand-logo">
                <span class="brand-name">CAR RENTAL</span>
            </a>

            <button class="hamburger-btn" id="hamburgerBtn" aria-label="Toggle Navigation" aria-expanded="false">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <nav class="main-nav" id="mainNav">
                <ul class="nav-links">
                    <li><a href="<?php echo e($basePath); ?>index.php"
                            class="nav-item <?php echo $currentPage === 'index' ? 'active' : ''; ?>">Home</a></li>
                    <li><a href="<?php echo e($basePath); ?>pages/about.php"
                            class="nav-item <?php echo $currentPage === 'about' ? 'active' : ''; ?>">About</a></li>
                    <li><a href="<?php echo e($basePath); ?>pages/service.php"
                            class="nav-item <?php echo $currentPage === 'service' ? 'active' : ''; ?>">Service</a></li>
                    <li><a href="<?php echo e($basePath); ?>pages/contact.php"
                            class="nav-item <?php echo $currentPage === 'contact' ? 'active' : ''; ?>">Contact</a></li>
                </ul>
                <div class="nav-auth">
                    <?php if ($userLoggedIn): ?>
                        <a href="<?php echo e($basePath); ?>pages/user.php"
                            class="btn btn-outline <?php echo $currentPage === 'user' ? 'active-btn' : ''; ?>">Dashboard</a>
                        <a href="<?php echo e($basePath); ?>pages/logout.php" class="btn btn-primary">Logout</a>
                    <?php else: ?>
                        <a href="<?php echo e($basePath); ?>pages/login.php"
                            class="btn btn-outline <?php echo $currentPage === 'login' ? 'active-btn' : ''; ?>">Login</a>
                        <a href="<?php echo e($basePath); ?>pages/register.php"
                            class="btn btn-primary <?php echo $currentPage === 'register' ? 'active-btn' : ''; ?>">Sign
                            Up</a>
                        <a href="<?php echo e($basePath); ?>pages/admin_login.php" class="btn btn-accent">Admin Login</a>
                    <?php endif; ?>
                </div>
            </nav>
        </div>
    </header>

    <!-- Login Required Modal Popup -->
    <div class="modal-overlay" id="loginRequiredModal" aria-hidden="true">
        <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="modalHeading">
            <button type="button" class="modal-close-x" id="modalCloseX" aria-label="Close popup">&times;</button>
            <div class="modal-icon">&#128274;</div>
            <h2 id="modalHeading">PLEASE LOGIN FIRST</h2>
            <p id="modalMessage">Please log in to your account to continue using this feature.</p>
            <div class="modal-actions">
                <a href="<?php echo e($basePath); ?>pages/login.php" class="btn btn-primary"
                    id="modalLoginBtn">Login</a>
                <a href="<?php echo e($basePath); ?>pages/register.php" class="btn btn-outline" id="modalSignupBtn">Sign
                    Up</a>
                <button type="button" class="btn btn-secondary" id="modalCloseBtn">Close</button>
            </div>
        </div>
    </div>