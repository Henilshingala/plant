<?php
require_once 'config.php';
require_once 'includes/header.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $message = $_POST['message'] ?? '';

    // Basic validation
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $_SESSION['error'] = "Please fill in all fields.";
    } else {
        // Here you would typically send the email or save to database
        $_SESSION['success'] = "Thank you for your message. We'll get back to you soon!";
    }
}
?>

<!-- Hero / Page Header -->
<section class="page-header animate-in mb-5">
    <span class="eyebrow pill"><i class="fas fa-envelope"></i> Contact</span>
    <h1 class="display-5 fw-bold mt-3">Contact Us</h1>
    <p class="lead">Get in touch with our team for any questions or support</p>
</section>

<!-- Contact Section -->
<section class="contact-section py-3">
    <div class="container">
        <div class="row g-4">
            <!-- Contact Information -->
            <div class="col-md-4 reveal reveal--left">
                <div class="card form-card border-0 h-100">
                    <div class="card-body p-4">
                        <h3 class="card-title mb-4">Get in Touch</h3>
                        <div class="d-flex mb-3">
                            <span class="category-icon flex-shrink-0"><i class="fas fa-map-marker-alt"></i></span>
                            <div>
                                <h5>Address</h5>
                                <p class="text-muted mb-0">123 Plant Street<br>Garden City, ST 12345</p>
                            </div>
                        </div>
                        <div class="d-flex mb-3">
                            <span class="category-icon flex-shrink-0"><i class="fas fa-phone"></i></span>
                            <div>
                                <h5>Phone</h5>
                                <p class="text-muted mb-0">+1 (555) 123-4567</p>
                            </div>
                        </div>
                        <div class="d-flex mb-3">
                            <span class="category-icon flex-shrink-0"><i class="fas fa-envelope"></i></span>
                            <div>
                                <h5>Email</h5>
                                <p class="text-muted mb-0">support@plantshop.com</p>
                            </div>
                        </div>
                        <div class="d-flex">
                            <span class="category-icon flex-shrink-0"><i class="fas fa-clock"></i></span>
                            <div>
                                <h5>Business Hours</h5>
                                <p class="text-muted mb-0">Monday - Friday: 9:00 AM - 6:00 PM<br>Saturday: 10:00 AM - 4:00 PM</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-md-8 reveal reveal--right">
                <div class="card form-card border-0">
                    <div class="card-body p-4">
                        <h3 class="card-title mb-4">Send us a Message</h3>
                        <form action="" method="POST" class="needs-validation" novalidate>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Your Name</label>
                                    <input type="text" class="form-control rounded-pill" id="name" name="name" required>
                                    <div class="invalid-feedback">Please enter your name.</div>
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" class="form-control rounded-pill" id="email" name="email" required>
                                    <div class="invalid-feedback">Please enter a valid email address.</div>
                                </div>
                                <div class="col-12">
                                    <label for="subject" class="form-label">Subject</label>
                                    <input type="text" class="form-control rounded-pill" id="subject" name="subject" required>
                                    <div class="invalid-feedback">Please enter a subject.</div>
                                </div>
                                <div class="col-12">
                                    <label for="message" class="form-label">Message</label>
                                    <textarea class="form-control rounded-3" id="message" name="message" rows="5" required></textarea>
                                    <div class="invalid-feedback">Please enter your message.</div>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-success btn-lg rounded-pill"><i class="fas fa-paper-plane me-1"></i> Send Message</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="map-section py-5 bg-light reveal" style="border-radius:var(--ps-radius);">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow pill pill--soft"><i class="fas fa-location-dot"></i> Location</span>
            <h2 class="section-title">Find Us</h2>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="ratio ratio-21x9 glass p-2" style="border-radius:var(--ps-radius);overflow:hidden;">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d387193.30591910525!2d-74.25986532942815!3d40.697149419999995!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c24fa5d33f083b%3A0xc80b8f06e177fe62!2sNew%20York%2C%20NY%2C%20USA!5e0!3m2!1sen!2s!4v1641234567890!5m2!1sen!2s"
                            width="100%" height="450" style="border:0;border-radius:var(--ps-radius-sm);" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="faq-section py-5">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow pill pill--soft"><i class="fas fa-circle-question"></i> FAQ</span>
            <h2 class="section-title">Frequently Asked Questions</h2>
        </div>
        <div class="row justify-content-center">
            <div class="col-md-8 reveal">
                <div class="accordion" id="faqAccordion">
                    <div class="accordion-item rounded-3 overflow-hidden mb-2">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                What payment methods do you accept?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">We accept all major credit cards, PayPal, and Razorpay payments.</div>
                        </div>
                    </div>
                    <div class="accordion-item rounded-3 overflow-hidden mb-2">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                How long does shipping take?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">Shipping typically takes 3-5 business days within the continental US.</div>
                        </div>
                    </div>
                    <div class="accordion-item rounded-3 overflow-hidden mb-2">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                Do you offer plant care advice?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">Yes, our team of plant experts is available to provide care advice and answer any questions you may have.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Form validation
(function () {
    'use strict'
    var forms = document.querySelectorAll('.needs-validation')
    Array.prototype.slice.call(forms).forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault()
                event.stopPropagation()
            }
            form.classList.add('was-validated')
        }, false)
    })
})()
</script>

<?php require_once 'includes/footer.php'; ?>
