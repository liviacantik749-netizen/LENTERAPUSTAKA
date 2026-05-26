document.addEventListener('DOMContentLoaded', () => {

    // Animasi card masuk
    const card = document.querySelector('.pinjam-card');
    if (card) {
        card.style.opacity = '0';
        card.style.transform = 'translateY(24px)';
        card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        setTimeout(() => {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, 100);
    }

    // Format tanggal input jadi lebih cantik saat display
    const tanggalInput = document.querySelector('input[name="tanggal"]');
    if (tanggalInput) {
        tanggalInput.addEventListener('focus', () => {
            tanggalInput.type = 'date';
        });
    }

    // Disable tombol saat submit
    const form = document.querySelector('form');
    const btnSelesai = document.querySelector('.btn-selesai');
    if (form && btnSelesai) {
        form.addEventListener('submit', () => {
            btnSelesai.textContent = 'Memproses...';
            btnSelesai.disabled = true;
        });
    }
});