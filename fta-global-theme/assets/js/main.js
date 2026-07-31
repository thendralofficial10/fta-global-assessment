  document.addEventListener("DOMContentLoaded", function() {
    // mobile nav toggle (hamburger button had no handler in the original layout)
    var navToggle = document.querySelector('.navbar23_menu-button');
    var navMenu = document.querySelector('.navbar23_menu');
    if (navToggle && navMenu) {
      navToggle.setAttribute('role', 'button');
      navToggle.setAttribute('tabindex', '0');
      navToggle.setAttribute('aria-expanded', 'false');
      navToggle.setAttribute('aria-label', 'Toggle navigation menu');
      var toggleNav = function () {
        var isOpen = navMenu.classList.toggle('is-open');
        navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      };
      navToggle.addEventListener('click', toggleNav);
      navToggle.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          toggleNav();
        }
      });
    }

    // mobile dropdown toggles (Services / Technology / Resources)
    document.querySelectorAll('.nav-dropdown-toggle').forEach(function (toggle) {
      toggle.setAttribute('role', 'button');
      toggle.setAttribute('tabindex', '0');
      toggle.addEventListener('click', function () {
        toggle.parentElement.classList.toggle('is-open');
      });
    });

    // smooth scrolling for in-page anchor links
    document.querySelectorAll('a[href^="#"]').forEach(function (link) {
      link.addEventListener('click', function (e) {
        var target = document.querySelector(link.getAttribute('href'));
        if (target) {
          e.preventDefault();
          target.scrollIntoView({ behavior: 'smooth' });
        }
      });
    });

    // testimonial swiper
    new Swiper('.testimonial-swipper', {
      slidesPerView: 1,
      spaceBetween: 24,
      loop: true,
      autoplay: { delay: 5000, disableOnInteraction: false },
      pagination: { el: '.swiper-pagination', clickable: true },
      breakpoints: { 768: { slidesPerView: 1 }, 992: { slidesPerView: 1 } }
    });

    // Industry case-study tabs (Lifesciences / BFSI / Healthcare / SAAS / Education / E-commerce)
var tabWrapper = document.getElementById('industryTabs');
if (tabWrapper) {
  var tabButtons = tabWrapper.querySelectorAll('.radio-button_field');
  var tabPanes   = tabWrapper.querySelectorAll('.tab-pane');

  tabButtons.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var targetId = btn.getAttribute('data-tab-target');

      tabButtons.forEach(function (b) {
        b.classList.remove('w--current');
        b.setAttribute('aria-selected', 'false');
      });
      btn.classList.add('w--current');
      btn.setAttribute('aria-selected', 'true');

      tabPanes.forEach(function (pane) {
        var isTarget = pane.id === targetId;
        pane.classList.toggle('is-active', isTarget);
        pane.hidden = !isTarget;
      });
    });
  });
}

  // ============================================
    // COUNTER ANIMATION - FIXED
    // ============================================
    function animateCounter(element, target, duration = 2000) {
        let start = 0;
        const startTime = performance.now();
        const suffix = element.textContent.includes('+') ? '+' : '';
        const hasPlus = element.textContent.includes('+');
        
        function updateCounter(currentTime) {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            const current = Math.round(eased * target);
            
            if (hasPlus) {
                element.textContent = current + '+';
            } else {
                element.textContent = current;
            }
            
            if (progress < 1) {
                requestAnimationFrame(updateCounter);
            } else {
                if (hasPlus) {
                    element.textContent = target + '+';
                } else {
                    element.textContent = target;
                }
            }
        }
        requestAnimationFrame(updateCounter);
    }

    const counterElements = document.querySelectorAll('.counter-number');
    
    if (counterElements.length > 0) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !entry.target.dataset.animated) {
                    entry.target.dataset.animated = 'true';
                    const target = parseInt(entry.target.getAttribute('data-target'));
                    animateCounter(entry.target, target);
                }
            });
        }, { 
            threshold: 0.3,
            rootMargin: '0px 0px -50px 0px'
        });
        
        counterElements.forEach(el => observer.observe(el));
    }

    // ============================================
// TOOLS SLIDER
// ============================================

