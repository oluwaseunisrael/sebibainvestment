function toggleMenu() {
    var menu = document.getElementById("menu-list");
    var cancelIcon = document.querySelector(".cancel-icon");
    var hamburgerIcon = document.querySelector(".hamburger-icon");

    menu.classList.toggle("active");

    // Toggle visibility of the hamburger and cancel icons based on menu state
    if (menu.classList.contains("active")) {
        cancelIcon.style.display = "block";
        hamburgerIcon.style.display = "none";
    } else {
        cancelIcon.style.display = "none";
        hamburgerIcon.style.display = "block";
    }
}

 const slides = document.querySelectorAll('.slide');
    let currentIndex = 0;

    function showNextSlide() {
      slides[currentIndex].classList.remove('active');
      currentIndex = (currentIndex + 1) % slides.length;
      slides[currentIndex].classList.add('active');
    }

    // Automatically change slide every 3 seconds
    setInterval(showNextSlide, 3000);





    