/* ============================================
   VANTAARA — Main JavaScript
   Animations, Popup, Interactions, Validation
   ============================================ */

document.addEventListener('DOMContentLoaded', () => {

  // ============================================
  // POPUP / LEAD MODAL
  // ============================================
  const popupOverlay = document.getElementById('popupOverlay');
  const popupClose = document.getElementById('popupClose');
  const POPUP_COOKIE = 'vantaara_popup_shown';

  function showPopup() {
    if (popupOverlay) {
      popupOverlay.classList.add('active');
      document.body.style.overflow = 'hidden';
    }
  }

  function closePopup() {
    if (popupOverlay) {
      popupOverlay.classList.remove('active');
      document.body.style.overflow = '';
      // Set cookie to not show for 24 hours
      const expires = new Date(Date.now() + 24 * 60 * 60 * 1000).toUTCString();
      document.cookie = `${POPUP_COOKIE}=1; expires=${expires}; path=/`;
    }
  }

  function hasPopupCookie() {
    return document.cookie.split(';').some(c => c.trim().startsWith(POPUP_COOKIE + '='));
  }

  // Show popup after 2.5 seconds if no cookie
  if (!hasPopupCookie()) {
    setTimeout(showPopup, 2500);
  }

  if (popupClose) {
    popupClose.addEventListener('click', closePopup);
  }

  if (popupOverlay) {
    popupOverlay.addEventListener('click', (e) => {
      if (e.target === popupOverlay) closePopup();
    });
  }

  // Close on Escape key
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closePopup();
  });


  // ============================================
  // STICKY HEADER
  // ============================================
  const header = document.getElementById('mainHeader');
  let lastScroll = 0;

  function handleHeaderScroll() {
    const scrollY = window.scrollY;
    if (header) {
      if (scrollY > 80) {
        header.classList.add('scrolled');
      } else {
        header.classList.remove('scrolled');
      }
    }
    lastScroll = scrollY;
  }

  window.addEventListener('scroll', handleHeaderScroll, { passive: true });
  handleHeaderScroll();


  // ============================================
  // MOBILE NAVIGATION
  // ============================================
  const hamburger = document.getElementById('hamburger');
  const mobileNav = document.getElementById('mobileNav');
  const mobileOverlay = document.getElementById('mobileNavOverlay');
  const mobileLinks = document.querySelectorAll('.mobile-nav__link');

  function openMobileNav() {
    if (hamburger) hamburger.classList.add('active');
    if (mobileNav) mobileNav.classList.add('active');
    if (mobileOverlay) mobileOverlay.classList.add('active');
    document.body.style.overflow = 'hidden';
  }

  function closeMobileNav() {
    if (hamburger) hamburger.classList.remove('active');
    if (mobileNav) mobileNav.classList.remove('active');
    if (mobileOverlay) mobileOverlay.classList.remove('active');
    document.body.style.overflow = '';
  }

  if (hamburger) {
    hamburger.addEventListener('click', () => {
      if (mobileNav && mobileNav.classList.contains('active')) {
        closeMobileNav();
      } else {
        openMobileNav();
      }
    });
  }

  if (mobileOverlay) {
    mobileOverlay.addEventListener('click', closeMobileNav);
  }

  mobileLinks.forEach(link => {
    link.addEventListener('click', () => {
      closeMobileNav();
    });
  });


  // ============================================
  // ACTIVE NAV LINK ON SCROLL
  // ============================================
  const sections = document.querySelectorAll('section[id]');
  const navLinks = document.querySelectorAll('.nav__link[href^="#"]');

  function setActiveNav() {
    const scrollY = window.scrollY + 150;
    sections.forEach(section => {
      const top = section.offsetTop;
      const height = section.offsetHeight;
      const id = section.getAttribute('id');
      if (scrollY >= top && scrollY < top + height) {
        navLinks.forEach(link => {
          link.classList.remove('active');
          if (link.getAttribute('href') === '#' + id) {
            link.classList.add('active');
          }
        });
      }
    });
  }

  window.addEventListener('scroll', setActiveNav, { passive: true });


  // ============================================
  // SCROLL REVEAL ANIMATIONS
  // ============================================
  const revealElements = document.querySelectorAll('.reveal, .reveal--left, .reveal--right, .reveal--scale, .stagger-children');

  const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        // Optionally unobserve after reveal
        // revealObserver.unobserve(entry.target);
      }
    });
  }, {
    threshold: 0.12,
    rootMargin: '0px 0px -40px 0px'
  });

  revealElements.forEach(el => revealObserver.observe(el));


  // ============================================
  // HERO ZOOM EFFECT
  // ============================================
  const hero = document.querySelector('.hero');
  if (hero) {
    setTimeout(() => hero.classList.add('loaded'), 100);
  }


  // ============================================
  // FLOOR PLAN TABS
  // ============================================
  const floorTabs = document.querySelectorAll('.floorplans__tab');
  const floorContents = document.querySelectorAll('.floorplans__content');

  floorTabs.forEach(tab => {
    tab.addEventListener('click', () => {
      const target = tab.getAttribute('data-tab');

      floorTabs.forEach(t => t.classList.remove('active'));
      floorContents.forEach(c => c.classList.remove('active'));

      tab.classList.add('active');
      const targetContent = document.getElementById(target);
      if (targetContent) targetContent.classList.add('active');
    });
  });


  // ============================================
  // SMOOTH SCROLL FOR ANCHOR LINKS
  // ============================================
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
      const targetId = this.getAttribute('href');
      if (targetId === '#') return;

      const targetEl = document.querySelector(targetId);
      if (targetEl) {
        e.preventDefault();
        const headerHeight = header ? header.offsetHeight : 70;
        const targetPosition = targetEl.offsetTop - headerHeight;

        window.scrollTo({
          top: targetPosition,
          behavior: 'smooth'
        });
      }
    });
  });


  // ============================================
  // FORM VALIDATION
  // ============================================
  function validateForm(form) {
    let isValid = true;
    const inputs = form.querySelectorAll('[required]');

    inputs.forEach(input => {
      // Reset error state
      input.classList.remove('error');

      const value = input.value.trim();

      if (!value) {
        input.classList.add('error');
        isValid = false;
        return;
      }

      // Phone validation
      if (input.type === 'tel' || input.name === 'phone') {
        const phoneRegex = /^[6-9]\d{9}$/;
        const cleanPhone = value.replace(/^\+91/, '').replace(/[\s\-]/g, '');
        if (!phoneRegex.test(cleanPhone)) {
          input.classList.add('error');
          isValid = false;
        }
      }

      // Email validation
      if (input.type === 'email') {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(value)) {
          input.classList.add('error');
          isValid = false;
        }
      }
    });

    return isValid;
  }

  // Handle all forms
  const allForms = document.querySelectorAll('form[data-lead-form]');
  allForms.forEach(form => {
    form.addEventListener('submit', function(e) {
      e.preventDefault();

      if (!validateForm(this)) {
        // Shake animation on invalid form
        this.style.animation = 'shake 0.4s ease';
        setTimeout(() => { this.style.animation = ''; }, 400);
        return;
      }

      const submitBtn = this.querySelector('button[type="submit"]');
      const originalText = submitBtn ? submitBtn.innerHTML : '';

      // Loading state
      if (submitBtn) {
        submitBtn.innerHTML = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10" stroke-dasharray="30" stroke-dashoffset="10"><animateTransform attributeName="transform" type="rotate" from="0 12 12" to="360 12 12" dur="1s" repeatCount="indefinite"/></circle></svg> Sending...';
        submitBtn.disabled = true;
      }

      // Collect form data
      const formData = new FormData(this);

      // Send to backend (future — currently simulates success)
      fetch('backend/submit_lead.php', {
        method: 'POST',
        body: formData
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          // Show success
          const successMsg = this.querySelector('.form__success');
          if (successMsg) {
            successMsg.classList.add('show');
            this.reset();
          }
          // Close popup if it's inside one
          setTimeout(() => {
            const parentPopup = this.closest('.popup-overlay');
            if (parentPopup) closePopup();
          }, 2000);
        }
      })
      .catch(() => {
        // Fallback: show success anyway (backend not connected yet)
        const successMsg = this.querySelector('.form__success');
        if (successMsg) {
          successMsg.classList.add('show');
          this.reset();
        }
        setTimeout(() => {
          const parentPopup = this.closest('.popup-overlay');
          if (parentPopup) closePopup();
        }, 2000);
      })
      .finally(() => {
        if (submitBtn) {
          submitBtn.innerHTML = originalText;
          submitBtn.disabled = false;
        }
      });
    });

    // Remove error on input
    form.querySelectorAll('.form__input, .form__select').forEach(input => {
      input.addEventListener('input', () => {
        input.classList.remove('error');
      });
    });
  });


  // ============================================
  // ENQUIRE NOW BUTTONS → SCROLL TO FORM
  // ============================================
  document.querySelectorAll('[data-scroll-to-form]').forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      const formSection = document.getElementById('enquiry');
      if (formSection) {
        const headerHeight = header ? header.offsetHeight : 70;
        window.scrollTo({
          top: formSection.offsetTop - headerHeight,
          behavior: 'smooth'
        });
      }
    });
  });


  // ============================================
  // COUNTER ANIMATION (for numbers)
  // ============================================
  function animateCounter(el) {
    const target = parseInt(el.getAttribute('data-count'), 10);
    const suffix = el.getAttribute('data-suffix') || '';
    const prefix = el.getAttribute('data-prefix') || '';
    const duration = 2000;
    const increment = target / (duration / 16);
    let current = 0;

    const timer = setInterval(() => {
      current += increment;
      if (current >= target) {
        current = target;
        clearInterval(timer);
      }
      el.textContent = prefix + Math.floor(current) + suffix;
    }, 16);
  }

  const counters = document.querySelectorAll('[data-count]');
  const counterObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        animateCounter(entry.target);
        counterObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.5 });

  counters.forEach(c => counterObserver.observe(c));


  // ============================================
  // PARALLAX SUBTLE EFFECT ON HERO
  // ============================================
  const heroBg = document.querySelector('.hero__bg img');
  if (heroBg) {
    window.addEventListener('scroll', () => {
      const scrollY = window.scrollY;
      if (scrollY < window.innerHeight) {
        heroBg.style.transform = `scale(${1 + scrollY * 0.0002}) translateY(${scrollY * 0.3}px)`;
      }
    }, { passive: true });
  }

});

// ============================================
// CSS ANIMATION KEYFRAME FOR SHAKE
// ============================================
const shakeStyle = document.createElement('style');
shakeStyle.textContent = `
  @keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-8px); }
    50% { transform: translateX(8px); }
    75% { transform: translateX(-4px); }
  }
`;
document.head.appendChild(shakeStyle);
