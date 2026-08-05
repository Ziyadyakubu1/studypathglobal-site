<?php
$pageTitle = 'Contact';
$pageDescription = 'Get in touch with Study Path Global Ltd. for personalised education guidance.';
$currentPage = 'contact';
include __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <div class="hero-banner" data-aos="fade-up">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <span class="page-badge">Contact Us</span>
                    <h1 class="display-5 fw-bold mb-3">Let’s talk about your next academic step.</h1>
                    <p class="lead text-muted mb-0">Reach out for a consultation, application support, or guidance on scholarships and study destinations.</p>
                </div>
                <div class="col-lg-5">
                    <div class="hero-stat-box">
                        <h3 class="fw-bold mb-2">We respond with clarity and care</h3>
                        <p class="text-muted mb-0">Our team is ready to answer your questions and help you move forward with confidence.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-7" data-aos="fade-right">
                <div class="section-card p-4 p-lg-5">
                    <h2 class="display-6 fw-bold mb-3">Send us a message</h2>
                    <form class="contact-form">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Full Name</label>
                                <input type="text" class="form-control rounded-pill" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email Address</label>
                                <input type="email" class="form-control rounded-pill" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone Number</label>
                                <input type="tel" class="form-control rounded-pill" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Subject</label>
                                <input type="text" class="form-control rounded-pill" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Message</label>
                                <textarea class="form-control" rows="5" required></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary rounded-pill px-4">Send Message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-5" data-aos="fade-left">
                <div class="glass-card p-4 p-lg-5 mb-4">
                    <h3 class="fw-bold mb-3">Contact details</h3>
                    <ul class="list-unstyled mb-0 contact-list">
                        <li class="mb-3"><i class="fa-solid fa-phone text-primary me-2"></i> +234 805 000 0000</li>
                        <li class="mb-3"><i class="fa-solid fa-envelope text-primary me-2"></i> admissions@studypathglobal.com</li>
                        <li class="mb-3"><i class="fa-brands fa-whatsapp text-primary me-2"></i> +234 805 000 0000</li>
                    </ul>
                </div>
                <div class="glass-card p-4 p-lg-5">
                    <h3 class="fw-bold mb-3">Office information</h3>
                    <p class="text-muted mb-2"><strong>Address:</strong> 12 Adeola Odeku Street, Victoria Island, Lagos, Nigeria</p>
                    <p class="text-muted mb-2"><strong>Hours:</strong> Mon - Fri, 9:00 AM - 6:00 PM</p>
                    <p class="text-muted mb-0"><strong>Response time:</strong> Usually within 24 hours</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="section-card p-4 p-lg-5" data-aos="fade-up">
            <h2 class="display-6 fw-bold mb-3">Find us</h2>
            <div class="map-placeholder rounded-4 d-flex align-items-center justify-content-center">
                <div class="text-center">
                    <i class="fa-solid fa-location-dot fa-2x text-primary mb-3"></i>
                    <p class="mb-0 fw-semibold">Google Maps placeholder</p>
                    <small class="text-muted">Interactive map can be embedded here later.</small>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
