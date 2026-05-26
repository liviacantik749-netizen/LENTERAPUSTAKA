document.addEventListener('DOMContentLoaded', () => {

  /* ===== NAVBAR scroll effect ===== */
  const navbar = document.getElementById('navbar');
  window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 30);
  });

  /* ===== Hamburger menu ===== */
  const hamburger = document.getElementById('hamburger');
  const navLinks  = document.querySelector('.nav-links');
  hamburger.addEventListener('click', () => {
    navLinks.classList.toggle('open');
  });

  /* Close menu on link click (mobile) */
  document.querySelectorAll('.nav-links a').forEach(link => {
    link.addEventListener('click', () => navLinks.classList.remove('open'));
  });

  /* ===== Smooth active link highlight ===== */
  const sections = document.querySelectorAll('section[id]');
  const links    = document.querySelectorAll('.nav-links a');

  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        links.forEach(l => l.classList.remove('active'));
        const active = document.querySelector(`.nav-links a[href="#${entry.target.id}"]`);
        if (active) active.classList.add('active');
      }
    });
  }, { threshold: 0.4 });

  sections.forEach(s => observer.observe(s));

  /* ===== Book cards scroll reveal ===== */
  const cards = document.querySelectorAll('.book-card');
  const cardObserver = new IntersectionObserver(entries => {
    entries.forEach((entry, i) => {
      if (entry.isIntersecting) {
        setTimeout(() => entry.target.classList.add('visible'), i * 100);
        cardObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1 });

  cards.forEach(card => cardObserver.observe(card));

  /* ===== Contact form feedback ===== */
  const form   = document.querySelector('.contact-form');
  const btnSend = form ? form.querySelector('.btn-send') : null;

  if (form && btnSend) {
    form.addEventListener('submit', () => {
      btnSend.textContent = 'Mengirim...';
      btnSend.disabled = true;
    });
  }

document.addEventListener('DOMContentLoaded', () => {

  /* ===== NAVBAR scroll effect ===== */
  const navbar = document.getElementById('navbar');
  window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 30);
  });

  /* ===== Hamburger menu ===== */
  const hamburger = document.getElementById('hamburger');
  const navLinks  = document.querySelector('.nav-links');
  hamburger.addEventListener('click', () => {
    navLinks.classList.toggle('open');
  });

  /* Close menu on link click (mobile) */
  document.querySelectorAll('.nav-links a').forEach(link => {
    link.addEventListener('click', () => navLinks.classList.remove('open'));
  });

  /* ===== Smooth active link highlight ===== */
  const sections = document.querySelectorAll('section[id]');
  const links    = document.querySelectorAll('.nav-links a');

  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        links.forEach(l => l.classList.remove('active'));
        const active = document.querySelector(`.nav-links a[href="#${entry.target.id}"]`);
        if (active) active.classList.add('active');
      }
    });
  }, { threshold: 0.4 });

  sections.forEach(s => observer.observe(s));

  /* ===== Book cards scroll reveal ===== */
  const cards = document.querySelectorAll('.book-card');
  const cardObserver = new IntersectionObserver(entries => {
    entries.forEach((entry, i) => {
      if (entry.isIntersecting) {
        setTimeout(() => entry.target.classList.add('visible'), i * 100);
        cardObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1 });

  cards.forEach(card => cardObserver.observe(card));

  /* ===== Contact form feedback ===== */
  const form    = document.querySelector('.contact-form');
  const btnSend = form ? form.querySelector('.btn-send') : null;

  if (form && btnSend) {
    form.addEventListener('submit', () => {
      btnSend.textContent = 'Mengirim...';
      btnSend.disabled = true;
    });
  }

  /* ===== Filter Genre Katalog ===== */
  document.querySelectorAll('.genre-btn').forEach(btn => {
    btn.addEventListener('click', function () {
      document.querySelectorAll('.genre-btn').forEach(b => b.classList.remove('active'));
      this.classList.add('active');
      const genre = this.dataset.genre;
      document.querySelectorAll('.katalog-card').forEach(card => {
        if (genre === 'semua' || card.dataset.genre === genre) {
          card.classList.remove('hidden');
        } else {
          card.classList.add('hidden');
        }
      });
    });
  });

  /* ===== Toggle Favorit Katalog ===== */
  document.querySelectorAll('.btn-fav-katalog').forEach(btn => {
    btn.addEventListener('click', function () {
      this.classList.toggle('active');
      this.innerHTML = this.classList.contains('active') ? '&#9829;' : '&#9825;';
    });
  });

});

/* ===== Stats cards reveal ===== */
const statCards = document.querySelectorAll('.stat-card');
const statObserver = new IntersectionObserver(entries => {
    entries.forEach((entry, i) => {
        if (entry.isIntersecting) {
            setTimeout(() => entry.target.classList.add('visible'), i * 150);
            statObserver.unobserve(entry.target);
        }
    });
}, { threshold: 0.15 });

statCards.forEach(card => statObserver.observe(card));

});