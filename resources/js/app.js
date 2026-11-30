import './bootstrap';
import './runway';

const filters = document.getElementById('cari-produk');
if (filters) {
    const desktop = window.matchMedia('(min-width: 48rem)');
    function openSearch() {
        filters.open = true;
        filters.querySelector('input[type="search"]').focus({ preventScroll: true });
    }
    function fitFilters() {
        filters.open = desktop.matches || location.hash === '#cari-produk';
    }
    fitFilters();
    desktop.addEventListener('change', fitFilters);
    if (location.hash === '#cari-produk') openSearch();
    document.querySelector('[data-catalog-search]').addEventListener('click', openSearch);
}
