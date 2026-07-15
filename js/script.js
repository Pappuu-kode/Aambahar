/* ============================================
   AAM BAHAR — Main Script
   ============================================ */

(function () {
  'use strict';

  /* === LOADER === */
  const loader = document.getElementById('loader');
  window.addEventListener('load', () => {
    setTimeout(() => {
      loader.classList.add('hidden');
      document.body.style.overflow = '';
      initScrollReveal();
      initCounters();
    }, 1600);
  });

  // Prevent scroll while loading
  document.body.style.overflow = 'hidden';

  /* === NAVBAR === */
  const navbar = document.getElementById('navbar');
  const navBurger = document.getElementById('navBurger');
  const navMenu = document.getElementById('navMenu');
  const mobileOverlay = document.getElementById('mobileNavOverlay');

  // Scroll effect
  let lastScroll = 0;
  window.addEventListener('scroll', () => {
    const currentScroll = window.pageYOffset;

    if (currentScroll > 50) {
      navbar.classList.add('scrolled');
    } else {
      navbar.classList.remove('scrolled');
    }

    lastScroll = currentScroll;

    // Back to top
    const backToTop = document.getElementById('backToTop');
    if (currentScroll > 500) {
      backToTop.classList.add('visible');
    } else {
      backToTop.classList.remove('visible');
    }

    // Active nav link
    updateActiveNav();
  });

  // Mobile menu
  function toggleMobileMenu() {
    navBurger.classList.toggle('active');
    navMenu.classList.toggle('active');
    mobileOverlay.classList.toggle('active');
    document.body.style.overflow = navMenu.classList.contains('active') ? 'hidden' : '';
  }

  navBurger.addEventListener('click', toggleMobileMenu);
  mobileOverlay.addEventListener('click', toggleMobileMenu);

  // Close menu on link click
  navMenu.querySelectorAll('.nav-link').forEach(link => {
    link.addEventListener('click', () => {
      if (navMenu.classList.contains('active')) {
        toggleMobileMenu();
      }
    });
  });

  // Active nav link on scroll
  function updateActiveNav() {
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.nav-link');
    let current = '';

    sections.forEach(section => {
      const sectionTop = section.offsetTop - 100;
      if (window.pageYOffset >= sectionTop) {
        current = section.getAttribute('id');
      }
    });

    navLinks.forEach(link => {
      link.classList.remove('active');
      if (link.getAttribute('href') === `#${current}`) {
        link.classList.add('active');
      }
    });
  }

  /* === DARK MODE === */
  const themeToggle = document.getElementById('themeToggle');
  const savedTheme = localStorage.getItem('aambahar-theme');

  if (savedTheme) {
    document.documentElement.setAttribute('data-theme', savedTheme);
  } else if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
    document.documentElement.setAttribute('data-theme', 'dark');
  }

  themeToggle.addEventListener('click', () => {
    const currentTheme = document.documentElement.getAttribute('data-theme');
    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
    document.documentElement.setAttribute('data-theme', newTheme);
    localStorage.setItem('aambahar-theme', newTheme);
  });

  /* === BACK TO TOP === */
  document.getElementById('backToTop').addEventListener('click', () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });

  /* === SMOOTH SCROLL === */
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      const target = document.querySelector(this.getAttribute('href'));
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth' });
      }
    });
  });

  /* === SCROLL REVEAL === */
  function initScrollReveal() {
    const reveals = document.querySelectorAll('.reveal-up, .reveal-left, .reveal-right');

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('revealed');
          observer.unobserve(entry.target);
        }
      });
    }, {
      threshold: 0.1,
      rootMargin: '0px 0px -40px 0px'
    });

    reveals.forEach(el => observer.observe(el));
  }

  /* === ANIMATED COUNTERS === */
  function initCounters() {
    const counters = document.querySelectorAll('.stat-number[data-target]');

    const counterObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          animateCounter(entry.target);
          counterObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.5 });

    counters.forEach(counter => counterObserver.observe(counter));
  }

  function animateCounter(element) {
    const target = parseInt(element.getAttribute('data-target'));
    const duration = 2000;
    const step = target / (duration / 16);
    let current = 0;

    const timer = setInterval(() => {
      current += step;
      if (current >= target) {
        element.textContent = target.toLocaleString();
        clearInterval(timer);
      } else {
        element.textContent = Math.floor(current).toLocaleString();
      }
    }, 16);
  }

  /* === MANGO SEARCH & FILTER === */
  const mangoSearch = document.getElementById('mangoSearch');
  const filterTags = document.getElementById('filterTags');
  const mangoGrid = document.getElementById('mangoGrid');
  const noResults = document.getElementById('noResults');
  let activeFilter = 'all';

  function filterMangoes() {
    const searchTerm = mangoSearch.value.toLowerCase().trim();
    const cards = mangoGrid.querySelectorAll('.mango-card');
    let visibleCount = 0;

    cards.forEach(card => {
      const name = card.getAttribute('data-name').toLowerCase();
      const categories = card.getAttribute('data-category').toLowerCase();
      const text = card.textContent.toLowerCase();

      const matchesSearch = !searchTerm || text.includes(searchTerm);
      const matchesFilter = activeFilter === 'all' || categories.includes(activeFilter);

      if (matchesSearch && matchesFilter) {
        card.style.display = '';
        visibleCount++;
      } else {
        card.style.display = 'none';
      }
    });

    noResults.style.display = visibleCount === 0 ? 'block' : 'none';
  }

  mangoSearch.addEventListener('input', filterMangoes);

  filterTags.addEventListener('click', (e) => {
    const tag = e.target.closest('.filter-tag');
    if (!tag) return;

    filterTags.querySelectorAll('.filter-tag').forEach(t => t.classList.remove('active'));
    tag.classList.add('active');
    activeFilter = tag.getAttribute('data-filter');
    filterMangoes();
  });

  /* === CONTACT FORM === */
  const contactForm = document.getElementById('contactForm');
  contactForm.addEventListener('submit', (e) => {
    e.preventDefault();

    const btn = contactForm.querySelector('button[type="submit"]');
    const originalText = btn.innerHTML;
    btn.innerHTML = '<span style="display:inline-block;animation:rotate 1s linear infinite;">⏳</span> Sending...';
    btn.disabled = true;

    setTimeout(() => {
      btn.innerHTML = '✓ Message Sent!';
      btn.style.background = 'linear-gradient(135deg, #2E7D32, #4CAF50)';

      setTimeout(() => {
        btn.innerHTML = originalText;
        btn.style.background = '';
        btn.disabled = false;
        contactForm.reset();
      }, 2500);
    }, 1500);
  });

  /* === NEWSLETTER FORM === */
  const newsletterForm = document.getElementById('newsletterForm');
  newsletterForm.addEventListener('submit', (e) => {
    e.preventDefault();
    const input = newsletterForm.querySelector('input');
    const btn = newsletterForm.querySelector('button');
    const originalText = btn.textContent;

    btn.textContent = '✓';
    input.value = '';

    setTimeout(() => {
      btn.textContent = originalText;
    }, 2000);
  });

  /* === SEASON COUNTDOWN === */
  function getSeasonCountdown() {
    const now = new Date();
    const year = now.getFullYear();
    // Mango season starts April 15
    let seasonStart = new Date(year, 3, 15);

    if (now > seasonStart) {
      // If we're past this year's season start, show days since season started
      const diff = Math.floor((now - seasonStart) / (1000 * 60 * 60 * 24));
      return `Day ${diff} of Harvest Season`;
    } else {
      const diff = Math.floor((seasonStart - now) / (1000 * 60 * 60 * 24));
      return `${diff} days until harvest season`;
    }
  }

  // Update hero badge with countdown
  const heroBadge = document.querySelector('.hero-badge');
  if (heroBadge) {
    const countdown = getSeasonCountdown();
    heroBadge.innerHTML = `<span class="badge-dot"></span>${countdown}`;
  }

})();