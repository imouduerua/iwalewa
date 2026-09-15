<script>
/**
 * Lazy load background images using Intersection Observer
 * Applied to elements with data-bg-src attribute
 */
document.addEventListener('DOMContentLoaded', function() {
    // Lazy load background images
    const bgImageElements = document.querySelectorAll('[data-bg-src]');
    
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const element = entry.target;
                    const bgSrc = element.getAttribute('data-bg-src');
                    if (bgSrc) {
                        element.style.backgroundImage = `url('${bgSrc}')`;
                        element.removeAttribute('data-bg-src');
                        observer.unobserve(element);
                    }
                }
            });
        });
        
        bgImageElements.forEach(element => {
            imageObserver.observe(element);
        });
    } else {
        // Fallback for browsers without IntersectionObserver
        bgImageElements.forEach(element => {
            const bgSrc = element.getAttribute('data-bg-src');
            if (bgSrc) {
                element.style.backgroundImage = `url('${bgSrc}')`;
                element.removeAttribute('data-bg-src');
            }
        });
    }
    
    // Preload images to improve perceived performance
    const preloadImages = () => {
        const images = document.querySelectorAll('img[loading="lazy"]');
        images.forEach(img => {
            img.loading = 'lazy';
        });
    };
    
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', preloadImages);
    } else {
        preloadImages();
    }
});
</script>
