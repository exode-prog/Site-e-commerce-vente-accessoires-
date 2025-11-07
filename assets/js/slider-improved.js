class ImprovedSlider {
    constructor() {
        this.sliderTrack = document.querySelector('.slider-track');
        this.prevBtn = document.querySelector('.prev-btn');
        this.nextBtn = document.querySelector('.next-btn');
        
        this.isPaused = false;
        this.animation = null;
        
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
        
        // Pause au hover
        if (this.sliderTrack) {
            this.sliderTrack.addEventListener('mouseenter', () => this.pauseAnimation());
            this.sliderTrack.addEventListener('mouseleave', () => this.resumeAnimation());
        }
        
        // Démarrer l'animation
        this.startInfiniteAnimation();
    }
    
    startInfiniteAnimation() {
        if (this.sliderTrack) {
            this.sliderTrack.style.animation = 'infiniteSlide 30s linear infinite';
        }
    }
    
    pauseAnimation() {
        if (this.sliderTrack) {
            this.sliderTrack.style.animationPlayState = 'paused';
            this.isPaused = true;
        }
    }
    
    resumeAnimation() {
        if (this.sliderTrack && this.isPaused) {
            this.sliderTrack.style.animationPlayState = 'running';
            this.isPaused = false;
        }
    }
    
    nextSlide() {
        this.pauseAnimation();
        
        if (this.sliderTrack) {
            const currentTransform = this.getCurrentTransform();
            const itemWidth = 300; // Largeur d'un item
            const gap = 32; // 2rem en pixels
            const moveDistance = itemWidth + gap;
            
            this.sliderTrack.style.transition = 'transform 0.5s ease';
            this.sliderTrack.style.transform = `translateX(${currentTransform - moveDistance}px)`;
            
            // Réinitialiser la position si nécessaire
            setTimeout(() => {
                const totalWidth = this.sliderTrack.scrollWidth / 2;
                if (Math.abs(currentTransform) >= totalWidth - moveDistance) {
                    this.sliderTrack.style.transition = 'none';
                    this.sliderTrack.style.transform = 'translateX(0)';
                }
            }, 500);
        }
        
        // Redémarrer après un délai
        setTimeout(() => {
            if (this.isPaused) {
                this.resumeAnimation();
            }
        }, 3000);
    }
    
    prevSlide() {
        this.pauseAnimation();
        
        if (this.sliderTrack) {
            const currentTransform = this.getCurrentTransform();
            const itemWidth = 300;
            const gap = 32;
            const moveDistance = itemWidth + gap;
            
            this.sliderTrack.style.transition = 'transform 0.5s ease';
            this.sliderTrack.style.transform = `translateX(${currentTransform + moveDistance}px)`;
            
            // Réinitialiser si on est au début
            setTimeout(() => {
                if (currentTransform >= -moveDistance) {
                    const totalWidth = this.sliderTrack.scrollWidth / 2;
                    this.sliderTrack.style.transition = 'none';
                    this.sliderTrack.style.transform = `translateX(-${totalWidth}px)`;
                }
            }, 500);
        }
        
        // Redémarrer après un délai
        setTimeout(() => {
            if (this.isPaused) {
                this.resumeAnimation();
            }
        }, 3000);
    }
    
    getCurrentTransform() {
        if (!this.sliderTrack) return 0;
        
        const style = window.getComputedStyle(this.sliderTrack);
        const matrix = new DOMMatrixReadOnly(style.transform);
        return matrix.m41;
    }
}

// Initialiser le slider
document.addEventListener('DOMContentLoaded', function() {
    new ImprovedSlider();
});
