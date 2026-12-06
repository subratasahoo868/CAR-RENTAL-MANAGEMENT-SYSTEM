<?php
require_once __DIR__ . '/../includes/db.php';
requireAdminLogin('admin_login.php');

$basePath = '../';
$logoUrl = 'https://static.vecteezy.com/system/resources/previews/010/318/439/non_2x/car-rental-logo-design-inspiration-vector.jpg';
$tab = $_GET['tab'] ?? 'dashboard';

$flashSuccess = '';
$flashError = '';

/**
 * Secure Image Upload Helper for upload/img/
 */
function handleCarImageUpload(array $file, ?string $existingImage = null): array
{
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return ['ok' => true, 'filename' => $existingImage ?: 'default-car.svg'];
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'File upload failed with error code ' . $file['error'] . '.'];
    }
    if ($file['size'] > 5 * 1024 * 1024) {
        return ['ok' => false, 'error' => 'Image size must not exceed 5 MB.'];
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
    if (!in_array($ext, $allowedExt, true)) {
        return ['ok' => false, 'error' => 'Invalid file extension. Only JPG, JPEG, PNG, and WEBP are allowed.'];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $allowedMimes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];
    if (!isset($allowedMimes[$mime])) {
        return ['ok' => false, 'error' => 'Invalid image MIME type detected.'];
    }

    $uploadDir = __DIR__ . '/../upload/img/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $uniqueName = 'car_' . date('Ymd_His') . '_' . bin2hex(random_bytes(5)) . '.' . $allowedMimes[$mime];
    $destPath = $uploadDir . $uniqueName;

    if (!move_uploaded_file($file['tmp_name'], $destPath)) {
        return ['ok' => false, 'error' => 'Unable to save uploaded image to server directory.'];
    }

    return ['ok' => true, 'filename' => $uniqueName];
}

