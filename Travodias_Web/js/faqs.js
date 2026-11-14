/* ──────────────────────────────────────────────────────────────────────────
   TRAVODIAS TOURS & TRAVELS — FAQS ACCORDION, CULTURAL CARDS & PACKING ENGINE
   ────────────────────────────────────────────────────────────────────────── */

document.addEventListener('DOMContentLoaded', () => {
  fetchFaqsAndInit();
  initCulturalInsights();
  initChecklist();
});

function fetchFaqsAndInit() {
  const layout = document.querySelector('.faq-layout');
  if (!layout) {
    initFaqs();
    return;
  }
  
  fetch('api/faqs.php')
    .then(res => {
      if (!res.ok) throw new Error('API response error');
      return res.json();
    })
    .then(data => {
      if (data && Array.isArray(data) && data.length > 0) {
        layout.innerHTML = '';
        data.forEach(faq => {
          const item = document.createElement('div');
          item.className = 'faq-item';
          
          item.innerHTML = `
            <button class="faq-trigger">${faq.question} <i class="fa-solid fa-plus"></i></button>
            <div class="faq-content">
              <div class="faq-inner">
                ${faq.answer}
              </div>
            </div>
          `;
          layout.appendChild(item);
        });
      }
    })
    .catch(err => console.warn('Could not load FAQs from DB, using fallback local HTML accordion.', err))
    .finally(() => {
      initFaqs();
    });
}

// ═══════════════════ FAQ ACCORDION ENGINE ═══════════════════
function initFaqs() {
  const faqItems = document.querySelectorAll('.faq-item');
  const searchInput = document.getElementById('faq-search');
  const clearBtn = document.getElementById('faq-search-clear');
  
  if (faqItems.length === 0) return;

  // Accordion toggle handler
  faqItems.forEach(item => {
    const trigger = item.querySelector('.faq-trigger');
    const content = item.querySelector('.faq-content');
    
    if (trigger && content) {
      trigger.addEventListener('click', () => {
        const isOpen = item.classList.contains('open');
        
        faqItems.forEach(other => {
          other.classList.remove('open');
          other.querySelector('.faq-content').style.maxHeight = null;
        });

        if (!isOpen) {
          item.classList.add('open');
          content.style.maxHeight = content.scrollHeight + "px";
        }
      });
    }
  });

  // Real-time fuzzy keyword search filtering
  if (searchInput) {
    searchInput.addEventListener('input', () => {
      const query = searchInput.value.toLowerCase().trim();
      
      if (clearBtn) {
        clearBtn.style.display = query.length > 0 ? 'flex' : 'none';
      }

      faqItems.forEach(item => {
        const trigger = item.querySelector('.faq-trigger');
        const content = item.querySelector('.faq-content');
        const text = item.textContent.toLowerCase();
        
        if (text.includes(query)) {
          item.style.display = 'block';
          
          // Auto-expand card if the query matches and is longer than 2 characters
          if (query.length > 2) {
            item.classList.add('open');
            if (content) {
              content.style.maxHeight = content.scrollHeight + "px";
            }
          } else {
            // Restore collapsed state if search is cleared/shortened
            item.classList.remove('open');
            if (content) {
              content.style.maxHeight = null;
            }
          }
        } else {
          item.style.display = 'none';
          item.classList.remove('open');
          if (content) {
            content.style.maxHeight = null;
          }
        }
      });
    });

    if (clearBtn) {
      clearBtn.addEventListener('click', () => {
        searchInput.value = '';
        searchInput.dispatchEvent(new Event('input'));
        searchInput.focus();
      });
    }
  }
}

// ═══════════════════ CULTURAL INSIGHT FLIP CARDS ═══════════════════
function initCulturalInsights() {
  const cultureCards = document.querySelectorAll('.culture-card');
  
  cultureCards.forEach(card => {
    const readMoreBtn = card.querySelector('.btn-read-more');
    const closeBtn = card.querySelector('.btn-card-close');
    const wagglePlayBtn = card.querySelector('.btn-waggle-play');
    const headBobble = card.querySelector('.head-bobble');
    
    if (readMoreBtn) {
      readMoreBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        card.classList.add('flipped');
      });
    }
    
    if (closeBtn) {
      closeBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        card.classList.remove('flipped');
      });
    }
    
    // Toggle on card click, ignoring buttons
    card.addEventListener('click', (e) => {
      if (e.target.closest('button') || e.target.closest('input')) return;
      card.classList.toggle('flipped');
    });
    
    // Simulate head waggle animation (flips card back to front first!)
    if (wagglePlayBtn && headBobble) {
      wagglePlayBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        
        // 1. Flip card back to front
        card.classList.remove('flipped');
        
        // 2. Wait for flip animation (400ms) before starting head waggle
        setTimeout(() => {
          headBobble.classList.add('waggle-animating');
          
          // 3. Keep waggling for 3 seconds
          setTimeout(() => {
            headBobble.classList.remove('waggle-animating');
          }, 3000);
        }, 400);
      });
    }
  });
}

