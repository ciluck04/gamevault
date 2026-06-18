document.addEventListener('DOMContentLoaded', function () {
    const textarea = document.querySelector('textarea[name="comment"]');
    const ratingInput = document.querySelector('input[name="rating"]');

    // Licznik znaków w polu komentarza recenzji
    if (textarea) {
        const counter = document.createElement('p');
        counter.style.fontSize = '12px';
        counter.style.color = '#888';
        counter.style.marginTop = '4px';
        counter.textContent = '0 znaków';
        textarea.parentNode.appendChild(counter);

        textarea.addEventListener('input', function () {
            counter.textContent = textarea.value.length + ' znaków';
        });
    }

    // Podgląd oceny jako gwiazdki - aktualizuje się na żywo przy wpisywaniu liczby
    if (ratingInput) {
        const starsPreview = document.createElement('p');
        starsPreview.style.color = '#f5c518';
        starsPreview.style.fontSize = '20px';
        starsPreview.style.marginTop = '6px';
        ratingInput.parentNode.appendChild(starsPreview);

        ratingInput.addEventListener('input', function () {
            const val = parseInt(ratingInput.value) || 0;
            // Skala 1-10 zamieniona na 5 gwiazdek (dzielimy przez 2)
            if (val >= 1 && val <= 10) {
                starsPreview.textContent = '★'.repeat(Math.round(val / 2)) + '☆'.repeat(5 - Math.round(val / 2));
            } else {
                starsPreview.textContent = '';
            }
        });
    }
});