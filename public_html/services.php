<?php
$pageTitle = 'Services';
$pageDescription = 'Explore the comprehensive education consultancy services offered by Study Path Global Ltd.';
$currentPage = 'services';
include __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <div class="hero-banner" data-aos="fade-up">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <span class="page-badge">Our Services</span>
                    <h1 class="display-5 fw-bold mb-3">Premium support for every stage of your study-abroad journey.</h1>
                    <p class="lead text-muted mb-0">From university selection to visa guidance and post-admission support, we help students move forward with confidence and clarity.</p>
                </div>
                <div class="col-lg-5">
                    <div class="hero-stat-box">
                        <h3 class="fw-bold mb-2">One trusted partner for your global education plan</h3>
                        <p class="text-muted mb-0">Each service is tailored to make your application stronger, smoother, and more successful.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <?php
            $services = [
                ['name' => 'International Admissions', 'icon' => 'fa-globe', 'description' => 'End-to-end support for applying to universities across leading study destinations.', 'benefits' => ['Institution matching', 'Deadline tracking', 'Application strategy']],
                ['name' => 'Visa Assistance', 'icon' => 'fa-passport', 'description' => 'Practical help with student visa documents, forms, and preparation.', 'benefits' => ['Document review', 'Interview prep', 'Submission guidance']],
                ['name' => 'Scholarships', 'icon' => 'fa-award', 'description' => 'Unlock funding opportunities with guidance on eligibility and strong applications.', 'benefits' => ['Scholarship search', 'Application support', 'Funding planning']],
                ['name' => 'SOP Writing', 'icon' => 'fa-pen-nib', 'description' => 'Craft compelling personal statements that reflect your goals and strengths.', 'benefits' => ['Story development', 'Editing support', 'Professional tone']],
                ['name' => 'CV Writing', 'icon' => 'fa-file-lines', 'description' => 'Create a polished CV that highlights academic and professional achievements.', 'benefits' => ['Resume structure', 'Tailored content', 'Professional formatting']],
                ['name' => 'Accommodation', 'icon' => 'fa-house', 'description' => 'Support with safe, affordable housing options before and after arrival.', 'benefits' => ['Housing advice', 'Budget support', 'Relocation planning']],
                ['name' => 'University Selection', 'icon' => 'fa-graduation-cap', 'description' => 'Find the best-fit universities based on your academic profile and goals.', 'benefits' => ['Program matching', 'Career alignment', 'Country guidance']],
                ['name' => 'Student Counseling', 'icon' => 'fa-comments', 'description' => 'Personal guidance that helps students make informed decisions with confidence.', 'benefits' => ['One-on-one support', 'Goal clarity', 'Stress reduction']],
                ['name' => 'IELTS Waiver Guidance', 'icon' => 'fa-language', 'description' => 'Expert advice on eligibility and documentation for IELTS exemptions.', 'benefits' => ['Eligibility review', 'Alternative proof support', 'Clear advising']],
                ['name' => 'Documentation Support', 'icon' => 'fa-folder-open', 'description' => 'Ensure your records are complete, accurate, and ready for every stage.', 'benefits' => ['Checklist creation', 'File organization', 'Accuracy checks']],
                ['name' => 'Post Admission Guidance', 'icon' => 'fa-check-circle', 'description' => 'Receive support after admission to prepare for enrolment and arrival.', 'benefits' => ['Offer handling', 'Enrollment help', 'Arrival planning']],
            ];
            foreach ($services as $service) :
            ?>
            <div class="col-md-6 col-xl-4" data-aos="fade-up">
                <div class="premium-service-card">
                    <div class="premium-service-icon"><i class="fa-solid <?php echo $service['icon']; ?>"></i></div>
                    <h4 class="fw-bold mb-2"><?php echo $service['name']; ?></h4>
                    <p class="text-muted mb-3"><?php echo $service['description']; ?></p>
                    <div class="benefits-list">
                        <?php foreach ($service['benefits'] as $benefit) : ?>
                            <span class="benefit-pill"><?php echo $benefit; ?></span>
                        <?php endforeach; ?>
                    </div>
                    <a href="contact.php" class="btn btn-outline-primary rounded-pill mt-4">Get Started</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="cta-banner" data-aos="fade-up">
            <h2 class="fw-bold mb-3">Need help choosing the right support package?</h2>
            <p class="text-muted mb-4">Let’s match you with the services that best fit your academic goals and timeline.</p>
            <a href="contact.php" class="btn btn-primary rounded-pill px-4">Book Consultation</a>
        </div>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
