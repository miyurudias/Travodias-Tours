/* ──────────────────────────────────────────────────────────────────────────
   TRAVODIAS TOURS & TRAVELS — DESTINATIONS FILTERING & PAGINATION SYSTEM
   ────────────────────────────────────────────────────────────────────────── */

document.addEventListener('DOMContentLoaded', () => {
  fetchDestinationsAndInit();
});

function fetchDestinationsAndInit() {
  const grid = document.querySelector('.destinations-detail-grid');
  if (!grid) {
    initDestinationsController();
    return;
  }
  
  fetch('api/destinations.php')
    .then(res => {
      if (!res.ok) throw new Error('API response error');
      return res.json();
    })
    .then(data => {
      if (data && Array.isArray(data) && data.length > 0) {
        // Build dynamic tabs
        const tabContainer = document.querySelector('.destination-tabs');
        if (tabContainer) {
          const categories = ['all', ...new Set(data.map(d => d.category))];
          
          const categoryIcons = {
            'all': 'fa-globe',
            'heritage': 'fa-gopuram',
            'highlands': 'fa-leaf',
            'safari': 'fa-paw',
            'beaches': 'fa-umbrella-beach',
            'culture': 'fa-landmark',
            'coast': 'fa-water'
          };
          const categoryNames = {
            'all': 'All Attractions',
            'heritage': 'Heritage',
            'highlands': 'Highlands & Tea',
            'safari': 'Safaris & Nature',
            'beaches': 'Beaches',
            'culture': 'Culture',
            'coast': 'Coast & Wilds'
          };

          tabContainer.innerHTML = '';
          categories.forEach(cat => {
            if (!cat) return;
            const btn = document.createElement('button');
            btn.className = `dest-tab-btn ${cat === 'all' ? 'active' : ''}`;
            btn.dataset.filter = cat;
            
            const icon = categoryIcons[cat.toLowerCase()] || 'fa-star';
            const name = categoryNames[cat.toLowerCase()] || cat.charAt(0).toUpperCase() + cat.slice(1);
            
            btn.innerHTML = `<i class="fa-solid ${icon}"></i> ${name}`;
            tabContainer.appendChild(btn);
          });
        }

        grid.innerHTML = '';
        data.forEach(dest => {
          const row = document.createElement('div');
          row.className = 'dest-detail-row';
          row.id = dest.slug;
          row.dataset.category = dest.category;
          
          row.innerHTML = `
            <div class="dest-detail-img-wrap">
              <img class="dest-detail-img" src="${dest.image_path}" alt="${dest.title}" loading="lazy">
            </div>
            <div class="dest-detail-info">
              <span class="dest-detail-region"><i class="fa-solid fa-location-dot"></i> ${dest.region}</span>
              <h3 class="dest-detail-name">${dest.title}</h3>
              <p class="dest-detail-desc">${dest.description}</p>
              <div class="dest-detail-humor">
                <strong><i class="fa-solid fa-book-open"></i> HANDBOOK NOTE &mdash; ${dest.handbook_title}</strong> ${dest.handbook_content}
              </div>
              <a href="contact.php?interest=${encodeURIComponent(dest.title)}&amp;request=Let%27s+plan+an+excursion+to+${encodeURIComponent(dest.title)}!" class="btn btn-gold" style="align-self: flex-start; margin-top: 14px;">Inquire Excursion <i class="fa-solid fa-chevron-right"></i></a>
            </div>
          `;
          grid.appendChild(row);
        });
      }
    })
    .catch(err => console.warn('Could not load destinations from DB, using fallback local HTML list.', err))
    .finally(() => {
      grid.querySelectorAll('.dest-detail-row').forEach(row => {
        if (!Object.hasOwn(tripStops.names, row.id)) return;
        const actions = document.createElement('div');
        actions.className = 'stop-actions';
        const toggle = document.createElement('button');
        toggle.type = 'button';
        const review = document.createElement('a');
        review.href = 'index.php#build';
        review.textContent = 'Review route →';
        function refresh() {
          const saved = tripStops.ids.includes(row.id);
          toggle.setAttribute('aria-pressed', saved);
          toggle.textContent = saved ? '✓ On my route · Remove' : '+ Add to my route';
        }
        toggle.onclick = () => {
          const ids = tripStops.ids;
          tripStops.set(ids.includes(row.id) ? ids.filter(id => id !== row.id) : [...ids,row.id]);
          refresh();
        };
        refresh();
        actions.append(toggle, review);
        row.querySelector('.dest-detail-info').append(actions);
      });
      initDestinationsController();
    });
}

