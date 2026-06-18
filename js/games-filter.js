document.addEventListener('DOMContentLoaded', function () {
    // Dynamicznie tworzymy pole wyszukiwania i wstawiamy je przed siatką gier
    const searchBox = document.createElement('input');
    searchBox.type = 'text';
    searchBox.placeholder = 'Szybkie filtrowanie widocznych gier...';
    searchBox.style.cssText = 'width:100%; padding:10px 14px; background:#1a1a2e; border:1px solid #2a2a4a; border-radius:8px; color:#e0e0e0; margin-bottom:20px; font-size:14px;';

    const grid = document.querySelector('.games-grid');
    grid.parentNode.insertBefore(searchBox, grid);

    // Filtrowanie kart gier po stronie klienta (bez zapytania do serwera)
    searchBox.addEventListener('input', function () {
        const term = searchBox.value.toLowerCase();
        const cards = grid.querySelectorAll('.game-card');

        cards.forEach(function (card) {
            const title = card.querySelector('h3').textContent.toLowerCase();
            const cardWrapper = card.closest('a');
            // Pokazujemy/chowamy karty w zależności od tego czy tytuł zawiera wpisaną frazę
            cardWrapper.style.display = title.includes(term) ? '' : 'none';
        });
    });
});