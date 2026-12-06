<?php
require_once __DIR__ . '/../includes/db.php';
$basePath    = '../';
$currentPage = 'about';
$pageTitle   = 'About Us - CAR RENTAL';
require_once __DIR__ . '/../includes/header.php';
?>

<!-- SECTION 1: ABOUT HERO -->
<section class="page-hero">
    <div class="container">
        <h1>ABOUT CAR RENTAL</h1>
        <p>Learn more about our commitment to convenient and reliable car rental services.</p>
    </div>
</section>

<!-- SECTION 2: WHO WE ARE -->
<section class="section">
    <div class="container hero-grid">
        <div>
            <h2 style="font-size: 2rem; color: var(--navy); margin-bottom: 14px;">Who We Are</h2>
            <p style="margin-bottom: 14px; color: var(--text-muted);">
                CAR RENTAL is a commercial car rental management platform dedicated to making vehicle access simple, organized, and dependable. We provide a curated fleet spanning compact hatchbacks, executive sedans, versatile SUVs, luxury cars, and spacious family vehicles.
            </p>
            <p style="color: var(--text-muted);">
                Whether you are an individual planning a daily commute, a family preparing for a weekend getaway, or a business professional traveling for meetings, our platform connects you with well-kept vehicles through a structured online booking workflow.
            </p>
        </div>
        <div class="hero-visual">
            <img src="https://commons.wikimedia.org/wiki/Special:FilePath/0_Honda_City_(7th_generation)_sedan.jpg?width=800" alt="CAR RENTAL Sedan Fleet">
        </div>
    </div>
</section>

<!-- SECTION 3: OUR MISSION -->
<section class="section section-light">
    <div class="container">
        <div class="section-header">
            <h2>Our Mission</h2>
            <p>Delivering convenient car rental services backed by reliable vehicles and an easy booking experience.</p>
        </div>
        <div class="grid-4">
            <div class="card">
                <div class="card-icon">&#128664;</div>
                <h3>Convenient Rental</h3>
                <p>Streamline vehicle discovery and booking requests so customers spend less time coordinating and more time traveling.</p>
            </div>
            <div class="card">
                <div class="card-icon">&#11088;</div>
                <h3>Customer Satisfaction</h3>
                <p>Put customer comfort, clarity, and responsive communication at the center of every rental interaction.</p>
            </div>
            <div class="card">
                <div class="card-icon">&#128736;</div>
                <h3>Reliable Options</h3>
                <p>Maintain a diverse, inspected fleet suited for city streets, highways, and family tours.</p>
            </div>
            <div class="card">
                <div class="card-icon">&#128203;</div>
                <h3>Easy Booking</h3>
                <p>Offer a clean online dashboard where registered users submit requests and monitor confirmation status.</p>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 4: OUR VISION -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>Our Vision</h2>
            <p>Building long-term customer trust through consistent quality and modern rental management.</p>
        </div>
        <div class="grid-2">
            <div class="card">
                <h3>Building Customer Trust</h3>
                <p>We aim to be the first choice for travelers seeking dependable rental vehicles with clear status tracking and accountable service.</p>
            </div>
            <div class="card">
                <h3>Quality Rental Experiences</h3>
                <p>From the moment you browse our service catalog to vehicle return, we strive for smooth, comfortable, and stress-free journeys.</p>
            </div>
            <div class="card">
                <h3>Improving the Booking Process</h3>
                <p>We continuously refine our digital booking and approval workflow to eliminate scheduling overlaps and delays.</p>
            </div>
            <div class="card">
                <h3>Professional Rental Service</h3>
                <p>Every vehicle record and customer inquiry is managed with discipline, privacy, and care by our administrative team.</p>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 5: WHY CHOOSE US -->
<section class="section section-light">
    <div class="container">
        <div class="section-header">
            <h2>Why Choose Us</h2>
            <p>Four pillars that define our approach to car rental.</p>
        </div>
        <div class="grid-4">
            <div class="card">
                <div class="card-icon">&#128188;</div>
                <h3>Professional Service</h3>
                <p>Organized booking reviews and courteous handling of every customer request.</p>
            </div>
            <div class="card">
                <div class="card-icon">&#128241;</div>
                <h3>Convenient Booking</h3>
                <p>Accessible from desktop, tablet, or mobile devices anytime you need a ride.</p>
            </div>
            <div class="card">
                <div class="card-icon">&#128663;</div>
                <h3>Vehicle Quality</h3>
                <p>Routine condition monitoring across every hatchback, sedan, SUV, and luxury car.</p>
            </div>
            <div class="card">
                <div class="card-icon">&#128172;</div>
                <h3>Customer Assistance</h3>
                <p>Direct support through our contact page, phone line, and email desk.</p>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 6: OUR COMMITMENT -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>Our Commitment</h2>
            <p>Accountability in every vehicle we manage and every booking we confirm.</p>
        </div>
        <div class="grid-2">
            <div class="card">
                <h3>Responsible Vehicle Management</h3>
                <p>Confidential fleet records, maintenance status, and availability schedules are securely overseen by our administrators.</p>
            </div>
            <div class="card">
                <h3>Transparent Booking Processes</h3>
                <p>Customers receive clear Pending, Approved, Rejected, Completed, or Cancelled status updates directly in their account.</p>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 7: CALL TO ACTION -->
<section class="section section-light">
    <div class="container">
        <div class="cta-banner">
            <h2>Experience Reliable Car Rental</h2>
            <p>Browse our vehicle lineup, sign in to your account, or reach out to our team for assistance.</p>
            <div class="cta-actions">
                <a href="<?php echo e($basePath); ?>pages/service.php" class="btn btn-primary">Explore Cars</a>
                <a href="<?php echo e($basePath); ?>pages/login.php" class="btn btn-outline">Login</a>
                <a href="<?php echo e($basePath); ?>pages/contact.php" class="btn btn-outline">Contact Us</a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