// Helper to build column HTML for standalone checklist downloads
function buildColumnHTML(columnName, checkedIds) {
  const card = document.querySelector(`.checklist-grid .checklist-card[data-column="${columnName}"]`);
  if (!card) return '';
  const lis = card.querySelectorAll('.checklist-items li');
  let html = '';
  lis.forEach(li => {
    const cb = li.querySelector('.checklist-cb');
    if (!cb) return;
    const id = cb.getAttribute('data-id');
    const labelSpan = li.querySelector('.chk-label span').textContent.trim();
    const categories = li.getAttribute('data-categories');
    const isChecked = checkedIds.includes(id) ? 'checked' : '';
    html += `
            <li data-categories="${categories}">
              <label class="chk-label">
                <input type="checkbox" class="checklist-cb" data-id="${id}" ${isChecked}>
                <span>${labelSpan}</span>
              </label>
            </li>`;
  });
  return html;
}

// ═══════════════════ SMART CHECKLIST ENGINE ═══════════════════
function initChecklist() {
  const checklistCbs = document.querySelectorAll('.checklist-cb:not(.custom-cb)');
  const customItemsContainer = document.getElementById('custom-checklist-items');
  const addCustomItemForm = document.getElementById('add-custom-item-form');
  const customItemInput = document.getElementById('custom-item-input');
  const resetBtn = document.getElementById('btn-reset-checklist');
  const printBtn = document.getElementById('btn-print-checklist');
  const filterBtns = document.querySelectorAll('.btn-filter');
  
  // Custom modals
  const confirmModal = document.getElementById('custom-confirm-modal');
  const confirmCancelBtn = document.getElementById('btn-confirm-cancel');
  const confirmResetBtn = document.getElementById('btn-confirm-reset');
  
  const exportModal = document.getElementById('custom-export-modal');
  const exportCloseBtn = document.getElementById('btn-export-close');
  const exportPrintBtn = document.getElementById('btn-export-print');
  const exportImageBtn = document.getElementById('btn-export-image');
  const exportHtmlBtn = document.getElementById('btn-export-html');

  let checkedIds = JSON.parse(localStorage.getItem('travodias_checklist_checked')) || [];
  let customItems = JSON.parse(localStorage.getItem('travodias_checklist_custom')) || [];
  let currentFilter = 'all';

  // 1. Initial Load of Native Checkboxes
  checklistCbs.forEach(cb => {
    const id = cb.getAttribute('data-id');
    if (checkedIds.includes(id)) {
      cb.checked = true;
    }
    
    cb.addEventListener('change', () => {
      if (cb.checked) {
        if (!checkedIds.includes(id)) checkedIds.push(id);
      } else {
        checkedIds = checkedIds.filter(checkedId => checkedId !== id);
      }
      localStorage.setItem('travodias_checklist_checked', JSON.stringify(checkedIds));
      updateProgress();
    });
  });

  // 2. Load & Render Custom Items
  function renderCustomItems() {
    if (!customItemsContainer) return;
    customItemsContainer.innerHTML = '';
    
    customItems.forEach(item => {
      const li = document.createElement('li');
      li.setAttribute('data-id', item.id);
      li.innerHTML = `
        <div class="chk-label-custom">
          <label class="chk-label">
            <input type="checkbox" class="checklist-cb custom-cb" data-id="${item.id}" ${item.checked ? 'checked' : ''}>
            <span>${item.text}</span>
          </label>
          <button class="btn-delete-item" aria-label="Delete item"><i class="fa-solid fa-trash-can"></i></button>
        </div>
      `;
      
      const cb = li.querySelector('.custom-cb');
      cb.addEventListener('change', () => {
        item.checked = cb.checked;
        localStorage.setItem('travodias_checklist_custom', JSON.stringify(customItems));
        updateProgress();
      });
      
      const deleteBtn = li.querySelector('.btn-delete-item');
      deleteBtn.addEventListener('click', () => {
        customItems = customItems.filter(ci => ci.id !== item.id);
        localStorage.setItem('travodias_checklist_custom', JSON.stringify(customItems));
        renderCustomItems();
        updateProgress();
      });
      
      customItemsContainer.appendChild(li);
    });
  }

  // 3. Update Progress Bar & Text (Corrected CSS Selector)
  function updateProgress() {
    const progressText = document.getElementById('checklist-progress-text');
    const progressBar = document.getElementById('checklist-progress-bar');
    if (!progressBar || !progressText) return;

    // Correct selector using :not() instead of !=
    const nativeLIs = document.querySelectorAll('.checklist-grid .checklist-card:not([data-column="custom"]) .checklist-items li');
    let totalCount = 0;
    let checkedCount = 0;

    nativeLIs.forEach(li => {
      if (!li.classList.contains('filtered-out')) {
        totalCount++;
        const cb = li.querySelector('.checklist-cb');
        if (cb && cb.checked) {
          checkedCount++;
        }
      }
    });

    // Custom items are always visible under all filters
    const customCBs = document.querySelectorAll('.custom-cb');
    customCBs.forEach(cb => {
      totalCount++;
      if (cb.checked) {
        checkedCount++;
      }
    });

    const percent = totalCount > 0 ? Math.round((checkedCount / totalCount) * 100) : 0;
    progressBar.style.width = `${percent}%`;
    progressText.textContent = `${percent}% packed (${checkedCount} of ${totalCount})`;
  }

  // 4. Custom Item Form Submission
  if (addCustomItemForm && customItemInput) {
    addCustomItemForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const text = customItemInput.value.trim();
      if (!text) return;
      
      const newItem = {
        id: 'custom-' + Date.now(),
        text: text,
        checked: false
      };
      
      customItems.push(newItem);
      localStorage.setItem('travodias_checklist_custom', JSON.stringify(customItems));
      customItemInput.value = '';
      renderCustomItems();
      updateProgress();
    });
  }

  // 5. Category Filtering (Corrected CSS Selector)
  filterBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      filterBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      
      currentFilter = btn.getAttribute('data-filter');
      
      const nativeLIs = document.querySelectorAll('.checklist-grid .checklist-card:not([data-column="custom"]) .checklist-items li');
      nativeLIs.forEach(li => {
        const categories = li.getAttribute('data-categories').split(',');
        if (currentFilter === 'all' || categories.includes(currentFilter)) {
          li.classList.remove('filtered-out');
        } else {
          li.classList.add('filtered-out');
        }
      });
      
      updateProgress();
    });
  });

  // 6. Reset Checklist - Custom Confirm Modal Dialog
  if (resetBtn && confirmModal && confirmCancelBtn && confirmResetBtn) {
    resetBtn.addEventListener('click', () => {
      confirmModal.classList.add('active');
    });

    confirmCancelBtn.addEventListener('click', () => {
      confirmModal.classList.remove('active');
    });

    confirmModal.addEventListener('click', (e) => {
      if (e.target === confirmModal) confirmModal.classList.remove('active');
    });

    confirmResetBtn.addEventListener('click', () => {
      checkedIds = [];
      customItems = [];
      localStorage.removeItem('travodias_checklist_checked');
      localStorage.removeItem('travodias_checklist_custom');
      
      // Uncheck all native inputs
      checklistCbs.forEach(cb => cb.checked = false);
      
      // Re-render empty custom list
      renderCustomItems();
      
      // Reset current filter to All
      const allFilterBtn = Array.from(filterBtns).find(btn => btn.getAttribute('data-filter') === 'all');
      if (allFilterBtn) {
        allFilterBtn.click();
      } else {
        updateProgress();
      }
      
      confirmModal.classList.remove('active');
    });
  }

  // 7. Print & Export Modal Controls
  if (printBtn && exportModal && exportCloseBtn) {
    printBtn.addEventListener('click', () => {
      exportModal.classList.add('active');
    });

    exportCloseBtn.addEventListener('click', () => {
      exportModal.classList.remove('active');
    });

    exportModal.addEventListener('click', (e) => {
      if (e.target === exportModal) exportModal.classList.remove('active');
    });

    // Option A: Browser Print
    if (exportPrintBtn) {
      exportPrintBtn.addEventListener('click', () => {
        exportModal.classList.remove('active');
        window.print();
      });
    }

    // Option B: Download High-Res Image Snapshot (PNG)
    if (exportImageBtn) {
      exportImageBtn.addEventListener('click', () => {
        exportModal.classList.remove('active');
        
        const captureArea = document.getElementById('checklist-capture-area');
        if (!captureArea || typeof html2canvas === 'undefined') {
          alert('Snapshot library not loaded yet. Please try again.');
          return;
        }

        // Apply capturing mode layout temporarily
        captureArea.classList.add('capturing');
        const capHeader = captureArea.querySelector('.capture-header');
        const capFooter = captureArea.querySelector('.capture-footer');
        
        if (capHeader) capHeader.style.display = 'flex';
        if (capFooter) capFooter.style.display = 'block';

        // Wait a frame and brief timeout to let DOM recalculate styles before capture
        requestAnimationFrame(() => {
          setTimeout(() => {
            html2canvas(captureArea, {
              backgroundColor: '#0b1522', // Match dark theme
              scale: 2,
              useCORS: true,
              logging: false
            }).then(canvas => {
              // Revert layout
              captureArea.classList.remove('capturing');
              if (capHeader) capHeader.style.display = 'none';
              if (capFooter) capFooter.style.display = 'none';

              // Trigger download
              const link = document.createElement('a');
              link.download = 'travodias-packing-checklist.png';
              link.href = canvas.toDataURL('image/png');
              link.click();
            }).catch(err => {
              console.error('Image capture failed:', err);
              captureArea.classList.remove('capturing');
              if (capHeader) capHeader.style.display = 'none';
              if (capFooter) capFooter.style.display = 'none';
              alert('Failed to capture snapshot. Standard printing is still available.');
            });
          }, 100);
        });
      });
    }

    // Option C: Download Standalone Interactive HTML Checklist
    if (exportHtmlBtn) {
      exportHtmlBtn.addEventListener('click', () => {
        exportModal.classList.remove('active');

        const docsList = buildColumnHTML('docs', checkedIds);
        const clothingList = buildColumnHTML('clothing', checkedIds);
        const healthList = buildColumnHTML('health', checkedIds);

        let customItemsHTML = '';
        customItems.forEach(item => {
          customItemsHTML += `
            <li data-id="${item.id}">
              <div class="chk-label-custom">
                <label class="chk-label">
                  <input type="checkbox" class="checklist-cb custom-cb" data-id="${item.id}" ${item.checked ? 'checked' : ''}>
                  <span>${item.text}</span>
                </label>
                <button class="btn-delete-item" aria-label="Delete item"><i class="fa-solid fa-trash-can"></i></button>
              </div>
            </li>`;
        });

        const htmlTemplate = `<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Travodias Packing Checklist</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,400;0,600;0,700;0,900;1,400;1,700&display=swap');
    
    :root {
      --bg-dark: oklch(14% 0.02 240);     /* #0B1522 */
      --bg-darker: oklch(11% 0.02 245);   /* #080D16 */
      --bg-card: rgba(13, 22, 37, 0.65);
      --bg-card-hover: rgba(18, 30, 51, 0.8);
      --border-light: rgba(200, 160, 32, 0.12);
      --border-hover: rgba(200, 160, 32, 0.4);
      --gold: oklch(76% 0.16 82);
      --gold-light: oklch(82% 0.14 85);
      --gold-glow: rgba(200, 160, 32, 0.15);
      --saffron: oklch(62% 0.20 48);
      --text-primary: oklch(95% 0.01 70);
      --text-secondary: oklch(78% 0.02 70);
      --text-muted: oklch(55% 0.02 70);
      --shadow-soft: 0 12px 40px -10px rgba(0, 0, 0, 0.5);
      --shadow-glow: 0 0 30px rgba(200, 160, 32, 0.15);
      --transition-smooth: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }
    
    * { box-sizing: border-box; margin: 0; padding: 0; }
    
    button, input, select, textarea {
      font-family: inherit;
    }
    
    body {
      background-color: var(--bg-dark);
      color: var(--text-primary);
      font-family: 'Outfit', sans-serif;
      line-height: 1.65;
      padding: 40px 20px;
      display: flex;
      flex-direction: column;
      align-items: center;
      min-height: 100vh;
    }
    
    .container {
      max-width: 1200px;
      width: 100%;
    }

    /* Branded Header */
    .download-header {
      width: 100%;
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 1px solid var(--border-light);
      padding-bottom: 20px;
      margin-bottom: 40px;
    }

    .logo-container {
      display: flex;
      align-items: center;
      gap: 12px;
      text-decoration: none;
      color: inherit;
    }

    .logo-img {
      width: 44px;
      height: 44px;
    }

    .logo-text {
      font-size: 24px;
      font-weight: 800;
      letter-spacing: 1px;
      margin: 0;
      color: var(--text-primary);
    }

    .logo-text span {
      color: var(--gold);
    }

    .logo-sub {
      font-size: 11px;
      font-weight: 500;
      text-transform: uppercase;
      letter-spacing: 2px;
      color: var(--text-muted);
      display: block;
      margin-top: -2px;
    }

    .header-title {
      font-family: 'Playfair Display', serif;
      font-size: 26px;
      font-weight: 700;
      font-style: italic;
      color: var(--gold);
    }

    /* Progress bar */
    .checklist-controls {
      margin-bottom: 30px;
      background: var(--bg-card);
      border: 1px solid var(--border-light);
      border-radius: 12px;
      padding: 24px;
      box-shadow: var(--shadow-soft);
    }

    .checklist-progress-container {
      width: 100%;
    }

    .progress-labels {
      display: flex;
      justify-content: space-between;
      margin-bottom: 8px;
      font-size: 13.5px;
      font-weight: 600;
    }

    .progress-lbl {
      color: var(--text-primary);
    }

    .progress-percent {
      color: var(--gold);
    }

    .checklist-progress-bar-wrapper {
      width: 100%;
      height: 8px;
      background: var(--bg-darker);
      border-radius: 4px;
      overflow: hidden;
    }

    .checklist-progress-bar {
      height: 100%;
      background: linear-gradient(90deg, var(--gold), var(--gold-light));
      width: 0%;
      border-radius: 4px;
      transition: width 0.4s cubic-bezier(0.1, 0.8, 0.25, 1);
    }

    .checklist-filters {
      display: flex;
      gap: 10px;
      margin-top: 15px;
    }

    .btn-filter {
      background: rgba(255,255,255,0.03);
      border: 1px solid var(--border-light);
      border-radius: 30px;
      padding: 6px 14px;
      font-size: 12px;
      font-weight: 600;
      color: var(--text-secondary);
      cursor: pointer;
      transition: var(--transition-smooth);
    }

    .btn-filter.active {
      background: var(--gold);
      border-color: var(--gold);
      color: var(--bg-darker);
      box-shadow: var(--shadow-glow);
    }

    /* Checklist Grid */
    .checklist-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 24px;
      margin-bottom: 40px;
    }

    .checklist-card {
      background: var(--bg-card);
      border: 1px solid var(--border-light);
      border-radius: 12px;
      padding: 24px;
      box-shadow: var(--shadow-soft);
      backdrop-filter: blur(20px);
      transition: var(--transition-smooth);
    }

    .checklist-title {
      font-size: 13px;
      font-weight: 700;
      letter-spacing: 2px;
      text-transform: uppercase;
      color: var(--gold);
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .checklist-items {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .checklist-items li {
      font-size: 13.5px;
      color: var(--text-secondary);
      transition: opacity 0.3s ease, transform 0.3s ease;
    }

    .checklist-items li.filtered-out {
      opacity: 0;
      transform: scale(0.95);
      position: absolute;
      pointer-events: none;
      visibility: hidden;
      height: 0;
      padding: 0;
      margin: 0;
      overflow: hidden;
    }

    .chk-label {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      cursor: pointer;
      position: relative;
      width: 100%;
      user-select: none;
    }

    .checklist-cb {
      appearance: none;
      -webkit-appearance: none;
      width: 18px;
      height: 18px;
      border: 1.5px solid var(--border-hover);
      border-radius: 4px;
      background: var(--bg-darker);
      cursor: pointer;
      position: relative;
      margin-top: 1px;
      flex-shrink: 0;
      transition: var(--transition-smooth);
    }

    .checklist-cb:checked {
      background-color: var(--gold);
      border-color: var(--gold);
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23080D16' stroke-width='4' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='20 6 9 17 4 12'/%3E%3C/svg%3E");
      background-size: 12px 12px;
      background-position: center;
      background-repeat: no-repeat;
    }

    .chk-label span {
      font-size: 13.5px;
      color: var(--text-secondary);
      line-height: 1.45;
      transition: var(--transition-smooth);
    }

    .checklist-cb:checked + span {
      color: var(--text-muted);
      text-decoration: line-through;
    }

    .custom-items-card {
      display: flex;
      flex-direction: column;
    }

    .add-item-form {
      display: flex;
      gap: 8px;
      margin-top: auto;
      border-top: 1px solid var(--border-light);
      padding-top: 20px;
    }

    .add-item-form input {
      flex-grow: 1;
      background: var(--bg-darker);
      border: 1px solid var(--border-light);
      border-radius: 6px;
      padding: 8px 12px;
      font-size: 13px;
      color: var(--text-primary);
      outline: none;
      transition: var(--transition-smooth);
    }

    .add-item-form input:focus {
      border-color: var(--gold);
    }

    .btn-add-item {
      background: var(--gold);
      border: none;
      color: var(--bg-darker);
      width: 32px;
      height: 32px;
      border-radius: 6px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: var(--transition-smooth);
    }

    .btn-add-item:hover {
      background: var(--gold-light);
    }

    .btn-delete-item {
      background: none;
      border: none;
      color: var(--text-muted);
      cursor: pointer;
      opacity: 0;
      transition: var(--transition-smooth);
      margin-left: auto;
      padding: 0 4px;
    }

    .checklist-items li:hover .btn-delete-item {
      opacity: 1;
    }

    .btn-delete-item:hover {
      color: var(--saffron);
    }

    .chk-label-custom {
      display: flex;
      align-items: center;
      width: 100%;
    }

    .checklist-actions {
      display: flex;
      justify-content: flex-end;
      gap: 15px;
      margin-bottom: 50px;
    }

    .btn {
      padding: 10px 20px;
      border-radius: 6px;
      font-size: 13px;
      font-weight: 600;
      cursor: pointer;
      transition: var(--transition-smooth);
    }

    .btn-ghost {
      background: none;
      border: 1px solid var(--border-light);
      color: var(--text-primary);
    }

    .btn-ghost:hover {
      background: rgba(255,255,255,0.03);
    }

    .btn-gold {
      background: var(--gold);
      border: 1px solid var(--gold);
      color: var(--bg-darker);
    }

    .btn-gold:hover {
      background: var(--gold-light);
      border-color: var(--gold-light);
    }

    /* Branded Footer */
    .download-footer {
      width: 100%;
      border-top: 1px solid var(--border-light);
      padding-top: 25px;
      text-align: center;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 12px;
      margin-top: auto;
    }

    .download-footer .logo-container {
      margin-bottom: 5px;
    }

    .download-footer p {
      font-size: 13px;
      color: var(--text-muted);
    }

    .download-footer a {
      color: var(--gold);
      text-decoration: underline;
    }

    /* Custom Confirm Modal styling */
    .custom-modal-backdrop {
      position: fixed;
      top: 0;
      left: 0;
      width: 100vw;
      height: 100vh;
      background: rgba(8, 13, 22, 0.8);
      backdrop-filter: blur(8px);
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 2000;
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.3s ease;
    }
    
    .custom-modal-backdrop.active {
      opacity: 1;
      pointer-events: auto;
    }
    
    .custom-modal-content {
      background: var(--bg-card);
      border: 1px solid var(--border-light);
      border-radius: 16px;
      padding: 32px;
      max-width: 450px;
      width: 90%;
      box-shadow: var(--shadow-soft), 0 20px 45px rgba(0, 0, 0, 0.4);
      transform: translateY(20px) scale(0.95);
      transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
      text-align: center;
    }
    
    .custom-modal-backdrop.active .custom-modal-content {
      transform: translateY(0) scale(1);
    }
    
    .custom-modal-header {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 12px;
      margin-bottom: 16px;
    }
    
    .modal-warn-icon {
      font-size: 36px;
      color: var(--saffron);
      filter: drop-shadow(0 0 10px rgba(181, 87, 24, 0.2));
    }
    
    .custom-modal-header h3 {
      font-size: 20px;
      font-weight: 700;
      color: var(--text-primary);
      margin: 0;
    }
    
    .custom-modal-message {
      font-size: 14px;
      color: var(--text-secondary);
      line-height: 1.6;
      margin-bottom: 24px;
    }
    
    .custom-modal-actions {
      display: flex;
      gap: 12px;
      justify-content: center;
    }
    
    .btn-modal-cancel {
      background: rgba(255, 255, 255, 0.03);
      border: 1px solid var(--border-light);
      color: var(--text-secondary);
      padding: 10px 20px;
      border-radius: 6px;
      font-size: 13.5px;
      font-weight: 600;
      cursor: pointer;
      transition: var(--transition-smooth);
    }
    
    .btn-modal-cancel:hover {
      background: rgba(200, 160, 32, 0.08);
      color: var(--text-primary);
    }
    
    .btn-modal-confirm {
      background: var(--saffron);
      border: 1px solid var(--saffron);
      color: #fff;
      padding: 10px 20px;
      border-radius: 6px;
      font-size: 13.5px;
      font-weight: 600;
      cursor: pointer;
      transition: var(--transition-smooth);
    }
    
    .btn-modal-confirm:hover {
      background: #b55718;
      transform: translateY(-1px);
    }

    @media (max-width: 1100px) {
      .checklist-grid { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 600px) {
      .checklist-grid { grid-template-columns: 1fr; }
      .download-header { flex-direction: column; gap: 15px; text-align: center; }
    }
  </style>
</head>
<body>
  <div class="container">
    
    <!-- Branded Header -->
    <header class="download-header">
      <div class="logo-container">
        <svg class="logo-img" viewBox="0 0 100 100">
          <circle cx="50" cy="50" r="45" stroke="#c8a020" stroke-width="2" fill="none" stroke-dasharray="6,4" />
          <circle cx="50" cy="50" r="32" fill="none" stroke="#c8a020" stroke-width="1.5" opacity="0.5" />
          <path d="M50,22 C58,35 62,45 50,78 C38,45 42,35 50,22 Z" fill="#c8a020" />
          <path d="M50,22 C48,45 49,60 50,78" stroke="#0d1625" stroke-width="1.5" fill="none" />
          <path d="M25,68 Q37.5,62 50,68 T75,68" stroke="#0e8a50" stroke-width="3" fill="none" />
          <path d="M20,76 Q35,70 50,76 T80,76" stroke="#0c82ab" stroke-width="2" fill="none" />
        </svg>
        <div style="text-align: left;">
          <h1 class="logo-text">TRAVOD<span>IAS</span></h1>
          <span class="logo-sub">Tours &amp; Travels</span>
        </div>
      </div>
      <div class="header-title">Ceylon Packing Checklist</div>
    </header>

    <!-- Progress bar -->
    <div class="checklist-controls">
      <div class="checklist-progress-container">
        <div class="progress-labels">
          <span class="progress-lbl"><i class="fa-solid fa-suitcase-rolling"></i> Packing Status</span>
          <span id="checklist-progress-text" class="progress-percent">0% packed (0 of 18)</span>
        </div>
        <div class="checklist-progress-bar-wrapper">
          <div id="checklist-progress-bar" class="checklist-progress-bar" style="width: 0%;"></div>
        </div>
      </div>
      
      <div class="checklist-filters">
        <button class="btn-filter active" data-filter="all">All Items</button>
        <button class="btn-filter" data-filter="beach">Beach &amp; Coast</button>
        <button class="btn-filter" data-filter="hike">Hill Country &amp; Hike</button>
        <button class="btn-filter" data-filter="culture">Temples &amp; Culture</button>
      </div>
    </div>

    <!-- Packing Grid -->
    <div class="checklist-grid">
      <!-- Docs -->
      <div class="checklist-card" data-column="docs">
        <h4 class="checklist-title"><i class="fa-solid fa-passport"></i> Documents</h4>
        <ul class="checklist-items">
          ${docsList}
        </ul>
      </div>

      <!-- Clothing -->
      <div class="checklist-card" data-column="clothing">
        <h4 class="checklist-title"><i class="fa-solid fa-shirt"></i> Clothing</h4>
        <ul class="checklist-items">
          ${clothingList}
        </ul>
      </div>

      <!-- Health -->
      <div class="checklist-card" data-column="health">
        <h4 class="checklist-title"><i class="fa-solid fa-kit-medical"></i> Health &amp; Tech</h4>
        <ul class="checklist-items">
          ${healthList}
        </ul>
      </div>

      <!-- Custom -->
      <div class="checklist-card custom-items-card" data-column="custom">
        <h4 class="checklist-title"><i class="fa-solid fa-square-plus"></i> Personal Items</h4>
        <ul class="checklist-items" id="custom-checklist-items">
          ${customItemsHTML}
        </ul>
        <form id="add-custom-item-form" class="add-item-form" onsubmit="event.preventDefault();">
          <input type="text" id="custom-item-input" placeholder="Add custom item..." required maxlength="40">
          <button type="submit" class="btn-add-item" aria-label="Add item"><i class="fa-solid fa-plus"></i></button>
        </form>
      </div>
    </div>

    <!-- Actions -->
    <div class="checklist-actions">
      <button id="btn-reset-checklist" class="btn btn-ghost"><i class="fa-solid fa-rotate-left"></i> Reset Checks</button>
    </div>

    <!-- Branded Footer -->
    <footer class="download-footer">
      <div class="logo-container">
        <svg class="logo-img" viewBox="0 0 100 100" width="30" height="30">
          <circle cx="50" cy="50" r="45" stroke="#c8a020" stroke-width="2" fill="none" stroke-dasharray="6,4" />
          <circle cx="50" cy="50" r="32" fill="none" stroke="#c8a020" stroke-width="1.5" opacity="0.5" />
          <path d="M50,22 C58,35 62,45 50,78 C38,45 42,35 50,22 Z" fill="#c8a020" />
          <path d="M50,22 C48,45 49,60 50,78" stroke="#0d1625" stroke-width="1.5" fill="none" />
          <path d="M25,68 Q37.5,62 50,68 T75,68" stroke="#0e8a50" stroke-width="3" fill="none" />
          <path d="M20,76 Q35,70 50,76 T80,76" stroke="#0c82ab" stroke-width="2" fill="none" />
        </svg>
        <span class="logo-text" style="font-size: 18px;">TRAVOD<span>IAS</span></span>
      </div>
      <p>© 2026 Travodias Tours &amp; Travels. All Rights Reserved. | Explore more at <a href="https://travodiastours.com" target="_blank">travodiastours.com</a></p>
    </footer>

  </div>

  <!-- Custom Confirm Modal Dialog -->
  <div id="custom-confirm-modal" class="custom-modal-backdrop">
    <div class="custom-modal-content">
      <div class="custom-modal-header">
        <i class="fa-solid fa-triangle-exclamation modal-warn-icon"></i>
        <h3>Reset Checklist?</h3>
      </div>
      <p class="custom-modal-message">This will permanently clear all your checked items and delete any personal items you've added. Are you sure you want to proceed?</p>
      <div class="custom-modal-actions">
        <button id="btn-confirm-cancel" class="btn btn-modal-cancel">Cancel</button>
        <button id="btn-confirm-reset" class="btn btn-modal-confirm">Yes, Reset</button>
      </div>
    </div>
  </div>

  <script>
    // Offline script to toggle, filter and add custom items, saving in standalone local storage!
    document.addEventListener('DOMContentLoaded', () => {
      const checklistCbs = document.querySelectorAll('.checklist-cb:not(.custom-cb)');
      const customItemsContainer = document.getElementById('custom-checklist-items');
      const addCustomItemForm = document.getElementById('add-custom-item-form');
      const customItemInput = document.getElementById('custom-item-input');
      const resetBtn = document.getElementById('btn-reset-checklist');
      const filterBtns = document.querySelectorAll('.btn-filter');
      
      let checkedIds = JSON.parse(localStorage.getItem('travodias_checklist_checked_offline')) || ${JSON.stringify(checkedIds)};
      let customItems = JSON.parse(localStorage.getItem('travodias_checklist_custom_offline')) || ${JSON.stringify(customItems)};
      let currentFilter = 'all';

      // Load checked states
      checklistCbs.forEach(cb => {
        const id = cb.getAttribute('data-id');
        if (checkedIds.includes(id)) {
          cb.checked = true;
        }
        cb.addEventListener('change', () => {
          if (cb.checked) {
            if (!checkedIds.includes(id)) checkedIds.push(id);
          } else {
            checkedIds = checkedIds.filter(checkedId => checkedId !== id);
          }
          localStorage.setItem('travodias_checklist_checked_offline', JSON.stringify(checkedIds));
          updateProgress();
        });
      });

      // Render custom items
      function renderCustomItems() {
        if (!customItemsContainer) return;
        customItemsContainer.innerHTML = '';
        
        customItems.forEach(item => {
          const li = document.createElement('li');
          li.setAttribute('data-id', item.id);
          li.innerHTML = \`
            <div class="chk-label-custom">
              <label class="chk-label">
                <input type="checkbox" class="checklist-cb custom-cb" data-id="\${item.id}" \${item.checked ? 'checked' : ''}>
                <span>\${item.text}</span>
              </label>
              <button class="btn-delete-item" aria-label="Delete item"><i class="fa-solid fa-trash-can"></i></button>
            </div>
          \`;
          
          const cb = li.querySelector('.custom-cb');
          cb.addEventListener('change', () => {
            item.checked = cb.checked;
            localStorage.setItem('travodias_checklist_custom_offline', JSON.stringify(customItems));
            updateProgress();
          });
          
          const deleteBtn = li.querySelector('.btn-delete-item');
          deleteBtn.addEventListener('click', () => {
            customItems = customItems.filter(ci => ci.id !== item.id);
            localStorage.setItem('travodias_checklist_custom_offline', JSON.stringify(customItems));
            renderCustomItems();
            updateProgress();
          });
          
          customItemsContainer.appendChild(li);
        });
      }

      // Update progress
      function updateProgress() {
        const progressText = document.getElementById('checklist-progress-text');
        const progressBar = document.getElementById('checklist-progress-bar');
        if (!progressBar || !progressText) return;

        const nativeLIs = document.querySelectorAll('.checklist-grid .checklist-card:not([data-column="custom"]) .checklist-items li');
        let totalCount = 0;
        let checkedCount = 0;

        nativeLIs.forEach(li => {
          if (!li.classList.contains('filtered-out')) {
            totalCount++;
            const cb = li.querySelector('.checklist-cb');
            if (cb && cb.checked) {
              checkedCount++;
            }
          }
        });

        const customCBs = document.querySelectorAll('.custom-cb');
        customCBs.forEach(cb => {
          totalCount++;
          if (cb.checked) {
            checkedCount++;
          }
        });

        const percent = totalCount > 0 ? Math.round((checkedCount / totalCount) * 100) : 0;
        progressBar.style.width = \`\${percent}%\`;
        progressText.textContent = \`\${percent}% packed (\${checkedCount} of \${totalCount})\`;
      }

      // Add custom items
      if (addCustomItemForm && customItemInput) {
        addCustomItemForm.addEventListener('submit', (e) => {
          e.preventDefault();
          const text = customItemInput.value.trim();
          if (!text) return;
          
          const newItem = {
            id: 'custom-' + Date.now(),
            text: text,
            checked: false
          };
          
          customItems.push(newItem);
          localStorage.setItem('travodias_checklist_custom_offline', JSON.stringify(customItems));
          customItemInput.value = '';
          renderCustomItems();
          updateProgress();
        });
      }

      // Filtering
      filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
          filterBtns.forEach(b => b.classList.remove('active'));
          btn.classList.add('active');
          
          currentFilter = btn.getAttribute('data-filter');
          
          const nativeLIs = document.querySelectorAll('.checklist-grid .checklist-card:not([data-column="custom"]) .checklist-items li');
          nativeLIs.forEach(li => {
            const categories = li.getAttribute('data-categories').split(',');
            if (currentFilter === 'all' || categories.includes(currentFilter)) {
              li.classList.remove('filtered-out');
            } else {
              li.classList.add('filtered-out');
            }
          });
          
          updateProgress();
        });
      });

      // Custom Reset Modal selectors
      const confirmModal = document.getElementById('custom-confirm-modal');
      const confirmCancelBtn = document.getElementById('btn-confirm-cancel');
      const confirmResetBtn = document.getElementById('btn-confirm-reset');

      // Reset action
      if (resetBtn && confirmModal && confirmCancelBtn && confirmResetBtn) {
        resetBtn.addEventListener('click', () => {
          confirmModal.classList.add('active');
        });

        confirmCancelBtn.addEventListener('click', () => {
          confirmModal.classList.remove('active');
        });

        confirmModal.addEventListener('click', (e) => {
          if (e.target === confirmModal) confirmModal.classList.remove('active');
        });

        confirmResetBtn.addEventListener('click', () => {
          checkedIds = [];
          customItems = [];
          localStorage.removeItem('travodias_checklist_checked_offline');
          localStorage.removeItem('travodias_checklist_custom_offline');
          
          // Uncheck all inputs
          checklistCbs.forEach(cb => cb.checked = false);
          
          // Re-render empty custom list
          renderCustomItems();
          
          // Reset current filter to All
          const allFilterBtn = Array.from(filterBtns).find(btn => btn.getAttribute('data-filter') === 'all');
          if (allFilterBtn) {
            allFilterBtn.click();
          } else {
            updateProgress();
          }
          
          confirmModal.classList.remove('active');
        });
      }

      renderCustomItems();
      updateProgress();
    });
  </script>
</body>
</html>`;

        const blob = new Blob([htmlTemplate], { type: 'text/html' });
        const link = document.createElement('a');
        link.download = 'travodias-packing-checklist.html';
        link.href = URL.createObjectURL(blob);
        link.click();
      });
    }

    // Load initial custom items and update progress on mount
    renderCustomItems();
    updateProgress();
  }
}
