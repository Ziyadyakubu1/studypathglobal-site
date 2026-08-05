<?php
$pageTitle = 'Apply';
$pageDescription = 'Begin your application journey with Study Path Global Ltd.';
$currentPage = 'apply';
include __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <div class="hero-banner" data-aos="fade-up">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <span class="page-badge">Start Your Application</span>
                    <h1 class="display-5 fw-bold mb-3">Begin your study-abroad journey with a strong first step.</h1>
                    <p class="lead text-muted mb-0">Complete the form below and our team will review your details and contact you with the next steps.</p>
                </div>
                <div class="col-lg-5">
                    <div class="hero-stat-box">
                        <h3 class="fw-bold mb-2">Fast, guided, and personalized</h3>
                        <p class="text-muted mb-0">We’ll help you turn your goals into a clear application plan.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="section-card p-4 p-lg-5" data-aos="fade-up">
            <div id="applicationSuccess" class="alert alert-success rounded-4 d-none" role="alert"></div>
            <form id="applicationForm" class="application-form">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-control rounded-pill" id="fullName" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email Address</label>
                        <input type="email" class="form-control rounded-pill" id="email" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone Number</label>
                        <input type="tel" class="form-control rounded-pill" id="phone" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Preferred Country</label>
                        <select class="form-select rounded-pill" id="country" required>
                            <option value="">Choose a country</option>
                            <option>United Kingdom</option>
                            <option>Canada</option>
                            <option>USA</option>
                            <option>Australia</option>
                            <option>Germany</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Preferred Course</label>
                        <input type="text" class="form-control rounded-pill" id="course" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Qualification</label>
                        <input type="text" class="form-control rounded-pill" id="qualification" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Upload Documents</label>
                        <input type="file" class="form-control rounded-pill" id="documents" multiple>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Message</label>
                        <textarea class="form-control" rows="5" id="message" required></textarea>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary rounded-pill px-4">Submit Application</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
