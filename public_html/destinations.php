<?php
$pageTitle = 'Destinations';
$pageDescription = 'Discover top study destinations supported by Study Path Global Ltd.';
$currentPage = 'destinations';
include __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <div class="hero-banner" data-aos="fade-up">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <span class="page-badge">Study Destinations</span>
                    <h1 class="display-5 fw-bold mb-3">Choose the destination that fits your academic future.</h1>
                    <p class="lead text-muted mb-0">Explore world-class destinations known for academic excellence, strong graduate outcomes, and welcoming student communities.</p>
                </div>
                <div class="col-lg-5">
                    <div class="hero-stat-box">
                        <h3 class="fw-bold mb-2">Global opportunities, tailored to your goals</h3>
                        <p class="text-muted mb-0">We help you compare programs, costs, and post-study options across the world.</p>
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
            $destinations = [
                ['name' => 'United Kingdom', 'flag' => '🇬🇧', 'image' => 'https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?auto=format&fit=crop&w=900&q=80', 'universities' => 'University of Oxford, Imperial College London', 'why' => 'Prestigious institutions, strong research culture, and excellent academic flexibility.', 'tuition' => '$15,000 - $35,000', 'duration' => '3 - 4 years', 'work' => 'Post-study work visa available'],
                ['name' => 'Canada', 'flag' => '🇨🇦', 'image' => 'https://images.unsplash.com/photo-1499856871958-5b9627545d1a?auto=format&fit=crop&w=900&q=80', 'universities' => 'University of Toronto, McGill University', 'why' => 'Welcoming environment, strong safety standards, and excellent graduate outcomes.', 'tuition' => '$12,000 - $30,000', 'duration' => '3 - 4 years', 'work' => 'Work permits and PR pathways'],
                ['name' => 'USA', 'flag' => '🇺🇸', 'image' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=900&q=80', 'universities' => 'Harvard University, Stanford University', 'why' => 'Leading innovation, extensive research opportunities, and broad academic choice.', 'tuition' => '$20,000 - $50,000', 'duration' => '4 years', 'work' => 'Optional practical training available'],
                ['name' => 'Australia', 'flag' => '🇦🇺', 'image' => 'https://images.unsplash.com/photo-1523482580672-f109ba8cb9be?auto=format&fit=crop&w=900&q=80', 'universities' => 'University of Melbourne, Australian National University', 'why' => 'High-quality education, vibrant cities, and strong international student support.', 'tuition' => '$14,000 - $32,000', 'duration' => '3 - 4 years', 'work' => 'Temporary graduate work options'],
                ['name' => 'Germany', 'flag' => '🇩🇪', 'image' => 'https://images.unsplash.com/photo-1467269204594-9661b134dd2b?auto=format&fit=crop&w=900&q=80', 'universities' => 'Technical University of Munich, LMU Munich', 'why' => 'Excellent engineering and science programs with strong industry links.', 'tuition' => '$0 - $18,000', 'duration' => '3 - 4 years', 'work' => 'Part-time work and post-study opportunities'],
                ['name' => 'France', 'flag' => '🇫🇷', 'image' => 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?auto=format&fit=crop&w=900&q=80', 'universities' => 'Sorbonne University, École Polytechnique', 'why' => 'A thriving academic culture with strong arts, business, and engineering programs.', 'tuition' => '$2,000 - $15,000', 'duration' => '3 - 5 years', 'work' => 'Flexible student work rights'],
                ['name' => 'Spain', 'flag' => '🇪🇸', 'image' => 'https://images.unsplash.com/photo-1539037116277-4db20889f2d4?auto=format&fit=crop&w=900&q=80', 'universities' => 'University of Barcelona, IE University', 'why' => 'Great quality of life, modern campuses, and strong international exposure.', 'tuition' => '$1,500 - $16,000', 'duration' => '3 - 4 years', 'work' => 'Student work opportunities available'],
                ['name' => 'Ireland', 'flag' => '🇮🇪', 'image' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=900&q=80', 'universities' => 'Trinity College Dublin, University College Dublin', 'why' => 'Friendly study environment and strong reputations in business and technology.', 'tuition' => '$10,000 - $25,000', 'duration' => '3 - 4 years', 'work' => 'Graduate employment pathways'],
                ['name' => 'Switzerland', 'flag' => '🇨🇭', 'image' => 'https://images.unsplash.com/photo-1521295121783-8a321d551ad2?auto=format&fit=crop&w=900&q=80', 'universities' => 'ETH Zurich, University of Zurich', 'why' => 'World-renowned universities and excellent academic standards.', 'tuition' => '$20,000 - $40,000', 'duration' => '3 - 4 years', 'work' => 'Strong internship and graduate opportunities'],
                ['name' => 'Turkey', 'flag' => '🇹🇷', 'image' => 'https://images.unsplash.com/photo-1524231757912-21f4fe3a7200?auto=format&fit=crop&w=900&q=80', 'universities' => 'Bogazici University, Middle East Technical University', 'why' => 'Affordable tuition, rich culture, and growing international academic reputation.', 'tuition' => '$2,000 - $10,000', 'duration' => '4 years', 'work' => 'Student work and internship access'],
                ['name' => 'Singapore', 'flag' => '🇸🇬', 'image' => 'https://images.unsplash.com/photo-1491966664544-5b2f6db9d23d?auto=format&fit=crop&w=900&q=80', 'universities' => 'National University of Singapore, Nanyang Technological University', 'why' => 'Global business hub with excellent programs in technology and innovation.', 'tuition' => '$10,000 - $30,000', 'duration' => '3 - 4 years', 'work' => 'Good post-study employment options'],
                ['name' => 'Japan', 'flag' => '🇯🇵', 'image' => 'https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?auto=format&fit=crop&w=900&q=80', 'universities' => 'University of Tokyo, Kyoto University', 'why' => 'Excellent science and engineering reputation with a unique cultural experience.', 'tuition' => '$4,000 - $15,000', 'duration' => '4 years', 'work' => 'Part-time and graduate work access'],
                ['name' => 'South Korea', 'flag' => '🇰🇷', 'image' => 'https://images.unsplash.com/photo-1520072959219-c593d9105f3f?auto=format&fit=crop&w=900&q=80', 'universities' => 'Seoul National University, KAIST', 'why' => 'Strong technology and innovation programs with global student communities.', 'tuition' => '$3,000 - $12,000', 'duration' => '4 years', 'work' => 'Part-time and post-study work options'],
                ['name' => 'China', 'flag' => '🇨🇳', 'image' => 'https://images.unsplash.com/photo-1520939817895-060bdaf4fe1b?auto=format&fit=crop&w=900&q=80', 'universities' => 'Tsinghua University, Peking University', 'why' => 'Global recognition, modern campuses, and diverse scholarship opportunities.', 'tuition' => '$3,000 - $10,000', 'duration' => '4 years', 'work' => 'Internship and graduate work access'],
                ['name' => 'Italy', 'flag' => '🇮🇹', 'image' => 'https://images.unsplash.com/photo-1499856871958-5b9627545d1a?auto=format&fit=crop&w=900&q=80', 'universities' => 'University of Bologna, Politecnico di Milano', 'why' => 'Rich heritage, strong design and architecture programs, and excellent student culture.', 'tuition' => '$1,500 - $12,000', 'duration' => '3 - 4 years', 'work' => 'Student work and intern opportunities'],
                ['name' => 'Portugal', 'flag' => '🇵🇹', 'image' => 'https://images.unsplash.com/photo-1511739001486-6bfe10ce785f?auto=format&fit=crop&w=900&q=80', 'universities' => 'University of Porto, University of Coimbra', 'why' => 'Affordable education, strong hospitality and business programs, and warm climate.', 'tuition' => '$1,500 - $10,000', 'duration' => '3 - 4 years', 'work' => 'Flexible student employment options'],
                ['name' => 'Finland', 'flag' => '🇫🇮', 'image' => 'https://images.unsplash.com/photo-1500534623283-312aade485b7?auto=format&fit=crop&w=900&q=80', 'universities' => 'University of Helsinki, Aalto University', 'why' => 'Highly ranked education system with innovative teaching and strong student support.', 'tuition' => '$8,000 - $20,000', 'duration' => '3 - 4 years', 'work' => 'Good post-study opportunities'],
                ['name' => 'Denmark', 'flag' => '🇩🇰', 'image' => 'https://images.unsplash.com/photo-1500375592092-40eb2168fd21?auto=format&fit=crop&w=900&q=80', 'universities' => 'University of Copenhagen, Technical University of Denmark', 'why' => 'Excellent quality of life, modern education, and strong industry ties.', 'tuition' => '$8,000 - $20,000', 'duration' => '3 - 4 years', 'work' => 'Graduate work pathways available'],
                ['name' => 'Poland', 'flag' => '🇵🇱', 'image' => 'https://images.unsplash.com/photo-1503919545889-aef636e1f0d9?auto=format&fit=crop&w=900&q=80', 'universities' => 'University of Warsaw, Jagiellonian University', 'why' => 'Affordable universities with strong medicine, engineering, and business programs.', 'tuition' => '$2,000 - $8,000', 'duration' => '3 - 6 years', 'work' => 'Part-time work and internship options'],
                ['name' => 'UAE', 'flag' => '🇦🇪', 'image' => 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?auto=format&fit=crop&w=900&q=80', 'universities' => 'Khalifa University, University of Dubai', 'why' => 'Modern campuses, global outlook, and strong opportunities in business and technology.', 'tuition' => '$8,000 - $25,000', 'duration' => '3 - 4 years', 'work' => 'Work opportunities in a fast-growing economy'],
            ];
            foreach ($destinations as $destination) :
            ?>
            <div class="col-md-6 col-xl-4" data-aos="fade-up">
                <div class="destination-page-card">
                    <img src="<?php echo $destination['image']; ?>" alt="<?php echo $destination['name']; ?>" class="destination-page-image">
                    <div class="destination-page-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h4 class="fw-bold mb-0"><?php echo $destination['name']; ?></h4>
                            <span class="flag-pill"><?php echo $destination['flag']; ?></span>
                        </div>
                        <div class="detail-row"><span class="detail-label">Popular universities</span><p><?php echo $destination['universities']; ?></p></div>
                        <div class="detail-row"><span class="detail-label">Why study there</span><p><?php echo $destination['why']; ?></p></div>
                        <div class="detail-row"><span class="detail-label">Tuition range</span><p><?php echo $destination['tuition']; ?></p></div>
                        <div class="detail-row"><span class="detail-label">Study duration</span><p><?php echo $destination['duration']; ?></p></div>
                        <div class="detail-row"><span class="detail-label">Work opportunities</span><p><?php echo $destination['work']; ?></p></div>
                        <a href="apply.php" class="btn btn-primary rounded-pill mt-3">Apply</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
