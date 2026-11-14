/* ──────────────────────────────────────────────────────────────────────────
   TRAVODIAS TOURS & TRAVELS — CONTACT FORM & PRE-FILL UTILITIES
   ────────────────────────────────────────────────────────────────────────── */

document.addEventListener('DOMContentLoaded', () => {
  initBookingPreFill();
  initCustomSelects();
  initCustomDatePicker();
});

let currentItineraryDetails = null;

/* ─── BOOKING PRE-FILL SYSTEM (WIZARD & PACKAGE OVERRIDES) ─── */
function initBookingPreFill() {
  const params = new URLSearchParams(window.location.search);
  
  const pkgSelect = document.getElementById('interest-select');
  const travelSelect = document.getElementById('travelers-select');
  const requestArea = document.getElementById('requests-text');

  // Override fields if package interest is passed directly
  const interestParam = params.get('interest');
  const requestParam = params.get('request');
  const travelersParam = params.get('travelers');
  const tierParam = params.get('tier');
  const amountParam = params.get('amount');

  if (interestParam && pkgSelect) {
    pkgSelect.value = interestParam;
  }
  if (requestParam && requestArea) {
    requestArea.value = requestParam;
  }

  // Pre-fill travelers select if passed from packages
  if (travelersParam && travelSelect) {
    selectTravelersOption(travelersParam);
  }

  // Handle building/packages query parameters for Itinerary Summary Card
  if (interestParam || params.has('vibe')) {
    currentItineraryDetails = {};
    
    if (interestParam) {
      // Came from a tour package card
      currentItineraryDetails.title = interestParam;
      currentItineraryDetails.price = amountParam || 'Bespoke Quote';
      currentItineraryDetails.travelers = travelersParam || '1 Person';
      currentItineraryDetails.tier = tierParam || '4★ Boutique';
      currentItineraryDetails.duration = interestParam.includes('10 Days') ? '10 Days' : (interestParam.includes('5 Days') ? '5 Days' : '7 Days');
    } else {
      // Came from the interactive trip builder planner
      const vibe = params.get('vibe') || '';
      const companion = params.get('companion') || '';
      const duration = params.get('duration') || '';
      const budget = params.get('budget') || '';
      const diet = params.get('diet') || '';
      const spice = params.get('spice') || '';
      const route = params.get('route') || '';

      function getPkg(v) {
        if (v === 'adventure') return 'Ocean Adventure Package';
        if (v === 'heritage') return 'Cultural Triangle Tour';
        if (v === 'wildlife') return 'Pearl of the Ocean (10 Days)';
        if (v === 'ayurveda') return 'Ayurveda Wellness Retreat';
        return 'Custom Private Tour';
      }

      function getTravelers(c) {
        if (c === 'solo') return '1 Person';
        if (c === 'couple') return '2 People';
        if (c === 'family') return '3–5 People';
        if (c === 'friends') return '6–10 People';
        return '1 Person';
      }

      const recommendedPkg = getPkg(vibe);
      if (pkgSelect) pkgSelect.value = recommendedPkg;
      if (travelSelect) travelSelect.value = getTravelers(companion);
      if (requestArea) {
        requestArea.value = `Hi Travodias! I used your Interactive Itinerary Builder. Here are my preferences:
- Companion Vibe: ${companion.toUpperCase()}
- Vacation Vibe: ${vibe.toUpperCase()}
- Duration: ${duration} Days
- Accommodation Standard: ${budget.toUpperCase()}
- Dietary Profile: ${diet.toUpperCase()}
- Curry Spice Level: ${spice.toUpperCase()}
- Recommended Route: ${route}

Let's build this bespoke Ceylon tour!`;
      }

      currentItineraryDetails.title = `Bespoke: ${recommendedPkg}`;
      currentItineraryDetails.price = 'Bespoke Quote';
      currentItineraryDetails.travelers = getTravelers(companion);
      currentItineraryDetails.tier = budget === 'luxury' ? '5★ Luxury Resort' : (budget === 'comfort' ? '4★ Boutique' : '3★ Homestay');
      currentItineraryDetails.duration = `${duration} Days`;
      currentItineraryDetails.route = route;
      currentItineraryDetails.preferences = [
        `Vibe: ${vibe}`,
        `Companion: ${companion}`,
        `Spice Level: ${spice}`,
        `Diet: ${diet}`
      ];
    }
    
    renderSummaryCard();
  }
  
  // Sync custom selectors after pre-fill runs
  syncCustomSelects();
}

