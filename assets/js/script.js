const menuToggle = document.getElementById('menuToggle');
const navMenu = document.getElementById('navMenu');

if (menuToggle && navMenu) {
    menuToggle.addEventListener('click', function () {
        const isOpen = navMenu.classList.toggle('active');
        menuToggle.setAttribute('aria-expanded', String(isOpen));
        menuToggle.setAttribute('aria-label', isOpen ? 'Tutup navigasi' : 'Buka navigasi');
    });

    navMenu.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () {
            navMenu.classList.remove('active');
            menuToggle.setAttribute('aria-expanded', 'false');
            menuToggle.setAttribute('aria-label', 'Buka navigasi');
        });
    });
}

// Dropdown layanan: dapat digunakan dengan mouse, sentuhan, dan keyboard.
document.querySelectorAll('.nav-dropdown-toggle').forEach(function (button) {
    button.addEventListener('click', function (event) {
        event.stopPropagation();
        const dropdown = button.closest('.nav-dropdown');
        const isOpen = dropdown.classList.toggle('open');
        button.setAttribute('aria-expanded', String(isOpen));
    });
});

document.addEventListener('click', function (event) {
    document.querySelectorAll('.nav-dropdown.open').forEach(function (dropdown) {
        if (!dropdown.contains(event.target)) {
            dropdown.classList.remove('open');
            const button = dropdown.querySelector('.nav-dropdown-toggle');
            if (button) button.setAttribute('aria-expanded', 'false');
        }
    });
});

document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
        document.querySelectorAll('.nav-dropdown.open').forEach(function (dropdown) {
            dropdown.classList.remove('open');
            const button = dropdown.querySelector('.nav-dropdown-toggle');
            if (button) button.setAttribute('aria-expanded', 'false');
        });
        if (navMenu && menuToggle) {
            navMenu.classList.remove('active');
            menuToggle.setAttribute('aria-expanded', 'false');
        }
    }
});
