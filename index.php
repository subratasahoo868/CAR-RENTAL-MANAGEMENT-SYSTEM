<?php
require_once __DIR__ . '/includes/db.php';
$basePath    = './';
$currentPage = 'index';
$pageTitle   = 'CAR RENTAL - Your Journey, Our Cars';
require_once __DIR__ . '/includes/header.php';
?>

<!-- SECTION 1: HERO BANNER -->
<section class="hero-banner">
    <div class="container hero-grid">
        <div class="hero-content">
            <h1>YOUR JOURNEY, OUR CARS</h1>
            <h2>Find the Perfect Car for Every Journey.</h2>
            <p>Discover convenient and reliable car rental services with a vehicle selection designed to make every journey comfortable.</p>
            <div class="hero-actions">
                <a href="<?php echo e($basePath); ?>pages/service.php" class="btn btn-primary">Explore Our Cars</a>
                <a href="<?php echo e($basePath); ?>pages/user.php"
                   class="btn btn-outline require-login-action"
                   data-modal-title="PLEASE LOGIN FIRST"
                   data-modal-msg="Please log in to your account to continue using this feature.">
                    Book Your Car
                </a>
            </div>
        </div>
        <div class="hero-visual">
            <img src="https://commons.wikimedia.org/wiki/Special:FilePath/BMW_3_Series_(G20).jpg?width=1000" alt="CAR RENTAL Featured Vehicle">
        </div>
    </div>
</section>

