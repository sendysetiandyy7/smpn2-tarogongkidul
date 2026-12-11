import './bootstrap';
import Alpine from 'alpinejs';

// Counter component for animated statistics on scroll
Alpine.data('animatedCounter', (targetValue, duration = 1600) => ({
    displayValue: 0,
    target: targetValue,
    duration: duration,
    hasAnimated: false,
    init() {
        const observer = new IntersectionObserver((entries) => {
            if (entries[0].isIntersecting && !this.hasAnimated) {
                this.hasAnimated = true;
                this.animate();
                observer.disconnect();
            }
        }, { threshold: 0.25 });
        observer.observe(this.$el);
    },
    animate() {
        let startTime = null;
        const step = (currentTime) => {
            if (!startTime) startTime = currentTime;
            const progress = Math.min((currentTime - startTime) / this.duration, 1);
            // Ease-out cubic curve
            const easeOutProgress = 1 - Math.pow(1 - progress, 3);
            this.displayValue = Math.floor(easeOutProgress * this.target);
            if (progress < 1) {
                window.requestAnimationFrame(step);
            } else {
                this.displayValue = this.target;
            }
        };
        window.requestAnimationFrame(step);
    }
}));

// Global scroll reveal observer
document.addEventListener('DOMContentLoaded', () => {
    const revealElements = document.querySelectorAll('.reveal-item');
    if (revealElements.length > 0) {
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    revealObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

        revealElements.forEach((el, index) => {
            // Apply slight stagger if inside a grid
            el.style.transitionDelay = `${(index % 4) * 90}ms`;
            revealObserver.observe(el);
        });
    }
});

window.Alpine = Alpine;
Alpine.start();