// Handle POST Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $flashError = 'Invalid security token. Please refresh and try again.';
    } else {
        $action = $_POST['action'] ?? '';

        // 1. Add New Car
        if ($action === 'add_car') {
            $carName = trim($_POST['car_name'] ?? '');
            $brand = trim($_POST['brand'] ?? '');
            $model = trim($_POST['model'] ?? '');
            $category = $_POST['category'] ?? 'Sedan';
            $regNumber = strtoupper(trim($_POST['registration_number'] ?? ''));
            $price = (float) ($_POST['rental_price'] ?? 0);
            $condition = $_POST['vehicle_condition'] ?? 'Good';
            $age = (int) ($_POST['vehicle_age'] ?? 1);
            $avail = $_POST['availability_status'] ?? 'Available';
            $desc = trim($_POST['description'] ?? '');

            if ($carName === '' || $brand === '' || $model === '' || $regNumber === '' || $price <= 0) {
                $flashError = 'Please fill in all required car fields with a valid rental price.';
            } else {
                $upload = handleCarImageUpload($_FILES['car_image'] ?? []);
                if (!$upload['ok']) {
                    $flashError = $upload['error'];
                } else {
                    $imgName = $upload['filename'];
                    $stmt = $conn->prepare("INSERT INTO cars (car_name, brand, model, category, registration_number, image, rental_price, vehicle_condition, vehicle_age, availability_status, description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->bind_param('ssssssdsiss', $carName, $brand, $model, $category, $regNumber, $imgName, $price, $condition, $age, $avail, $desc);
                    if ($stmt->execute()) {
                        $flashSuccess = 'New car "' . $carName . '" added successfully.';
                        $tab = 'cars';
                    } else {
                        $flashError = 'Failed to add car. Registration number may already exist.';
                    }
                    $stmt->close();
                }
            }
        }

        // 2. Edit Car
        elseif ($action === 'edit_car') {
            $carId = (int) ($_POST['car_id'] ?? 0);
            $carName = trim($_POST['car_name'] ?? '');
            $brand = trim($_POST['brand'] ?? '');
            $model = trim($_POST['model'] ?? '');
            $category = $_POST['category'] ?? 'Sedan';
            $regNumber = strtoupper(trim($_POST['registration_number'] ?? ''));
            $price = (float) ($_POST['rental_price'] ?? 0);
            $condition = $_POST['vehicle_condition'] ?? 'Good';
            $age = (int) ($_POST['vehicle_age'] ?? 1);
            $avail = $_POST['availability_status'] ?? 'Available';
            $desc = trim($_POST['description'] ?? '');
            $currImg = trim($_POST['existing_image'] ?? 'default-car.svg');

            if ($carId <= 0 || $carName === '' || $brand === '' || $model === '' || $regNumber === '' || $price <= 0) {
                $flashError = 'Please provide valid details for all required fields.';
            } else {
                $upload = handleCarImageUpload($_FILES['car_image'] ?? [], $currImg);
                if (!$upload['ok']) {
                    $flashError = $upload['error'];
                } else {
                    $imgName = $upload['filename'];
                    $stmt = $conn->prepare("UPDATE cars SET car_name=?, brand=?, model=?, category=?, registration_number=?, image=?, rental_price=?, vehicle_condition=?, vehicle_age=?, availability_status=?, description=? WHERE id=?");
                    $stmt->bind_param('ssssssdsissi', $carName, $brand, $model, $category, $regNumber, $imgName, $price, $condition, $age, $avail, $desc, $carId);
                    if ($stmt->execute()) {
                        $flashSuccess = 'Car record updated successfully.';
                        $tab = 'cars';
                    } else {
                        $flashError = 'Failed to update car record.';
                    }
                    $stmt->close();
                }
            }
        }

        // 3. Delete Car
        elseif ($action === 'delete_car') {
            $carId = (int) ($_POST['car_id'] ?? 0);
            if ($carId > 0) {
                $delStmt = $conn->prepare("DELETE FROM cars WHERE id = ?");
                $delStmt->bind_param('i', $carId);
                if ($delStmt->execute()) {
                    $flashSuccess = 'Car deleted successfully.';
                } else {
                    $flashError = 'Unable to delete car.';
                }
                $delStmt->close();
            }
            $tab = 'cars';
        }

        // 4. Update Booking Status
        elseif ($action === 'update_booking_status') {
            $bookingId = (int) ($_POST['booking_id'] ?? 0);
            $newStatus = $_POST['booking_status'] ?? '';
            $allowedStatuses = ['Pending', 'Approved', 'Rejected', 'Completed', 'Cancelled'];

            if ($bookingId > 0 && in_array($newStatus, $allowedStatuses, true)) {
                $canUpdate = true;
                if ($newStatus === 'Approved') {
                    // Check car availability and overlapping approved bookings
                    $bInfo = $conn->prepare("SELECT b.car_id, b.pickup_date, b.return_date, c.availability_status FROM bookings b INNER JOIN cars c ON b.car_id = c.id WHERE b.id = ? LIMIT 1");
                    $bInfo->bind_param('i', $bookingId);
                    $bInfo->execute();
                    $bRow = $bInfo->get_result()->fetch_assoc();
                    $bInfo->close();

                    if (!$bRow || $bRow['availability_status'] !== 'Available') {
                        $canUpdate = false;
                        $flashError = 'Cannot approve: the vehicle is currently not marked Available.';
                    } else {
                        $ov = $conn->prepare("SELECT id FROM bookings WHERE car_id = ? AND id != ? AND booking_status = 'Approved' AND pickup_date < ? AND return_date > ? LIMIT 1");
                        $ov->bind_param('iiss', $bRow['car_id'], $bookingId, $bRow['return_date'], $bRow['pickup_date']);
                        $ov->execute();
                        if ($ov->get_result()->num_rows > 0) {
                            $canUpdate = false;
                            $flashError = 'Cannot approve: another approved booking overlaps these dates for this car.';
                        }
                        $ov->close();
                    }
                }

                if ($canUpdate) {
                    $upStmt = $conn->prepare("UPDATE bookings SET booking_status = ? WHERE id = ?");
                    $upStmt->bind_param('si', $newStatus, $bookingId);
                    if ($upStmt->execute()) {
                        $flashSuccess = 'Booking #' . $bookingId . ' marked as ' . $newStatus . '.';
                    } else {
                        $flashError = 'Failed to update booking status.';
                    }
                    $upStmt->close();
                }
            }
            $tab = 'bookings';
        }

        // 5. Toggle User Account Status
        elseif ($action === 'toggle_user_status') {
            $uid = (int) ($_POST['user_id'] ?? 0);
            $newStatus = ($_POST['account_status'] === 'Suspended') ? 'Suspended' : 'Active';
            if ($uid > 0) {
                $uStmt = $conn->prepare("UPDATE users SET account_status = ? WHERE id = ?");
                $uStmt->bind_param('si', $newStatus, $uid);
                if ($uStmt->execute()) {
                    $flashSuccess = 'User account status updated to ' . $newStatus . '.';
                }
                $uStmt->close();
            }
            $tab = 'users';
        }

        // 6. Contact Message Actions
        elseif ($action === 'mark_message_read') {
            $msgId = (int) ($_POST['message_id'] ?? 0);
            if ($msgId > 0) {
                $mStmt = $conn->prepare("UPDATE contact_messages SET message_status = 'Read' WHERE id = ?");
                $mStmt->bind_param('i', $msgId);
                $mStmt->execute();
                $mStmt->close();
                $flashSuccess = 'Message marked as Read.';
            }
            $tab = 'messages';
        } elseif ($action === 'delete_message') {
            $msgId = (int) ($_POST['message_id'] ?? 0);
            if ($msgId > 0) {
                $mStmt = $conn->prepare("DELETE FROM contact_messages WHERE id = ?");
                $mStmt->bind_param('i', $msgId);
                $mStmt->execute();
                $mStmt->close();
                $flashSuccess = 'Contact message deleted.';
            }
            $tab = 'messages';
        }
    }
}

