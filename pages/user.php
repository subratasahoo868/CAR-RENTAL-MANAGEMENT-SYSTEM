<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../vendor/autoload.php';
use Razorpay\Api\Api;

$key_id = 'rzp_test_TeyOYQgF7Nougl';
$key_secret = 'duue6KN4ebET3JM6sVvlKzgI';
$api = new Api($key_id, $key_secret);
requireUserLogin('login.php');

$basePath = '../';
$currentPage = 'user';
$pageTitle = 'User Dashboard - CAR RENTAL';
$userId = (int) $_SESSION['user_id'];

// Fetch fresh user profile
$userStmt = $conn->prepare("SELECT id, full_name, email, mobile, account_status, created_at FROM users WHERE id = ? LIMIT 1");
$userStmt->bind_param('i', $userId);
$userStmt->execute();
$userProfile = $userStmt->get_result()->fetch_assoc();
$userStmt->close();

if (!$userProfile || $userProfile['account_status'] !== 'Active') {
    header('Location: logout.php');
    exit;
}

$bookingSuccess = '';
$bookingError = '';
$selectedCarId = isset($_GET['car_id']) ? (int) $_GET['car_id'] : 0;
$razorpayOrderData = null;
if (isset($_GET['payment'])) {
    if ($_GET['payment'] === 'success') {
        $bookingSuccess = 'Payment successful! Your booking is now Confirmed (Approved).';
    } elseif ($_GET['payment'] === 'failed') {
        $bookingError = 'Payment was not completed or cancelled. Your booking was NOT confirmed.';
    }
}

// Handle Booking Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_booking'])) {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $bookingError = 'Invalid security token. Please refresh and try again.';
    } else {
        $carId = (int) ($_POST['car_id'] ?? 0);
        $contactNumber = trim($_POST['contact_number'] ?? '');
        $pickupDate = trim($_POST['pickup_date'] ?? '');
        $returnDate = trim($_POST['return_date'] ?? '');
        $message = trim($_POST['message'] ?? '');
        $customerName = $userProfile['full_name'];
        $today = date('Y-m-d');

        if ($carId <= 0 || $contactNumber === '' || $pickupDate === '' || $returnDate === '') {
            $bookingError = 'Please select a car, contact number, pickup date, and return date.';
        } elseif (!preg_match('/^[0-9+\-\s]{7,15}$/', $contactNumber)) {
            $bookingError = 'Please enter a valid contact number.';
        } elseif ($pickupDate < $today) {
            $bookingError = 'Pickup date cannot be in the past.';
        } elseif ($returnDate <= $pickupDate) {
            $bookingError = 'Return date must be later than pickup date.';
        } else {
            // Verify car exists and is Available
            $carCheck = $conn->prepare("SELECT id, availability_status FROM cars WHERE id = ? LIMIT 1");
            $carCheck->bind_param('i', $carId);
            $carCheck->execute();
            $carRow = $carCheck->get_result()->fetch_assoc();
            $carCheck->close();

            if (!$carRow || $carRow['availability_status'] !== 'Available') {
                $bookingError = 'The selected vehicle is currently unavailable for booking.';
            } else {
                // Check overlapping Approved bookings for the same vehicle
                $overlapStmt = $conn->prepare("SELECT id FROM bookings WHERE car_id = ? AND booking_status = 'Approved' AND pickup_date < ? AND return_date > ? LIMIT 1");
                $overlapStmt->bind_param('iss', $carId, $returnDate, $pickupDate);
                $overlapStmt->execute();
                $overlapRes = $overlapStmt->get_result();
                if ($overlapRes->num_rows > 0) {
                    $bookingError = 'This vehicle already has an approved booking overlapping your selected dates. Please choose different dates or another car.';
                    $overlapStmt->close();
                } else {
                    $overlapStmt->close();
                    // Fetch car price on server to calculate exact total
                    $priceStmt = $conn->prepare("SELECT car_name, rental_price FROM cars WHERE id = ? LIMIT 1");
                    $priceStmt->bind_param('i', $carId);
                    $priceStmt->execute();
                    $priceRow = $priceStmt->get_result()->fetch_assoc();
                    $priceStmt->close();

                    $days = (int) ((strtotime($returnDate) - strtotime($pickupDate)) / 86400);
                    $totalAmount = $days * (float) $priceRow['rental_price'];
                    $amountInPaise = (int) round($totalAmount * 100);

                    try {
                        $order = $api->order->create([
                            'receipt' => 'rcpt_' . $userId . '_' . time(),
                            'amount' => $amountInPaise,
                            'currency' => 'INR'
                        ]);

                        // Store temporarily in Session — NOT in database until Paid!
                        $_SESSION['pending_booking'] = [
                            'user_id' => $userId,
                            'car_id' => $carId,
                            'car_name' => $priceRow['car_name'],
                            'customer_name' => $customerName,
                            'contact_number' => $contactNumber,
                            'pickup_date' => $pickupDate,
                            'return_date' => $returnDate,
                            'message' => $message,
                            'paid_amount' => $totalAmount,
                            'razorpay_order_id' => $order['id']
                        ];

                        $razorpayOrderData = [
                            'order_id' => $order['id'],
                            'amount' => $amountInPaise,
                            'car_name' => $priceRow['car_name'],
                            'name' => $customerName,
                            'email' => $userProfile['email'],
                            'contact' => $contactNumber
                        ];
                    } catch (Exception $e) {
                        $bookingError = 'Could not initiate Razorpay payment: ' . $e->getMessage();
                    }
                }
            }
        }
    }
}

