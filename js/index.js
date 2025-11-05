document.addEventListener('DOMContentLoaded', function () {
    const scrollButton = document.querySelector('.scroll_button');

    scrollButton.addEventListener('click', function (event) {
        event.preventDefault();

        const targetSection = document.querySelector(this.getAttribute('href'));
        const targetOffsetTop = targetSection.offsetTop;

        window.scrollTo({
            top: targetOffsetTop,
            behavior: 'smooth'
        });
    });
});

const categoryButtons = document.querySelectorAll('.filter_button');
const items = document.querySelectorAll('.sell_grid_card');


document.addEventListener('DOMContentLoaded', function() {
    const categoryButtons = document.querySelectorAll('.filter_button');
    const items = document.querySelectorAll('.sell_grid_card');
    const selectedCategory = document.getElementById('selected_category');
    const selectedCategorySell = document.getElementById('selected_category_sell');

    categoryButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            const category = this.textContent;
            selectedCategory.textContent = category === 'All' ? 'All' : category;
            selectedCategorySell.textContent = category === 'All' ? 'All' : category;
            items.forEach(function(item) {
                const itemCategory = item.getAttribute('data-category');
                if (category === 'All' || itemCategory === category) {
                    item.classList.remove('hidden');
                } else {
                    item.classList.add('hidden');
                }
            });
        });
    });
});
