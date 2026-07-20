(function () {
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Mobile nav
  const navToggle = document.getElementById('nav-toggle');
  const navMobile = document.getElementById('nav-mobile');
  if (navToggle && navMobile) {
    navToggle.addEventListener('click', () => {
      const open = navMobile.classList.toggle('hidden') === false;
      navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  // Nav scroll state
  const siteNav = document.getElementById('site-nav');
  if (siteNav) {
    const onScroll = () => {
      siteNav.classList.toggle('is-scrolled', window.scrollY > 24);
    };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  // Scroll reveal
  const revealEls = document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-scale');
  if (revealEls.length) {
    if (reduceMotion || !('IntersectionObserver' in window)) {
      revealEls.forEach((el) => el.classList.add('is-visible'));
    } else {
      const io = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              entry.target.classList.add('is-visible');
              io.unobserve(entry.target);
            }
          });
        },
        { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
      );
      revealEls.forEach((el) => io.observe(el));
    }
  }

  // Soft parallax on hero background
  const heroBg = document.querySelector('.hero-bg');
  if (heroBg && !reduceMotion) {
    window.addEventListener(
      'scroll',
      () => {
        const y = Math.min(window.scrollY, 600);
        heroBg.style.transform = `translateY(${y * 0.18}px) scale(1.05)`;
      },
      { passive: true }
    );
  }

  // Testimonials carousel
  const track = document.getElementById('testimonial-track');
  const prevBtn = document.getElementById('testimonial-prev');
  const nextBtn = document.getElementById('testimonial-next');
  if (track && prevBtn && nextBtn) {
    let index = 0;
    const slides = track.children.length;
    const go = (i) => {
      index = (i + slides) % slides;
      track.style.transform = `translateX(-${index * 100}%)`;
    };
    prevBtn.addEventListener('click', () => go(index - 1));
    nextBtn.addEventListener('click', () => go(index + 1));
    if (!reduceMotion) {
      setInterval(() => go(index + 1), 6000);
    }
  }

  // ZIP checker
  const zipForm = document.getElementById('zip-check-form');
  const zipResult = document.getElementById('zip-check-result');
  if (zipForm && zipResult) {
    zipForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const zip = zipForm.querySelector('[name="zip"]').value.trim();
      zipResult.textContent = 'Checking…';
      zipResult.className = 'mt-3 text-sm text-slate-600';
      try {
        const res = await fetch(`/api/zip-check?zip=${encodeURIComponent(zip)}`, {
          headers: { 'X-Requested-With': 'XMLHttpRequest' },
        });
        const data = await res.json();
        zipResult.textContent = data.message;
        zipResult.className = 'mt-3 text-sm font-semibold ' + (data.covered ? 'text-green-700' : 'text-red-600');
      } catch {
        zipResult.textContent = 'Could not check ZIP. Try again.';
        zipResult.className = 'mt-3 text-sm text-red-600';
      }
    });
  }

  // Booking form
  const bookingForm = document.getElementById('booking-form');
  const bookingMsg = document.getElementById('booking-message');
  const availabilityMsg = document.getElementById('availability-message');
  if (bookingForm) {
    const dateInput = bookingForm.querySelector('[name="preferred_date"]');
    const slotInput = bookingForm.querySelector('[name="preferred_slot"]');

    const checkAvailability = async () => {
      if (!dateInput?.value || !slotInput?.value || !availabilityMsg) return;
      try {
        const url = `/api/availability?date=${encodeURIComponent(dateInput.value)}&slot=${encodeURIComponent(slotInput.value)}`;
        const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
        const data = await res.json();
        availabilityMsg.textContent = data.message || '';
        availabilityMsg.className = 'text-sm mt-2 ' + (data.available ? 'text-green-700' : 'text-red-600');
      } catch {
        availabilityMsg.textContent = '';
      }
    };
    dateInput?.addEventListener('change', checkAvailability);
    slotInput?.addEventListener('change', checkAvailability);

    bookingForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      if (bookingMsg) {
        bookingMsg.textContent = 'Submitting…';
        bookingMsg.className = 'mt-4 text-sm text-slate-600';
      }
      const btn = bookingForm.querySelector('[type="submit"]');
      if (btn) btn.disabled = true;
      try {
        const res = await fetch('/book', {
          method: 'POST',
          body: new FormData(bookingForm),
          headers: { 'X-Requested-With': 'XMLHttpRequest' },
        });
        const data = await res.json();
        if (data.ok && data.redirect) {
          window.location.href = data.redirect;
          return;
        }
        if (bookingMsg) {
          bookingMsg.textContent = data.message || 'Something went wrong.';
          bookingMsg.className = 'mt-4 text-sm font-semibold text-red-600';
        }
      } catch {
        if (bookingMsg) {
          bookingMsg.textContent = 'Network error. Please try again.';
          bookingMsg.className = 'mt-4 text-sm font-semibold text-red-600';
        }
      } finally {
        if (btn) btn.disabled = false;
      }
    });
  }

  // Contact form AJAX
  const contactForm = document.getElementById('contact-form');
  const contactMsg = document.getElementById('contact-message');
  if (contactForm) {
    contactForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      if (contactMsg) {
        contactMsg.textContent = 'Sending…';
        contactMsg.className = 'mt-4 text-sm text-slate-600';
      }
      try {
        const res = await fetch('/contact', {
          method: 'POST',
          body: new FormData(contactForm),
          headers: { 'X-Requested-With': 'XMLHttpRequest' },
        });
        const data = await res.json();
        if (contactMsg) {
          contactMsg.textContent = data.message;
          contactMsg.className = 'mt-4 text-sm font-semibold ' + (data.ok ? 'text-green-700' : 'text-red-600');
        }
        if (data.ok) contactForm.reset();
      } catch {
        if (contactMsg) {
          contactMsg.textContent = 'Network error. Please try again.';
          contactMsg.className = 'mt-4 text-sm font-semibold text-red-600';
        }
      }
    });
  }

  // Service modals with animation
  const openModal = (modal) => {
    if (!modal) return;
    modal.classList.add('is-open');
    modal.classList.remove('hidden');
    modal.style.display = 'flex';
  };
  const closeModal = (modal) => {
    if (!modal) return;
    modal.classList.remove('is-open');
    modal.classList.add('hidden');
    modal.style.display = 'none';
  };

  document.querySelectorAll('[data-service-modal]').forEach((btn) => {
    btn.addEventListener('click', () => {
      openModal(document.getElementById('service-modal-' + btn.getAttribute('data-service-modal')));
    });
  });
  document.querySelectorAll('[data-close-modal]').forEach((btn) => {
    btn.addEventListener('click', () => closeModal(btn.closest('[id^="service-modal-"]')));
  });
  document.querySelectorAll('[id^="service-modal-"]').forEach((modal) => {
    modal.addEventListener('click', (e) => {
      if (e.target === modal) closeModal(modal);
    });
  });
})();
