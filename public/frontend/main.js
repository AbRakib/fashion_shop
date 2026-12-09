document.addEventListener('DOMContentLoaded', function() {
    // Slider Header Functionality
    const sliderTrack = document.querySelector('.slider-track');
    const sliderSlides = document.querySelectorAll('.slider-slide');
    const prevBtn = document.querySelector('.slider-nav.prev');
    const nextBtn = document.querySelector('.slider-nav.next');
    const indicators = document.querySelectorAll('.slider-indicator');
    
    let currentSlide = 0;
    const slideCount = sliderSlides.length;
    
    function updateSlider() {
        sliderTrack.style.transform = `translateX(-${currentSlide * 100}%)`;
        
        // Update indicators
        indicators.forEach((indicator, index) => {
            indicator.classList.toggle('active', index === currentSlide);
        });
    }
    
    function nextSlider() {
        currentSlide = (currentSlide + 1) % slideCount;
        updateSlider();
    }
    
    function prevSlider() {
        currentSlide = (currentSlide - 1 + slideCount) % slideCount;
        updateSlider();
    }
    
    nextBtn.addEventListener('click', nextSlider);
    prevBtn.addEventListener('click', prevSlider);
    
    indicators.forEach((indicator, index) => {
        indicator.addEventListener('click', () => {
            currentSlide = index;
            updateSlider();
        });
    });
    
    // Auto slide every 5 seconds
    setInterval(nextSlider, 5000);
    
    // Reviews Carousel Functionality
    const track = document.querySelector('.carousel-track');
    const items = document.querySelectorAll('.carousel-track > div');
    const prevBtnReview = document.querySelector('.carousel-btn.prev');
    const nextBtnReview = document.querySelector('.carousel-btn.next');
    const indicatorsReview = document.querySelectorAll('.carousel-indicator');
    
    let currentIndex = 0;
    const itemCount = items.length;
    const itemsPerView = Math.min(3, window.innerWidth < 768 ? 1 : window.innerWidth < 1024 ? 2 : 3);
    
    function updateCarousel() {
        const itemWidth = items[0].offsetWidth;
        track.style.transform = `translateX(-${currentIndex * itemWidth}px)`;
        
        // Update indicators
        indicatorsReview.forEach((indicator, index) => {
            indicator.classList.toggle('active', index === currentIndex);
        });
    }
    
    function nextSlide() {
        currentIndex = (currentIndex + 1) % (itemCount - itemsPerView + 1);
        updateCarousel();
    }
    
    function prevSlide() {
        currentIndex = (currentIndex - 1 + (itemCount - itemsPerView + 1)) % (itemCount - itemsPerView + 1);
        updateCarousel();
    }
    
    nextBtnReview.addEventListener('click', nextSlide);
    prevBtnReview.addEventListener('click', prevSlide);
    
    indicatorsReview.forEach((indicator, index) => {
        indicator.addEventListener('click', () => {
            currentIndex = index;
            updateCarousel();
        });
    });
    
    // Auto slide every 5 seconds
    setInterval(nextSlide, 5000);
    
    // Handle window resize
    window.addEventListener('resize', function() {
        updateCarousel();
    });
});