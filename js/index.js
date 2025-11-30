 const slides = document.querySelectorAll('.img-slider');
    const prev = document.querySelector('.prev');
    const next = document.querySelector('.next');
    let currentSlide = 0;

    function updateSlides() {
        slides.forEach((slide, index) => {
            if (index === currentSlide) {
                slide.classList.add('active');
                slide.classList.remove('hidden-left', 'hidden-right');
            } else if (index < currentSlide) {
                slide.classList.add('hidden-left');
                slide.classList.remove('active', 'hidden-right');
            } else {
                slide.classList.add('hidden-right');
                slide.classList.remove('active', 'hidden-left');
            }
        });
    }
   
    function nextSlide() {
        currentSlide = (currentSlide + 1) % slides.length;
        updateSlides();
    }

    function prevSlide() {
        currentSlide = (currentSlide - 1 + slides.length) % slides.length;
        updateSlides();
    }

    next.addEventListener('click', nextSlide);
    prev.addEventListener('click', prevSlide);

    // Automatically slide every 5 seconds
    setInterval(nextSlide, 5000);

    // Initialize the slides
    updateSlides();



  // Add an event listener to show the button after scrolling down a bit
        window.addEventListener("scroll", function() {
            const whatsappBtn = document.getElementById("whatsapp-btn");
            if (window.scrollY > 100) {  // Adjust the 100px to how much scroll you want
                whatsappBtn.classList.remove("hide");
                whatsappBtn.classList.add("show");
            } else {
                whatsappBtn.classList.add("hide");
            }
        });

        // Also, show the button as soon as the page loads
        window.addEventListener("load", function() {
            const whatsappBtn = document.getElementById("whatsapp-btn");
            whatsappBtn.classList.remove("hide");
        });