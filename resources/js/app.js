const toggle = document.getElementById('theme-toggle');

toggle?.addEventListener('click', () => {
    const next = document.documentElement.dataset.theme === 'zenco' ? 'zenco-dark' : 'zenco';
    document.documentElement.dataset.theme = next;
    try {
        localStorage.setItem('theme', next);
    } catch (e) {}
});