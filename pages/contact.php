<?php
require_once __DIR__ . '/../includes/db.php';
$basePath    = '../';
$currentPage = 'contact';
$pageTitle   = 'Contact Us - CAR RENTAL';

$successMsg = '';
$errorMsg   = '';

$fullName = '';
$email    = '';
$mobile   = '';
$subject  = '';
$message  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $errorMsg = 'Invalid security token. Please refresh the page and try again.';
    } else {
        $fullName = trim($_POST['full_name'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $mobile   = trim($_POST['mobile'] ?? '');
        $subject  = trim($_POST['subject'] ?? '');
        $message  = trim($_POST['message'] ?? '');

        if ($fullName === '' || $email === '' || $mobile === '' || $subject === '' || $message === '') {
            $errorMsg = 'All fields are required. Please complete the contact form.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errorMsg = 'Please enter a valid email address.';
        } elseif (!preg_match('/^[0-9+\-\s]{7,15}$/', $mobile)) {
            $errorMsg = 'Please enter a valid mobile number (7 to 15 digits).';
        } else {
            $stmt = $conn->prepare("INSERT INTO contact_messages (full_name, email, mobile, subject, message) VALUES (?, ?, ?, ?, ?)");
            if ($stmt) {
                $stmt->bind_param('sssss', $fullName, $email, $mobile, $subject, $message);
                if ($stmt->execute()) {
                    $successMsg = 'Thank you for contacting us! Your message has been received and our team will respond shortly.';
                    $fullName = $email = $mobile = $subject = $message = '';
                } else {
                    $errorMsg = 'Unable to send your message right now. Please try again later.';
                }
                $stmt->close();
            } else {
                $errorMsg = 'Database error occurred while saving your message.';
            }
        }
    }
}

$csrfToken = generateCsrfToken();
require_once __DIR__ . '/../includes/header.php';
?>

<!-- SECTION 1: CONTACT HERO -->
<section class="page-hero">
    <div class="container">
        <h1>GET IN TOUCH WITH US</h1>
        <p>We are here to help you with your car rental enquiries.</p>
    </div>
</section>

<!-- SECTION 2: CONTACT INFORMATION -->
<section class="section section-light">
    <div class="container">
        <div class="section-header">
            <h2>Contact Information</h2>
            <p>Reach our customer support desk directly by phone or email.</p>
        </div>
        <div class="grid-2" style="max-width: 820px; margin: 0 auto;">
            <div class="card" style="text-align: center;">
                <div class="card-icon" style="margin: 0 auto 14px;">&#128222;</div>
                <h3>Phone Support</h3>
                <p style="margin-bottom: 10px;">Speak directly with our rental support desk.</p>
                <a href="tel:9898989898" class="btn btn-primary btn-sm">9898989898</a>
            </div>
            <div class="card" style="text-align: center;">
                <div class="card-icon" style="margin: 0 auto 14px;">&#9993;</div>
                <h3>Email Support</h3>
                <p style="margin-bottom: 10px;">Send your questions or booking inquiries via email.</p>
                <a href="mailto:car@gmail.com" class="btn btn-primary btn-sm">car@gmail.com</a>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 3: CONTACT FORM -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>Send Us a Message</h2>
            <p>Fill out the form below and our team will review your inquiry promptly.</p>
        </div>

        <div class="panel" style="max-width: 720px; margin: 0 auto;">
            <?php if ($successMsg !== ''): ?>
                <div class="alert alert-success"><?php echo e($successMsg); ?></div>
            <?php endif; ?>
            <?php if ($errorMsg !== ''): ?>
                <div class="alert alert-error"><?php echo e($errorMsg); ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
                <div class="form-row-2">
                    <div class="form-group">
                        <label for="full_name">Full Name *</label>
                        <input type="text" id="full_name" name="full_name" class="form-control" required value="<?php echo e($fullName); ?>" placeholder="Enter your full name">
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" class="form-control" required value="<?php echo e($email); ?>" placeholder="Enter your email address">
                    </div>
                </div>
                <div class="form-row-2">
                    <div class="form-group">
                        <label for="mobile">Mobile Number *</label>
                        <input type="text" id="mobile" name="mobile" class="form-control" required value="<?php echo e($mobile); ?>" placeholder="Enter your mobile number">
                    </div>
                    <div class="form-group">
                        <label for="subject">Subject *</label>
                        <input type="text" id="subject" name="subject" class="form-control" required value="<?php echo e($subject); ?>" placeholder="Enquiry subject">
                    </div>
                </div>
                <div class="form-group">
                    <label for="message">Message *</label>
                    <textarea id="message" name="message" class="form-control" required placeholder="Write your message here..."><?php echo e($message); ?></textarea>
                </div>
                <button type="submit" class="btn btn-accent" style="width: 100%;">Send Message</button>
            </form>
        </div>
    </div>
</section>

<!-- SECTION 4: BUSINESS INFORMATION -->
<section class="section section-light">
    <div class="container">
        <div class="section-header">
            <h2>Customer Support &amp; Communication Services</h2>
            <p>How we handle your inquiries and rental assistance requests.</p>
        </div>
        <div class="grid-3">
            <div class="card">
                <h3>Inquiry Management</h3>
                <p>Every message submitted through our contact form is logged in our system and reviewed by our administrative team.</p>
            </div>
            <div class="card">
                <h3>Booking Assistance</h3>
                <p>Need help choosing a vehicle category or checking pickup dates? Our team guides you through the registration and booking process.</p>
            </div>
            <div class="card">
                <h3>Dedicated Channels</h3>
                <p>Reach us directly by telephone at 9898989898 or by email at car@gmail.com for prompt communication.</p>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 5: FREQUENTLY ASKED QUESTIONS -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>Frequently Asked Questions</h2>
            <p>Quick answers to common questions about our car rental service.</p>
        </div>
        <div class="faq-list">
            <div class="faq-item">
                <h3>How can I access car rental details?</h3>
                <p>Public visitors can browse our vehicle showcase on the Service page. To view authorized car details and submit a booking request, please log in to your customer account.</p>
            </div>
            <div class="faq-item">
                <h3>Do I need to register?</h3>
                <p>Yes. Creating a customer account is required before you can access protected car details, submit booking requests, or track your booking history.</p>
            </div>
            <div class="faq-item">
                <h3>How can I submit a booking request?</h3>
                <p>After logging in, open your User Dashboard, select an available car, enter your pickup and return dates along with your contact number, and submit the booking form.</p>
            </div>
            <div class="faq-item">
                <h3>How can I contact customer support?</h3>
                <p>You can call us at 9898989898, email car@gmail.com, or send us a message using the contact form above.</p>
            </div>
            <div class="faq-item">
                <h3>How will I know whether my booking is confirmed?</h3>
                <p>Our admin team reviews every request and updates its status (Pending, Approved, Rejected, Completed, or Cancelled), which you can view anytime in your User Dashboard.</p>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 6: FINAL CONTACT CTA -->
<section class="section section-light">
    <div class="container">
        <div class="cta-banner">
            <h2>Still Have Questions?</h2>
            <p>Our team is ready to assist you with vehicle selection, account registration, and booking inquiries.</p>
            <div class="cta-actions">
                <a href="tel:9898989898" class="btn btn-primary">Call 9898989898</a>
                <a href="mailto:car@gmail.com" class="btn btn-outline">Email car@gmail.com</a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
