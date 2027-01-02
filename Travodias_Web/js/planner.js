/* ──────────────────────────────────────────────────────────────────────────
   TRAVODIAS TOURS & TRAVELS —bespoke TRIP PLANNER & BUDGET SPLITTER
   ────────────────────────────────────────────────────────────────────────── */

document.addEventListener('DOMContentLoaded', () => {
  initItineraryPlanner();
});

function initItineraryPlanner() {
  const steps = document.querySelectorAll('.planner-step-content');
  const indicators = document.querySelectorAll('.step-indicator');
  const nextBtn = document.getElementById('planner-next');
  const prevBtn = document.getElementById('planner-prev');
  const spiceWarning = document.getElementById('spice-warning');
  
  if (steps.length === 0) return;
  
  let currentStep = 0;
  let currentTravelersCount = 1;
  const params = new URLSearchParams(location.search);
  const stops = params.has('stops') ? [...new Set(params.get('stops').split(','))]
    .filter(id => Object.hasOwn(tripStops.names,id)).map(id => tripStops.names[id]) : tripStops.route;
  const routeNote = document.querySelector('.inner-desc');
  if (stops.length) {
    routeNote.textContent = 'Your stops · ' + stops.join(' → ');
    const edit = document.createElement('a');
    edit.href = 'index.php#build';
    edit.textContent = 'Edit route';
    edit.style.textDecoration = 'underline';
    routeNote.append(' · ',edit);
  }
  
  const choices = {
    companion: '',
    vibe: '',
    duration: '',
    budget: '',
    diet: '',
    spice: ''
  };

  const labels = {
    companion: {
      solo: '<i class="fa-solid fa-user"></i> Solo',
      couple: '<i class="fa-solid fa-user-group"></i> Couple',
      family: '<i class="fa-solid fa-people-roof"></i> Family',
      friends: '<i class="fa-solid fa-users"></i> Group'
    },
    vibe: {
      adventure: '<i class="fa-solid fa-person-hiking"></i> Adventure',
      heritage: '<i class="fa-solid fa-landmark"></i> Heritage',
      wildlife: '<i class="fa-solid fa-paw"></i> Wildlife',
      ayurveda: '<i class="fa-solid fa-leaf"></i> Wellness'
    },
    duration: {
      '3': '3 Days',
      '7': '7 Days',
      '5': '<i class="fa-solid fa-clock"></i> 5 Days',
      '10': '<i class="fa-solid fa-calendar-days"></i> 10 Days',
      '14': '<i class="fa-solid fa-map"></i> 14 Days'
    },
    budget: {
      backpacker: '<i class="fa-solid fa-compass"></i> Comfort',
      comfort: '<i class="fa-solid fa-hotel"></i> Boutique',
      luxury: '<i class="fa-solid fa-crown"></i> Luxury'
    },
    diet: {
      standard: '<i class="fa-solid fa-bowl-rice"></i> Curry-Lover',
      vegan: '<i class="fa-solid fa-carrot"></i> Vegan',
      halal: '<i class="fa-solid fa-certificate"></i> Halal',
      gluten: '<i class="fa-solid fa-wheat-awn"></i> Gluten-Free'
    },
    spice: {
      tourist: '<i class="fa-solid fa-glass-water"></i> Tourist Mild',
      brave: '<i class="fa-solid fa-pepper-hot"></i> Brave Expat',
      local: '<i class="fa-solid fa-fire-flame-simple"></i> True Lankan',
      grandma: '<i class="fa-solid fa-fire"></i> Grandma Fire'
    }
  };

  const defaultLabels = {
    companion: '<i class="fa-solid fa-user"></i> Companion',
    vibe: '<i class="fa-solid fa-wand-magic-sparkles"></i> Theme',
    duration: '<i class="fa-solid fa-calendar-days"></i> Duration',
    budget: '<i class="fa-solid fa-credit-card"></i> Budget',
    diet: '<i class="fa-solid fa-utensils"></i> Diet',
    spice: '<i class="fa-solid fa-pepper-hot"></i> Spice'
  };

  function updateSummaryBar() {
    Object.keys(choices).forEach(key => {
      const tag = document.querySelector(`.summary-tag[data-summary="${key}"]`);
      if (!tag) return;
      
      const val = choices[key];
      if (val) {
        tag.classList.add('selected');
        tag.innerHTML = labels[key][val] || val;
      } else {
        tag.classList.remove('selected');
        tag.innerHTML = defaultLabels[key];
      }
    });
  }

  // Option selection handler
  document.querySelectorAll('.option-card').forEach(card => {
    card.setAttribute('role','button');
    card.tabIndex = 0;
    card.setAttribute('aria-pressed','false');
    card.onkeydown = event => {
      if (event.key === 'Enter' || event.key === ' ') {
        event.preventDefault();
        card.click();
      }
    };
    card.addEventListener('click', () => {
      const type = card.dataset.type;
      const val = card.dataset.value;
      
      card.parentNode.querySelectorAll('.option-card').forEach(c => {
        c.classList.remove('selected');
        c.setAttribute('aria-pressed','false');
      });
      card.setAttribute('aria-pressed','true');
      if (type === 'companion') currentTravelersCount = {solo:1,couple:2,family:4,friends:6}[val];
      card.classList.add('selected');
      
      choices[type] = val;
      updateSummaryBar();
      
      // Local spice warning tooltip toggle
      if (type === 'spice') {
        if (val === 'local' || val === 'grandma') {
          spiceWarning.classList.add('visible');
          if (val === 'grandma') {
            spiceWarning.innerHTML = `<i class="fa-solid fa-fire"></i> <strong>Grandma Fire Level:</strong> Warning! Our guides will request medical clearance before you eat this curry. Keep curd/yogurt ready.`;
          } else {
            spiceWarning.innerHTML = `<i class="fa-solid fa-pepper-hot"></i> <strong>True Lankan:</strong> Local Sri Lankan spices will trigger immediate tears of joy. Proceed at your own risk!`;
          }
        } else {
          spiceWarning.classList.remove('visible');
        }
      }
      
      if (type === 'spice') generateItineraryBoardingPass();
      updateNavButtons();
    });
  });

  function updateNavButtons() {
    const currentGroup = steps[currentStep].dataset.step;
    nextBtn.disabled = !choices[currentGroup];
  }

  function showStep(idx) {
    const isInitial = (currentStep === idx && idx === 0);
    const direction = idx > currentStep ? 'next' : 'prev';
    
    // Update connected progress line
    const progressLine = document.getElementById('planner-progress-line');
    if (progressLine) {
      const percent = (idx / (steps.length - 1)) * 100;
      progressLine.style.width = `${percent}%`;
    }

    steps.forEach((step, i) => {
      const isActive = i === idx;
      step.classList.toggle('active', isActive);
      if (isActive) {
        if (isInitial) {
          step.style.animation = 'fadeIn 0.5s ease forwards';
        } else {
          step.style.animation = direction === 'next' ? 'slideInRight 0.4s var(--ease-premium) forwards' : 'slideInLeft 0.4s var(--ease-premium) forwards';
        }
      }
      if (indicators[i]) {
        indicators[i].classList.toggle('active', isActive);
        indicators[i].classList.toggle('completed', i < idx);
      }
    });
    
    currentStep = idx;
    prevBtn.style.display = idx === 0 ? 'none' : 'inline-flex';
    
    const passWrap = document.getElementById('boarding-pass-wrap');
    if (idx === steps.length - 1) {
      nextBtn.innerHTML = 'Review enquiry <i class="fa-solid fa-paper-plane"></i>';
      if (choices.spice) generateItineraryBoardingPass();
    } else {
      nextBtn.innerHTML = 'Next <i class="fa-solid fa-chevron-right"></i>';
      if (passWrap) {
        passWrap.innerHTML = '';
      }
    }
    
    updateNavButtons();
  }

  if (nextBtn) {
    nextBtn.addEventListener('click', () => {
      if (currentStep < steps.length - 1) {
        showStep(currentStep + 1);
      } else {
        // Route to contact page and pre-fill parameters
        const route = getRoute(choices.vibe, choices.duration);
        const queryParams = new URLSearchParams({
          vibe: choices.vibe,
          travelers: currentTravelersCount,
          companion: choices.companion,
          duration: choices.duration,
          budget: choices.budget,
          diet: choices.diet,
          spice: choices.spice,
          route: route.join(' -> ')
        });
        
        window.location.href = `contact.php?${queryParams.toString()}`;
      }
    });
  }

  if (prevBtn) {
    prevBtn.addEventListener('click', () => {
      if (currentStep > 0) {
        showStep(currentStep - 1);
      }
    });
  }

  // Make step indicators clickable for navigating to completed/reachable steps
  indicators.forEach((indicator, idx) => {
    indicator.style.cursor = 'pointer';
    indicator.addEventListener('click', () => {
      // Check if all previous steps have been selected/completed
      let canNavigate = true;
      for (let i = 0; i < idx; i++) {
        const stepName = steps[i].dataset.step;
        if (!choices[stepName]) {
          canNavigate = false;
          break;
        }
      }
      if (canNavigate) {
        showStep(idx);
      }
    });
  });

  function getRoute(vibe, duration) {
    if (stops.length) return stops;
    const d = parseInt(duration) || 10;
    if (d === 3) return ['Colombo', {heritage:'Kandy',adventure:'Kitulgala',wildlife:'Udawalawe',ayurveda:'Wadduwa'}[vibe], 'Colombo'];
    if (vibe === 'heritage') {
      return d <= 5 
        ? ['Colombo', 'Kandy', 'Sigiriya', 'Colombo']
        : ['Colombo', 'Kandy', 'Sigiriya', 'Jaffna', 'Trincomalee', 'Colombo'];
    } else if (vibe === 'adventure') {
      return d <= 5
        ? ['Colombo', 'Ella', 'Downsouth', 'Colombo']
        : ['Colombo', 'Kandy', 'Ella', 'Yala Safari', 'Downsouth', 'Colombo'];
    } else if (vibe === 'wildlife') {
      return d <= 5
        ? ['Colombo', 'Yala Safari', 'Downsouth', 'Colombo']
        : ['Colombo', 'Kandy', 'Sigiriya', 'Ella', 'Yala Safari', 'Mirissa Beach', 'Colombo'];
    } else { // wellness
      return d <= 5
        ? ['Colombo', 'Wadduwa Retreat', 'Downsouth', 'Colombo']
        : ['Colombo', 'Kandy', 'Ella Hills', 'Southern Coast Wellness', 'Colombo'];
    }
  }

  function generateItineraryBoardingPass() {
    const route = getRoute(choices.vibe, choices.duration);
    const passWrap = document.getElementById('boarding-pass-wrap');
    if (!passWrap) return;
    
    let localAdvice = '';
    if (choices.spice === 'grandma') {
      localAdvice = "🌶️ GRANDMA LEVEL: We have warned your stomach. Pack some ginger tea.";
    } else if (choices.vibe === 'adventure') {
      localAdvice = "🚂 HIGHLAND TRAIN: Do not hang too far out the carriage door; tea bushes whip back!";
    } else if (choices.vibe === 'wildlife') {
      localAdvice = "🐘 MINNERIYA SAFARI: Wild elephants have the right of way. No horn honking allowed.";
    } else {
      localAdvice = "🇱🇰 HEAD WAGGLE: Sideways gesture means 'Yes', 'Okay', or 'Agree'. Extremely useful.";
    }

    // Cost Breakdown Logic
    const days = parseInt(choices.duration) || 10;
    const isLuxury = choices.budget === 'luxury';
    const isComfort = choices.budget === 'comfort';
    
    let basePerPersonRate = 45; // Backpacker
    if (isLuxury) basePerPersonRate = 270;
    else if (isComfort) basePerPersonRate = 110;

    const transportFlatRate = 50; // flat vehicle cost per day

    function calculateValues() {
      const transportCost = transportFlatRate * days;
      const staysCost = basePerPersonRate * days * currentTravelersCount;
      const totalCost = transportCost + staysCost;
      const perPersonCost = Math.round(totalCost / currentTravelersCount);

      return {
        transport: transportCost,
        stays: staysCost,
        total: totalCost,
        perPerson: perPersonCost
      };
    }

    // Build markup
    passWrap.innerHTML = `
      <div class="boarding-pass">
        <div class="pass-header">
          <div class="pass-brand">TRAVOD<span>IAS</span></div>
          <div class="pass-class">${labels.budget[choices.budget]} · ${choices.vibe.toUpperCase()}</div>
        </div>
        <div class="pass-grid">
          <div class="pass-info">
            <label>Traveler Type</label>
            <p>${choices.companion.toUpperCase()}</p>
          </div>
          <div class="pass-info">
            <label>Duration</label>
            <p>${choices.duration} DAYS</p>
          </div>
          <div class="pass-info">
            <label>Dietary Profile</label>
            <p>${choices.diet.toUpperCase()}</p>
          </div>
          <div class="pass-route">
            <label>${stops.length ? 'Your preferred stops' : 'Suggested route'}</label>
            <p>${route.join(' ➔ ')}</p>
          </div>
          <div class="pass-info" style="grid-column: span 3;">
            <label>Local wisdom warning</label>
            <p style="font-size: 13.5px; font-weight: 500; color: var(--gold-light);">${localAdvice}</p>
          </div>
        </div>
        
        <!-- Cost Breakdown & Group Splitter Widget -->
        <div class="budget-breakdown-box">
          <div class="budget-breakdown-title"><i class="fa-solid fa-file-invoice-dollar"></i> Itinerary Price Estimate</div>
          <div class="budget-item-row">
            <span>Shared Private AC Chauffeur (Car + Fuel):</span>
            <strong id="pass-transport">$0</strong>
          </div>
          <div class="budget-item-row">
            <span>Hotel Stays, Breakfasts &amp; Excursions:</span>
            <strong id="pass-stays">$0</strong>
          </div>
          <div class="budget-item-row">
            <span>Total Package Price:</span>
            <strong id="pass-total" style="color: var(--gold); font-size: 16px;">$0</strong>
          </div>
          <div class="budget-splitter-row">
            <span>Split Cost Between Travelers:</span>
            <div class="budget-split-control">
              <button class="budget-split-btn" id="split-dec" type="button"><i class="fa-solid fa-minus"></i></button>
              <span class="budget-split-display" id="split-travelers-display">1</span>
              <button class="budget-split-btn" id="split-inc" type="button"><i class="fa-solid fa-plus"></i></button>
            </div>
          </div>
          <div class="budget-item-row" style="border-top: 1px dashed rgba(255,255,255,0.1); border-bottom: none; padding-top: 16px; margin-top: 8px;">
            <span>Cost Per Person:</span>
            <span class="budget-per-person" id="split-per-person-display">$0</span>
          </div>
        </div>
        
        <!-- WhatsApp Call to Action -->
        <div style="text-align: center;">
          <a href="#" id="planner-wa-btn" class="btn btn-whatsapp" target="_blank" style="width: 100%;">
            <i class="fa-brands fa-whatsapp" style="font-size: 18px; margin-right: 8px;"></i>
            Inquire Itinerary on WhatsApp
          </a>
        </div>

        <div class="pass-footer">
          <div class="pass-barcode">||||||| | ||||| || |||</div>
          <div style="text-align: right;">
            <p style="font-size: 9px; letter-spacing: 1px; color: var(--text-muted);">BOARDING CODE</p>
            <p style="font-size: 14px; font-weight: 700; color: var(--gold);">SL-${Math.floor(1000 + Math.random()*9000)}</p>
          </div>
        </div>
      </div>
    `;

    // Hook up cost splitter buttons inside boarding pass
    const transportVal = document.getElementById('pass-transport');
    const staysVal = document.getElementById('pass-stays');
    const totalVal = document.getElementById('pass-total');
    const travelersDisplay = document.getElementById('split-travelers-display');
    const perPersonDisplay = document.getElementById('split-per-person-display');

    function refreshCostSplit() {
      const costs = calculateValues();
      transportVal.textContent = `$${costs.transport.toLocaleString()}`;
      staysVal.textContent = `$${costs.stays.toLocaleString()}`;
      totalVal.textContent = `$${costs.total.toLocaleString()}`;
      travelersDisplay.textContent = currentTravelersCount;
      perPersonDisplay.textContent = `$${costs.perPerson.toLocaleString()} / person`;
      
      // Update WhatsApp link with selections
      const waBtn = document.getElementById('planner-wa-btn');
      if (waBtn) {
        const routeStr = route.join(' -> ');
        const waMsg = `Hi Travodias! I built a custom itinerary with your Trip Builder:
- Route: ${routeStr}
- Style: ${choices.vibe.toUpperCase()} (${choices.budget === 'comfort' ? 'Boutique' : choices.budget === 'backpacker' ? 'Comfort' : 'Luxury'})
- Travelers: ${currentTravelersCount} (${choices.companion.toUpperCase()})
- Duration: ${choices.duration} Days
- Diet: ${choices.diet.toUpperCase()} (Spice: ${choices.spice.toUpperCase()})
- Estimated Quote: $${costs.total.toLocaleString()} ($${costs.perPerson.toLocaleString()}/person)
Could you please confirm availability and customize this further for us?`;
        waBtn.href = `https://wa.me/94716524804?text=${encodeURIComponent(waMsg)}`;
      }
    }

    document.getElementById('split-dec').addEventListener('click', () => {
      if (currentTravelersCount > 1) {
        currentTravelersCount--;
        refreshCostSplit();
      }
    });

    document.getElementById('split-inc').addEventListener('click', () => {
      if (currentTravelersCount < 10) {
        currentTravelersCount++;
        refreshCostSplit();
      }
    });

    // Run initial calculation
    refreshCostSplit();
  }

  document.querySelectorAll('.option-card').forEach(card => {
    const {type,value} = card.dataset;
    if (['companion','duration'].includes(type) && params.get(type) === value) card.click();
  });
  showStep(0);
  updateSummaryBar();
}