// Fetch Dashboard Statistics
$stats = [
    'total_cars' => (int) $conn->query("SELECT COUNT(*) c FROM cars")->fetch_assoc()['c'],
    'available_cars' => (int) $conn->query("SELECT COUNT(*) c FROM cars WHERE availability_status='Available'")->fetch_assoc()['c'],
    'unavailable_cars' => (int) $conn->query("SELECT COUNT(*) c FROM cars WHERE availability_status!='Available'")->fetch_assoc()['c'],
    'total_bookings' => (int) $conn->query("SELECT COUNT(*) c FROM bookings")->fetch_assoc()['c'],
    'pending_bookings' => (int) $conn->query("SELECT COUNT(*) c FROM bookings WHERE booking_status='Pending'")->fetch_assoc()['c'],
    'approved_bookings' => (int) $conn->query("SELECT COUNT(*) c FROM bookings WHERE booking_status='Approved'")->fetch_assoc()['c'],
    'rejected_bookings' => (int) $conn->query("SELECT COUNT(*) c FROM bookings WHERE booking_status='Rejected'")->fetch_assoc()['c'],
    'total_users' => (int) $conn->query("SELECT COUNT(*) c FROM users")->fetch_assoc()['c'],
];

$csrfToken = generateCsrfToken();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - CAR RENTAL</title>
    <link rel="stylesheet" href="<?php echo e($basePath); ?>static/css/style.css">
</head>

