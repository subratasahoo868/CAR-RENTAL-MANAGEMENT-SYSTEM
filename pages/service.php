<?php
require_once __DIR__ . '/../includes/db.php';
$basePath    = '../';
$currentPage = 'service';
$pageTitle   = 'Our Services & Fleet - CAR RENTAL';

// SECURITY: Fetch ONLY non-confidential public fields (no price, reg number, condition, age, or internal status)
$cars = [];
$stmt = $conn->prepare("SELECT id, car_name, brand, model, category, image, rental_price, availability_status, description FROM cars ORDER BY id ASC");
    if ($stmt) {
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $cars[] = $row;
    }
    $stmt->close();
}

require_once __DIR__ . '/../includes/header.php';
?>

<!-- SECTION 1: SERVICE HERO -->
<section class="page-hero">
    <div class="container">
        <h1>EXPLORE OUR CAR RENTAL SERVICES</h1>
        <p>Find a vehicle suitable for your journey and discover our rental service.</p>
    </div>
</section>

<!-- SECTION 2: CAR CATEGORY INTRODUCTION -->
<section class="section section-light">
    <div class="container">
        <div class="section-header">
            <h2>Vehicle Categories</h2>
            <p>Select from five distinct vehicle categories tailored to city commutes, highway cruises, and group travel.</p>
        </div>
        <div class="cars-grid-5">
            <?php if (!empty($cars)): ?>
                <?php foreach ($cars as $car): ?>
                    <div class="car-card">
                        <div class="car-card-img-wrap">
                            <img src="<?php echo e(getCarImageUrl($car['image'], $basePath)); ?>" alt="<?php echo e($car['car_name']); ?>">
                        </div>
                        <div class="car-card-body">
                            <div>
                                <span class="car-category-tag"><?php echo e($car['category']); ?></span>
                                <h3><?php echo e($car['car_name']); ?></h3>
                            </div>
                            <button type="button"
                                    class="btn btn-primary btn-sm view-car-details-btn"
                                    data-bs-toggle="modal"
                                    data-bs-target="#carDetailsModal"
                                    data-car-id="<?php echo (int)$car['id']; ?>"
                                    data-car-name="<?php echo e($car['car_name']); ?>"
                                    data-car-brand="<?php echo e($car['brand']); ?>"
                                    data-car-model="<?php echo e($car['model']); ?>"
                                    data-car-category="<?php echo e($car['category']); ?>"
                                    data-car-price="<?php echo number_format((float)$car['rental_price'], 2); ?>"
                                    data-car-status="<?php echo e($car['availability_status']); ?>"
                                    data-car-image="<?php echo e(getCarImageUrl($car['image'], $basePath)); ?>"
                                    data-car-desc="<?php echo e($car['description']); ?>">
                                View Details
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No vehicles are currently listed. Please check back soon.</p>
            <?php endif; ?>
        </div>
    </div>
</section>





<!-- SECTION 6: OUR RENTAL BENEFITS -->
<section class="section section-light">
    <div class="container">
        <div class="section-header">
            <h2>Our Rental Benefits</h2>
            <p>Every booking request is backed by our commitment to safety, clarity, and support.</p>
        </div>
        <div class="grid-4">
            <div class="card">
                <div class="card-icon">&#128197;</div>
                <h3>Convenient Booking</h3>
                <p>Request your preferred dates online with instant confirmation tracking.</p>
            </div>
            <div class="card">
                <div class="card-icon">&#128663;</div>
                <h3>Multiple Options</h3>
                <p>Twenty-plus vehicles across five categories to match any trip size.</p>
            </div>
            <div class="card">
                <div class="card-icon">&#128222;</div>
                <h3>Customer Assistance</h3>
                <p>Dedicated support team ready to assist with inquiries and scheduling.</p>
            </div>
            <div class="card">
                <div class="card-icon">&#9989;</div>
                <h3>Professional Service</h3>
                <p>Admin-verified availability ensures reliable handover on your pickup date.</p>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 7: BOOKING CALL TO ACTION -->
<section class="section">
    <div class="container">
        <div class="cta-banner">
            <h2>FIND YOUR NEXT RIDE TODAY</h2>
            <p>Log in or create your customer account to access full vehicle details and submit a booking request.</p>
            <div class="cta-actions">
                <a href="<?php echo e($basePath); ?>pages/user.php"
                   class="btn btn-primary require-login-action"
                   data-modal-title="LOGIN REQUIRED"
                   data-modal-msg="Please log in to your account to access car details and continue with the booking process.">
                    Explore and Book
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Bootstrap Car Details Modal -->
<div class="modal fade" id="carDetailsModal" tabindex="-1" aria-labelledby="carDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border-top: 5px solid #238B78; font-family: 'Times New Roman', Times, serif;">
            <div class="modal-header" style="background-color: #C8FAED; color: #142B35;">
                <h5 class="modal-title fw-bold" id="carDetailsModalLabel">Car Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-4 align-items-center">
                    <div class="col-md-5">
                        <img id="modalCarImage" src="" alt="Car Photo" class="img-fluid rounded border" style="width: 100%; height: 220px; object-fit: cover;">
                    </div>
                    <div class="col-md-7">
                        <span id="modalCarCategory" class="badge mb-2" style="background-color: #C8FAED; color: #142B35;"></span>
                        <h3 id="modalCarName" class="fw-bold" style="color: #142B35;"></h3>
                        <p class="mb-1"><strong>Brand:</strong> <span id="modalCarBrand"></span></p>
                        <p class="mb-1"><strong>Model:</strong> <span id="modalCarModel"></span></p>
                        <p class="mb-1"><strong>Availability:</strong> <span id="modalCarStatus"></span></p>
                        <p class="mb-2 fs-5 fw-bold" style="color: #238B78;">Rental Price: &#8377;<span id="modalCarPrice"></span> / day</p>
                        <p id="modalCarDesc" class="text-muted mb-0"></p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" id="modalSelectToBookBtn" class="btn btn-accent">Select to Book</button>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
