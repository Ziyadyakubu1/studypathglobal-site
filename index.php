<?php
$pageTitle = 'Home';
$pageDescription = 'Premium international education consultancy for students seeking global academic opportunities.';
$currentPage = 'home';
include __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <span class="page-badge">Trusted by ambitious students worldwide</span>
                <h1 class="display-4 fw-bold mb-3">Your Gateway to <span class="text-gradient">Global Opportunities</span></h1>
                <p class="lead text-muted mb-4">Study Path Global Ltd. is a faith-driven international education consultancy helping students gain admission into universities worldwide with clarity, confidence, and care.</p>
                <div class="d-flex flex-wrap gap-3 mb-4">
                    <a href="apply.php" class="btn btn-primary btn-lg rounded-pill px-4">Apply Now</a>
                    <a href="contact.php" class="btn btn-outline-primary btn-lg rounded-pill px-4">Book Consultation</a>
                </div>
                <div class="hero-highlights d-flex flex-wrap gap-3">
                    <span class="pill-chip"><i class="fa-solid fa-check"></i> Personalized guidance</span>
                    <span class="pill-chip"><i class="fa-solid fa-check"></i> End-to-end support</span>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="hero-visual">
                    <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=900&q=80" alt="Student exploring global education opportunities" class="hero-image">
                    <div class="floating-card card-1">
                        <div class="card-icon"><i class="fa-solid fa-circle-check"></i></div>
                        <div>
                            <strong>Admission Approved</strong>
                            <p class="mb-0">Fast-track applicant success</p>
                        </div>
                    </div>
                    <div class="floating-card card-2">
                        <div class="card-icon"><i class="fa-solid fa-passport"></i></div>
                        <div>
                            <strong>Visa Support</strong>
                            <p class="mb-0">Professional guidance</p>
                        </div>
                    </div>
                    <div class="floating-card card-3">
                        <div class="card-icon"><i class="fa-solid fa-award"></i></div>
                        <div>
                            <strong>Scholarships</strong>
                            <p class="mb-0">Funding opportunities</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="stats-section py-5">
    <div class="container">
        <div class="section-card p-4 p-lg-5">
            <div class="row g-4 text-center">
                <div class="col-6 col-lg-3" data-aos="zoom-in">
                    <div class="stat-card">
                        <h3 class="counter" data-target="1500" data-suffix="+">0</h3>
                        <p>Students Assisted</p>
                    </div>
                </div>
                <div class="col-6 col-lg-3" data-aos="zoom-in" data-aos-delay="100">
                    <div class="stat-card">
                        <h3 class="counter" data-target="20" data-suffix="+">0</h3>
                        <p>Countries</p>
                    </div>
                </div>
                <div class="col-6 col-lg-3" data-aos="zoom-in" data-aos-delay="150">
                    <div class="stat-card">
                        <h3 class="counter" data-target="300" data-suffix="+">0</h3>
                        <p>Universities</p>
                    </div>
                </div>
                <div class="col-6 col-lg-3" data-aos="zoom-in" data-aos-delay="200">
                    <div class="stat-card">
                        <h3 class="counter" data-target="98" data-suffix="%">0</h3>
                        <p>Visa Success</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="section-heading mb-4" data-aos="fade-up">
            <span class="page-badge">Popular Destinations</span>
            <h2 class="display-6 fw-bold">Study in the right place for your future.</h2>
        </div>
        <div class="row g-4">
            <?php
            $destinations = [
                ['name' => 'United Kingdom', 'flag' => '🇬🇧', 'image' => 'https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?auto=format&fit=crop&w=800&q=80', 'desc' => 'Prestigious universities, strong research culture, and excellent academic flexibility.'],
                ['name' => 'Canada', 'flag' => '🇨🇦', 'image' => 'https://images.unsplash.com/photo-1499856871958-5b9627545d1a?auto=format&fit=crop&w=800&q=80', 'desc' => 'Welcoming campuses and excellent post-study work pathways for global students.'],
                ['name' => 'Australia', 'flag' => '🇦🇺', 'image' => 'https://images.unsplash.com/photo-1523482580672-f109ba8cb9be?auto=format&fit=crop&w=800&q=80', 'desc' => 'World-class universities and vibrant student life in dynamic cities.'],
                ['name' => 'USA', 'flag' => '🇺🇸', 'image' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=800&q=80', 'desc' => 'Leading institutions with broad academic choice and innovation-driven programs.'],
                ['name' => 'Germany', 'flag' => '🇩🇪', 'image' => 'https://images.unsplash.com/photo-1467269204594-9661b134dd2b?auto=format&fit=crop&w=800&q=80', 'desc' => 'High-quality education with strong industry ties and affordable options.'],
                ['name' => 'Ireland', 'flag' => '🇮🇪', 'image' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=800&q=80', 'desc' => 'Friendly environment, great universities, and a growing international community.'],
            ];
            foreach ($destinations as $destination) :
            ?>
            <div class="col-md-6 col-lg-4" data-aos="fade-up">
                <div class="destination-card">
                    <img src="<?php echo $destination['image']; ?>" alt="<?php echo $destination['name']; ?>" class="destination-image">
                    <div class="destination-content">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h4 class="mb-0 fw-bold"><?php echo $destination['name']; ?></h4>
                            <span class="flag-pill"><?php echo $destination['flag']; ?></span>
                        </div>
                        <p class="text-muted mb-3"><?php echo $destination['desc']; ?></p>
                        <a href="destinations.php" class="btn btn-outline-primary rounded-pill btn-sm">Learn More</a>
                    </div>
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
                    <span class="page-badge">About Study Path Global</span>
                    <h2 class="display-6 fw-bold mb-3">Guiding global learners with integrity, strategy, and heart.</h2>
                    <p class="text-muted mb-3">We help students navigate the complexities of applying to universities abroad through thoughtful advising, practical planning, and dependable support at every stage.</p>
                    <div class="about-list">
                        <div class="about-item">
                            <h5 class="fw-bold">Mission</h5>
                            <p class="text-muted mb-0">To make global education accessible and empowering for students from every background.</p>
                        </div>
                        <div class="about-item">
                            <h5 class="fw-bold">Vision</h5>
                            <p class="text-muted mb-0">To become the most trusted bridge between students and worldwide academic opportunity.</p>
                        </div>
                    </div>
                    <a href="about.php" class="btn btn-primary rounded-pill mt-3">Read More</a>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="glass-card p-4 p-lg-5">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="icon-bubble"><i class="fa-solid fa-users"></i></div>
                        <div>
                            <h4 class="fw-bold mb-1">Why students choose us</h4>
                            <p class="text-muted mb-0">A premium consultancy experience built around trust and results.</p>
                        </div>
                    </div>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2"><i class="fa-solid fa-check-circle text-primary me-2"></i> Personalized application strategy</li>
                        <li class="mb-2"><i class="fa-solid fa-check-circle text-primary me-2"></i> Expert visa and documentation guidance</li>
                        <li class="mb-2"><i class="fa-solid fa-check-circle text-primary me-2"></i> Scholarships and funding planning</li>
                        <li><i class="fa-solid fa-check-circle text-primary me-2"></i> Calm, transparent support throughout the journey</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="section-heading mb-4" data-aos="fade-up">
            <span class="page-badge">Our Services</span>
            <h2 class="display-6 fw-bold">Comprehensive services for every stage of your application.</h2>
        </div>
        <div class="row g-4">
            <?php
            $services = [
                ['name' => 'Admissions', 'icon' => 'fa-graduation-cap', 'desc' => 'University selection and admission planning.'],
                ['name' => 'Visa', 'icon' => 'fa-passport', 'desc' => 'Support for student visa documentation.'],
                ['name' => 'Scholarships', 'icon' => 'fa-award', 'desc' => 'Funding strategies and scholarship guidance.'],
                ['name' => 'SOP Writing', 'icon' => 'fa-pen-nib', 'desc' => 'Compelling personal statements and essays.'],
                ['name' => 'Accommodation', 'icon' => 'fa-house', 'desc' => 'Secure housing and relocation support.'],
                ['name' => 'Student Counseling', 'icon' => 'fa-comments', 'desc' => 'Mentoring and emotional reassurance.'],
                ['name' => 'Documentation Review', 'icon' => 'fa-file-lines', 'desc' => 'Thorough document checks before submission.'],
            ];
            foreach ($services as $service) :
            ?>
            <div class="col-sm-6 col-lg-4" data-aos="fade-up">
                <div class="service-card">
                    <div class="service-icon"><i class="fa-solid <?php echo $service['icon']; ?>"></i></div>
                    <h4 class="fw-bold"><?php echo $service['name']; ?></h4>
                    <p class="text-muted mb-0"><?php echo $service['desc']; ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="section-heading mb-4" data-aos="fade-up">
            <span class="page-badge">Why Choose Us</span>
            <h2 class="display-6 fw-bold">A premium experience designed around your success.</h2>
        </div>
        <div class="row g-4">
            <?php
            $reasons = [
                ['title' => 'Trusted Support', 'icon' => 'fa-handshake', 'desc' => 'Consistent personal support from first enquiry to arrival.'],
                ['title' => 'Faith Driven', 'icon' => 'fa-heart', 'desc' => 'A values-led approach grounded in integrity and care.'],
                ['title' => 'Global Partnerships', 'icon' => 'fa-globe', 'desc' => 'Strong relationships with educational institutions worldwide.'],
                ['title' => 'Transparent Process', 'icon' => 'fa-eye', 'desc' => 'Clear steps, honest timelines, and dependable communication.'],
                ['title' => 'Affordable', 'icon' => 'fa-wallet', 'desc' => 'Practical guidance that respects your goals and budget.'],
                ['title' => 'Fast Communication', 'icon' => 'fa-bolt', 'desc' => 'Responsive replies and proactive updates whenever you need them.'],
            ];
            foreach ($reasons as $reason) :
            ?>
            <div class="col-sm-6 col-lg-4" data-aos="fade-up">
                <div class="icon-card">
                    <div class="icon-bubble"><i class="fa-solid <?php echo $reason['icon']; ?>"></i></div>
                    <h4 class="fw-bold mt-3"><?php echo $reason['title']; ?></h4>
                    <p class="text-muted mb-0"><?php echo $reason['desc']; ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="section-heading mb-4" data-aos="fade-up">
            <span class="page-badge">Student Journey</span>
            <h2 class="display-6 fw-bold">A clear path from first conversation to arrival.</h2>
        </div>
        <div class="timeline-wrapper">
            <?php
            $journey = ['Consultation', 'University Selection', 'Application', 'Admission', 'Visa', 'Travel'];
            foreach ($journey as $index => $step) :
            ?>
            <div class="timeline-item" data-aos="fade-up" data-aos-delay="<?php echo $index * 80; ?>">
                <div class="timeline-badge">0<?php echo $index + 1; ?></div>
                <div class="timeline-content">
                    <h4 class="fw-bold mb-1"><?php echo $step; ?></h4>
                    <p class="text-muted mb-0">Expert guidance and planning for each step of your international study journey.</p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="section-heading mb-4" data-aos="fade-up">
            <span class="page-badge">Testimonials</span>
            <h2 class="display-6 fw-bold">Stories from students who trusted the process.</h2>
        </div>
        <div class="swiper testimonial-slider">
            <div class="swiper-wrapper">
                <?php
                $testimonials = [
                    ['name' => 'Amina R.', 'role' => 'Student, UK', 'quote' => 'The team made every step feel clear and manageable. I felt supported from day one.'],
                    ['name' => 'Daniel K.', 'role' => 'Student, Canada', 'quote' => 'Their guidance helped me choose the right university and secure my visa with confidence.'],
                    ['name' => 'Sofia M.', 'role' => 'Student, Australia', 'quote' => 'Professional, thoughtful, and genuinely caring. I recommend them to every student.'],
                ];
                foreach ($testimonials as $testimonial) :
                ?>
                <div class="swiper-slide">
                    <div class="testimonial-card">
                        <div class="testimonial-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                        <p class="mb-3">“<?php echo $testimonial['quote']; ?>”</p>
                        <h5 class="fw-bold mb-1"><?php echo $testimonial['name']; ?></h5>
                        <span class="text-muted"><?php echo $testimonial['role']; ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="cta-banner" data-aos="fade-up">
            <h2 class="fw-bold mb-3">Ready to start your study abroad journey?</h2>
            <p class="text-muted mb-4">Let’s build your future with a clear plan, expert guidance, and confident next steps.</p>
            <a href="apply.php" class="btn btn-primary rounded-pill px-4">Apply Now</a>
        </div>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
