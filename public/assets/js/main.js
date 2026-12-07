// Tamsaus ir šviesaus režimo perjungimas
const themeToggle = document.querySelector('#theme-toggle');
const savedTheme = localStorage.getItem('theme');

if (themeToggle) {
    const updateThemeToggle = (isDark) => {
        themeToggle.setAttribute('aria-pressed', String(isDark));
        themeToggle.querySelector('.theme-toggle-icon').textContent = isDark ? '☼' : '☾';
        themeToggle.querySelector('.theme-toggle-label').textContent = isDark
            ? 'Įjungti šviesų režimą'
            : 'Įjungti tamsų režimą';
    };

    updateThemeToggle(savedTheme === 'dark');

    themeToggle.addEventListener('click', () => {
        const isDark = document.documentElement.dataset.theme !== 'dark';
        document.documentElement.dataset.theme = isDark ? 'dark' : 'light';
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
        updateThemeToggle(isDark);
    });
}

// Nedidelis naršyklės patobulinimas: pateikus filtrus, užkertamas kelias
// netyčiniam pakartotiniam paspaudimui. Paieška veikia ir be JavaScript.
const filterForm = document.querySelector('.filter-form');
if (filterForm) {
    const submitButton = filterForm.querySelector('button[type="submit"]');
    filterForm.addEventListener('submit', () => {
        submitButton.disabled = true;
        submitButton.textContent = 'Ieškoma…';
    });
    window.addEventListener('pageshow', () => {
        submitButton.disabled = false;
        submitButton.textContent = 'Filtruoti';
    });
}
