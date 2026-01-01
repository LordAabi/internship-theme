document.addEventListener('DOMContentLoaded', function() {
    const toggle = document.getElementById('nav-toggle');
    const navMenu = document.querySelector('.nav-menu');

    toggle.addEventListener('click', function() {
        navMenu.classList.toggle('active');
        
        const expanded = toggle.getAttribute('aria-expanded') === 'true';
        toggle.setAttribute('aria-expanded', !expanded);
    });
});