document.addEventListener('DOMContentLoaded', () => {
    const themeToggle = document.querySelector('#themeToggle');
    const body = document.body;
    const preferred = window.localStorage.getItem('smarttask-theme') || 'light';

    if (preferred === 'dark') {
        body.classList.add('dark-mode-on');
    }

    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            const isDark = body.classList.toggle('dark-mode-on');
            window.localStorage.setItem('smarttask-theme', isDark ? 'dark' : 'light');
            themeToggle.textContent = isDark ? 'Light mode' : 'Dark mode';
        });
    }
});