function initDestinationsController() {
  const tabs = document.querySelectorAll('.dest-tab-btn');
  const rows = Array.from(document.querySelectorAll('.dest-detail-row'));
  const paginationContainer = document.querySelector('.pagination-container');
  const pagNumbersContainer = document.querySelector('.pag-numbers');
  const prevBtn = document.querySelector('.prev-btn');
  const nextBtn = document.querySelector('.next-btn');
  
  if (rows.length === 0) return;

  const ITEMS_PER_PAGE = 3;
  let currentFilter = 'all';
  let currentPage = 1;

  function getFilteredRows() {
    if (currentFilter === 'all') {
      return rows;
    }
    return rows.filter(row => row.dataset.category === currentFilter);
  }

  function updateDisplay() {
    const filteredRows = getFilteredRows();
    const totalPages = Math.ceil(filteredRows.length / ITEMS_PER_PAGE);

    // Ensure currentPage is within bounds
    if (currentPage > totalPages && totalPages > 0) {
      currentPage = totalPages;
    }
    if (currentPage < 1) {
      currentPage = 1;
    }

    // Determine start and end index for the current page
    const startIndex = (currentPage - 1) * ITEMS_PER_PAGE;
    const endIndex = startIndex + ITEMS_PER_PAGE;

    // Hide all rows
    rows.forEach(row => {
      row.style.display = 'none';
      row.style.opacity = '0';
    });

    const rowsToShow = filteredRows.slice(startIndex, endIndex);
    rowsToShow.forEach((row, index) => {
      row.style.display = 'grid';
      // Animate fade-in and slide-up for newly shown items
      gsap.fromTo(row, 
        { opacity: 0, y: 30 }, 
        { opacity: 1, y: 0, duration: 0.5, delay: index * 0.1, ease: 'power3.out', clearProps: 'transform' }
      );
    });

    // Render pagination controls
    renderPagination(totalPages);

    // Refresh ScrollTrigger if active
    if (typeof ScrollTrigger !== 'undefined') {
      ScrollTrigger.refresh();
    }
  }

  function renderPagination(totalPages) {
    if (!paginationContainer) return;

    // If there is only 1 page or no items, hide the pagination container
    if (totalPages <= 1) {
      paginationContainer.style.display = 'none';
      return;
    } else {
      paginationContainer.style.display = 'flex';
    }

    // Update prev/next button states
    prevBtn.disabled = currentPage === 1;
    nextBtn.disabled = currentPage === totalPages;

    // Clear previous numbers
    pagNumbersContainer.innerHTML = '';

    // Create page buttons
    for (let i = 1; i <= totalPages; i++) {
      const pageBtn = document.createElement('button');
      pageBtn.className = `pag-num ${i === currentPage ? 'active' : ''}`;
      pageBtn.textContent = i;
      pageBtn.setAttribute('aria-label', `Go to page ${i}`);
      
      pageBtn.addEventListener('click', () => {
        if (currentPage !== i) {
          currentPage = i;
          updateDisplay();
          scrollToGridTop();
        }
      });
      pagNumbersContainer.appendChild(pageBtn);
    }
  }

  function scrollToGridTop() {
    const grid = document.querySelector('.destination-tabs');
    if (grid) {
      const offset = 100; // navigation bar height offset
      const bodyRect = document.body.getBoundingClientRect().top;
      const elementRect = grid.getBoundingClientRect().top;
      const elementPosition = elementRect - bodyRect;
      const offsetPosition = elementPosition - offset;

      window.scrollTo({
        top: offsetPosition,
        behavior: 'smooth'
      });
    }
  }

  // Hook up prev/next event listeners
  if (prevBtn) {
    prevBtn.addEventListener('click', () => {
      if (currentPage > 1) {
        currentPage--;
        updateDisplay();
        scrollToGridTop();
      }
    });
  }

  if (nextBtn) {
    nextBtn.addEventListener('click', () => {
      const filteredRows = getFilteredRows();
      const totalPages = Math.ceil(filteredRows.length / ITEMS_PER_PAGE);
      if (currentPage < totalPages) {
        currentPage++;
        updateDisplay();
        scrollToGridTop();
      }
    });
  }

  // Hook up filter tab buttons
  tabs.forEach(tab => {
    tab.addEventListener('click', () => {
      const filter = tab.dataset.filter;
      
      // Update active tab styling
      tabs.forEach(t => t.classList.remove('active'));
      tab.classList.add('active');

      if (currentFilter !== filter) {
        currentFilter = filter;
        currentPage = 1; // reset to first page when filter changes
        updateDisplay();
      }
    });
  });

  function openLinkedDestination() {
    if (/^#galle$/i.test(location.hash)) history.replaceState(history.state, '', '#downsouth');
    const row = document.getElementById(location.hash.slice(1));
    const index = getFilteredRows().indexOf(row);
    if (index >= 0) currentPage = Math.floor(index / ITEMS_PER_PAGE) + 1;
    updateDisplay();
    if (index >= 0) requestAnimationFrame(() => row.scrollIntoView());
  }
  window.addEventListener("hashchange", openLinkedDestination);
  openLinkedDestination();
}
