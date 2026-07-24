/* =========================================
   Kelas Web Deployment — Interactive JavaScript
   FIKOM UMI & IC-Lab
   ========================================= */

document.addEventListener('DOMContentLoaded', () => {
    // ==========================================
    // 1. MOBILE MENU TOGGLE
    // ==========================================
    const menuToggle = document.getElementById('menu-toggle');
    const navMenu = document.getElementById('nav-menu');

    if (menuToggle && navMenu) {
        menuToggle.addEventListener('click', () => {
            const isOpen = navMenu.classList.toggle('open');
            menuToggle.classList.toggle('active');
            menuToggle.setAttribute('aria-expanded', isOpen);
            document.body.style.overflow = isOpen ? 'hidden' : '';
        });

        // Close menu when a link is clicked
        navMenu.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', () => {
                navMenu.classList.remove('open');
                menuToggle.classList.remove('active');
                menuToggle.setAttribute('aria-expanded', 'false');
                document.body.style.overflow = '';
            });
        });

        // Close menu on Escape key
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

    // ==========================================
    // 2. HEADER SCROLL EFFECT
    // ==========================================
    const header = document.getElementById('site-header');

    if (header) {
        const handleScroll = () => {
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        };

        window.addEventListener('scroll', handleScroll, { passive: true });
        handleScroll();
    }

    // ==========================================
    // 3. REGISTRATION FORM HANDLER
    // ==========================================
    const registrationForm = document.getElementById('registration-form');
    const toast = document.getElementById('toast');
    const toastMessage = document.getElementById('toast-message');

    if (registrationForm) {
        registrationForm.addEventListener('submit', (e) => {
            e.preventDefault();

            const nama = document.getElementById('nama-lengkap').value.trim();
            const nim = document.getElementById('nim-input').value.trim();
            const email = document.getElementById('email-input').value.trim();
            const prodi = document.getElementById('prodi-select');
            const prodiText = prodi.options[prodi.selectedIndex]?.text || '';

            // Validate NIM (8-15 digits)
            if (!/^[0-9]{8,15}$/.test(nim)) {
                showToast('⚠️ NIM harus berupa angka 8–15 digit.', 'warning');
                return;
            }

            if (nama && nim && email && prodi.value) {
                showToast(
                    `✅ Pendaftaran berhasil!\n${nama} (${nim}) — ${prodiText}\nKami akan mengirim informasi lebih lanjut ke ${email}.`,
                    'success'
                );
                registrationForm.reset();
            }
        });
    }

    function showToast(message, type = 'success') {
        if (!toast || !toastMessage) return;

        toastMessage.textContent = message;
        toast.hidden = false;
        toast.style.background = type === 'warning' ? '#f59e0b' : '#22c55e';
        toast.style.color = type === 'warning' ? '#0b0f19' : 'white';

        void toast.offsetWidth;
        toast.classList.add('show');

        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => {
                toast.hidden = true;
            }, 300);
        }, 5000);
    }

    // ==========================================
    // 4. SCROLL-TRIGGERED ANIMATIONS
    // ==========================================
    const animateElements = () => {
        const selectors = [
            '.feature-card',
            '.module-card',
            '.faq-item',
            '.registration-card',
            '.stats-bar',
            '.section-header'
        ];

        const elements = document.querySelectorAll(selectors.join(', '));

        elements.forEach(el => {
            if (!el.classList.contains('animate-on-scroll')) {
                el.classList.add('animate-on-scroll');
            }
        });

        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const parent = entry.target.parentElement;
                        if (parent) {
                            const siblings = Array.from(parent.children).filter(
                                child => child.classList.contains('animate-on-scroll')
                            );
                            const index = siblings.indexOf(entry.target);
                            const delay = index * 100;

                            setTimeout(() => {
                                entry.target.classList.add('visible');
                            }, delay);
                        } else {
                            entry.target.classList.add('visible');
                        }

                        observer.unobserve(entry.target);
                    }
                });
            },
            {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            }
        );

        elements.forEach(el => observer.observe(el));
    };

    animateElements();

    // ==========================================
    // 5. ACTIVE NAV LINK ON SCROLL
    // ==========================================
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.nav-link:not(.nav-cta)');

    if (sections.length && navLinks.length) {
        const sectionObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const id = entry.target.getAttribute('id');
                        navLinks.forEach(link => {
                            link.classList.toggle('active',
                                link.getAttribute('href') === `#${id}`
                            );
                        });
                    }
                });
            },
            {
                threshold: 0.3,
                rootMargin: `-${parseInt(getComputedStyle(document.documentElement).getPropertyValue('--header-height')) || 72}px 0px 0px 0px`
            }
        );

        sections.forEach(section => sectionObserver.observe(section));
    }

    // ==========================================
    // 6. SMOOTH SCROLL FOR ANCHOR LINKS
    // ==========================================
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;

            const target = document.querySelector(targetId);
            if (target) {
                e.preventDefault();
                const headerHeight = parseInt(
                    getComputedStyle(document.documentElement).getPropertyValue('--header-height')
                ) || 72;

                const targetPosition = target.getBoundingClientRect().top + window.scrollY - headerHeight;

                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });
});
