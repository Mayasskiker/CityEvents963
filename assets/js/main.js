// ===== MAIN APPLICATION JS =====
class CityEventsApp {
    constructor() {
        this.init();
    }

    init() {
        this.setupEventListeners();
        this.initDarkMode();
        this.initScrollToTop();
        this.initSmoothScroll();
        this.initAOS();
        this.initFormValidation();
    }

    // ===== EVENT LISTENERS SETUP =====
    setupEventListeners() {
        // Dark mode toggle
        const darkModeToggle = document.getElementById('darkModeToggle');
        if (darkModeToggle) {
            darkModeToggle.addEventListener('click', () => this.toggleDarkMode());
        }

        // Scroll event for navbar
        window.addEventListener('scroll', () => this.handleScroll());

        // Form submission
        const contactForm = document.getElementById('contactForm');
        if (contactForm) {
            contactForm.addEventListener('submit', (e) => this.handleFormSubmit(e));
        }

        // Calendar modal
        const calendarModal = document.getElementById('calendarModal');
        if (calendarModal) {
            calendarModal.addEventListener('show.bs.modal', () => this.handleCalendarModal());
        }

        // Search and filter functionality
        this.initSearchAndFilter();
    }

    // ===== DARK MODE FUNCTIONALITY =====
    initDarkMode() {
        const savedMode = localStorage.getItem('darkMode');
        if (savedMode === 'enabled') {
            document.body.classList.add('dark-mode');
            this.updateDarkModeToggle(true);
        }
    }

    toggleDarkMode() {
        const isDarkMode = document.body.classList.toggle('dark-mode');
        localStorage.setItem('darkMode', isDarkMode ? 'enabled' : 'disabled');
        this.updateDarkModeToggle(isDarkMode);
    }

    updateDarkModeToggle(isDarkMode) {
        const darkModeToggle = document.getElementById('darkModeToggle');
        if (darkModeToggle) {
            const icon = darkModeToggle.querySelector('i');
            const text = darkModeToggle.querySelector('.btn-text');
            
            if (isDarkMode) {
                icon.className = 'fas fa-sun';
                if (text) text.textContent = ' Light Mode';
            } else {
                icon.className = 'fas fa-moon';
                if (text) text.textContent = ' Dark Mode';
            }
        }
    }

    // ===== SCROLL FUNCTIONALITY =====
    handleScroll() {
        this.toggleScrollTopButton();
        this.updateNavbarOnScroll();
    }

    // ===== SCROLL TO TOP BUTTON =====
    initScrollToTop() {
        const scrollTopBtn = document.getElementById('scrollTopBtn');
        if (scrollTopBtn) {
            scrollTopBtn.addEventListener('click', () => {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        }
    }

    toggleScrollTopButton() {
        const scrollTopBtn = document.getElementById('scrollTopBtn');
        if (scrollTopBtn) {
            if (window.scrollY > 300) {
                scrollTopBtn.classList.add('show');
            } else {
                scrollTopBtn.classList.remove('show');
            }
        }
    }

    // ===== SMOOTH SCROLL =====
    initSmoothScroll() {
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    }

    // ===== NAVBAR SCROLL EFFECT =====
    updateNavbarOnScroll() {
        const navbar = document.querySelector('.navbar');
        if (navbar) {
            if (window.scrollY > 100) {
                navbar.classList.add('navbar-scrolled');
            } else {
                navbar.classList.remove('navbar-scrolled');
            }
        }
    }

    // ===== ANIMATIONS =====
    initAOS() {
        if (typeof AOS !== 'undefined') {
            AOS.init({
                duration: 800,
                easing: 'ease-in-out',
                once: true,
                offset: 100
            });
        }
    }

    // ===== FORM VALIDATION =====
    initFormValidation() {
        // Contact form validation
        const contactForm = document.getElementById('contactForm');
        if (contactForm) {
            const fields = contactForm.querySelectorAll('[required]');
            
            fields.forEach(field => {
                field.addEventListener('blur', () => this.validateField(field));
                field.addEventListener('input', () => this.clearFieldError(field));
            });
        }
    }

    validateField(field) {
        const value = field.value.trim();
        let isValid = true;
        let errorMessage = '';

        // Clear previous validation
        field.classList.remove('is-invalid', 'is-valid');
        
        // Required field validation
        if (field.hasAttribute('required') && !value) {
            isValid = false;
            errorMessage = field.getAttribute('data-required-message') || 'This field is required.';
        }

        // Email validation
        if (field.type === 'email' && value) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(value)) {
                isValid = false;
                errorMessage = 'Please enter a valid email address.';
            }
        }

        // Apply validation state
        if (!isValid && errorMessage) {
            field.classList.add('is-invalid');
            this.showFieldError(field, errorMessage);
        } else if (value) {
            field.classList.add('is-valid');
        }

        return isValid;
    }

