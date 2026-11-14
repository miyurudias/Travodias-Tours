/* ──────────────────────────────────────────────────────────────────────────
   TRAVODIAS TOURS & TRAVELS — GUEST TESTIMONIALS SLIDER (SEAMLESS LOOP)
   ────────────────────────────────────────────────────────────────────────── */

document.addEventListener('DOMContentLoaded', () => {
  fetchTestimonialsAndInit();
});

function fetchTestimonialsAndInit() {
  const track = document.getElementById('testimonials-track');
  if (!track) {
    initTestimonials();
    return;
  }
  
  fetch('api/testimonials.php')
    .then(res => {
      if (!res.ok) throw new Error('API response error');
      return res.json();
    })
    .then(data => {
      if (data && Array.isArray(data) && data.length > 0) {
        track.innerHTML = '';
        data.forEach(t => {
          const card = document.createElement('div');
          card.className = 'testimonial-card';
          
          const rating = parseInt(t.rating) || 5;
          const stars = '★'.repeat(rating) + '☆'.repeat(5 - rating);
          
          card.innerHTML = `
            <div class="stars-rating">${stars}</div>
            <p class="testimonial-text">"${t.review_text}"</p>
            <div class="client-profile">
              <div class="client-avatar-flag">${t.user_avatar}</div>
              <div>
                <h4 class="client-info-name">${t.user_name}</h4>
                <span class="client-info-location">${t.user_role}</span>
              </div>
            </div>
          `;
          track.appendChild(card);
        });
      }
    })
    .catch(err => console.warn('Could not load testimonials from DB, using fallback local reviews slider.', err))
    .finally(() => {
      initTestimonials();
    });
}

