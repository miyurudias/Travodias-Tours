/* ──────────────────────────────────────────────────────────────────────────
   TRAVODIAS TOURS & TRAVELS — PAST EXPERIENCES GALLERY SYSTEM (WITH LIGHTBOX)
   ────────────────────────────────────────────────────────────────────────── */

document.addEventListener('DOMContentLoaded', () => {
  fetchMomentsAndInit();
});

function fetchMomentsAndInit() {
  const grid = document.querySelector('.gallery-grid');
  if (!grid) {
    initGalleryFilters();
    initLightbox();
    initViewSwitcher();
    initPagination();
    return;
  }
  
  fetch('api/moments.php')
    .then(res => {
      if (!res.ok) throw new Error('API response error');
      return res.json();
    })
    .then(data => {
      if (data && Array.isArray(data) && data.length > 0) {
        // Build dynamic tabs
        const filterContainer = document.querySelector('.gallery-filter-wrap');
        if (filterContainer) {
          const categories = ['all', ...new Set(data.map(mom => mom.category))];
          
          const categoryNames = {
            'all': 'All Moments',
            'highlands': 'Highlands',
            'culture': 'Culture',
            'coast': 'Coast & Wilds'
          };
          
          filterContainer.innerHTML = '';
          categories.forEach(cat => {
            if (!cat) return;
            const btn = document.createElement('button');
            btn.className = `gallery-filter-btn ${cat === 'all' ? 'active' : ''}`;
            btn.dataset.filter = cat;
            btn.textContent = categoryNames[cat.toLowerCase()] || cat.charAt(0).toUpperCase() + cat.slice(1);
            filterContainer.appendChild(btn);
          });
        }

        grid.innerHTML = '';
        data.forEach(mom => {
          const card = document.createElement('div');
          card.className = 'gallery-card';
          card.dataset.category = mom.category;
          
          card.innerHTML = `
            <div class="gallery-img-wrap">
              <img class="gallery-img" src="${mom.image_path}" alt="Traveler ${mom.title}" loading="lazy">
            </div>
            <span class="gallery-tag"><i class="fa-solid ${mom.tag_icon}"></i> ${mom.tag}</span>
            <h4 class="gallery-title">${mom.title}</h4>
            <p class="gallery-quote">"${mom.quote}"</p>
            <div class="gallery-user-bar">
              <div class="gallery-avatar">${mom.user_avatar}</div>
              <div class="gallery-user-info">
                <h5>${mom.user_name}</h5>
                <span>${mom.user_location}</span>
              </div>
            </div>
          `;
          grid.appendChild(card);
        });
      }
    })
    .catch(err => console.warn('Could not load moments from DB, using fallback local HTML cards.', err))
    .finally(() => {
      initGalleryFilters();
      initLightbox();
      initViewSwitcher();
      initPagination();
    });
}

let activeFilteredCards = [];
let currentLightboxIndex = 0;
const itemsPerPage = 6;
let currentPage = 1;

function initGalleryFilters() {
  const filterBtns = document.querySelectorAll('.gallery-filter-btn');
  const cards = document.querySelectorAll('.gallery-card');

  if (filterBtns.length === 0 || cards.length === 0) return;

  function applyFilter(filter) {
    activeFilteredCards = [];
    cards.forEach(card => {
      const cat = card.dataset.category || '';
      
      if (filter === 'all' || cat === filter) {
        activeFilteredCards.push(card);
      } else {
        card.style.display = 'none';
      }
    });

    goToPage(1);
  }

  filterBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      const filter = btn.dataset.filter;
      filterBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      applyFilter(filter);
    });
  });

  // Run initial filter (All)
  applyFilter('all');
}