<body>

    <div class="dashboard-shell">
        <!-- Admin Sidebar -->
        <aside class="admin-sidebar">
            <div class="sidebar-brand">
                <img src="<?php echo e($logoUrl); ?>" alt="CAR RENTAL Logo">
                <span>CAR RENTAL</span>
            </div>
            <div style="padding: 10px 16px; display: flex; justify-content: space-between; align-items: center;">
                <small style="color: #b7d2ca;">Admin: <?php echo e($_SESSION['admin_username']); ?></small>
                <button type="button" class="btn btn-primary btn-sm mobile-sidebar-toggle"
                    id="mobileSidebarToggle">Menu</button>
            </div>
            <ul class="sidebar-nav" id="adminSidebarNav">
                <li><a href="?tab=dashboard" class="<?php echo $tab === 'dashboard' ? 'active' : ''; ?>">Dashboard</a>
                </li>
                <li><a href="?tab=cars"
                        class="<?php echo ($tab === 'cars' || $tab === 'edit_car') ? 'active' : ''; ?>">Manage Cars</a>
                </li>
                <li><a href="?tab=add_car" class="<?php echo $tab === 'add_car' ? 'active' : ''; ?>">Add New Car</a>
                </li>
                <li><a href="?tab=bookings" class="<?php echo $tab === 'bookings' ? 'active' : ''; ?>">Manage
                        Bookings</a></li>
                <li><a href="?tab=users" class="<?php echo $tab === 'users' ? 'active' : ''; ?>">Registered Users</a>
                </li>
                <li><a href="?tab=messages" class="<?php echo $tab === 'messages' ? 'active' : ''; ?>">Contact
                        Messages</a></li>
                <li><a href="logout.php?admin=1">Logout</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="dashboard-main">
            <div class="dashboard-topbar">
                <h1>Admin Management Dashboard</h1>
                <a href="logout.php?admin=1" class="btn btn-danger btn-sm">Logout</a>
            </div>

            <?php if ($flashSuccess !== ''): ?>
                <div class="alert alert-success"><?php echo e($flashSuccess); ?></div>
            <?php endif; ?>
            <?php if ($flashError !== ''): ?>
                <div class="alert alert-error"><?php echo e($flashError); ?></div>
            <?php endif; ?>

            <?php if ($tab === 'dashboard'): ?>
                <!-- Overview Statistic Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-label">Total Cars</div>
                        <div class="stat-value"><?php echo $stats['total_cars']; ?></div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-label">Available Cars</div>
                        <div class="stat-value"><?php echo $stats['available_cars']; ?></div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-label">Unavailable Cars</div>
                        <div class="stat-value"><?php echo $stats['unavailable_cars']; ?></div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-label">Registered Users</div>
                        <div class="stat-value"><?php echo $stats['total_users']; ?></div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-label">Total Bookings</div>
                        <div class="stat-value"><?php echo $stats['total_bookings']; ?></div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-label">Pending Bookings</div>
                        <div class="stat-value"><?php echo $stats['pending_bookings']; ?></div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-label">Approved Bookings</div>
                        <div class="stat-value"><?php echo $stats['approved_bookings']; ?></div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-label">Rejected Bookings</div>
                        <div class="stat-value"><?php echo $stats['rejected_bookings']; ?></div>
                    </div>
                </div>

                <div class="panel">
                    <div class="panel-header">
                        <h2>Quick Management Links</h2>
                    </div>
                    <div class="hero-actions">
                        <a href="?tab=add_car" class="btn btn-primary">Add New Car</a>
                        <a href="?tab=cars" class="btn btn-outline">Manage Fleet</a>
                        <a href="?tab=bookings" class="btn btn-accent">Review Bookings</a>
                        <a href="?tab=messages" class="btn btn-secondary">View Messages</a>
                    </div>
                </div>

            <?php elseif ($tab === 'cars'): ?>
                <?php
                $q = trim($_GET['q'] ?? '');
                $fAvail = $_GET['avail'] ?? '';
                $fCond = $_GET['cond'] ?? '';
                $fAge = $_GET['age'] ?? '';

                $sql = "SELECT * FROM cars WHERE 1=1";
                $types = '';
                $params = [];
                if ($q !== '') {
                    $sql .= " AND (car_name LIKE ? OR brand LIKE ? OR model LIKE ? OR registration_number LIKE ?)";
                    $like = '%' . $q . '%';
                    $types .= 'ssss';
                    array_push($params, $like, $like, $like, $like);
                }
                if ($fAvail !== '') {
                    $sql .= " AND availability_status = ?";
                    $types .= 's';
                    $params[] = $fAvail;
                }
                if ($fCond !== '') {
                    $sql .= " AND vehicle_condition = ?";
                    $types .= 's';
                    $params[] = $fCond;
                }
                if ($fAge !== '') {
                    if ($fAge === '0-2') {
                        $sql .= " AND vehicle_age <= 2";
                    } elseif ($fAge === '3-5') {
                        $sql .= " AND vehicle_age BETWEEN 3 AND 5";
                    } elseif ($fAge === '6+') {
                        $sql .= " AND vehicle_age >= 6";
                    }
                }
                $sql .= " ORDER BY id DESC";

                $carStmt = $conn->prepare($sql);
                if ($types !== '') {
                    $carStmt->bind_param($types, ...$params);
                }
                $carStmt->execute();
                $carList = $carStmt->get_result()->fetch_all(MYSQLI_ASSOC);
                $carStmt->close();
                ?>
                <div class="panel">
                    <div class="panel-header">
                        <h2>Manage Cars (<?php echo count($carList); ?>)</h2>
                        <a href="?tab=add_car" class="btn btn-primary btn-sm">+ Add New Car</a>
                    </div>

                    <form method="GET" class="filter-bar">
                        <input type="hidden" name="tab" value="cars">
                        <input type="text" name="q" class="form-control" value="<?php echo e($q); ?>"
                            placeholder="Search name, brand, model, reg no...">
                        <select name="avail" class="form-control">
                            <option value="">All Availability</option>
                            <option value="Available" <?php echo $fAvail === 'Available' ? 'selected' : ''; ?>>Available
                            </option>
                            <option value="Unavailable" <?php echo $fAvail === 'Unavailable' ? 'selected' : ''; ?>>Unavailable
                            </option>
                            <option value="Maintenance" <?php echo $fAvail === 'Maintenance' ? 'selected' : ''; ?>>Maintenance
                            </option>
                        </select>
                        <select name="cond" class="form-control">
                            <option value="">All Conditions</option>
                            <option value="Excellent" <?php echo $fCond === 'Excellent' ? 'selected' : ''; ?>>Excellent
                            </option>
                            <option value="Good" <?php echo $fCond === 'Good' ? 'selected' : ''; ?>>Good</option>
                            <option value="Fair" <?php echo $fCond === 'Fair' ? 'selected' : ''; ?>>Fair</option>
                            <option value="Needs Service" <?php echo $fCond === 'Needs Service' ? 'selected' : ''; ?>>Needs
                                Service</option>
                        </select>
                        <select name="age" class="form-control">
                            <option value="">All Ages</option>
                            <option value="0-2" <?php echo $fAge === '0-2' ? 'selected' : ''; ?>>0–2 Years</option>
                            <option value="3-5" <?php echo $fAge === '3-5' ? 'selected' : ''; ?>>3–5 Years</option>
                            <option value="6+" <?php echo $fAge === '6+' ? 'selected' : ''; ?>>6+ Years</option>
                        </select>
                        <button type="submit" class="btn btn-accent btn-sm">Filter</button>
                        <a href="?tab=cars" class="btn btn-secondary btn-sm">Reset</a>
                    </form>

                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Image</th>
                                    <th>Car Name</th>
                                    <th>Brand &amp; Model</th>
                                    <th>Reg. No.</th>
                                    <th>Price/Day</th>
                                    <th>Condition</th>
                                    <th>Age</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($carList as $c): ?>
                                    <?php $avClass = 'badge-' . strtolower($c['availability_status']); ?>
                                    <tr>
                                        <td>#<?php echo (int) $c['id']; ?></td>
                                        <td><img src="<?php echo e(getCarImageUrl($c['image'], $basePath)); ?>"
                                                alt="<?php echo e($c['car_name']); ?>" class="thumb-img"></td>
                                        <td><strong><?php echo e($c['car_name']); ?></strong><br><small><?php echo e($c['category']); ?></small>
                                        </td>
                                        <td><?php echo e($c['brand'] . ' / ' . $c['model']); ?></td>
                                        <td><?php echo e($c['registration_number']); ?></td>
                                        <td>&#8377;<?php echo number_format((float) $c['rental_price'], 2); ?></td>
                                        <td><?php echo e($c['vehicle_condition']); ?></td>
                                        <td><?php echo (int) $c['vehicle_age']; ?> yr(s)</td>
                                        <td><span
                                                class="badge <?php echo e($avClass); ?>"><?php echo e($c['availability_status']); ?></span>
                                        </td>
                                        <td style="white-space: nowrap;">
                                            <a href="?tab=edit_car&id=<?php echo (int) $c['id']; ?>"
                                                class="btn btn-primary btn-sm">Edit</a>
                                            <form method="POST" style="display:inline;"
                                                onsubmit="return confirm('Delete this car permanently?');">
                                                <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
                                                <input type="hidden" name="action" value="delete_car">
                                                <input type="hidden" name="car_id" value="<?php echo (int) $c['id']; ?>">
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            <?php elseif ($tab === 'add_car' || $tab === 'edit_car'): ?>
                <?php
                $isEdit = ($tab === 'edit_car');
                $editCar = [
                    'id' => 0,
                    'car_name' => '',
                    'brand' => '',
                    'model' => '',
                    'category' => 'Sedan',
                    'registration_number' => '',
                    'image' => 'default-car.svg',
                    'rental_price' => '',
                    'vehicle_condition' => 'Excellent',
                    'vehicle_age' => 1,
                    'availability_status' => 'Available',
                    'description' => ''
                ];
                if ($isEdit) {
                    $cid = (int) ($_GET['id'] ?? 0);
                    $eStmt = $conn->prepare("SELECT * FROM cars WHERE id = ? LIMIT 1");
                    $eStmt->bind_param('i', $cid);
                    $eStmt->execute();
                    $found = $eStmt->get_result()->fetch_assoc();
                    $eStmt->close();
                    if ($found) {
                        $editCar = $found;
                    } else {
                        echo '<div class="alert alert-error">Car record not found.</div>';
                        $isEdit = false;
                    }
                }
                ?>
                <div class="panel">
                    <div class="panel-header">
                        <h2><?php echo $isEdit ? 'Edit Car #' . (int) $editCar['id'] : 'Add New Car'; ?></h2>
                        <a href="?tab=cars" class="btn btn-secondary btn-sm">Back to Cars</a>
                    </div>
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
                        <input type="hidden" name="action" value="<?php echo $isEdit ? 'edit_car' : 'add_car'; ?>">
                        <?php if ($isEdit): ?>
                            <input type="hidden" name="car_id" value="<?php echo (int) $editCar['id']; ?>">
                            <input type="hidden" name="existing_image" value="<?php echo e($editCar['image']); ?>">
                        <?php endif; ?>

                        <div class="form-row-2">
                            <div class="form-group">
                                <label>Car Name *</label>
                                <input type="text" name="car_name" class="form-control" required
                                    value="<?php echo e($editCar['car_name']); ?>">
                            </div>
                            <div class="form-group">
                                <label>Brand *</label>
                                <input type="text" name="brand" class="form-control" required
                                    value="<?php echo e($editCar['brand']); ?>">
                            </div>
                        </div>

                        <div class="form-row-2">
                            <div class="form-group">
                                <label>Model *</label>
                                <input type="text" name="model" class="form-control" required
                                    value="<?php echo e($editCar['model']); ?>">
                            </div>
                            <div class="form-group">
                                <label>Category *</label>
                                <select name="category" class="form-control">
                                    <?php foreach (['Hatchback', 'Sedan', 'SUV', 'Luxury', 'Family Cars'] as $cat): ?>
                                        <option value="<?php echo e($cat); ?>" <?php echo $editCar['category'] === $cat ? 'selected' : ''; ?>><?php echo e($cat); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-row-2">
                            <div class="form-group">
                                <label>Registration Number *</label>
                                <input type="text" name="registration_number" class="form-control" required
                                    value="<?php echo e($editCar['registration_number']); ?>">
                            </div>
                            <div class="form-group">
                                <label>Rental Price (per day) *</label>
                                <input type="number" step="0.01" min="1" name="rental_price" class="form-control" required
                                    value="<?php echo e($editCar['rental_price']); ?>">
                            </div>
                        </div>

                        <div class="form-row-2">
                            <div class="form-group">
                                <label>Vehicle Condition *</label>
                                <select name="vehicle_condition" class="form-control">
                                    <?php foreach (['Excellent', 'Good', 'Fair', 'Needs Service'] as $cond): ?>
                                        <option value="<?php echo e($cond); ?>" <?php echo $editCar['vehicle_condition'] === $cond ? 'selected' : ''; ?>><?php echo e($cond); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Vehicle Age (Years) *</label>
                                <input type="number" min="0" max="30" name="vehicle_age" class="form-control" required
                                    value="<?php echo (int) $editCar['vehicle_age']; ?>">
                            </div>
                        </div>

                        <div class="form-row-2">
                            <div class="form-group">
                                <label>Availability Status *</label>
                                <select name="availability_status" class="form-control">
                                    <?php foreach (['Available', 'Unavailable', 'Maintenance'] as $av): ?>
                                        <option value="<?php echo e($av); ?>" <?php echo $editCar['availability_status'] === $av ? 'selected' : ''; ?>><?php echo e($av); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Car Photograph (JPG, JPEG, PNG, WEBP - Max 5MB)</label>
                                <input type="file" name="car_image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="description"
                                class="form-control"><?php echo e($editCar['description']); ?></textarea>
                        </div>

                        <button type="submit"
                            class="btn btn-accent"><?php echo $isEdit ? 'Update Car' : 'Save Car'; ?></button>
                    </form>
                </div>

            <?php elseif ($tab === 'bookings'): ?>
                <?php
                $bookings = $conn->query("SELECT b.*, c.car_name FROM bookings b INNER JOIN cars c ON b.car_id = c.id ORDER BY b.created_at DESC")->fetch_all(MYSQLI_ASSOC);
                ?>
                <div class="panel">
                    <div class="panel-header">
                        <h2>Manage Bookings (<?php echo count($bookings); ?>)</h2>
                    </div>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Customer Name</th>
                                    <th>Contact</th>
                                    <th>Car Name</th>
                                    <th>Booking Date</th>
                                    <th>Pickup Date</th>
                                    <th>Return Date</th>
                                    <th>Message</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($bookings as $b): ?>
                                    <?php $bClass = 'badge-' . strtolower($b['booking_status']); ?>
                                    <tr>
                                        <td>#<?php echo (int) $b['id']; ?></td>
                                        <td><?php echo e($b['customer_name']); ?></td>
                                        <td><?php echo e($b['contact_number']); ?></td>
                                        <td><?php echo e($b['car_name']); ?></td>
                                        <td><?php echo e(date('Y-m-d', strtotime($b['created_at']))); ?></td>
                                        <td><?php echo e($b['pickup_date']); ?></td>
                                        <td><?php echo e($b['return_date']); ?></td>
                                        <td><?php echo e($b['message'] ?: '-'); ?></td>
                                        <td><span
                                                class="badge <?php echo e($bClass); ?>"><?php echo e($b['booking_status']); ?></span>
                                        </td>
                                        <td>&#8377;<?php echo number_format((float) $b['paid_amount'], 2); ?></td>
                                        <td>
                                            <span
                                                class="badge <?php echo ($b['payment_status'] === 'Paid') ? 'badge-approved' : 'badge-rejected'; ?>">
                                                <?php echo e($b['payment_status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <form method="POST" style="display:flex; gap:6px; align-items:center;">
                                                <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
                                                <input type="hidden" name="action" value="update_booking_status">
                                                <input type="hidden" name="booking_id" value="<?php echo (int) $b['id']; ?>">
                                                <select name="booking_status" class="form-control"
                                                    style="padding:4px 8px; font-size:0.88rem;">
                                                    <?php foreach (['Pending', 'Approved', 'Rejected', 'Completed', 'Cancelled'] as $st): ?>
                                                        <option value="<?php echo e($st); ?>" <?php echo $b['booking_status'] === $st ? 'selected' : ''; ?>><?php echo e($st); ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <button type="submit" class="btn btn-primary btn-sm">Update</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            <?php elseif ($tab === 'users'): ?>
                <?php
                $uq = trim($_GET['uq'] ?? '');
                $uSql = "SELECT id, full_name, email, mobile, account_status, created_at FROM users";
                if ($uq !== '') {
                    $uSql .= " WHERE full_name LIKE ? OR email LIKE ? OR mobile LIKE ?";
                }
                $uSql .= " ORDER BY created_at DESC";
                $uStmt = $conn->prepare($uSql);
                if ($uq !== '') {
                    $ulike = '%' . $uq . '%';
                    $uStmt->bind_param('sss', $ulike, $ulike, $ulike);
                }
                $uStmt->execute();
                $usersList = $uStmt->get_result()->fetch_all(MYSQLI_ASSOC);
                $uStmt->close();

                $viewUserId = (int) ($_GET['view_user'] ?? 0);
                $userBookings = [];
                if ($viewUserId > 0) {
                    $ubStmt = $conn->prepare("SELECT b.id, c.car_name, b.pickup_date, b.return_date, b.booking_status FROM bookings b INNER JOIN cars c ON b.car_id = c.id WHERE b.user_id = ? ORDER BY b.created_at DESC");
                    $ubStmt->bind_param('i', $viewUserId);
                    $ubStmt->execute();
                    $userBookings = $ubStmt->get_result()->fetch_all(MYSQLI_ASSOC);
                    $ubStmt->close();
                }
                ?>
                <div class="panel">
                    <div class="panel-header">
                        <h2>Registered Users (<?php echo count($usersList); ?>)</h2>
                    </div>

                    <form method="GET" class="filter-bar">
                        <input type="hidden" name="tab" value="users">
                        <input type="text" name="uq" class="form-control" value="<?php echo e($uq); ?>"
                            placeholder="Search name, email, or mobile...">
                        <button type="submit" class="btn btn-accent btn-sm">Search</button>
                        <a href="?tab=users" class="btn btn-secondary btn-sm">Reset</a>
                    </form>

                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Full Name</th>
                                    <th>Email</th>
                                    <th>Mobile</th>
                                    <th>Account Status</th>
                                    <th>Joined</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($usersList as $u): ?>
                                    <?php $uClass = 'badge-' . strtolower($u['account_status']); ?>
                                    <tr>
                                        <td>#<?php echo (int) $u['id']; ?></td>
                                        <td><?php echo e($u['full_name']); ?></td>
                                        <td><?php echo e($u['email']); ?></td>
                                        <td><?php echo e($u['mobile']); ?></td>
                                        <td><span
                                                class="badge <?php echo e($uClass); ?>"><?php echo e($u['account_status']); ?></span>
                                        </td>
                                        <td><?php echo e(date('Y-m-d', strtotime($u['created_at']))); ?></td>
                                        <td style="white-space: nowrap;">
                                            <a href="?tab=users&view_user=<?php echo (int) $u['id']; ?>"
                                                class="btn btn-primary btn-sm">History</a>
                                            <form method="POST" style="display:inline;">
                                                <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
                                                <input type="hidden" name="action" value="toggle_user_status">
                                                <input type="hidden" name="user_id" value="<?php echo (int) $u['id']; ?>">
                                                <input type="hidden" name="account_status"
                                                    value="<?php echo $u['account_status'] === 'Active' ? 'Suspended' : 'Active'; ?>">
                                                <button type="submit" class="btn btn-secondary btn-sm">
                                                    <?php echo $u['account_status'] === 'Active' ? 'Suspend' : 'Activate'; ?>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if ($viewUserId > 0): ?>
                        <div style="margin-top: 24px; padding-top: 18px; border-top: 2px solid var(--primary);">
                            <h3 style="color: var(--navy); margin-bottom: 10px;">Booking History for User
                                #<?php echo $viewUserId; ?></h3>
                            <?php if (empty($userBookings)): ?>
                                <p style="color: var(--text-muted);">No bookings found for this user.</p>
                            <?php else: ?>
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <th>Booking ID</th>
                                            <th>Car</th>
                                            <th>Pickup</th>
                                            <th>Return</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($userBookings as $ub): ?>
                                            <tr>
                                                <td>#<?php echo (int) $ub['id']; ?></td>
                                                <td><?php echo e($ub['car_name']); ?></td>
                                                <td><?php echo e($ub['pickup_date']); ?></td>
                                                <td><?php echo e($ub['return_date']); ?></td>
                                                <td><?php echo e($ub['booking_status']); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>

            <?php elseif ($tab === 'messages'): ?>
                <?php
                $messages = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
                ?>
                <div class="panel">
                    <div class="panel-header">
                        <h2>Contact Messages (<?php echo count($messages); ?>)</h2>
                    </div>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Customer Name</th>
                                    <th>Email</th>
                                    <th>Mobile</th>
                                    <th>Subject</th>
                                    <th>Message</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($messages as $m): ?>
                                    <?php $mClass = 'badge-' . strtolower($m['message_status']); ?>
                                    <tr>
                                        <td>#<?php echo (int) $m['id']; ?></td>
                                        <td><?php echo e($m['full_name']); ?></td>
                                        <td><?php echo e($m['email']); ?></td>
                                        <td><?php echo e($m['mobile']); ?></td>
                                        <td><?php echo e($m['subject']); ?></td>
                                        <td><?php echo e($m['message']); ?></td>
                                        <td><span
                                                class="badge <?php echo e($mClass); ?>"><?php echo e($m['message_status']); ?></span>
                                        </td>
                                        <td style="white-space: nowrap;">
                                            <?php if ($m['message_status'] === 'Unread'): ?>
                                                <form method="POST" style="display:inline;">
                                                    <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
                                                    <input type="hidden" name="action" value="mark_message_read">
                                                    <input type="hidden" name="message_id" value="<?php echo (int) $m['id']; ?>">
                                                    <button type="submit" class="btn btn-primary btn-sm">Mark Read</button>
                                                </form>
                                            <?php endif; ?>
                                            <form method="POST" style="display:inline;"
                                                onsubmit="return confirm('Delete this message?');">
                                                <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
                                                <input type="hidden" name="action" value="delete_message">
                                                <input type="hidden" name="message_id" value="<?php echo (int) $m['id']; ?>">
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>
        </main>
    </div>

    <script src="<?php echo e($basePath); ?>static/js/index.js"></script>
</body>

</html>