function initTestimonials() {
  const track = document.getElementById('testimonials-track');
  const paginationContainer = document.querySelector('.slider-pagination');
  
  if (!track || !paginationContainer) return;
  
  const originalCards = Array.from(track.querySelectorAll('.testimonial-card'));
  if (originalCards.length === 0) return;

  // Assign original indices for pagination mapping
  originalCards.forEach((card, idx) => {
    card.setAttribute('data-original-idx', idx);
  });

  // Testimonials Carousel Configuration
  let autoTimer = null;
  const slideInterval = 4000; // 4 seconds autoplay
  let isTransitioning = false;
  const gap = 30; // 30px gap in CSS

  // 1-card offset initialization: Move the last card to the beginning
  const lastCard = track.lastElementChild;
  track.insertBefore(lastCard, track.firstElementChild);

  function getCardWidth() {
    const card = track.querySelector('.testimonial-card');
    return card ? card.getBoundingClientRect().width : 0;
  }

  function getShiftAmount() {
    return getCardWidth() + gap;
  }

  // Set initial position shifted by 1 card
  function resetPosition() {
    track.style.transition = 'none';
    track.style.transform = `translateX(-${getShiftAmount()}px)`;
  }
  resetPosition();

  function rebuildPagination() {
    paginationContainer.innerHTML = '';
    originalCards.forEach((_, i) => {
      const dot = document.createElement('div');
      dot.className = `pagination-dot${i === 0 ? ' active' : ''}`;
      dot.dataset.idx = i;
      paginationContainer.appendChild(dot);
      
      dot.addEventListener('click', () => {
        if (isTransitioning) return;
        slideToCard(i);
        resetAutoTimer();
      });
    });
  }

  function updateActiveDot() {
    // The active visible card is the second card in the DOM tree (index 1)
    const activeCard = track.children[1];
    if (!activeCard) return;
    const activeIdx = parseInt(activeCard.getAttribute('data-original-idx'));
    const dots = paginationContainer.querySelectorAll('.pagination-dot');
    dots.forEach((dot, idx) => {
      dot.classList.toggle('active', idx === activeIdx);
    });
  }

  function slideNext() {
    if (isTransitioning) return;
    isTransitioning = true;

    const shift = getShiftAmount();
    track.style.transition = 'transform 0.6s cubic-bezier(0.16, 1, 0.3, 1)';
    track.style.transform = `translateX(-${shift * 2}px)`;

    track.addEventListener('transitionend', () => {
      track.style.transition = 'none';
      // Move the first card (which was hidden on the left) to the end
      const firstCard = track.firstElementChild;
      track.appendChild(firstCard);
      // Reset transform back to 1-card offset
      track.style.transform = `translateX(-${shift}px)`;
      isTransitioning = false;
      updateActiveDot();
    }, { once: true });
  }

  function slidePrev() {
    if (isTransitioning) return;
    isTransitioning = true;

    const shift = getShiftAmount();
    track.style.transition = 'transform 0.6s cubic-bezier(0.16, 1, 0.3, 1)';
    track.style.transform = 'translateX(0px)';

    track.addEventListener('transitionend', () => {
      track.style.transition = 'none';
      // Move the last card to the beginning
      const lastCard = track.lastElementChild;
      track.insertBefore(lastCard, track.firstElementChild);
      // Reset transform back to 1-card offset
      track.style.transform = `translateX(-${shift}px)`;
      isTransitioning = false;
      updateActiveDot();
    }, { once: true });
  }

  function slideToCard(targetOriginalIdx) {
    const activeCard = track.children[1];
    if (!activeCard) return;
    const currentIdx = parseInt(activeCard.getAttribute('data-original-idx'));
    if (currentIdx === targetOriginalIdx) return;

    // Find target card inside current track children
    const children = Array.from(track.children);
    const targetIdxInDOM = children.findIndex(c => parseInt(c.getAttribute('data-original-idx')) === targetOriginalIdx);
    if (targetIdxInDOM === -1) return;

    isTransitioning = true;
    const shift = getShiftAmount();
    
    // We animate the transform based on target position relative to current active position (index 1)
    track.style.transition = 'transform 0.7s cubic-bezier(0.16, 1, 0.3, 1)';
    track.style.transform = `translateX(-${targetIdxInDOM * shift}px)`;

    track.addEventListener('transitionend', () => {
      track.style.transition = 'none';
      // Rearrange the DOM tree so target card is at index 1
      const updatedChildren = Array.from(track.children);
      // Move elements preceding targetIdxInDOM - 1 to the end
      const elementsToMove = targetIdxInDOM - 1;
      if (elementsToMove > 0) {
        for (let i = 0; i < elementsToMove; i++) {
          track.appendChild(updatedChildren[i]);
        }
      } else if (elementsToMove < 0) {
        // Target is at index 0 (the left hidden card), so move the last card to the beginning
        const last = track.lastElementChild;
        track.insertBefore(last, track.firstElementChild);
      }
      
      track.style.transform = `translateX(-${shift}px)`;
      isTransitioning = false;
      updateActiveDot();
    }, { once: true });
  }

  /* Autoplay functions */
  function startAutoTimer() {
    autoTimer = setInterval(slideNext, slideInterval);
  }

  function resetAutoTimer() {
    clearInterval(autoTimer);
    startAutoTimer();
  }

  // Initialize pagination & slider layout
  rebuildPagination();
  startAutoTimer();
  updateActiveDot();

  // Pause on hover
  const sliderWrapper = track.closest('.testimonials-track-wrapper') || track.parentElement;
  sliderWrapper.addEventListener('mouseenter', () => clearInterval(autoTimer));
  sliderWrapper.addEventListener('mouseleave', startAutoTimer);

  /* Touch Swiping & Pointer Dragging Interaction */
  let startX = 0;
  let currentX = 0;
  let isDragging = false;
  let startTransform = 0;

  // Support pointer events for touch & drag
  track.style.touchAction = 'pan-y'; // let standard browser vertical scrolls pass through
  
  track.addEventListener('pointerdown', (e) => {
    if (isTransitioning) return;
    isDragging = true;
    startX = e.clientX;
    track.style.transition = 'none';
    clearInterval(autoTimer);
    
    // Get current transform value
    const style = window.getComputedStyle(track);
    const matrix = new (window.DOMMatrix || window.WebKitCSSMatrix)(style.transform);
    startTransform = matrix.m41;
    
    track.setPointerCapture(e.pointerId);
  });

  track.addEventListener('pointermove', (e) => {
    if (!isDragging) return;
    currentX = e.clientX;
    const diff = currentX - startX;
    track.style.transform = `translateX(${startTransform + diff}px)`;
  });

  track.addEventListener('pointerup', (e) => {
    if (!isDragging) return;
    isDragging = false;
    track.releasePointerCapture(e.pointerId);

    const diff = e.clientX - startX;
    const threshold = 65; // swipe threshold pixels
    
    if (diff < -threshold) {
      slideNext();
    } else if (diff > threshold) {
      slidePrev();
    } else {
      // Bounce back to original position
      track.style.transition = 'transform 0.4s cubic-bezier(0.16, 1, 0.3, 1)';
      track.style.transform = `translateX(-${getShiftAmount()}px)`;
    }
    startAutoTimer();
  });

  track.addEventListener('pointercancel', () => {
    if (!isDragging) return;
    isDragging = false;
    track.style.transition = 'transform 0.4s cubic-bezier(0.16, 1, 0.3, 1)';
    track.style.transform = `translateX(-${getShiftAmount()}px)`;
    startAutoTimer();
  });

  // Re-build layout dynamically on resize
  let resizeTimeout;
  window.addEventListener('resize', () => {
    clearTimeout(resizeTimeout);
    resizeTimeout = setTimeout(() => {
      resetPosition();
      rebuildPagination();
      updateActiveDot();
    }, 150);
  });
}