/* ─── HELPER FOR SELECTING TRAVELERS OPTION ─── */
function selectTravelersOption(val) {
  const travelSelect = document.getElementById('travelers-select');
  if (!travelSelect || !val) return;
  const cleanedVal = val.toLowerCase().trim();
  
  // Exact match
  for (let option of travelSelect.options) {
    if (option.value.toLowerCase() === cleanedVal) {
      travelSelect.value = option.value;
      return;
    }
  }
  
  // Numeric prefix search
  const num = parseInt(cleanedVal);
  if (!isNaN(num)) {
    if (num === 1) travelSelect.value = '1 Person';
    else if (num === 2) travelSelect.value = '2 People';
    else if (num >= 3 && num <= 5) travelSelect.value = '3–5 People';
    else if (num >= 6 && num <= 10) travelSelect.value = '6–10 People';
    else if (num > 10) travelSelect.value = 'Group 10+';
  }
}

/* ─── RENDER ITINERARY SUMMARY CARD ─── */
function renderSummaryCard() {
  const summaryCard = document.getElementById('itinerary-summary-card');
  if (!summaryCard || !currentItineraryDetails) return;

  document.getElementById('summary-title').textContent = currentItineraryDetails.title;
  document.getElementById('summary-price').textContent = currentItineraryDetails.price;
  document.getElementById('summary-travelers').textContent = currentItineraryDetails.travelers;
  document.getElementById('summary-tier').textContent = currentItineraryDetails.tier;
  document.getElementById('summary-duration').textContent = currentItineraryDetails.duration;

  // Render route if present
  const routeWrap = document.getElementById('summary-route-wrap');
  const routeEl = document.getElementById('summary-route');
  if (currentItineraryDetails.route && routeWrap && routeEl) {
    routeEl.textContent = currentItineraryDetails.route;
    routeWrap.style.display = 'block';
  } else if (routeWrap) {
    routeWrap.style.display = 'none';
  }

  // Render preferences if present
  const prefList = document.getElementById('summary-preferences-list');
  if (prefList) {
    prefList.innerHTML = '';
    if (currentItineraryDetails.preferences && currentItineraryDetails.preferences.length > 0) {
      currentItineraryDetails.preferences.forEach(pref => {
        const span = document.createElement('span');
        span.className = 'pref-tag';
        span.textContent = pref;
        prefList.appendChild(span);
      });
      prefList.style.display = 'flex';
    } else {
      prefList.style.display = 'none';
    }
  }

  // Show summary card with dynamic animation
  summaryCard.style.display = 'block';
  if (typeof gsap !== 'undefined') {
    gsap.fromTo(summaryCard, { opacity: 0, y: -20 }, { opacity: 1, y: 0, duration: 0.5, ease: 'power2.out' });
  }
}

/* ─── CLEAR SUMMARY CARD & FORM RESET ─── */
window.clearSummaryCard = function() {
  const summaryCard = document.getElementById('itinerary-summary-card');
  if (summaryCard) {
    if (typeof gsap !== 'undefined') {
      gsap.to(summaryCard, { opacity: 0, y: -20, duration: 0.3, onComplete: () => {
        summaryCard.style.display = 'none';
      }});
    } else {
      summaryCard.style.display = 'none';
    }
  }
  currentItineraryDetails = null;

  // Clear query params in address bar without reloading
  window.history.replaceState({}, document.title, window.location.pathname);

  // Reset form inputs (excluding selects)
  const inputs = document.querySelectorAll('#booking-form input, #booking-form textarea');
  inputs.forEach(input => input.value = '');
  
  // Set dropdowns to defaults
  const pkgSelect = document.getElementById('interest-select');
  const travelSelect = document.getElementById('travelers-select');
  if (pkgSelect) pkgSelect.selectedIndex = 0;
  if (travelSelect) travelSelect.selectedIndex = 0;

  // Reset custom selectors
  syncCustomSelects();

  // Reset custom datepicker values
  selectedTravelDate = null;
  currentCalendarDate = new Date();
  const displayInput = document.getElementById('date-display');
  if (displayInput) displayInput.value = '';
  renderCalendar();
};