<!-- SECTION 2: ATTRACTIVE CAR PHOTO SLIDER (4 ROWS x 1 COLUMN) -->
<section class="section section-light">
    <div class="container">
        <div class="section-header">
            <h2>Explore Our Vehicle Categories</h2>
            <p>Browse our four featured vehicle categories designed for city drives, executive travel, family tours, and luxury journeys.</p>
        </div>

        <div class="slider-stack">
            <!-- Row 1: Hatchback -->
            <div class="slider-row-card car-row-slider">
                <div class="slider-viewport">
                    <div class="slider-track">
                        <div class="slider-slide">
                            <img src="https://commons.wikimedia.org/wiki/Special:FilePath/Maruti_Suzuki_Swift_4456.JPG?width=800" alt="Hatchback Collection 1">
                            <div class="slider-caption">
                                <span class="slider-badge">Row 1 &bull; Hatchback</span>
                                <h3>Compact &amp; Agile Hatchbacks</h3>
                                <p>Ideal for city commuting, easy parking, and fuel-efficient everyday travel.</p>
                            </div>
                        </div>
                        <div class="slider-slide">
                            <img src="https://commons.wikimedia.org/wiki/Special:FilePath/4th_gen_Hyundai_i20.jpg?width=800" alt="Hatchback Collection 2">
                            <div class="slider-caption">
                                <span class="slider-badge">Row 1 &bull; Hatchback</span>
                                <h3>Modern Urban Comfort</h3>
                                <p>Smooth handling and comfortable interiors tailored for quick city trips.</p>
                            </div>
                        </div>
                        <div class="slider-slide">
                            <img src="https://commons.wikimedia.org/wiki/Special:FilePath/Tata_Altroz_front_20230617.jpg?width=800" alt="Hatchback Collection 3">
                            <div class="slider-caption">
                                <span class="slider-badge">Row 1 &bull; Hatchback</span>
                                <h3>Weekend Ready Hatchbacks</h3>
                                <p>Reliable performance and practical cabin space for short getaways.</p>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="slider-btn prev" aria-label="Previous Hatchback">&#10094;</button>
                    <button type="button" class="slider-btn next" aria-label="Next Hatchback">&#10095;</button>
                </div>
                <div class="slider-indicators">
                    <button type="button" class="slider-dot active" aria-label="Slide 1"></button>
                    <button type="button" class="slider-dot" aria-label="Slide 2"></button>
                    <button type="button" class="slider-dot" aria-label="Slide 3"></button>
                </div>
            </div>

            <!-- Row 2: Sedan -->
            <div class="slider-row-card car-row-slider">
                <div class="slider-viewport">
                    <div class="slider-track">
                        <div class="slider-slide">
                            <img src="https://commons.wikimedia.org/wiki/Special:FilePath/0_Honda_City_(7th_generation)_sedan.jpg?width=800" alt="Sedan Collection 1">
                            <div class="slider-caption">
                                <span class="slider-badge">Row 2 &bull; Sedan</span>
                                <h3>Executive &amp; Highway Sedans</h3>
                                <p>Balanced ride comfort, generous legroom, and spacious luggage capacity.</p>
                            </div>
                        </div>
                        <div class="slider-slide">
                            <img src="https://commons.wikimedia.org/wiki/Special:FilePath/Hyundai_Verna_2019.jpg?width=800" alt="Sedan Collection 2">
                            <div class="slider-caption">
                                <span class="slider-badge">Row 2 &bull; Sedan</span>
                                <h3>Refined Business Travel</h3>
                                <p>Quiet cabins and poised road manners for meetings and long highway routes.</p>
                            </div>
                        </div>
                        <div class="slider-slide">
                            <img src="https://commons.wikimedia.org/wiki/Special:FilePath/Skoda_Slavia_Side_view.jpg?width=800" alt="Sedan Collection 3">
                            <div class="slider-caption">
                                <span class="slider-badge">Row 2 &bull; Sedan</span>
                                <h3>Comfort for Every Mile</h3>
                                <p>Designed for smooth, relaxed journeys across town or between cities.</p>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="slider-btn prev" aria-label="Previous Sedan">&#10094;</button>
                    <button type="button" class="slider-btn next" aria-label="Next Sedan">&#10095;</button>
                </div>
                <div class="slider-indicators">
                    <button type="button" class="slider-dot active" aria-label="Slide 1"></button>
                    <button type="button" class="slider-dot" aria-label="Slide 2"></button>
                    <button type="button" class="slider-dot" aria-label="Slide 3"></button>
                </div>
            </div>

            <!-- Row 3: SUV -->
            <div class="slider-row-card car-row-slider">
                <div class="slider-viewport">
                    <div class="slider-track">
                        <div class="slider-slide">
                            <img src="https://commons.wikimedia.org/wiki/Special:FilePath/2021_Hyundai_Creta_SX(O)_CRDi_(India)_front_view.jpg?width=800" alt="SUV Collection 1">
                            <div class="slider-caption">
                                <span class="slider-badge">Row 3 &bull; SUV</span>
                                <h3>Versatile &amp; Capable SUVs</h3>
                                <p>Elevated seating, strong road presence, and room for family and gear.</p>
                            </div>
                        </div>
                        <div class="slider-slide">
                            <img src="https://commons.wikimedia.org/wiki/Special:FilePath/Mahindra_Scorpio.jpg?width=800" alt="SUV Collection 2">
                            <div class="slider-caption">
                                <span class="slider-badge">Row 3 &bull; SUV</span>
                                <h3>Built for Long Tours</h3>
                                <p>Confident suspension and spacious seating for hill stations and road trips.</p>
                            </div>
                        </div>
                        <div class="slider-slide">
                            <img src="https://commons.wikimedia.org/wiki/Special:FilePath/Toyota_Fortuner_Full_(cropped).jpg?width=800" alt="SUV Collection 3">
                            <div class="slider-caption">
                                <span class="slider-badge">Row 3 &bull; SUV</span>
                                <h3>Commanding Group Travel</h3>
                                <p>Travel together comfortably with ample space and reliable performance.</p>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="slider-btn prev" aria-label="Previous SUV">&#10094;</button>
                    <button type="button" class="slider-btn next" aria-label="Next SUV">&#10095;</button>
                </div>
                <div class="slider-indicators">
                    <button type="button" class="slider-dot active" aria-label="Slide 1"></button>
                    <button type="button" class="slider-dot" aria-label="Slide 2"></button>
                    <button type="button" class="slider-dot" aria-label="Slide 3"></button>
                </div>
            </div>

            <!-- Row 4: Luxury Cars -->
            <div class="slider-row-card car-row-slider">
                <div class="slider-viewport">
                    <div class="slider-track">
                        <div class="slider-slide">
                            <img src="https://commons.wikimedia.org/wiki/Special:FilePath/BMW_3_Series_(G20).jpg?width=800" alt="Luxury Car Collection 1">
                            <div class="slider-caption">
                                <span class="slider-badge">Row 4 &bull; Luxury Cars</span>
                                <h3>Premium Luxury Vehicles</h3>
                                <p>Sophisticated interiors and refined performance for special occasions.</p>
                            </div>
                        </div>
                        <div class="slider-slide">
                            <img src="https://commons.wikimedia.org/wiki/Special:FilePath/Mercedes-Benz_W206_IMG_6380.jpg?width=800" alt="Luxury Car Collection 2">
                            <div class="slider-caption">
                                <span class="slider-badge">Row 4 &bull; Luxury Cars</span>
                                <h3>Executive Prestige</h3>
                                <p>Arrive with confidence in our curated selection of luxury sedans.</p>
                            </div>
                        </div>
                        <div class="slider-slide">
                            <img src="https://commons.wikimedia.org/wiki/Special:FilePath/Lexus_ES_300h.jpg?width=800" alt="Luxury Car Collection 3">
                            <div class="slider-caption">
                                <span class="slider-badge">Row 4 &bull; Luxury Cars</span>
                                <h3>First-Class Comfort</h3>
                                <p>Whisper-quiet cabins and effortless cruising for VIP and milestone trips.</p>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="slider-btn prev" aria-label="Previous Luxury Car">&#10094;</button>
                    <button type="button" class="slider-btn next" aria-label="Next Luxury Car">&#10095;</button>
                </div>
                <div class="slider-indicators">
                    <button type="button" class="slider-dot active" aria-label="Slide 1"></button>
                    <button type="button" class="slider-dot" aria-label="Slide 2"></button>
                    <button type="button" class="slider-dot" aria-label="Slide 3"></button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 3: WHY CHOOSE US -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>Why Choose CAR RENTAL</h2>
            <p>We focus on vehicle quality, transparent processes, and dependable customer care for every booking.</p>
        </div>
        <div class="grid-4">
            <div class="card">
                <div class="card-icon">&#128663;</div>
                <h3>Quality Vehicles</h3>
                <p>Every vehicle in our fleet is regularly inspected and maintained for a safe, comfortable drive.</p>
            </div>
            <div class="card">
                <div class="card-icon">&#128197;</div>
                <h3>Convenient Booking</h3>
                <p>Submit your rental request online in minutes and track approval status from your dashboard.</p>
            </div>
            <div class="card">
                <div class="card-icon">&#9989;</div>
                <h3>Reliable Rental Service</h3>
                <p>Structured scheduling and admin-verified availability prevent double bookings and surprises.</p>
            </div>
            <div class="card">
                <div class="card-icon">&#128222;</div>
                <h3>Customer Support</h3>
                <p>Responsive assistance via phone and email to answer questions before and during your trip.</p>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 4: HOW OUR RENTAL PROCESS WORKS -->
