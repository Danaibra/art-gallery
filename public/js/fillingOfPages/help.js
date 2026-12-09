const searchInput = document.getElementById('help-search');
const items = document.querySelectorAll('.accordion-item');
const emptyMessage = document.getElementById('help-empty');

searchInput.addEventListener('input', function () {
    const query = searchInput.value.trim().toLowerCase();
    let visibleCount = 0;

    for (let i = 0; i < items.length; i++) {
        const text = items[i].textContent.toLowerCase();

        if (text.includes(query)) {
            items[i].hidden = false;
            visibleCount = visibleCount + 1;
        } else {
            items[i].hidden = true;
        }
    }

    emptyMessage.hidden = visibleCount > 0;
});
