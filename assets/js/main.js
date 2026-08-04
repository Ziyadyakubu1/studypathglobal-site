document.addEventListener('DOMContentLoaded', function () {
    const header = document.querySelector('.site-header');

    if (header) {
        const toggleHeaderClass = () => {
            header.classList.toggle('scrolled', window.scrollY > 20);
        };

        toggleHeaderClass();
        window.addEventListener('scroll', toggleHeaderClass, { passive: true });
    }

    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 800,
            once: true,
            easing: 'ease-out-cubic'
        });
    }

    const counters = document.querySelectorAll('.counter');
    if (counters.length) {
        const animateCounter = (element) => {
            const target = Number(element.dataset.target || 0);
            const suffix = element.dataset.suffix || '';
            const duration = 1400;
            const startTime = performance.now();

            const step = (now) => {
                const progress = Math.min((now - startTime) / duration, 1);
                const value = Math.floor(progress * target);
                element.textContent = value + suffix;
                if (progress < 1) {
                    requestAnimationFrame(step);
                } else {
                    element.textContent = target + suffix;
                }
            };

            requestAnimationFrame(step);
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.6 });

        counters.forEach((counter) => observer.observe(counter));
    }

    if (typeof Swiper !== 'undefined') {
        new Swiper('.testimonial-slider', {
            slidesPerView: 1,
            spaceBetween: 24,
            loop: true,
            autoplay: {
                delay: 4500,
                disableOnInteraction: false,
            },
            breakpoints: {
                768: { slidesPerView: 2 },
                1024: { slidesPerView: 3 }
            }
        });
    }

    const faqSearch = document.getElementById('faqSearch');
    const faqItems = document.querySelectorAll('.faq-item');

    if (faqSearch && faqItems.length) {
        faqSearch.addEventListener('input', function () {
            const query = this.value.trim().toLowerCase();

            faqItems.forEach((item) => {
                const text = item.textContent.toLowerCase();
                const match = text.includes(query);
                item.style.display = match ? 'block' : 'none';
            });
        });
    }

    const applicationForm = document.getElementById('applicationForm');
    const applicationSuccess = document.getElementById('applicationSuccess');

    if (applicationForm) {
        applicationForm.addEventListener('submit', function (event) {
            event.preventDefault();

            const requiredFields = [
                document.getElementById('fullName'),
                document.getElementById('email'),
                document.getElementById('phone'),
                document.getElementById('country'),
                document.getElementById('course'),
                document.getElementById('qualification'),
                document.getElementById('message')
            ];

            const isValid = requiredFields.every((field) => field.value.trim() !== '');

            if (!isValid) {
                applicationSuccess.className = 'alert alert-danger rounded-4';
                applicationSuccess.textContent = 'Please complete all required fields before submitting.';
                applicationSuccess.classList.remove('d-none');
                return;
            }

            applicationSuccess.className = 'alert alert-success rounded-4';
            applicationSuccess.textContent = 'Thank you! Your application has been received and our team will contact you shortly.';
            applicationSuccess.classList.remove('d-none');
            applicationForm.reset();
        });
    }
});