function initLightbox() {
  const lightbox = document.getElementById('gallery-lightbox');
  const cards = document.querySelectorAll('.gallery-card');
  
  if (!lightbox || cards.length === 0) return;

  const closeBtn = lightbox.querySelector('.lightbox-close');
  const prevBtn = lightbox.querySelector('.lightbox-prev');
  const nextBtn = lightbox.querySelector('.lightbox-next');
  
  const lightboxImg = document.getElementById('lightbox-img');
  const lightboxTag = document.getElementById('lightbox-tag');
  const lightboxTitle = document.getElementById('lightbox-title');
  const lightboxQuote = document.getElementById('lightbox-quote');
  const lightboxUser = document.getElementById('lightbox-user');

  function openLightbox(cardElement) {
    // Find index of this card within the currently active/filtered cards list
    const activeIndex = activeFilteredCards.indexOf(cardElement);
    if (activeIndex === -1) return;
    
    currentLightboxIndex = activeIndex;
    updateLightboxContent();
    lightbox.classList.add('active');
    document.body.style.overflow = 'hidden'; // lock scroll
  }

  function closeLightbox() {
    lightbox.classList.remove('active');
    document.body.style.overflow = ''; // restore scroll
  }

  function updateLightboxContent() {
    const card = activeFilteredCards[currentLightboxIndex];
    if (!card) return;

    const img = card.querySelector('.gallery-img');
    const tag = card.querySelector('.gallery-tag');
    const title = card.querySelector('.gallery-title');
    const quote = card.querySelector('.gallery-quote');
    const userBar = card.querySelector('.gallery-user-bar');

    if (lightboxImg && img) lightboxImg.src = img.src;
    if (lightboxTag && tag) lightboxTag.innerHTML = tag.innerHTML;
    if (lightboxTitle && title) lightboxTitle.textContent = title.textContent;
    if (lightboxQuote && quote) lightboxQuote.textContent = quote.textContent;
    if (lightboxUser && userBar) lightboxUser.innerHTML = userBar.innerHTML;

    // Toggle navigation arrows visibility depending on count
    if (prevBtn && nextBtn) {
      prevBtn.style.display = activeFilteredCards.length <= 1 ? 'none' : 'flex';
      nextBtn.style.display = activeFilteredCards.length <= 1 ? 'none' : 'flex';
    }
  }

  function navigateLightbox(direction) {
    if (activeFilteredCards.length <= 1) return;

    currentLightboxIndex = (currentLightboxIndex + direction + activeFilteredCards.length) % activeFilteredCards.length;
    
    // Smooth transition between slides using GSAP if loaded
    if (typeof gsap !== 'undefined') {
      const content = lightbox.querySelector('.lightbox-content');
      gsap.fromTo(content, 
        { opacity: 0.8, scale: 0.98 }, 
        { opacity: 1, scale: 1, duration: 0.35, ease: 'power2.out' }
      );
    }
    updateLightboxContent();
  }

  // Click on cards should open lightbox
  cards.forEach(card => {
    // Clicking either the image wrapper or the main body of the card opens it
    const clickArea = card.querySelector('.gallery-img-wrap') || card;
    clickArea.style.cursor = 'pointer';
    clickArea.addEventListener('click', (e) => {
      e.stopPropagation();
      openLightbox(card);
    });
  });

  // Navigation handlers
  if (closeBtn) closeBtn.addEventListener('click', closeLightbox);
  if (prevBtn) prevBtn.addEventListener('click', () => navigateLightbox(-1));
  if (nextBtn) nextBtn.addEventListener('click', () => navigateLightbox(1));

  // Close on backdrop click
  lightbox.addEventListener('click', (e) => {
    if (e.target === lightbox) {
      closeLightbox();
    }
  });

  // Keyboard navigation
  document.addEventListener('keydown', (e) => {
    if (!lightbox.classList.contains('active')) return;
    
    if (e.key === 'Escape') closeLightbox();
    if (e.key === 'ArrowLeft') navigateLightbox(-1);
    if (e.key === 'ArrowRight') navigateLightbox(1);
  });

  // Touch Swipe Support
  let touchStartX = 0;
  let touchEndX = 0;
  
  lightbox.addEventListener('touchstart', (e) => {
    touchStartX = e.changedTouches[0].screenX;
  }, { passive: true });
  
  lightbox.addEventListener('touchend', (e) => {
    touchEndX = e.changedTouches[0].screenX;
    handleSwipe();
  }, { passive: true });
  
  function handleSwipe() {
    const swipeThreshold = 50; // min distance in px
    if (touchStartX - touchEndX > swipeThreshold) {
      // Swiped Left -> Next Image
      navigateLightbox(1);
    } else if (touchEndX - touchStartX > swipeThreshold) {
      // Swiped Right -> Prev Image
      navigateLightbox(-1);
    }
  }
}

