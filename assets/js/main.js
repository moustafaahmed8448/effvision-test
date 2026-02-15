document.getElementById('menu-toggle').addEventListener('click', function() {
    const nav = document.querySelector('.main-nav');
    nav.classList.toggle('hidden');
});

document.addEventListener('DOMContentLoaded', function () {
    const menuToggle = document.getElementById('menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    const menuIcon = document.getElementById('menu-icon');

    menuToggle.addEventListener('click', function () {
        // Toggle the hidden class to show/hide menu
        mobileMenu.classList.toggle('hidden');

        // Optional: Change icon from Hamburger to "X" when open
        if (mobileMenu.classList.contains('hidden')) {
            menuIcon.setAttribute('d', 'M4 6h16M4 12h16m-7 6h7');
        } else {
            menuIcon.setAttribute('d', 'M6 18L18 6M6 6l12 12');
        }
    });
});
