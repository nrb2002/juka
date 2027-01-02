document.addEventListener('DOMContentLoaded', function () {

    /* =====================================
       THEME MANAGEMENT
    ===================================== */

    const html = document.documentElement;

    const sidebarThemeToggle = document.getElementById('sidebarThemeToggle');
    const desktopThemeToggle = document.getElementById('desktopThemeToggle');
    const mobileThemeToggle = document.getElementById('mobileThemeToggle');

    const sidebarThemeIcon = document.getElementById('sidebarThemeIcon');
    const desktopThemeIcon = document.getElementById('desktopThemeIcon');
    const mobileThemeIcon = document.getElementById('mobileThemeIcon');

    const sidebarThemeLabel = document.getElementById('sidebarThemeLabel');

    function updateThemeInterface(theme) {

        const isDark = theme === 'dark';

        if (sidebarThemeIcon) {
            sidebarThemeIcon.className = isDark
                ? 'bi bi-sun me-2'
                : 'bi bi-moon-stars me-2';
        }

        if (desktopThemeIcon) {
            desktopThemeIcon.className = isDark
                ? 'bi bi-sun'
                : 'bi bi-moon-stars';
        }

        if (mobileThemeIcon) {
            mobileThemeIcon.className = isDark
                ? 'bi bi-sun'
                : 'bi bi-moon-stars';
        }

        if (sidebarThemeLabel) {
            sidebarThemeLabel.textContent = isDark
                ? 'Mode clair'
                : 'Mode sombre';
        }

    }

    function setTheme(theme) {

        html.setAttribute('data-theme', theme);

        try {
            localStorage.setItem('juka-theme', theme);
        } catch (error) {
            console.warn('Impossible de mémoriser le thème.', error);
        }

        updateThemeInterface(theme);

    }

    function toggleTheme() {

        const currentTheme = html.getAttribute('data-theme');

        setTheme(currentTheme === 'dark' ? 'light' : 'dark');

    }

    // Apply the saved theme.
    let savedTheme = 'light';

    try {
        savedTheme = localStorage.getItem('juka-theme') === 'dark'
            ? 'dark'
            : 'light';
    } catch (error) {
        console