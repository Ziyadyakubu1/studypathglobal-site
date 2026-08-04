<?php
$pageTitle = 'Scholarships';
$pageDescription = 'Browse scholarship opportunities and funding guidance from Study Path Global Ltd.';
$currentPage = 'scholarships';
include __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <div class="hero-banner" data-aos="fade-up">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <span class="page-badge">Scholarship Opportunities</span>
                    <h1 class="display-5 fw-bold mb-3">Open doors to funding with the right scholarship strategy.</h1>
                    <p class="lead text-muted mb-0">We help students uncover scholarships that match their academic profile, career goals, and budget.</p>
                </div>
                <div class="col-lg-5">
                    <div class="hero-stat-box">
                        <h3 class="fw-bold mb-2">Funding support that strengthens your application</h3>
                        <p class="text-muted mb-0">From merit-based funding to full sponsorships, we help you present your case clearly.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="section-heading mb-4" data-aos="fade-up">
            <span class="page-badge">Types of Scholarships</span>
            <h2 class="display-6 fw-bold">Funding options tailored to your academic profile.</h2>
        </div>
        <div class="row g-4">
            <?php
            $scholarshipTypes = [
                ['name' => 'Merit', 'icon' => 'fa-star', 'description' => 'Awarded to students with outstanding academic performance, leadership, or achievements.', 'highlight' => 'Ideal for high-performing applicants'],
                ['name' => 'Partial', 'icon' => 'fa-percent', 'description' => 'Reduces tuition costs and supports students who meet specific academic or financial requirements.', 'highlight' => 'Helps lower study expenses'],
                ['name' => 'Full', 'icon' => 'fa-award', 'description' => 'Covers tuition and sometimes living costs for students with exceptional merit or need.', 'highlight' => 'Comprehensive funding support'],
                ['name' => 'Government', 'icon' => 'fa-building-columns', 'description' => 'National and public funding programs offered through ministries and education bodies.', 'highlight' => 'Strong institutional backing'],
                ['name' => 'University', 'icon' => 'fa-university', 'description' => 'Scholarships offered directly by institutions to attract international students.', 'highlight' => 'Often linked to admission offers'],
            ];
            foreach ($scholarshipTypes as $item) :
            ?>
            <div class="col-md-6 col-lg-4" data-aos="fade-up">
                <div class="premium-service-card">
                    <div class="premium-service-icon"><i class="fa-solid <?php echo $item['icon']; ?>"></i></div>
                    <h4 class="fw-bold mb-2"><?php echo $item['name']; ?></h4>
                    <p class="text-muted mb-3"><?php echo $item['description']; ?></p>
                    <span class="benefit-pill"><?php echo $item['highlight']; ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="section-card p-4 p-lg-5">
                    <span class="page-badge">Application Tips</span>
                    <h2 class="display-6 fw-bold mb-3">Strengthen your scholarship application from the start.</h2>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-3"><i class="fa-solid fa-check-circle text-primary me-2"></i> Start early and track deadlines carefully.</li>
                        <li class="mb-3"><i class="fa-solid fa-check-circle text-primary me-2"></i> Prepare a strong academic and leadership profile.</li>
                        <li class="mb-3"><i class="fa-solid fa-check-circle text-primary me-2"></i> Write clear, personal statements that reflect your goals.</li>
                        <li><i class="fa-solid fa-check-circle text-primary me-2"></i> Submit complete documents and keep records organized.</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="glass-card p-4 p-lg-5">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="icon-bubble"><i class="fa-solid fa-file-contract"></i></div>
                        <div>
                            <h4 class="fw-bold mb-1">Scholarship eligibility</h4>
                            <p class="text-muted mb-0">Most scholarships consider academic merit, financial need, leadership, or special achievements.</p>
                        </div>
                    </div>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2"><i class="fa-solid fa-circle-dot text-primary me-2"></i> Strong academic transcripts</li>
                        <li class="mb-2"><i class="fa-solid fa-circle-dot text-primary me-2"></i> Relevant extracurricular or leadership experience</li>
                        <li class="mb-2"><i class="fa-solid fa-circle-dot text-primary me-2"></i> Clear motivation and future goals</li>
                        <li><i class="fa-solid fa-circle-dot text-primary me-2"></i> Complete and well-prepared supporting documents</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="cta-banner" data-aos="fade-up">
            <h2 class="fw-bold mb-3">Ready to find the funding that fits your future?</h2>
            <p class="text-muted mb-4">Let’s identify the best scholarship opportunities for your profile and application timeline.</p>
            <a href="apply.php" class="btn btn-primary rounded-pill px-4">Apply Now</a>
        </div>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
