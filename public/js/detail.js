function konfirmasiPinjam(id, judul) {
    document.getElementById('modalDesc').textContent = 'Apakah Anda ingin meminjam "' + judul + '"?';
    document.getElementById('modalPinjam').classList.add('active');
    document.getElementById('confirmBtn').onclick = function () {
        closeModal();
        showToast('Berhasil meminjam "' + judul + '"!');
    };
}

function closeModal() {
    document.getElementById('modalPinjam').classList.remove('active');
}

function showToast(msg) {
    const toast = document.createElement('div');
    toast.className = 'toast-notif';
    toast.textContent = msg;
    document.body.appendChild(toast);
    setTimeout(() => toast.classList.add('show'), 100);
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 400);
    }, 3000);
}

// Tutup modal klik luar
document.getElementById('modalPinjam').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});