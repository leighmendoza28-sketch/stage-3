// ===== DOM Elements =====
const navbar = document.getElementById('navbar');
const hamburger = document.getElementById('hamburger');
const navMenu = document.getElementById('nav-menu');
const navLinks = document.querySelectorAll('.nav-link');
const contactForm = document.getElementById('contact-form');
const themeToggle = document.getElementById('theme-toggle');
const THEME_STORAGE_KEY = 'echoguide-theme';

// ===== Theme Toggle Button =====
function updateThemeToggle(isLight) {
    if (!themeToggle) {
        return;
    }

    const icon = themeToggle.querySelector('i');
    themeToggle.dataset.theme = isLight ? 'light' : 'dark';
    themeToggle.setAttribute('aria-label', isLight ? 'Switch to dark theme' : 'Switch to light theme');
    themeToggle.setAttribute('title', isLight ? 'Switch to dark theme' : 'Switch to light theme');

    if (icon) {
        icon.classList.toggle('fa-sun', isLight);
        icon.classList.toggle('fa-moon', !isLight);
    }
}

function applyTheme(theme, options = {}) {
    const { persist = false, animate = false } = options;
    const isLight = theme === 'light';

    if (animate) {
        document.body.classList.add('theme-transitioning');
    }

    document.body.classList.toggle('light-theme', isLight);
    updateThemeToggle(isLight);

    if (persist) {
        try {
            localStorage.setItem(THEME_STORAGE_KEY, isLight ? 'light' : 'dark');
        } catch (error) {
            // Ignore storage access issues and still apply the visual theme.
        }
    }

    if (animate) {
        setTimeout(() => {
            document.body.classList.remove('theme-transitioning');
        }, 600);
    }
}

let savedTheme = null;
try {
    savedTheme = localStorage.getItem(THEME_STORAGE_KEY);
} catch (error) {
    savedTheme = null;
}

applyTheme(savedTheme === 'light' ? 'light' : 'dark');

if (themeToggle) {
    themeToggle.addEventListener('click', () => {
        const isLight = document.body.classList.contains('light-theme');
        applyTheme(isLight ? 'dark' : 'light', { persist: true, animate: true });
    });
}

window.addEventListener('storage', (event) => {
    if (event.key !== THEME_STORAGE_KEY) {
        return;
    }

    applyTheme(event.newValue === 'light' ? 'light' : 'dark');
});

// ===== Navbar Scroll Effect =====
let lastScroll = 0;

window.addEventListener('scroll', () => {
    const currentScroll = window.pageYOffset;

    // Add scrolled class for background change
    if (currentScroll > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }

    lastScroll = currentScroll;
});

// ===== Mobile Menu Toggle =====
hamburger.addEventListener('click', () => {
    hamburger.classList.toggle('active');
    navMenu.classList.toggle('active');
    document.body.style.overflow = navMenu.classList.contains('active') ? 'hidden' : '';
});

// Close mobile menu on link click
navLinks.forEach(link => {
    link.addEventListener('click', () => {
        hamburger.classList.remove('active');
        navMenu.classList.remove('active');
        document.body.style.overflow = '';
    });
});

// ===== Active Nav Link on Scroll =====
const sections = document.querySelectorAll('section[id]');

function updateActiveLink() {
    const scrollY = window.pageYOffset;

    sections.forEach(section => {
        const sectionHeight = section.offsetHeight;
        const sectionTop = section.offsetTop - 100;
        const sectionId = section.getAttribute('id');

        if (scrollY > sectionTop && scrollY <= sectionTop + sectionHeight) {
            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === `#${sectionId}`) {
                    link.classList.add('active');
                }
            });
        }
    });
}

window.addEventListener('scroll', updateActiveLink);

// ===== Animated Counter =====
function animateCounters() {
    const counters = document.querySelectorAll('.stat-number');

    counters.forEach(counter => {
        const target = parseFloat(counter.getAttribute('data-target'));
        const isDecimal = target % 1 !== 0;
        const duration = 2000;
        const startTime = performance.now();

        function updateCounter(currentTime) {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);

            // Ease out cubic
            const easeOut = 1 - Math.pow(1 - progress, 3);
            const current = easeOut * target;

            if (isDecimal) {
                counter.textContent = current.toFixed(1);
            } else {
                counter.textContent = Math.floor(current).toLocaleString();
            }

            if (progress < 1) {
                requestAnimationFrame(updateCounter);
            } else {
                counter.textContent = isDecimal ? target.toFixed(1) : target.toLocaleString();
            }
        }

        requestAnimationFrame(updateCounter);
    });
}

// ===== Intersection Observer for Animations =====
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

// Fade-in animation observer
const fadeObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            fadeObserver.unobserve(entry.target);
        }
    });
}, observerOptions);

// Apply fade-in to elements
document.addEventListener('DOMContentLoaded', () => {
    // Add fade-in class to elements
    const animateElements = document.querySelectorAll(
        '.feature-card, .service-card, .about-content, .about-visual, .contact-info, .contact-form-wrapper'
    );

    animateElements.forEach((el, index) => {
        el.classList.add('fade-in');
        el.style.transitionDelay = `${index % 3 * 0.1}s`;
        fadeObserver.observe(el);
    });

    // Counter animation trigger
    const statsSection = document.querySelector('.hero-stats');
    if (statsSection) {
        const statsObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounters();
                    statsObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        statsObserver.observe(statsSection);
    }

});

