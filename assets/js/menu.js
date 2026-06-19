document.addEventListener('DOMContentLoaded', function () {
    const menuButton = document.querySelector('.mobile-menu-btn');
    const mainMenu = document.querySelector('.main-menu');

    if (menuButton && mainMenu) {
        menuButton.addEventListener('click', function () {
            mainMenu.classList.toggle('is-open');
        });
    }

    const submenuItems = document.querySelectorAll('.has-submenu > a');

    submenuItems.forEach(function (link) {
        link.addEventListener('click', function (event) {
            if (window.innerWidth <= 820) {
                const parent = link.parentElement;

                if (parent) {
                    event.preventDefault();
                    parent.classList.toggle('is-open');
                }
            }
        });
    });
});