// Fetch Available Cars for Authenticated User
$availableCars = [];
$carsStmt = $conn->prepare("SELECT id, car_name, brand, model, category, image, rental_price, description FROM cars WHERE availability_status = 'Available' ORDER BY id ASC");
$carsStmt->execute();
$carsRes = $carsStmt->get_result();
while ($row = $carsRes->fetch_assoc()) {
    $availableCars[] = $row;
}
$carsStmt->close();

// Fetch Only This User's Booking History
$myBookings = [];
$bookStmt = $conn->prepare("SELECT b.id, b.contact_number, b.pickup_date, b.return_date, b.message, b.booking_status, b.payment_status, b.paid_amount, b.created_at, c.car_name, c.brand, c.model FROM bookings b INNER JOIN cars c ON b.car_id = c.id WHERE b.user_id = ? ORDER BY b.created_at DESC");
$bookStmt->bind_param('i', $userId);
$bookStmt->execute();
$bookRes = $bookStmt->get_result();
while ($row = $bookRes->fetch_assoc()) {
    $myBookings[] = $row;
}
$bookStmt->close();

$csrfToken = generateCsrfToken();
require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero" style="padding: 40px 0;">
    <div class="container">
        <h1>Welcome, <?php echo e($userProfile['full_name']); ?></h1>
        <p>Manage your profile, explore available vehicles, submit booking requests, and track your booking status.</p>
    </div>
</section>