// ===== Smooth Scroll for Nav Links =====
navLinks.forEach(link => {
    link.addEventListener('click', (e) => {
        e.preventDefault();
        const targetId = link.getAttribute('href');
        const targetSection = document.querySelector(targetId);

        if (targetSection) {
            const offsetTop = targetSection.offsetTop - 72;
            window.scrollTo({
                top: offsetTop,
                behavior: 'smooth'
            });
        }
    });
});

// ===== Contact Form Handler =====
if (contactForm) {
    contactForm.addEventListener('submit', (e) => {
        e.preventDefault();

        const formData = new FormData(contactForm);
        const data = Object.fromEntries(formData);

        // Simulate form submission
        const submitBtn = contactForm.querySelector('.btn-submit');
        const originalText = submitBtn.innerHTML;

        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
        submitBtn.disabled = true;

        setTimeout(() => {
            submitBtn.innerHTML = '<i class="fas fa-check"></i> Message Sent!';
            submitBtn.style.background = 'linear-gradient(135deg, #22c55e, #16a34a)';

            setTimeout(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.style.background = '';
                submitBtn.disabled = false;
                contactForm.reset();
            }, 2000);
        }, 1500);
    });
}

// ===== Parallax Effect on Hero Orbs =====
window.addEventListener('mousemove', (e) => {
    const orbs = document.querySelectorAll('.gradient-orb');
    const mouseX = e.clientX / window.innerWidth;
    const mouseY = e.clientY / window.innerHeight;

    orbs.forEach((orb, index) => {
        const speed = (index + 1) * 15;
        const x = (mouseX - 0.5) * speed;
        const y = (mouseY - 0.5) * speed;
        orb.style.transform = `translate(${x}px, ${y}px)`;
    });
});

// ===== Navbar Link Hover Effect =====
navLinks.forEach(link => {
    link.addEventListener('mouseenter', function () {
        this.style.transition = 'all 0.3s cubic-bezier(0.4, 0, 0.2, 1)';
    });
});

// ===== Close mobile menu on resize =====
window.addEventListener('resize', () => {
    if (window.innerWidth > 768) {
        hamburger.classList.remove('active');
        navMenu.classList.remove('active');
        document.body.style.overflow = '';
    }
});

// ===== Feature & Service Card Zoom Animation =====
const featureCards = document.querySelectorAll('.feature-card');
const serviceCards = document.querySelectorAll('.service-card');
let activeZoomedCard = null;
let blurOverlay = null;

// Create blur overlay element
function createBlurOverlay() {
    const overlay = document.createElement('div');
    overlay.className = 'feature-blur-overlay';
    overlay.addEventListener('click', closeZoomedCard);
    document.body.appendChild(overlay);
    return overlay;
}

// Add close button and click events to cards
function setupZoomableCards(cards) {
    cards.forEach(card => {
        const closeBtn = document.createElement('button');
        closeBtn.className = 'close-zoom';
        closeBtn.innerHTML = '<i class="fas fa-times"></i>';
        closeBtn.setAttribute('aria-label', 'Close');
        closeBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            closeZoomedCard();
        });
        card.appendChild(closeBtn);

        // Add click event for zooming
        card.addEventListener('click', (e) => {
            if (e.target.closest('.close-zoom') || e.target.closest('.btn-service')) return;
            zoomCard(card);
        });
    });
}

// Setup feature cards
setupZoomableCards(featureCards);
// Setup service cards
setupZoomableCards(serviceCards);

function zoomCard(card) {
    // If already zoomed, close it
    if (activeZoomedCard === card) {
        closeZoomedCard();
        return;
    }

    // Close any previously zoomed card
    if (activeZoomedCard) {
        closeZoomedCard();
    }

    // Create blur overlay if not exists
    if (!blurOverlay) {
        blurOverlay = createBlurOverlay();
    }

    // Calculate starting position for animation
    const rect = card.getBoundingClientRect();
    const cardCenterX = rect.left + rect.width / 2;
    const cardCenterY = rect.top + rect.height / 2;
    const viewportCenterX = window.innerWidth / 2;
    const viewportCenterY = window.innerHeight / 2;

    // Calculate offset from center of viewport
    const offsetX = cardCenterX - viewportCenterX;
    const offsetY = cardCenterY - viewportCenterY;

    // Set CSS variables for animation starting point
    card.style.setProperty('--start-x', `${offsetX}px`);
    card.style.setProperty('--start-y', `${offsetY}px`);

    // Add zoomed class and show overlay
    requestAnimationFrame(() => {
        card.classList.add('zoomed');
        blurOverlay.classList.add('active');
        document.body.classList.add('zoomed-feature-active');
    });

    activeZoomedCard = card;
}

function closeZoomedCard() {
    if (!activeZoomedCard) return;

    const card = activeZoomedCard;
    card.classList.remove('zoomed');
    card.classList.add('zooming-out');

    if (blurOverlay) {
        blurOverlay.classList.remove('active');
    }
    document.body.classList.remove('zoomed-feature-active');

    // Remove zooming-out class after animation completes
    setTimeout(() => {
        card.classList.remove('zooming-out');
        card.style.removeProperty('--start-x');
        card.style.removeProperty('--start-y');
    }, 350);

    activeZoomedCard = null;
}

// Close zoomed card on Escape key
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && activeZoomedCard) {
        closeZoomedCard();
    }
});
