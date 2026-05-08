// ===== Preloader =====
(function() {
  var el = document.getElementById('preloader');
  if (!el || sessionStorage.getItem('pl')) return;
  window.addEventListener('load', function() {
    setTimeout(function() {
      el.classList.add('hidden');
      sessionStorage.setItem('pl', '1');
    }, 1800);
  });
})();

// ===== Sticky Header =====
const header = document.querySelector('.header');
window.addEventListener('scroll', () => {
  if (window.scrollY > 80) header.classList.add('scrolled');
  else header.classList.remove('scrolled');
});

// ===== Mobile Nav =====
const hamburger = document.querySelector('.hamburger');
const mobileNav = document.querySelector('.mobile-nav');
const mobileClose = document.querySelector('.mobile-close');
const mobileOverlay = document.querySelector('.mobile-nav-overlay');

function openMobileNav() {
  mobileNav.classList.add('open');
  document.body.style.overflow = 'hidden';
}
function closeMobileNav() {
  mobileNav.classList.remove('open');
  document.body.style.overflow = '';
}

if (hamburger) hamburger.addEventListener('click', openMobileNav);
if (mobileClose) mobileClose.addEventListener('click', closeMobileNav);
if (mobileOverlay) mobileOverlay.addEventListener('click', closeMobileNav);

// ===== Mobile Submenu Toggle =====
const mobileSubmenuToggles = document.querySelectorAll('.mobile-submenu-toggle');
mobileSubmenuToggles.forEach(toggle => {
  toggle.addEventListener('click', (e) => {
    e.preventDefault();
    const submenu = toggle.closest('.mobile-submenu');
    submenu.classList.toggle('open');
  });
});

// ===== Back to Top =====
const backToTop = document.getElementById('backToTop');
window.addEventListener('scroll', () => {
  if (window.scrollY > 400) backToTop.classList.add('show');
  else backToTop.classList.remove('show');
});
if (backToTop) {
  backToTop.addEventListener('click', () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });
}

// ===== Fade Up Animations =====
const fadeEls = document.querySelectorAll('.fade-up');
const observer = new IntersectionObserver((entries) => {
  entries.forEach((entry, i) => {
    if (entry.isIntersecting) {
      setTimeout(() => entry.target.classList.add('visible'), i * 80);
      observer.unobserve(entry.target);
    }
  });
}, { threshold: 0.12 });
fadeEls.forEach(el => observer.observe(el));

// ===== Filter (Menu + Gallery) =====
const filterBtns = document.querySelectorAll('.filter-btn');
const filterableItems = document.querySelectorAll('.menu-card, .gallery-item[data-category]');

filterBtns.forEach(btn => {
  btn.addEventListener('click', () => {
    filterBtns.forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    const filter = btn.dataset.filter;
    filterableItems.forEach(item => {
      const cat = item.dataset.category;
      if (filter === 'all' || cat === filter) {
        item.style.display = '';
        item.style.animation = 'fadeIn 0.4s ease';
      } else {
        item.style.display = 'none';
      }
    });
  });
});

// ===== Auto-filter from URL param =====
(function() {
  const urlParams = new URLSearchParams(window.location.search);
  const catParam = urlParams.get('cat');
  if (catParam && filterBtns.length > 0) {
    filterBtns.forEach(btn => {
      if (btn.dataset.filter === catParam) {
        btn.click();
      }
    });
  }
})();

// ===== Lightbox =====
const lightbox = document.querySelector('.lightbox');
const lightboxImg = document.querySelector('.lightbox-img');
const lightboxClose = document.querySelector('.lightbox-close');

document.querySelectorAll('.gallery-item').forEach(item => {
  item.addEventListener('click', () => {
    const img = item.querySelector('img');
    if (img && lightbox && lightboxImg) {
      lightboxImg.src = img.src;
      lightbox.classList.add('active');
      document.body.style.overflow = 'hidden';
    }
  });
});

