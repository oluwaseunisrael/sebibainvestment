function toggleSubmenu(event) {
    event.preventDefault(); // Prevent the default action of the link
    const submenu = event.target.nextElementSibling; // Get the submenu

    // Toggle the "show" class
    if (submenu.classList.contains('show')) {
        submenu.classList.remove('show');
    } else {
        submenu.classList.add('show');
    }
}
