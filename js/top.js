 document.addEventListener('DOMContentLoaded', function () {
        const goToTopButton = document.getElementById('goToTop');

        // Show or hide the button on scroll
        window.addEventListener('scroll', () => {
            if (window.scrollY > 200) {
                goToTopButton.classList.add('show');
            } else {
                goToTopButton.classList.remove('show');
            }
        });

        // Smooth scroll to top on click
        goToTopButton.addEventListener('click', (e) => {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    });