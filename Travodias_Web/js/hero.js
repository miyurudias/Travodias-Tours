/* ──────────────────────────────────────────────────────────────────────────
   TRAVODIAS TOURS & TRAVELS — HERO SLIDESHOW & SEARCH WIZARD
   ────────────────────────────────────────────────────────────────────────── */

document.addEventListener('DOMContentLoaded', () => {
  initSearchWizard();
  initCustomSelects();
});

function initSearchWizard() {
  const form = document.querySelector('.search-wizard-form');
  if (!form) return;
  
  window.handleQuickSearch = function() {
    const dest = document.getElementById('search-dest').value;
    const duration = document.getElementById('search-duration').value;
    const style = document.getElementById('search-style').value;
    
    // Redirect to packages.php with query parameters
    const queryParams = new URLSearchParams();
    if (dest !== 'all') queryParams.append('dest', dest);
    if (duration !== 'all') queryParams.append('duration', duration);
    if (style !== 'all') queryParams.append('vibe', style);
    
    window.location.href = `packages.php?${queryParams.toString()}`;
  };
}

function initCustomSelects() {
  const wrappers = document.querySelectorAll('.custom-select-wrapper');
  
  wrappers.forEach(wrapper => {
    const trigger = wrapper.querySelector('.custom-select-trigger');
    const panel = wrapper.querySelector('.custom-options-panel');
    const nativeSelect = wrapper.querySelector('select');
    const selectedTextSpan = wrapper.querySelector('.selected-text');
    const options = wrapper.querySelectorAll('.custom-option');
    
    if (!trigger || !panel || !nativeSelect || !selectedTextSpan) return;
    
    // Toggle dropdown open state
    nativeSelect.addEventListener('change', () => {
      selectedTextSpan.textContent = nativeSelect.selectedOptions[0].text;
      options.forEach(option => option.classList.toggle('active', option.dataset.value === nativeSelect.value));
    });
    trigger.addEventListener('click', (e) => {
      e.stopPropagation();
      
      // Close all other dropdowns
      wrappers.forEach(w => {
        if (w !== wrapper) {
          w.classList.remove('open');
        }
      });
      
      wrapper.classList.toggle('open');
    });
    
    // Handle option click
    options.forEach(option => {
      option.addEventListener('click', (e) => {
        e.stopPropagation();
        
        const value = option.getAttribute('data-value');
        const text = option.textContent;
        
        // Update selected text display
        selectedTextSpan.textContent = text;
        
        // Set native select value
        nativeSelect.value = value;
        
        // Trigger change event on native select (for validation or reactive changes)
        const event = new Event('change', { bubbles: true });
        nativeSelect.dispatchEvent(event);
        
        // Update active class on options list
        options.forEach(opt => opt.classList.remove('active'));
        option.classList.add('active');
        
        // Close dropdown
        wrapper.classList.remove('open');
      });
    });
  });
  
  // Close any open dropdowns if user clicks outside
  document.addEventListener('click', () => {
    wrappers.forEach(wrapper => {
      wrapper.classList.remove('open');
    });
  });
}