<section class="section section-light">
    <div class="container">
        <div class="section-header">
            <h2>How Our Rental Process Works</h2>
            <p>Four straightforward steps from registration to confirmed travel.</p>
        </div>
        <div class="grid-4">
            <div class="card">
                <span class="step-badge">Step 1</span>
                <h3>Create Your Account</h3>
                <p>Register with your name, email address, and mobile number to set up your customer profile.</p>
            </div>
            <div class="card">
                <span class="step-badge">Step 2</span>
                <h3>Log In to Your Account</h3>
                <p>Sign in securely to unlock authorized vehicle details and access your personal dashboard.</p>
            </div>
            <div class="card">
                <span class="step-badge">Step 3</span>
                <h3>Explore Cars &amp; Book</h3>
                <p>Choose a suitable vehicle, select your pickup and return dates, and submit a booking request.</p>
            </div>
            <div class="card">
                <span class="step-badge">Step 4</span>
                <h3>Wait for Confirmation</h3>
                <p>Our admin team reviews vehicle availability and updates your booking status in your dashboard.</p>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 5: OUR SERVICES HIGHLIGHTS -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>Our Services Highlights</h2>
            <p>Tailored mobility options for individuals, families, and corporate travelers.</p>
        </div>
        <div class="grid-4">
            <div class="card">
                <div class="card-icon">&#128100;</div>
                <h3>Personal Car Rental</h3>
                <p>Flexible daily and multi-day options for errands, appointments, and solo travel.</p>
            </div>
            <div class="card">
                <div class="card-icon">&#128106;</div>
                <h3>Family Travel</h3>
                <p>Spacious SUVs and seven-seater MPVs built for comfortable weekend and holiday trips.</p>
            </div>
            <div class="card">
                <div class="card-icon">&#128188;</div>
                <h3>Business Travel</h3>
                <p>Refined sedans and luxury cars suited for client visits, conferences, and executive travel.</p>
            </div>
            <div class="card">
                <div class="card-icon">&#128739;</div>
                <h3>Comfortable Solutions</h3>
                <p>Clean, well-kept vehicles designed to make short and long-distance journeys effortless.</p>
            </div>
        </div>
        <div style="text-align: center; margin-top: 32px;">
            <a href="<?php echo e($basePath); ?>pages/service.php" class="btn btn-accent">Visit Service Page</a>
        </div>
    </div>
</section>

<!-- SECTION 6: CUSTOMER TRUST / BENEFITS -->
<section class="section section-light">
    <div class="container">
        <div class="section-header">
            <h2>Built on Trust &amp; Responsible Management</h2>
            <p>Why travelers rely on CAR RENTAL for consistent service standards.</p>
        </div>
        <div class="grid-2">
            <div class="card">
                <h3>Customer Satisfaction First</h3>
                <p>We prioritize clear communication, straightforward booking steps, and attentive support so every customer feels confident from inquiry to return.</p>
            </div>
            <div class="card">
                <h3>Verified Vehicle Quality</h3>
                <p>Each car undergoes routine condition checks and age tracking by our management team to uphold dependable standards across the fleet.</p>
            </div>
            <div class="card">
                <h3>Convenient Rental Process</h3>
                <p>Manage all your rental requests and view real-time status updates (Pending, Approved, Completed) in one organized user dashboard.</p>
            </div>
            <div class="card">
                <h3>Responsible Vehicle Management</h3>
                <p>All vehicle records, pricing, and scheduling are centrally managed by authorized administrators to ensure accuracy and prevent conflicts.</p>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 7: FINAL CALL TO ACTION -->
<section class="section">
    <div class="container">
        <div class="cta-banner">
            <h2>READY FOR YOUR NEXT JOURNEY?</h2>
            <p>Explore our car rental services and find the right vehicle for your travel needs.</p>
            <div class="cta-actions">
                <a href="<?php echo e($basePath); ?>pages/login.php" class="btn btn-primary">Login</a>
                <a href="<?php echo e($basePath); ?>pages/register.php" class="btn btn-outline">Create Account</a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
