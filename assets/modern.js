/**
 * Modern Checklist App - JavaScript Enhancements
 * Smooth animations, theme toggle, and UI interactions
 */

document.addEventListener('DOMContentLoaded', function() {
  
  // ========================================
  // THEME TOGGLE WITH ENHANCED TRANSITIONS
  // ========================================
  const THEME_KEY = 'chklist.theme';
  const btn = document.getElementById('themeToggle');
  const label = document.getElementById('themeLabel');
  const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
  const saved = localStorage.getItem(THEME_KEY);
  const mode = saved || (prefersDark ? 'dark' : 'light');

  // Apply initial theme
  setTheme(mode, false);

  if (btn) {
    btn.addEventListener('click', function(e) {
      e.preventDefault();
      const isDark = document.body.classList.contains('dark-mode');
      const next = isDark ? 'light' : 'dark';
      setTheme(next, true);
      localStorage.setItem(THEME_KEY, next);
    });
  }

  function setTheme(mode, animate = true) {
    if (animate) {
      document.body.style.transition = 'background-color 0.3s ease, color 0.3s ease';
    }
    
    if (mode === 'dark') {
      document.body.classList.add('dark-mode');
      if (btn) btn.querySelector('i').className = 'fas fa-sun';
      if (label) label.textContent = 'Terang';
    } else {
      document.body.classList.remove('dark-mode');
      if (btn) btn.querySelector('i').className = 'fas fa-moon';
      if (label) label.textContent = 'Gelap';
    }
    
    if (animate) {
      setTimeout(() => {
        document.body.style.transition = '';
      }, 300);
    }
  }

  // ========================================
  // CARD ANIMATIONS ON SCROLL
  // ========================================
  const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
  };

  const cardObserver = new IntersectionObserver(function(entries) {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('animate-fade-in-up');
        cardObserver.unobserve(entry.target);
      }
    });
  }, observerOptions);

  // Observe all cards
  document.querySelectorAll('.card').forEach(card => {
    cardObserver.observe(card);
  });

  // ========================================
  // SIDEBAR ENHANCEMENTS
  // ========================================
  const sidebarLinks = document.querySelectorAll('.sidebar .nav-link');
  
  sidebarLinks.forEach(link => {
    link.addEventListener('click', function(e) {
      // Add ripple effect
      const ripple = document.createElement('span');
      ripple.style.position = 'absolute';
      ripple.style.borderRadius = '50%';
      ripple.style.background = 'rgba(255, 255, 255, 0.6)';
      ripple.style.width = '20px';
      ripple.style.height = '20px';
      ripple.style.pointerEvents = 'none';
      ripple.style.animation = 'ripple 0.6s ease-out';
      
      const rect = this.getBoundingClientRect();
      ripple.style.left = (e.clientX - rect.left - 10) + 'px';
      ripple.style.top = (e.clientY - rect.top - 10) + 'px';
      
      this.appendChild(ripple);
      
      setTimeout(() => ripple.remove(), 600);
    });
  });

  // Add ripple animation to stylesheet if not exists
  if (!document.querySelector('#ripple-style')) {
    const style = document.createElement('style');
    style.id = 'ripple-style';
    style.textContent = `
      @keyframes ripple {
        0% {
          transform: scale(0);
          opacity: 1;
        }
        100% {
          transform: scale(10);
          opacity: 0;
        }
      }
    `;
    document.head.appendChild(style);
  }

  // ========================================
  // BUTTON ENHANCEMENTS
  // ========================================
  document.querySelectorAll('.btn').forEach(button => {
    button.addEventListener('mouseenter', function() {
      this.style.transform = 'translateY(-2px)';
    });
    
    button.addEventListener('mouseleave', function() {
      this.style.transform = 'translateY(0)';
    });
  });

  // ========================================
  // FORM ENHANCEMENTS
  // ========================================
  document.querySelectorAll('.form-control, .form-select').forEach(input => {
    input.addEventListener('focus', function() {
      this.parentElement?.classList.add('focused');
    });
    
    input.addEventListener('blur', function() {
      this.parentElement?.classList.remove('focused');
    });
  });

  // ========================================
  // SMOOTH SCROLL
  // ========================================
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
      const href = this.getAttribute('href');
      if (href !== '#' && document.querySelector(href)) {
        e.preventDefault();
        document.querySelector(href).scrollIntoView({
          behavior: 'smooth',
          block: 'start'
        });
      }
    });
  });

  // ========================================
  // NAVBAR SCROLL EFFECT
  // ========================================
  let lastScroll = 0;
  const navbar = document.querySelector('.main-header');
  
  if (navbar) {
    window.addEventListener('scroll', function() {
      const currentScroll = window.pageYOffset;
      
      if (currentScroll > 50) {
        navbar.style.boxShadow = '0 2px 20px rgba(0, 0, 0, 0.1)';
      } else {
        navbar.style.boxShadow = '';
      }
      
      lastScroll = currentScroll;
    });
  }

  // ========================================
  // STAGGER ANIMATION FOR DASHBOARD CARDS
  // ========================================
  const dashboardCards = document.querySelectorAll('.row > .col-md-4 .card, .row > .col-lg-3 .card');
  dashboardCards.forEach((card, index) => {
    card.style.animationDelay = `${index * 100}ms`;
    card.classList.add('animate-fade-in-up');
  });

  // ========================================
  // LOADING STATE ENHANCEMENT
  // ========================================
  window.showLoading = function(button) {
    if (button && !button.disabled) {
      button.disabled = true;
      const originalText = button.innerHTML;
      button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Loading...';
      button.setAttribute('data-original-text', originalText);
    }
  };

  window.hideLoading = function(button) {
    if (button) {
      button.disabled = false;
      const originalText = button.getAttribute('data-original-text');
      if (originalText) {
        button.innerHTML = originalText;
      }
    }
  };

  console.log('✨ Modern Checklist App initialized');
});
