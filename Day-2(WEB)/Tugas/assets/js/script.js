/* =========================================
   Kelas Web Deployment — Script
   FIKOM UMI & IC-Lab
   ========================================= */

document.addEventListener('DOMContentLoaded', () => {

    // 1. Mobile menu
    const menuToggle = document.getElementById('menu-toggle');
    const navMenu = document.getElementById('nav-menu');

    if (menuToggle && navMenu) {
        menuToggle.addEventListener('click', () => {
            const isOpen = navMenu.classList.toggle('open');
            menuToggle.classList.toggle('active');
            menuToggle.setAttribute('aria-expanded', isOpen);
            document.body.style.overflow = isOpen ? 'hidden' : '';
        });

        navMenu.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', () => {
                navMenu.classList.remove('open');
                menuToggle.classList.remove('active');
                menuToggle.setAttribute('aria-expanded', 'false');
                document.body.style.overflow = '';
            });
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && navMenu.classList.contains('open')) {
                navMenu.classList.remove('open');
                menuToggle.classList.remove('active');
                menuToggle.setAttribute('aria-expanded', 'false');
                document.body.style.overflow = '';
                menuToggle.focus();
            }
        });
    }

    // 2. Header scroll
    const header = document.getElementById('site-header');

    if (header) {
        let ticking = false;
        const onScroll = () => {
            if (!ticking) {
                requestAnimationFrame(() => {
                    header.classList.toggle('scrolled', window.scrollY > 40);
                    ticking = false;
                });
                ticking = true;
            }
        };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    // 3. Registration form
    const form = document.getElementById('registration-form');
    const toast = document.getElementById('toast');
    const toastMsg = document.getElementById('toast-message');

    if (form) {
        form.addEventListener('submit', (e) => {
            e.preventDefault();

            const nama = document.getElementById('nama-lengkap').value.trim();
            const nim = document.getElementById('nim-input').value.trim();
            const email = document.getElementById('email-input').value.trim();
            const prodi = document.getElementById('prodi-select');
            const prodiText = prodi.options[prodi.selectedIndex]?.text || '';

            if (!/^[0-9]{8,15}$/.test(nim)) {
                showToast('NIM harus angka 8–15 digit.', 'warning');
                return;
            }

            if (nama && nim && email && prodi.value) {
                showToast(
                    `Pendaftaran berhasil! ${nama} (${nim}) — ${prodiText}. Info lanjut dikirim ke ${email}.`,
                    'success'
                );
                form.reset();
            }
        });
    }

    function showToast(message, type = 'success') {
        if (!toast || !toastMsg) return;

        toastMsg.textContent = message;
        toast.hidden = false;
        toast.style.background = type === 'warning' ? '#e8a317' : '#34c759';
        toast.style.color = type === 'warning' ? '#0c0f17' : '#fff';

        void toast.offsetWidth;
        toast.classList.add('show');

        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => { toast.hidden = true; }, 250);
        }, 4000);
    }

    // 4. Scroll-triggered animations — simple, no stagger cascade
    const animTargets = document.querySelectorAll(
        '.feature-card, .module-card, .faq-item, .registration-card, .stats-bar, .section-header'
    );

    animTargets.forEach(el => el.classList.add('animate-on-scroll'));

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.15, rootMargin: '0px 0px -30px 0px' }
    );

    animTargets.forEach(el => observer.observe(el));

    // 5. Active nav link on scroll
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.nav-link:not(.nav-cta)');

    if (sections.length && navLinks.length) {
        const navObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const id = entry.target.id;
                        navLinks.forEach(link => {
                            link.classList.toggle('active', link.getAttribute('href') === `#${id}`);
                        });
                    }
                });
            },
            {
                threshold: 0.3,
                rootMargin: `-${parseInt(getComputedStyle(document.documentElement).getPropertyValue('--header-h')) || 64}px 0px 0px 0px`
            }
        );

        sections.forEach(s => navObserver.observe(s));
    }

    // 6. Smooth scroll
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const id = this.getAttribute('href');
            if (id === '#') return;

            const target = document.querySelector(id);
            if (target) {
                e.preventDefault();
                const h = parseInt(getComputedStyle(document.documentElement).getPropertyValue('--header-h')) || 64;
                window.scrollTo({
                    top: target.getBoundingClientRect().top + window.scrollY - h,
                    behavior: 'smooth'
                });
            }
        });
    });
});
