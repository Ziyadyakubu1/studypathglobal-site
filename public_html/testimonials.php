<?php
$pageTitle = 'Testimonials';
$pageDescription = 'Read student success stories and testimonials from Study Path Global Ltd.';
$currentPage = 'testimonials';
include __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <div class="hero-banner" data-aos="fade-up">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <span class="page-badge">Student Success Stories</span>
                    <h1 class="display-5 fw-bold mb-3">Real journeys, real victories, and lasting confidence.</h1>
                    <p class="lead text-muted mb-0">Hear how students gained admission, secured visas, and stepped into life-changing opportunities with our support.</p>
                </div>
                <div class="col-lg-5">
                    <div class="hero-stat-box">
                        <h3 class="fw-bold mb-2">Trusted by students worldwide</h3>
                        <p class="text-muted mb-0">Our guidance helps transform uncertainty into achievement at every stage.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="swiper testimonial-slider full-width-slider">
            <div class="swiper-wrapper">
                <?php
                $stories = [
                    ['name' => 'Amina R.', 'country' => 'United Kingdom', 'image' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=800&q=80', 'review' => 'The team made every step feel clear, calm, and achievable. I got my admission and visa with confidence.'],
                    ['name' => 'Daniel K.', 'country' => 'Canada', 'image' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=800&q=80', 'review' => 'Their guidance helped me choose the right university and present my case strongly. Everything felt so much easier.'],
                    ['name' => 'Sofia M.', 'country' => 'Australia', 'image' => 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=800&q=80', 'review' => 'Professional, thoughtful, and genuinely caring. I recommend them to every student planning to study abroad.'],
                    ['name' => 'Musa T.', 'country' => 'Germany', 'image' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=800&q=80', 'review' => 'From choosing the right program to final visa preparation, I always felt supported.'],
                ];
                foreach ($stories as $story) :
                ?>
                <div class="swiper-slide">
                    <div class="testimonial-card story-card">
                        <img src="<?php echo $story['image']; ?>" alt="<?php echo $story['name']; ?>" class="story-image">
                        <div class="story-body">
                            <div class="testimonial-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                            <p class="mb-3">“<?php echo $story['review']; ?>”</p>
                            <h5 class="fw-bold mb-1"><?php echo $story['name']; ?></h5>
                            <span class="text-muted"><?php echo $story['country']; ?></span>
                        </div>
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
            <h2 class="fw-bold mb-3">Your success story could be next.</h2>
            <p class="text-muted mb-4">Let’s build a plan that moves your application forward with confidence.</p>
            <a href="apply.php" class="btn btn-primary rounded-pill px-4">Apply Now</a>
        </div>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
