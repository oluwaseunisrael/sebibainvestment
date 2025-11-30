  const newSlides = document.querySelectorAll('.new-slide');
    let newCurrentIndex = 0;

    function showNextSlide() {
      newSlides[newCurrentIndex].classList.remove('active');
      newCurrentIndex = (newCurrentIndex + 1) % newSlides.length;
      newSlides[newCurrentIndex].classList.add('active');
    }

    // Automatically change slide every 3 seconds
    setInterval(showNextSlide, 3000);