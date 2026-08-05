<?php
$navItems = [
    ['key' => 'home', 'label' => 'Home', 'href' => 'index.php'],
    ['key' => 'about', 'label' => 'About', 'href' => 'about.php'],
    ['key' => 'services', 'label' => 'Services', 'href' => 'services.php'],
    ['key' => 'destinations', 'label' => 'Destinations', 'href' => 'destinations.php'],
    ['key' => 'scholarships', 'label' => 'Scholarships', 'href' => 'scholarships.php'],
    ['key' => 'testimonials', 'label' => 'Testimonials', 'href' => 'testimonials.php'],
    ['key' => 'faq', 'label' => 'FAQ', 'href' => 'faq.php'],
    ['key' => 'contact', 'label' => 'Contact', 'href' => 'contact.php'],
    ['key' => 'apply', 'label' => 'Apply', 'href' => 'apply.php'],
];
?>
<header class="site-header">
    <nav class="navbar navbar-expand-lg container py-3">
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
            <img src="assets/icons/logo-mark.svg" alt="Study Path Global Ltd. logo" class="brand-mark">
            <span class="brand-text">
                <span class="brand-name">Study Path Global</span>
                <small class="brand-subtitle">International Education Consultancy</small>
            </span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <?php foreach ($navItems as $item) : ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $currentPage === $item['key'] ? 'active' : ''; ?>" href="<?php echo $item['href']; ?>">
                            <?php echo htmlspecialchars($item['label']); ?>
                        </a>
                    </li>
                <?php endforeach; ?>
                <li class="nav-item">
                    <a class="btn btn-primary btn-sm rounded-pill px-3 ms-lg-2" href="apply.php">Start Application</a>
                </li>
            </ul>
        </div>
    </nav>
</header>