    showFieldError(field, message) {
        let errorElement = field.parentNode.querySelector('.invalid-feedback');
        if (!errorElement) {
            errorElement = document.createElement('div');
            errorElement.className = 'invalid-feedback';
            field.parentNode.appendChild(errorElement);
        }
        errorElement.textContent = message;
    }

    clearFieldError(field) {
        field.classList.remove('is-invalid');
        const errorElement = field.parentNode.querySelector('.invalid-feedback');
        if (errorElement) {
            errorElement.textContent = '';
        }
    }

    handleFormSubmit(e) {
        e.preventDefault();
        const form = e.target;
        const fields = form.querySelectorAll('[required]');
        let isValid = true;

        // Validate all fields
        fields.forEach(field => {
            if (!this.validateField(field)) {
                isValid = false;
            }
        });

        if (isValid) {
            this.submitForm(form);
        } else {
            this.showAlert('Please fix the errors in the form.', 'danger');
        }
    }

    submitForm(form) {
        const formData = new FormData(form);
        
        // Simulate form submission (replace with actual AJAX call)
        this.showAlert('Thank you for your message! We will get back to you soon.', 'success');
        form.reset();
        
        // Remove validation classes
        form.querySelectorAll('.is-valid, .is-invalid').forEach(field => {
            field.classList.remove('is-valid', 'is-invalid');
        });
    }

    // ===== SEARCH AND FILTER FUNCTIONALITY =====
    initSearchAndFilter() {
        const searchForm = document.querySelector('form[method="GET"]');
        if (searchForm) {
            searchForm.addEventListener('submit', (e) => this.handleSearchSubmit(e));
            
            // Real-time search for better UX
            const searchInput = searchForm.querySelector('input[name="search"]');
            if (searchInput) {
                searchInput.addEventListener('input', (e) => this.handleSearchInput(e));
            }
        }
    }

    handleSearchSubmit(e) {
        // Additional validation can be added here
        console.log('Search form submitted');
    }

    handleSearchInput(e) {
        // Implement real-time search if needed
        const searchTerm = e.target.value;
        if (searchTerm.length > 2) {
            // Could implement debounced search here
        }
    }

    // ===== CALENDAR FUNCTIONALITY =====
    handleCalendarModal() {
        // Initialize calendar functionality when modal opens
        console.log('Calendar modal opened');
    }

    addToCalendar(eventData) {
        // Implement calendar integration (Google Calendar, Outlook, etc.)
        const calendarUrl = this.generateCalendarUrl(eventData);
        window.open(calendarUrl, '_blank');
    }

    generateCalendarUrl(eventData) {
        // Generate calendar URL based on event data
        const startDate = new Date(eventData.date + ' ' + eventData.time).toISOString().replace(/-|:|\.\d+/g, '');
        const endDate = new Date(new Date(eventData.date + ' ' + eventData.time).getTime() + 2 * 60 * 60 * 1000).toISOString().replace(/-|:|\.\d+/g, '');
        
        return `https://calendar.google.com/calendar/render?action=TEMPLATE&text=${encodeURIComponent(eventData.title)}&dates=${startDate}/${endDate}&details=${encodeURIComponent(eventData.description)}&location=${encodeURIComponent(eventData.location)}`;
    }

    // ===== SHARE FUNCTIONALITY =====
    shareEvent(eventData) {
        if (navigator.share) {
            navigator.share({
                title: eventData.title,
                text: eventData.description,
                url: window.location.href,
            })
            .then(() => console.log('Successful share'))
            .catch((error) => console.log('Error sharing:', error));
        } else {
            // Fallback for browsers that don't support Web Share API
            this.copyToClipboard(window.location.href);
            this.showAlert('Event link copied to clipboard!', 'success');
        }
    }

    copyToClipboard(text) {
        const textarea = document.createElement('textarea');
        textarea.value = text;
        document.body.appendChild(textarea);
        textarea.select();
        document.execCommand('copy');
        document.body.removeChild(textarea);
    }

    // ===== ALERT SYSTEM =====
    showAlert(message, type = 'info') {
        // Remove existing alerts
        const existingAlerts = document.querySelectorAll('.custom-alert');
        existingAlerts.forEach(alert => alert.remove());

        // Create new alert
        const alert = document.createElement('div');
        alert.className = `custom-alert alert alert-${type} alert-dismissible fade show`;
        alert.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        // Style the alert
        alert.style.cssText = `
            position: fixed;
            top: 100px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            max-width: 500px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        `;

        document.body.appendChild(alert);

        // Auto remove after 5 seconds
        setTimeout(() => {
            if (alert.parentNode) {
                alert.remove();
            }
        }, 5000);
    }

