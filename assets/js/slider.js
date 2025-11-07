class ProductsSlider {
    constructor() {
        this.slider = document.querySelector('.products-slider');
        this.track = document.querySelector('.slider-track');
        this.prevBtn = document.querySelector('.prev-btn');
        this.nextBtn = document.querySelector('.next-btn');
        this.sliderItems = document.querySelectorAll('.slider-item');
        
        this.currentPosition = 0;
        this.itemWidth = 280; // Largeur d'un item + gap
        this.visibleItems = 5;
        this.autoSlideInterval = null;
        
        this.init();
    }
    
    init() {
        // Événements des boutons
        if (this.prevBtn) {
            this.prevBtn.addEventListener('click', () => this.prevSlide());
        }
        
        if (this.nextBtn) {
            this.nextBtn.addEventListener('click', () => this.nextSlide());
        }
        
        // Pause auto-slide au hover
        if (this.slider) {
            this.slider.addEventListener('mouseenter', () => this.pauseAutoSlide());
            this.slider.addEventListener('mouseleave', () => this.startAutoSlide());
        }
        
        // Démarrer l'auto-slide
        this.startAutoSlide();
        
        // Adapter au responsive
        this.handleResize();
        window.addEventListener('resize', () => this.handleResize());
    }
    
    handleResize() {
        const width = window.innerWidth;
        
        if (width <= 480) {
            this.itemWidth = 200;
            this.visibleItems = 2;
        } else if (width <= 768) {
            this.itemWidth = 220;
            this.visibleItems = 3;
        } else if (width <= 1024) {
            this.itemWidth = 250;
            this.visibleItems = 4;
        } else {
            this.itemWidth = 280;
            this.visibleItems = 5;
        }
        
        // Réappliquer la position actuelle
        this.applyTransform();
    }
    
    nextSlide() {
        const totalItems = this.sliderItems.length;
        const maxPosition = -((totalItems - this.visibleItems) * this.itemWidth);
        
        this.currentPosition = Math.max(this.currentPosition - this.itemWidth, maxPosition);
        this.applyTransform();
        this.restartAutoSlide();
    }
    
    prevSlide() {
        this.currentPosition = Math.min(this.currentPosition + this.itemWidth, 0);
        this.applyTransform();
        this.restartAutoSlide();
    }
    
    applyTransform() {
        if (this.track) {
            this.track.style.transform = `translateX(${this.currentPosition}px)`;
        }
    }
    
    startAutoSlide() {
        this.autoSlideInterval = setInterval(() => {
            this.nextSlide();
            
            // Reset à la première slide si on arrive à la fin
            const totalItems = this.sliderItems.length;
            const maxPosition = -((totalItems - this.visibleItems) * this.itemWidth);
            
            if (this.currentPosition <= maxPosition) {
                setTimeout(() => {
                    this.currentPosition = 0;
                    this.applyTransform();
                }, 500);
            }
        }, 3000); // Change toutes les 3 secondes
    }
    
    pauseAutoSlide() {
        if (this.autoSlideInterval) {
            clearInterval(this.autoSlideInterval);
            this.autoSlideInterval = null;
        }
    }
    
    restartAutoSlide() {
        this.pauseAutoSlide();
        this.startAutoSlide();
    }
}

// Initialiser le slider quand la page est chargée
document.addEventListener('DOMContentLoaded', function() {
    new ProductsSlider();
});
