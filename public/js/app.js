document.addEventListener('DOMContentLoaded', () => {
    const searchInputs = document.querySelectorAll('input[type="search"]');
    searchInputs.forEach((input) => {
        input.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') input.value = '';
        });
    });
});
