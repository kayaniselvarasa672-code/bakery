(() => {
  document.addEventListener('DOMContentLoaded', () => {
    initNavToggle();
    initSlider();
    initMenuInteractions();
    initOrderForm();
    initContactForm();
    initGalleryLightbox();
    renderInstagramPreview();
  });

  function initNavToggle() {
    const toggle = document.querySelector('.nav-toggle');
    const navList = document.querySelector('.nav__list');

    if (!toggle || !navList) return;

    toggle.addEventListener('click', () => {
      const expanded = toggle.getAttribute('aria-expanded') === 'true';
      toggle.setAttribute('aria-expanded', String(!expanded));
      navList.setAttribute('aria-hidden', String(expanded));
    });
  }

  function initSlider() {
    const slider = document.querySelector('[data-slider]');
    if (!slider) return;

    const track = slider.querySelector('.slider__track');
    const slides = slider.querySelectorAll('.slide');
    const prevBtn = slider.querySelector('[data-slider-prev]');
    const nextBtn = slider.querySelector('[data-slider-next]');

    let index = 0;
    let autoSlide;

    const goTo = (i) => {
      index = (i + slides.length) % slides.length;
      track.style.transform = `translateX(-${index * 100}%)`;
    };

    const startAuto = () => {
      stopAuto();
      autoSlide = setInterval(() => goTo(index + 1), 5000);
    };

    const stopAuto = () => {
      if (autoSlide) clearInterval(autoSlide);
    };

    prevBtn?.addEventListener('click', () => {
      goTo(index - 1);
      startAuto();
    });

    nextBtn?.addEventListener('click', () => {
      goTo(index + 1);
      startAuto();
    });

    slider.addEventListener('pointerenter', stopAuto);
    slider.addEventListener('pointerleave', startAuto);

    startAuto();
  }

  function initMenuInteractions() {
    const filterButtons = document.querySelectorAll('.filter-btn');
    const searchInput = document.querySelector('#menu-search');
    const menuItems = document.querySelectorAll('.menu-item');

    if (!menuItems.length) return;

    const filterMenu = () => {
      const activeCategory =
        document.querySelector('.filter-btn[aria-pressed="true"]')?.dataset
          .filter ?? 'all';
      const searchTerm = searchInput?.value.trim().toLowerCase() ?? '';

      menuItems.forEach((item) => {
        const category = item.dataset.category;
        const text =
          item.querySelector('.menu-item__title')?.textContent.toLowerCase() ??
          '';

        const matchesCategory =
          activeCategory === 'all' || category === activeCategory;
        const matchesSearch = text.includes(searchTerm);

        item.hidden = !(matchesCategory && matchesSearch);
      });
    };

    filterButtons.forEach((button) => {
      button.addEventListener('click', () => {
        filterButtons.forEach((btn) => btn.setAttribute('aria-pressed', 'false'));
        button.setAttribute('aria-pressed', 'true');
        filterMenu();
      });
    });

    searchInput?.addEventListener('input', () => filterMenu());
  }

  function initOrderForm() {
    const form = document.querySelector('#order-form');
    if (!form) return;

    const feedback = form.querySelector('.form-feedback');
    const submitBtn = form.querySelector('button[type="submit"]');
    const itemInputs = form.querySelectorAll('.order-item');

    itemInputs.forEach((input) => {
      input.addEventListener('input', calculateTotal);
      input.addEventListener('change', calculateTotal);
    });

    function calculateTotal() {
      const totalField = form.querySelector('#order-total');
      let total = 0;
      itemInputs.forEach((input) => {
        const price = parseFloat(input.dataset.price ?? '0');
        const quantity = parseInt(input.value || '0', 10);
        total += price * quantity;
      });
      if (totalField) {
        totalField.textContent = total > 0 ? `$${total.toFixed(2)}` : '$0.00';
      }
    }

    form.addEventListener('submit', (event) => {
      const errors = [];
      const requiredFields = form.querySelectorAll('[data-required]');

      requiredFields.forEach((field) => {
        if (!field.value.trim()) {
          errors.push(`${field.dataset.label ?? 'Field'} is required.`);
        }
      });

      const emailField = form.querySelector('input[type="email"]');
      if (emailField && !validateEmail(emailField.value)) {
        errors.push('Please provide a valid email address.');
      }

      const phoneField = form.querySelector('input[type="tel"]');
      if (phoneField && phoneField.value && phoneField.value.length < 10) {
        errors.push('Phone number should include area code.');
      }

      const hasItems = Array.from(itemInputs).some(
        (input) => parseInt(input.value || '0', 10) > 0
      );

      if (!hasItems) {
        errors.push('Select at least one item to order.');
      }

      if (errors.length) {
        event.preventDefault();
        updateFeedback(errors.join(' '), 'error');
        return;
      }

      submitBtn?.setAttribute('disabled', 'true');
      submitBtn?.classList.add('is-loading');
      feedback?.setAttribute('aria-live', 'polite');
      if (feedback) {
        feedback.classList.remove('form-feedback--error');
        feedback.classList.add('form-feedback--success');
        feedback.textContent = 'Submitting order...';
      }
    });

    calculateTotal();

    form.addEventListener('reset', () => {
      setTimeout(() => {
        calculateTotal();
        submitBtn?.removeAttribute('disabled');
        submitBtn?.classList.remove('is-loading');
        updateFeedback('', 'success');
      }, 0);
    });

    function updateFeedback(message, type) {
      if (!feedback) return;
      feedback.textContent = message;
      feedback.classList.toggle('form-feedback--error', type === 'error');
      feedback.classList.toggle('form-feedback--success', type === 'success');
    }
  }

  function initContactForm() {
    const form = document.querySelector('#contact-form');
    if (!form) return;

    const feedback = form.querySelector('.form-feedback');

    form.addEventListener('submit', (event) => {
      const errors = [];
      const requiredFields = form.querySelectorAll('[data-required]');

      requiredFields.forEach((field) => {
        if (!field.value.trim()) {
          errors.push(`${field.dataset.label ?? 'Field'} is required.`);
        }
      });

      const emailField = form.querySelector('input[type="email"]');
      if (emailField && !validateEmail(emailField.value)) {
        errors.push('Please provide a valid email address.');
      }

      if (errors.length) {
        event.preventDefault();
        if (feedback) {
          feedback.classList.add('form-feedback--error');
          feedback.classList.remove('form-feedback--success');
          feedback.textContent = errors.join(' ');
        }
      }
    });
  }

  function initGalleryLightbox() {
    const gallery = document.querySelector('[data-gallery]');
    const lightbox = document.querySelector('#lightbox');
    const lightboxImg = lightbox?.querySelector('img');
    const closeBtn = lightbox?.querySelector('button');

    if (!gallery || !lightbox || !lightboxImg || !closeBtn) return;

    gallery.addEventListener('click', (event) => {
      const target = event.target;
      if (!(target instanceof HTMLImageElement)) return;
      lightboxImg.src = target.dataset.large ?? target.src;
      lightbox.setAttribute('aria-hidden', 'false');
      closeBtn.focus();
    });

    closeBtn.addEventListener('click', () => {
      lightbox.setAttribute('aria-hidden', 'true');
    });

    lightbox.addEventListener('click', (event) => {
      if (event.target === lightbox) {
        lightbox.setAttribute('aria-hidden', 'true');
      }
    });

    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') {
        lightbox?.setAttribute('aria-hidden', 'true');
      }
    });
  }

  function renderInstagramPreview() {
    const container = document.querySelector('#insta-grid');
    if (!container) return;

    const placeholderPosts = [
      { id: 1, caption: 'Morning sourdough just cooled', image: 'https://images.unsplash.com/photo-1549933846-9149e5e7f61c?auto=format&fit=crop&w=400&q=80' },
      { id: 2, caption: 'Seasonal fruit tarts', image: 'https://images.unsplash.com/photo-1432139509613-5c4255815697?auto=format&fit=crop&w=400&q=80' },
      { id: 3, caption: 'Cocoa-dusted croissants', image: 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=400&q=80' },
      { id: 4, caption: 'House-made jams', image: 'https://images.unsplash.com/photo-1502740479091-635887520276?auto=format&fit=crop&w=400&q=80' }
    ];

    placeholderPosts.forEach((post) => {
      const article = document.createElement('article');
      article.className = 'insta-card card';
      article.innerHTML = `
        <figure>
          <img src="${post.image}" alt="${post.caption}" loading="lazy">
          <figcaption>${post.caption}</figcaption>
        </figure>
        <a class="btn btn--secondary" href="https://instagram.com" target="_blank" rel="noopener">View on Instagram</a>
      `;
      container.appendChild(article);
    });
  }

  function validateEmail(value) {
    return /^[\\w-.]+@([\\w-]+\\.)+[\\w-]{2,}$/.test(value.trim());
  }
})();