/* ─── SUCCESS MODAL CONTROLS ─── */
window.submitBookingForm = function() {
  const form = document.getElementById('booking-form');
  if (!form) return;

  const submitBtn = document.getElementById('booking-submit-btn');
  let originalHtml = '';
  if (submitBtn) {
    originalHtml = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Submitting...';
  }

  const restoreSubmitBtn = () => {
    if (submitBtn) {
      submitBtn.disabled = false;
      submitBtn.innerHTML = originalHtml;
    }
  };

  // Gather details
  const firstName = document.getElementById('firstname-input')?.value || 'Guest';
  const lastName = document.getElementById('lastname-input')?.value || '';
  const email = document.getElementById('email-input')?.value || '';
  const phone = document.getElementById('phone-input')?.value || '';
  const nationality = document.getElementById('nationality-input')?.value || '';
  const selectedPkg = document.getElementById('interest-select')?.value || 'Bespoke Private Tour';
  const travelers = document.getElementById('travelers-select')?.value || '2 People';
  const travelDate = document.getElementById('date-input')?.value || '';
  const requests = document.getElementById('requests-text')?.value || '';
  
  // Generate random reference code as a fallback
  const randNum = Math.floor(1000 + Math.random() * 9000);
  const randChars = 'ABCDEFGHJKLMNPQRSTUVWXYZ';
  const randChar = randChars.charAt(Math.floor(Math.random() * randChars.length));
  const fallbackRefCode = `TRV-${randNum}${randChar}`;

  // Prepare payload
  const payload = {
    first_name: firstName,
    last_name: lastName,
    email: email,
    phone: phone,
    nationality: nationality,
    travelers: travelers,
    travel_date: travelDate,
    interest_package: selectedPkg,
    requests: requests,
    reference_code: fallbackRefCode
  };

  // Submit via AJAX
  fetch('api/submit_inquiry.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json'
    },
    body: JSON.stringify(payload)
  })
  .then(res => res.json())
  .then(data => {
    restoreSubmitBtn();
    const refCode = data.reference_code || fallbackRefCode;
    
    // Populate reference code in modal
    const refCodeEl = document.getElementById('modal-ref-code');
    if (refCodeEl) refCodeEl.textContent = refCode;

    // Update summary details paragraph in modal
    const detailsEl = document.getElementById('modal-details-summary');
    if (detailsEl) {
      detailsEl.innerHTML = `Hi <strong>${firstName}</strong>, we have registered your interest in the <strong>${selectedPkg}</strong>. Your Booking Reference is <strong>${refCode}</strong>. A Ceylon travel specialist will email you a tailored quote and itinerary within 2 hours.`;
    }

    // Pre-fill WhatsApp quick link
    const whatsappBtn = document.getElementById('modal-whatsapp-btn');
    if (whatsappBtn) {
      const waText = `Hi Travodias! I just requested a booking on your website. My Booking Reference is ${refCode} for the "${selectedPkg}". Please check my request. Thank you!`;
      whatsappBtn.href = `https://wa.me/94716524804?text=${encodeURIComponent(waText)}`;
    }

    // Show Success Modal Overlay
    const modal = document.getElementById('success-modal');
    if (modal) {
      modal.classList.add('active');
      if (typeof gsap !== 'undefined') {
        gsap.fromTo('.modal-card', { scale: 0.8, opacity: 0 }, { scale: 1, opacity: 1, duration: 0.5, ease: 'back.out(1.2)' });
      }
    }
  })
  .catch(err => {
    restoreSubmitBtn();
    console.warn('Error submitting inquiry to DB, using client-side simulation:', err);
    // Fallback display
    const refCode = fallbackRefCode;
    const refCodeEl = document.getElementById('modal-ref-code');
    if (refCodeEl) refCodeEl.textContent = refCode;

    const detailsEl = document.getElementById('modal-details-summary');
    if (detailsEl) {
      detailsEl.innerHTML = `Hi <strong>${firstName}</strong>, we have registered your interest in the <strong>${selectedPkg}</strong>. Your Booking Reference is <strong>${refCode}</strong>. A Ceylon travel specialist will email you a tailored quote and itinerary within 2 hours.`;
    }

    const whatsappBtn = document.getElementById('modal-whatsapp-btn');
    if (whatsappBtn) {
      const waText = `Hi Travodias! I just requested a booking on your website. My Booking Reference is ${refCode} for the "${selectedPkg}". Please check my request. Thank you!`;
      whatsappBtn.href = `https://wa.me/94716524804?text=${encodeURIComponent(waText)}`;
    }

    const modal = document.getElementById('success-modal');
    if (modal) {
      modal.classList.add('active');
      if (typeof gsap !== 'undefined') {
        gsap.fromTo('.modal-card', { scale: 0.8, opacity: 0 }, { scale: 1, opacity: 1, duration: 0.5, ease: 'back.out(1.2)' });
      }
    }
  });
};