    // ===== UTILITY FUNCTIONS =====
    debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    throttle(func, limit) {
        let inThrottle;
        return function() {
            const args = arguments;
            const context = this;
            if (!inThrottle) {
                func.apply(context, args);
                inThrottle = true;
                setTimeout(() => inThrottle = false, limit);
            }
        }
    }

    // ===== IMAGE LAZY LOADING =====
    initLazyLoading() {
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src;
                        img.classList.remove('lazy');
                        imageObserver.unobserve(img);
                    }
                });
            });

            document.querySelectorAll('img[data-src]').forEach(img => {
                imageObserver.observe(img);
            });
        }
    }

    // ===== PERFORMANCE OPTIMIZATION =====
    initPerformance() {
        // Preload critical resources
        this.preloadCriticalResources();
        
        // Initialize lazy loading for non-critical images
        this.initLazyLoading();
    }

    preloadCriticalResources() {
        // Preload critical CSS or fonts if needed
        const criticalResources = [
            // Add paths to critical resources
        ];

        criticalResources.forEach(resource => {
            const link = document.createElement('link');
            link.rel = 'preload';
            link.href = resource;
            link.as = resource.endsWith('.css') ? 'style' : 'font';
            document.head.appendChild(link);
        });
    }
}

// ===== INITIALIZE APPLICATION =====
document.addEventListener('DOMContentLoaded', function() {
    window.cityEventsApp = new CityEventsApp();
});

// ===== GLOBAL FUNCTIONS FOR TEMPLATE USAGE =====
function addToCalendar(eventId) {
    // This would typically fetch event data from an API
    const eventData = {
        id: eventId,
        title: document.querySelector('.event-title')?.textContent || 'Event',
        date: document.querySelector('.event-date')?.textContent || '',
        time: document.querySelector('.event-time')?.textContent || '',
        location: document.querySelector('.event-location')?.textContent || '',
        description: document.querySelector('.event-description')?.textContent || ''
    };
    
    window.cityEventsApp.addToCalendar(eventData);
}

function shareEvent(eventId) {
    const eventData = {
        title: document.querySelector('.event-title')?.textContent || 'Event',
        description: document.querySelector('.event-description')?.textContent || '',
        url: window.location.href
    };
    
    window.cityEventsApp.shareEvent(eventData);
}

// ===== ERROR HANDLING =====
window.addEventListener('error', function(e) {
    console.error('Application error:', e.error);
    // You could send this to an error tracking service
});

// ===== OFFLINE SUPPORT =====
window.addEventListener('online', function() {
    window.cityEventsApp?.showAlert('Connection restored', 'success');
});

window.addEventListener('offline', function() {
    window.cityEventsApp?.showAlert('You are currently offline', 'warning');
});

document.addEventListener("DOMContentLoaded", () => {
 const shareBtn = document.getElementById("shareBtn");
const shareModal = new bootstrap.Modal(document.getElementById("shareModal"));
 const title = document.title;
 const url = window.location.href;
 const text = "انضم لهذا الحدث الرائع!";

 shareBtn.addEventListener("click", async () => {
  // 1) إذا كان Web Share API متاح
  if (navigator.share) {
   try {
    await navigator.share({ title, text, url });
    console.log("تمت المشاركة بنجاح");
    return;
   } catch (err) {
    console.warn("تم إلغاء المشاركة أو حدث خطأ", err);
   }
  }

  // 2) الفالكباك: تحضير روابط ثم عرض المودال
  prepareFallbackLinks({ title, text, url });
  shareModal.show();
 });
});

/**
 * يهيّئ روابط المشاركة اليدوية
 */
function prepareFallbackLinks({ title, text, url }) {
 const encodedText = encodeURIComponent(`${title}\n${text}`);
 const encodedUrl = encodeURIComponent(url);

 document.getElementById(
  "waShare"
 ).href = `https://api.whatsapp.com/send?text=${encodedText}%0A${encodedUrl}`;

 document.getElementById(
  "fbShare"
 ).href = `https://www.facebook.com/sharer/sharer.php?u=${encodedUrl}`;

 document.getElementById(
  "twShare"
 ).href = `https://twitter.com/intent/tweet?text=${encodedText}&url=${encodedUrl}`;

 document.getElementById(
  "liShare"
 ).href = `https://www.linkedin.com/sharing/share-offsite/?url=${encodedUrl}`;
}

