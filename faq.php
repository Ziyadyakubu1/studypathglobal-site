<?php
$pageTitle = 'FAQ';
$pageDescription = 'Find answers to common questions about studying abroad with Study Path Global Ltd.';
$currentPage = 'faq';
include __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <div class="hero-banner" data-aos="fade-up">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <span class="page-badge">Frequently Asked Questions</span>
                    <h1 class="display-5 fw-bold mb-3">Answers to the questions students ask most often.</h1>
                    <p class="lead text-muted mb-0">Find helpful guidance on admissions, visas, scholarships, documentation, and how we support you every step of the way.</p>
                </div>
                <div class="col-lg-5">
                    <div class="hero-stat-box">
                        <h3 class="fw-bold mb-2">Clear answers, practical support</h3>
                        <p class="text-muted mb-0">Use the search box below to quickly find the information you need.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="section-card p-4 p-lg-5" data-aos="fade-up">
            <div class="mb-4">
                <label for="faqSearch" class="form-label fw-semibold">Search questions</label>
                <input type="text" id="faqSearch" class="form-control form-control-lg rounded-pill" placeholder="Type a keyword such as visa, scholarship, or admission...">
            </div>
            <div class="accordion" id="faqAccordion">
                <?php
                $faqs = [
                    ['question' => 'How do I begin the application process?', 'answer' => 'Start by booking a consultation so we can understand your goals, academic profile, and preferred study destination.'],
                    ['question' => 'Do you help with student visas?', 'answer' => 'Yes. We guide students through visa documentation, interview preparation, and the submission process with practical support.'],
                    ['question' => 'Can you help me find scholarships?', 'answer' => 'Absolutely. We help you identify scholarship opportunities and prepare strong applications for funding.'],
                    ['question' => 'What documents do I need?', 'answer' => 'Common requirements include academic transcripts, passport copies, recommendation letters, statements, and proof of financial support.'],
                    ['question' => 'Can you help after admission?', 'answer' => 'Yes. We continue supporting students with post-admission planning, enrolment preparation, and arrival guidance.'],
                    ['question' => 'How long does the process take?', 'answer' => 'Timelines vary by country and program, but we help you plan ahead so your application stays organized and on track.'],
                ];
                foreach ($faqs as $index => $faq) :
                ?>
                <div class="accordion-item faq-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-<?php echo $index; ?>" aria-expanded="false" aria-controls="faq-<?php echo $index; ?>">
                            <?php echo $faq['question']; ?>
                        </button>
                    </h2>
                    <div id="faq-<?php echo $index; ?>" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            <?php echo $faq['answer']; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