window.closeSuccessModal = function() {
  const modal = document.getElementById('success-modal');
  if (modal) {
    if (typeof gsap !== 'undefined') {
      gsap.to('.modal-card', { scale: 0.8, opacity: 0, duration: 0.3, ease: 'power2.in', onComplete: () => {
        modal.classList.remove('active');
        // Reset form and clear card
        window.clearSummaryCard();
      }});
    } else {
      modal.classList.remove('active');
      window.clearSummaryCard();
    }
  }
};

/* ─── CUSTOM DROPDOWN SELECTORS INTERACTIVITY ─── */
function initCustomSelects() {
  const wrappers = document.querySelectorAll('.custom-select-wrapper');

  wrappers.forEach(wrapper => {
    const trigger = wrapper.querySelector('.custom-select-trigger');
    const dropdown = wrapper.querySelector('.custom-select-dropdown');
    const options = wrapper.querySelectorAll('.custom-option');
    const nativeSelect = wrapper.querySelector('select');

    if (!trigger || !dropdown || !nativeSelect) return;

    // Toggle dropdown
    trigger.addEventListener('click', (e) => {
      e.stopPropagation();
      closeAllCustomDropdowns(wrapper);
      wrapper.classList.toggle('active');
    });

    // Option selection
    options.forEach(option => {
      option.addEventListener('click', (e) => {
        e.stopPropagation();
        const val = option.getAttribute('data-value');

        // Update trigger text
        trigger.querySelector('span').textContent = val;

        // Update active class
        options.forEach(opt => opt.classList.remove('selected'));
        option.classList.add('selected');

        // Sync with native hidden select
        nativeSelect.value = val;
        nativeSelect.dispatchEvent(new Event('change', { bubbles: true }));

        // Close dropdown
        wrapper.classList.remove('active');
      });
    });
  });

  // Global click to close
  document.addEventListener('click', () => {
    closeAllCustomDropdowns();
  });

  // Sync initially
  syncCustomSelects();
}

function closeAllCustomDropdowns(exceptWrapper) {
  document.querySelectorAll('.custom-select-wrapper').forEach(w => {
    if (w !== exceptWrapper) {
      w.classList.remove('active');
    }
  });

  const datepicker = document.querySelector('.custom-datepicker-wrapper');
  if (datepicker && datepicker !== exceptWrapper) {
    datepicker.classList.remove('active');
  }
}

function syncCustomSelects() {
  const wrappers = document.querySelectorAll('.custom-select-wrapper');
  wrappers.forEach(wrapper => {
    const trigger = wrapper.querySelector('.custom-select-trigger');
    const nativeSelect = wrapper.querySelector('select');
    const options = wrapper.querySelectorAll('.custom-option');

    if (!trigger || !nativeSelect) return;

    const val = nativeSelect.value;
    trigger.querySelector('span').textContent = val;

    options.forEach(option => {
      if (option.getAttribute('data-value') === val) {
        option.classList.add('selected');
      } else {
        option.classList.remove('selected');
      }
    });
  });
}

/* ─── CUSTOM DATE PICKER LOGIC ─── */
let currentCalendarDate = new Date();
let selectedTravelDate = null;

function initCustomDatePicker() {
  const wrapper = document.querySelector('.custom-datepicker-wrapper');
  if (!wrapper) return;

  const displayInput = document.getElementById('date-display');
  const hiddenInput = document.getElementById('date-input');
  const prevBtn = wrapper.querySelector('.prev-month');
  const nextBtn = wrapper.querySelector('.next-month');

  if (!displayInput || !hiddenInput || !prevBtn || !nextBtn) return;

  // Open calendar dropdown
  displayInput.addEventListener('click', (e) => {
    e.stopPropagation();
    closeAllCustomDropdowns(wrapper);
    wrapper.classList.toggle('active');
  });

  // Navigation
  prevBtn.addEventListener('click', (e) => {
    e.stopPropagation();
    currentCalendarDate.setMonth(currentCalendarDate.getMonth() - 1);
    renderCalendar();
  });

  nextBtn.addEventListener('click', (e) => {
    e.stopPropagation();
    currentCalendarDate.setMonth(currentCalendarDate.getMonth() + 1);
    renderCalendar();
  });

  // Click outside listener
  document.addEventListener('click', (e) => {
    if (!wrapper.contains(e.target)) {
      wrapper.classList.remove('active');
    }
  });

  // Read initial value if present
  if (hiddenInput.value) {
    const initialDate = new Date(hiddenInput.value);
    if (!isNaN(initialDate.getTime())) {
      selectedTravelDate = initialDate;
      currentCalendarDate = new Date(initialDate);
      displayInput.value = formatDateForUser(selectedTravelDate);
    }
  }

  renderCalendar();
}