<section class="section section-light">
    <div class="container">
        <!-- Available Car Information -->
        <div class="panel">
            <div class="panel-header">
                <h2>Available Car Information</h2>
                <span class="badge badge-available"><?php echo count($availableCars); ?> Vehicles Available</span>
            </div>
            <div class="cars-grid-5" style="grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));">
                <?php foreach ($availableCars as $car): ?>
                    <div class="car-card">
                        <div class="car-card-img-wrap">
                            <img src="<?php echo e(getCarImageUrl($car['image'], $basePath)); ?>"
                                alt="<?php echo e($car['car_name']); ?>">
                        </div>
                        <div class="car-card-body">
                            <div>
                                <span class="car-category-tag"><?php echo e($car['category']); ?></span>
                                <h3><?php echo e($car['car_name']); ?></h3>
                                <p><?php echo e($car['brand'] . ' &bull; ' . $car['model']); ?></p>
                                <p style="color: var(--navy); font-weight: bold; margin-top: 6px;">
                                    &#8377;<?php echo number_format((float) $car['rental_price'], 2); ?> / day</p>
                                <?php if (!empty($car['description'])): ?>
                                    <p style="margin-top: 6px;"><?php echo e($car['description']); ?></p>
                                <?php endif; ?>
                            </div>
                            <a href="?car_id=<?php echo (int) $car['id']; ?>#book-car" class="btn btn-primary btn-sm">Select
                                to Book</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Car Booking Form -->
        <div class="panel" id="book-car">
            <div class="panel-header">
                <h2>Submit a Car Booking Request</h2>
            </div>

            <?php if ($bookingSuccess !== ''): ?>
                <div class="alert alert-success"><?php echo e($bookingSuccess); ?></div>
            <?php endif; ?>
            <?php if ($bookingError !== ''): ?>
                <div class="alert alert-error"><?php echo e($bookingError); ?></div>
            <?php endif; ?>

            <form method="POST" action="#book-car">
                <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
                <input type="hidden" name="submit_booking" value="1">

                <div class="form-row-2">
                    <div class="form-group">
                        <label for="customer_name">Customer Name</label>
                        <input type="text" id="customer_name" class="form-control"
                            value="<?php echo e($userProfile['full_name']); ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label for="contact_number">Contact Number *</label>
                        <input type="text" id="contact_number" name="contact_number" class="form-control" required
                            value="<?php echo e($userProfile['mobile']); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="car_id">Selected Car *</label>
                    <select id="car_id" name="car_id" class="form-control" required>
                        <option value="">-- Choose an Available Vehicle --</option>
                        <?php foreach ($availableCars as $car): ?>
                            <option value="<?php echo (int) $car['id']; ?>"
                                data-price="<?php echo (float) $car['rental_price']; ?>" <?php echo ($selectedCarId === (int) $car['id']) ? 'selected' : ''; ?>>
                                <?php echo e($car['car_name'] . ' (' . $car['brand'] . ' - ₹' . number_format((float) $car['rental_price'], 2) . '/day)'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-row-2">
                    <div class="form-group">
                        <label for="pickup_date">Pickup Date *</label>
                        <input type="date" id="pickup_date" name="pickup_date" class="form-control" required
                            min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="form-group">
                        <label for="return_date">Return Date *</label>
                        <input type="date" id="return_date" name="return_date" class="form-control" required
                            min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="message">Additional Message</label>
                    <textarea id="message" name="message" class="form-control"
                        placeholder="Any pickup notes or special requirements..."></textarea>
                </div>
                <!-- Estimated Amount & Fuel Policy Note -->
                <div id="estimatedSummaryBox"
                    style="background: linear-gradient(135deg, #C8FAED 0%, #e9fcf7 100%); border: 1.5px solid #238B78; border-left: 5px solid #142B35; border-radius: 8px; padding: 16px 20px; margin-bottom: 18px;">
                    <div
                        style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px;">
                        <span style="font-size: 1.05rem; font-weight: bold; color: #142B35;">Estimated Rental
                            Amount:</span>
                        <span id="estimatedAmountText"
                            style="font-size: 1.35rem; font-weight: bold; color: #238B78;">Select car &amp; dates</span>
                    </div>
                    <small id="estimatedBreakdown" style="display: block; color: #263238; margin-top: 4px;"></small>
                    <div
                        style="margin-top: 10px; padding-top: 10px; border-top: 1px dashed #238B78; color: #142B35; font-size: 0.95rem;">
                        &#9981; <strong>Fuel Note:</strong> <em>Your journey, your fuel — running fuel costs during the
                            trip are borne by you, giving you complete freedom to refuel at your convenience along the
                            way.</em>
                    </div>
                </div>
                <button type="submit" class="btn btn-accent">Submit Booking Request</button>
            </form>
        </div>

        <!-- My Booking History & Status -->
        <div class="panel">
            <div class="panel-header">
                <h2>My Booking History &amp; Status</h2>
            </div>
            <?php if (empty($myBookings)): ?>
                <p style="color: var(--text-muted);">You have not submitted any booking requests yet.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Booking ID</th>
                                <th>Car</th>
                                <th>Contact</th>
                                <th>Pickup Date</th>
                                <th>Return Date</th>
                                <th>Message</th>
                                <th>Booking Status</th>
                                <th>Amount</th>
                                <th>Payment</th>
                                <th>Requested On</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($myBookings as $b): ?>
                                <?php $statusClass = 'badge-' . strtolower($b['booking_status']); ?>
                                <tr>
                                    <td>#<?php echo (int)$b['id']; ?></td>
                                    <td><?php echo e($b['car_name'] . ' (' . $b['model'] . ')'); ?></td>
                                    <td><?php echo e($b['contact_number']); ?></td>
                                    <td><?php echo e($b['pickup_date']); ?></td>
                                    <td><?php echo e($b['return_date']); ?></td>
                                    <td><?php echo e($b['message'] ?: '-'); ?></td>
                                    <td><span class="badge <?php echo e($statusClass); ?>"><?php echo e($b['booking_status']); ?></span></td>
                                    <td>&#8377;<?php echo number_format((float)$b['paid_amount'], 2); ?></td>
                                    <td>
                                        <span class="badge <?php echo ($b['payment_status'] === 'Paid') ? 'badge-approved' : 'badge-rejected'; ?>">
                                            <?php echo e($b['payment_status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo e(date('Y-m-d', strtotime($b['created_at']))); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

    </div>
</section>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const carSelect = document.getElementById('car_id');
        const pickupInput = document.getElementById('pickup_date');
        const returnInput = document.getElementById('return_date');
        const amountText = document.getElementById('estimatedAmountText');
        const breakdownText = document.getElementById('estimatedBreakdown');

        function updateEstimate() {
            const selectedOption = carSelect.options[carSelect.selectedIndex];
            const pricePerDay = parseFloat(selectedOption ? selectedOption.getAttribute('data-price') : 0) || 0;
            const pickupVal = pickupInput.value;
            const returnVal = returnInput.value;

            if (!pricePerDay || !pickupVal || !returnVal) {
                amountText.textContent = 'Select car & dates';
                breakdownText.textContent = '';
                return;
            }

            const start = new Date(pickupVal);
            const end = new Date(returnVal);
            const diffDays = Math.round((end - start) / (1000 * 60 * 60 * 24));

            if (diffDays <= 0) {
                amountText.textContent = 'Invalid date range';
                breakdownText.textContent = 'Return date must be later than pickup date.';
                return;
            }

            const total = diffDays * pricePerDay;
            amountText.textContent = '₹' + total.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            breakdownText.textContent = diffDays + ' day(s) × ₹' + pricePerDay.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '/day (excluding running fuel)';
        }

        carSelect.addEventListener('change', updateEstimate);
        pickupInput.addEventListener('change', updateEstimate);
        returnInput.addEventListener('change', updateEstimate);
        updateEstimate();
    });
</script>
<?php if ($razorpayOrderData !== null): ?>
    <form id="razorpayVerifyForm" action="verify_payment.php" method="POST" style="display:none;">
        <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
        <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
        <input type="hidden" name="razorpay_order_id" id="razorpay_order_id">
        <input type="hidden" name="razorpay_signature" id="razorpay_signature">
    </form>

    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var options = {
                "key": "<?php echo e($key_id); ?>",
                "amount": "<?php echo (int) $razorpayOrderData['amount']; ?>",
                "currency": "INR",
                "name": "CAR RENTAL",
                "description": "Booking for <?php echo e($razorpayOrderData['car_name']); ?>",
                "order_id": "<?php echo e($razorpayOrderData['order_id']); ?>",
                "handler": function (response) {
                    document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
                    document.getElementById('razorpay_order_id').value = response.razorpay_order_id;
                    document.getElementById('razorpay_signature').value = response.razorpay_signature;
                    document.getElementById('razorpayVerifyForm').submit();
                },
                "modal": {
                    "ondismiss": function () {
                        window.location.href = "user.php?payment=failed";
                    }
                },
                "prefill": {
                    "name": "<?php echo e($razorpayOrderData['name']); ?>",
                    "email": "<?php echo e($razorpayOrderData['email']); ?>",
                    "contact": "<?php echo e($razorpayOrderData['contact']); ?>"
                },
                "theme": {
                    "color": "#238B78"
                }
            };
            var rzp = new Razorpay(options);
            rzp.on('payment.failed', function () {
                window.location.href = "user.php?payment=failed";
            });
            rzp.open();
        });
    </script>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>