function initToolsSlider() {
  const slider = document.querySelector('.tools-framework-slider');
  const slides = document.querySelectorAll('.slider-content-holder');
  const prevBtn = document.querySelector('.slider-arrow-left');
  const nextBtn = document.querySelector('.slider-arrow-right');
  const dots = document.querySelectorAll('.slider-dots .dot');
  
  if (!slider || slides.length === 0) return;
  
  let currentIndex = 0;
  let slidesPerView = window.innerWidth > 992 ? 2 : 1;
  const totalSlides = slides.length;
  let slideWidth = 0;
  
  function updateSlideWidth() {
    const containerWidth = slider.parentElement.offsetWidth;
    const gap = 24;
    if (slidesPerView === 2) {
      slideWidth = (containerWidth - gap) / 2;
    } else {
      slideWidth = containerWidth;
    }
  }
  
  function updateSlider() {
    updateSlideWidth();
    const offset = currentIndex * (slideWidth + 24);
    slider.style.transform = `translateX(-${offset}px)`;
    
    dots.forEach((dot, index) => {
      dot.classList.toggle('active', index === currentIndex);
    });
  }
  
  function goTo(index) {
    const maxIndex = Math.max(0, totalSlides - slidesPerView);
    if (index < 0) index = 0;
    if (index > maxIndex) index = maxIndex;
    currentIndex = index;
    updateSlider();
  }
  
  // Next button
  if (nextBtn) {
    nextBtn.addEventListener('click', function() {
      const maxIndex = totalSlides - slidesPerView;
      if (currentIndex < maxIndex) {
        goTo(currentIndex + 1);
      } else {
        goTo(0);
      }
    });
  }
  
  // Prev button
  if (prevBtn) {
    prevBtn.addEventListener('click', function() {
      if (currentIndex > 0) {
        goTo(currentIndex - 1);
      } else {
        goTo(totalSlides - slidesPerView);
      }
    });
  }
  
  // Dots
  dots.forEach((dot, index) => {
    dot.addEventListener('click', function() {
      goTo(index);
    });
  });
  
  // Resize
  let resizeTimer;
  window.addEventListener('resize', function() {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(function() {
      const newSlidesPerView = window.innerWidth > 992 ? 2 : 1;
      if (newSlidesPerView !== slidesPerView) {
        slidesPerView = newSlidesPerView;
        goTo(0);
      } else {
        updateSlider();
      }
    }, 250);
  });
  
  // Init
  slidesPerView = window.innerWidth > 992 ? 2 : 1;
  setTimeout(updateSlider, 100);
}

// Call after DOM ready
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initToolsSlider);
} else {
  initToolsSlider();
}
// ============================================
// CASE STUDY SLIDER
// ============================================

(function() {
  const slider = document.querySelector('.case-study-slider-mask');
  const slides = document.querySelectorAll('.case-study-slide');
  const prevBtn = document.querySelector('.case-study-arrow-left');
  const nextBtn = document.querySelector('.case-study-arrow-right');
  const dots = document.querySelectorAll('.case-study-dots .dot');
  
  if (!slider || slides.length === 0) return;
  
  let currentIndex = 0;
  const totalSlides = slides.length;
  let autoPlayInterval = null;
  const autoPlayDelay = 5000;
  
  function goToSlide(index) {
    if (index < 0) index = totalSlides - 1;
    if (index >= totalSlides) index = 0;
    
    currentIndex = index;
    const offset = -currentIndex * 100;
    slider.style.transform = 'translateX(' + offset + '%)';
    
    dots.forEach(function(dot, i) {
      dot.classList.toggle('active', i === currentIndex);
    });
  }
  
  function nextSlide() {
    goToSlide(currentIndex + 1);
  }
  
  function prevSlide() {
    goToSlide(currentIndex - 1);
  }
  
  function startAutoPlay() {
    if (autoPlayInterval) clearInterval(autoPlayInterval);
    autoPlayInterval = setInterval(nextSlide, autoPlayDelay);
  }
  
  function stopAutoPlay() {
    if (autoPlayInterval) {
      clearInterval(autoPlayInterval);
      autoPlayInterval = null;
    }
  }
  
  if (nextBtn) {
    nextBtn.addEventListener('click', function() {
      stopAutoPlay();
      nextSlide();
      startAutoPlay();
    });
  }
  
  if (prevBtn) {
    prevBtn.addEventListener('click', function() {
      stopAutoPlay();
      prevSlide();
      startAutoPlay();
    });
  }
  
  dots.forEach(function(dot) {
    dot.addEventListener('click', function() {
      var index = parseInt(this.getAttribute('data-slide'));
      if (!isNaN(index)) {
        stopAutoPlay();
        goToSlide(index);
        startAutoPlay();
      }
    });
  });
  
  // Touch support
  var touchStartX = 0;
  var touchEndX = 0;
  
  slider.addEventListener('touchstart', function(e) {
    touchStartX = e.changedTouches[0].screenX;
  });
  
  slider.addEventListener('touchend', function(e) {
    touchEndX = e.changedTouches[0].screenX;
    var diff = touchStartX - touchEndX;
    if (Math.abs(diff) > 50) {
      stopAutoPlay();
      if (diff > 0) {
        nextSlide();
      } else {
        prevSlide();
      }
      startAutoPlay();
    }
  });
  
  // Start auto-play
  // startAutoPlay();
  goToSlide(0);
})();

  });
