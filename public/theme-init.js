(function () {
    var root = document.documentElement;
    root.classList.add('js');

    try {
        var stored = localStorage.getItem('theme');
        if (!stored && window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
            stored = 'zenco-dark';
        }
        if (stored === 'zenco' || stored === 'zenco-dark') {
            root.setAttribute('data-theme', stored);
        }
    } catch (e) {}
})();