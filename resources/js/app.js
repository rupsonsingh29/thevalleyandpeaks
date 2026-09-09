
import Alpine from 'alpinejs';

document.addEventListener('DOMContentLoaded', () => {
    const menuToggle = document.querySelector('.menu-toggle');
    const navList = document.querySelector('.site-nav__list');

    if (menuToggle && navList) {
        menuToggle.addEventListener('click', () => {
            navList.classList.toggle('is-open');
        });
    }
    window.Alpine = Alpine;
    Alpine.start();
});
