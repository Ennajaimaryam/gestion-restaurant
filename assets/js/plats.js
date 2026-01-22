function toggleForm(id) {
    var form = document.getElementById(id);
    if(form) {
        form.style.display = (form.style.display === "none") ? "block" : "none";
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const searchBox = document.getElementById('searchBox');
    const filterBtns = document.querySelectorAll('.filter-btn');
    const rows = document.querySelectorAll('.plat-row');
    const categories = document.querySelectorAll('.menu-category');

    let activeCategory = 'all';

    function filterPlats() {
        if(!searchBox) return;
        const searchValue = searchBox.value.toLowerCase();

        rows.forEach(function (row) {
            const platNom = row.querySelector('.plat-nom').textContent.toLowerCase();
            const categoryId = row.closest('.menu-category').id;

            const matchesSearch = platNom.indexOf(searchValue) > -1;
            const matchesCategory = activeCategory === 'all' || categoryId === activeCategory;

            if (matchesSearch && matchesCategory) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });

        categories.forEach(function (cat) {
            const hasVisiblePlats = Array.from(cat.querySelectorAll('.plat-row')).some(row => row.style.display !== 'none');
            const matchesActiveCategory = activeCategory === 'all' || cat.id === activeCategory;

            if (hasVisiblePlats && matchesActiveCategory) {
                cat.style.display = '';
            } else {
                cat.style.display = 'none';
            }
        });
    }

    if (searchBox) {
        searchBox.addEventListener('keyup', filterPlats);
    }

    filterBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            activeCategory = this.getAttribute('data-category');
            filterPlats();
        });
    });
});
