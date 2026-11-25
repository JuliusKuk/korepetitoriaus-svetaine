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