if (lightboxClose) {
  lightboxClose.addEventListener('click', () => {
    lightbox.classList.remove('active');
    document.body.style.overflow = '';
  });
}

if (lightbox) {
  lightbox.addEventListener('click', (e) => {
    if (e.target === lightbox) {
      lightbox.classList.remove('active');
      document.body.style.overflow = '';
    }
  });
}

// ===== Toast Notification =====
function showToast(msg) {
  let toast = document.querySelector('.toast');
  if (!toast) {
    toast = document.createElement('div');
    toast.className = 'toast';
    document.body.appendChild(toast);
  }
  toast.textContent = msg;
  toast.classList.add('show');
  setTimeout(() => toast.classList.remove('show'), 3200);
}

// ===== Order Button =====
document.querySelectorAll('.menu-card-order').forEach(btn => {
  btn.addEventListener('click', (e) => {
    const card = e.currentTarget.closest('.menu-card');
    const name = card.querySelector('.menu-card-title').textContent;
    showToast(`✅ Đã thêm "${name}" vào giỏ hàng!`);
    btn.innerHTML = '<i class="fas fa-check"></i>';
    btn.style.background = '#27ae60';
    setTimeout(() => {
      btn.innerHTML = '<i class="fas fa-plus"></i>';
      btn.style.background = '';
    }, 1800);
  });
});

// ===== Countdown Timer =====
function updateCountdown() {
  const now = new Date();
  const endOfDay = new Date();
  endOfDay.setHours(23, 59, 59, 999);
  const diff = endOfDay - now;

  const h = Math.floor(diff / 3600000).toString().padStart(2, '0');
  const m = Math.floor((diff % 3600000) / 60000).toString().padStart(2, '0');
  const s = Math.floor((diff % 60000) / 1000).toString().padStart(2, '0');

  const els = document.querySelectorAll('.countdown-num');
  if (els.length >= 3) {
    els[0].textContent = h;
    els[1].textContent = m;
    els[2].textContent = s;
  }
}

updateCountdown();
setInterval(updateCountdown, 1000);

// ===== Booking Form =====
const bookingForm = document.getElementById('bookingForm');
if (bookingForm) {
  bookingForm.addEventListener('submit', (e) => {
    // Allow actual form submission to booking.php
    showToast('🎉 Đang gửi yêu cầu đặt bàn...');
  });
}

// ===== Number Counter Animation =====
function animateCounters() {
  document.querySelectorAll('.hero-stat-number').forEach(el => {
    const target = parseInt(el.dataset.target || el.textContent);
    if (!target) return;
    let count = 0;
    const step = target / 60;
    const timer = setInterval(() => {
      count += step;
      if (count >= target) {
        el.textContent = el.dataset.suffix ? target + el.dataset.suffix : target + '+';
        clearInterval(timer);
      } else {
        el.textContent = Math.floor(count) + (el.dataset.suffix || '+');
      }
    }, 25);
  });
}

const heroSection = document.querySelector('.hero');
if (heroSection) {
  const heroObserver = new IntersectionObserver((entries) => {
    if (entries[0].isIntersecting) {
      animateCounters();
      heroObserver.disconnect();
    }
  });
  heroObserver.observe(heroSection);
}

// ===== Close mobile nav on link click (not submenu toggle) =====
document.querySelectorAll('.mobile-menu-items a:not(.mobile-submenu-toggle)').forEach(link => {
  if (!link.closest('.mobile-submenu-items')) {
    link.addEventListener('click', closeMobileNav);
  }
});
document.querySelectorAll('.mobile-submenu-items a').forEach(link => {
  link.addEventListener('click', closeMobileNav);
});

// ===== fadeIn keyframes for filter animations =====
if (!document.querySelector('#fadeInStyle')) {
  const style = document.createElement('style');
  style.id = 'fadeInStyle';
  style.textContent = '@keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }';
  document.head.appendChild(style);
}