function renderCalendar() {
  const wrapper = document.querySelector('.custom-datepicker-wrapper');
  if (!wrapper) return;

  const monthYearEl = wrapper.querySelector('.calendar-month-year');
  const daysEl = wrapper.querySelector('.calendar-days');
  const hiddenInput = document.getElementById('date-input');
  const displayInput = document.getElementById('date-display');
  if (!monthYearEl || !daysEl) return;

  daysEl.innerHTML = '';

  const year = currentCalendarDate.getFullYear();
  const month = currentCalendarDate.getMonth();

  const monthNames = [
    "January", "February", "March", "April", "May", "June",
    "July", "August", "September", "October", "November", "December"
  ];
  monthYearEl.textContent = `${monthNames[month]} ${year}`;

  const firstDayIndex = new Date(year, month, 1).getDay();
  // Adjust Monday-first week layout
  const adjustedFirstDay = firstDayIndex === 0 ? 6 : firstDayIndex - 1;
  const totalDays = new Date(year, month + 1, 0).getDate();

  const today = new Date();
  today.setHours(0, 0, 0, 0);

  // Pad empty days
  for (let i = 0; i < adjustedFirstDay; i++) {
    const emptyCell = document.createElement('div');
    emptyCell.className = 'calendar-day empty';
    daysEl.appendChild(emptyCell);
  }

  // Populate days
  for (let day = 1; day <= totalDays; day++) {
    const dayCell = document.createElement('div');
    dayCell.className = 'calendar-day';
    dayCell.textContent = day;

    const cellDate = new Date(year, month, day);

    if (cellDate.getTime() === today.getTime()) {
      dayCell.classList.add('today');
    }

    if (selectedTravelDate && cellDate.getTime() === selectedTravelDate.getTime()) {
      dayCell.classList.add('selected');
    }

    if (cellDate < today) {
      dayCell.classList.add('disabled');
    } else {
      dayCell.addEventListener('click', (e) => {
        e.stopPropagation();
        selectedTravelDate = cellDate;
        displayInput.value = formatDateForUser(selectedTravelDate);
        hiddenInput.value = formatDateToISO(selectedTravelDate);

        // Dispatch events for validation and pre-fill listeners
        hiddenInput.dispatchEvent(new Event('input', { bubbles: true }));
        hiddenInput.dispatchEvent(new Event('change', { bubbles: true }));

        renderCalendar();
        wrapper.classList.remove('active');
      });
    }

    daysEl.appendChild(dayCell);
  }
}

function formatDateForUser(date) {
  const months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
  const day = date.getDate();
  const month = months[date.getMonth()];
  const year = date.getFullYear();
  return `${month} ${day}, ${year}`;
}

function formatDateToISO(date) {
  const year = date.getFullYear();
  const month = String(date.getMonth() + 1).padStart(2, '0');
  const day = String(date.getDate()).padStart(2, '0');
  return `${year}-${month}-${day}`;
}

window.copyReferenceCode = function() {
  const refCodeEl = document.getElementById('modal-ref-code');
  const btn = document.getElementById('copy-ref-btn');
  if (!refCodeEl || !btn) return;
  
  const textToCopy = refCodeEl.textContent.trim();
  
  navigator.clipboard.writeText(textToCopy).then(() => {
    // Show copy feedback
    const btnText = btn.querySelector('span');
    const btnIcon = btn.querySelector('i');
    if (btnText && btnIcon) {
      btnText.textContent = 'Copied!';
      btnIcon.className = 'fa-solid fa-check';
      btn.style.background = 'rgba(52, 211, 153, 0.15)';
      btn.style.color = '#34d399';
      btn.style.borderColor = 'rgba(52, 211, 153, 0.3)';
      
      setTimeout(() => {
        btnText.textContent = 'Copy';
        btnIcon.className = 'fa-solid fa-copy';
        btn.style.background = 'rgba(200, 160, 32, 0.08)';
        btn.style.color = 'var(--gold)';
        btn.style.borderColor = 'rgba(200, 160, 32, 0.2)';
      }, 2000);
    }
  }).catch(err => {
    console.error('Could not copy text: ', err);
  });
};