function initViewSwitcher() {
  const viewBtns = document.querySelectorAll('.gallery-view-switcher .view-btn');
  const grid = document.querySelector('.gallery-grid');
  
  if (!viewBtns.length || !grid) return;

  function switchView(viewName) {
    // Remove all view classes
    grid.classList.remove('view-scrapbook', 'view-grid', 'view-minimal', 'view-list');
    // Add the selected view class
    grid.classList.add(`view-${viewName}`);
    
    // Update active button state
    viewBtns.forEach(btn => {
      if (btn.dataset.view === viewName) {
        btn.classList.add('active');
      } else {
        btn.classList.remove('active');
      }
    });

    // Save user preference
    localStorage.setItem('gallery-view', viewName);

    // Refresh animations for cards
    if (typeof gsap !== 'undefined') {
      const startIndex = (currentPage - 1) * itemsPerPage;
      const endIndex = startIndex + itemsPerPage;
      const visibleCards = activeFilteredCards.slice(startIndex, endIndex);
      gsap.fromTo(visibleCards, 
        { opacity: 0, y: 15 }, 
        { opacity: 1, y: 0, duration: 0.4, stagger: 0.04, ease: 'power2.out', overwrite: 'auto' }
      );
    }
  }

  // Set initial view from localStorage or default to scrapbook
  const savedView = localStorage.getItem('gallery-view') || 'scrapbook';
  switchView(savedView);

  // Add click event listeners
  viewBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      const viewName = btn.dataset.view;
      switchView(viewName);
    });
  });
}

function goToPage(page) {
  currentPage = page;

  const startIndex = (currentPage - 1) * itemsPerPage;
  const endIndex = startIndex + itemsPerPage;

  activeFilteredCards.forEach((card, index) => {
    if (index >= startIndex && index < endIndex) {
      card.style.display = '';
    } else {
      card.style.display = 'none';
    }
  });

  // Re-run entrance animation for the newly shown cards
  if (typeof gsap !== 'undefined') {
    const visibleCards = activeFilteredCards.slice(startIndex, endIndex);
    gsap.fromTo(visibleCards, 
      { opacity: 0, y: 15 }, 
      { opacity: 1, y: 0, duration: 0.4, stagger: 0.04, ease: 'power2.out', overwrite: 'auto' }
    );
  }

  // Update numbers and button states
  renderPaginationControls();
}

function renderPaginationControls() {
  const container = document.querySelector('.gallery-pagination');
  if (!container) return;

  const prevBtn = container.querySelector('.prev-btn');
  const nextBtn = container.querySelector('.next-btn');
  const numbersContainer = container.querySelector('.pag-numbers');

  const totalPages = Math.ceil(activeFilteredCards.length / itemsPerPage);

  if (totalPages <= 1) {
    container.style.display = 'none';
    return;
  } else {
    container.style.display = 'flex';
  }

  if (prevBtn) prevBtn.disabled = currentPage === 1;
  if (nextBtn) nextBtn.disabled = currentPage === totalPages;

  if (numbersContainer) {
    numbersContainer.innerHTML = '';
    for (let i = 1; i <= totalPages; i++) {
      const btn = document.createElement('button');
      btn.className = `pag-num ${i === currentPage ? 'active' : ''}`;
      btn.textContent = i;
      btn.addEventListener('click', () => {
        goToPage(i);
        
        // Scroll smoothly to top of gallery section
        const gallerySection = document.querySelector('.gallery-controls-bar');
        if (gallerySection) {
          gallerySection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      });
      numbersContainer.appendChild(btn);
    }
  }
}

function initPagination() {
  const container = document.querySelector('.gallery-pagination');
  if (!container) return;

  const prevBtn = container.querySelector('.prev-btn');
  const nextBtn = container.querySelector('.next-btn');

  if (prevBtn) {
    prevBtn.addEventListener('click', () => {
      if (currentPage > 1) {
        goToPage(currentPage - 1);
        const gallerySection = document.querySelector('.gallery-controls-bar');
        if (gallerySection) {
          gallerySection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      }
    });
  }

  if (nextBtn) {
    nextBtn.addEventListener('click', () => {
      const totalPages = Math.ceil(activeFilteredCards.length / itemsPerPage);
      if (currentPage < totalPages) {
        goToPage(currentPage + 1);
        const gallerySection = document.querySelector('.gallery-controls-bar');
        if (gallerySection) {
          gallerySection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      }
    });
  }
}
