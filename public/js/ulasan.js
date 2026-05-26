/* ===== Ulasan cards reveal ===== */
const ulasanCards = document.querySelectorAll('.ulasan-card');
if (ulasanCards.length) {
    ulasanCards.forEach((card, i) => {
        setTimeout(() => card.classList.add('visible'), i * 150);
    });
}