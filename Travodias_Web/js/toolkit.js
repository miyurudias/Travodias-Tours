/* ──────────────────────────────────────────────────────────────────────────
   TRAVODIAS TOURS & TRAVELS — TRAVELER TOOLKIT (WEATHER & CURRENCY)
   ────────────────────────────────────────────────────────────────────────── */

document.addEventListener('DOMContentLoaded', () => {
  initToolkit();
});

function initToolkit() {
  const weatherData = {
    colombo: { temp: 30, desc: 'Humid & Sunny' },
    kandy: { temp: 24, desc: 'Misty Highlands' },
    sigiriya: { temp: 29, desc: 'Clear Skies' },
    ella: { temp: 18, desc: 'Cool Breeze' },
    downsouth: { temp: 28, desc: 'Tropical Coastline' },
    trinco: { temp: 32, desc: 'Sunny Beach Front' }
  };

  const weatherCards = document.querySelectorAll('.weather-card');
  
  function updateWeather() {
    weatherCards.forEach(card => {
      const city = card.dataset.city;
      const data = weatherData[city];
      if (!data) return;

      const variation = Math.round((Math.random() - 0.5) * 2);
      const newTemp = data.temp + variation;
      
      const tempDisplay = card.querySelector('.weather-temp');
      const descDisplay = card.querySelector('.weather-desc');
      
      if (tempDisplay) tempDisplay.textContent = `${newTemp}°C`;
      if (descDisplay) descDisplay.textContent = data.desc;
    });
  }
  
  if (weatherCards.length > 0) {
    updateWeather();
    setInterval(updateWeather, 6000);
  }

  // Currency Converter math
  const amountInput = document.getElementById('currency-amount');
  const currencySelect = document.getElementById('currency-select');
  const convertedAmount = document.getElementById('converted-amount');
  
  const coconutsVal = document.getElementById('scale-coconuts');
  const tuktuksVal = document.getElementById('scale-tuktuks');
  const hoppersVal = document.getElementById('scale-hoppers');
  const teaVal = document.getElementById('scale-tea');

  const rates = {
    USD: 300,
    EUR: 325,
    GBP: 380,
    AUD: 200
  };

  function performConversion() {
    if (!amountInput) return;
    const amount = parseFloat(amountInput.value) || 0;
    const curr = currencySelect ? currencySelect.value : 'USD';
    const rate = rates[curr] || 300;
    
    const lkr = amount * rate;
    
    if (convertedAmount) {
      convertedAmount.textContent = `${lkr.toLocaleString(undefined, {minimumFractionDigits: 0, maximumFractionDigits: 0})} LKR`;
    }

    const coconutsCount = Math.round(lkr / 150);
    const tuktukCount = Math.round(lkr / 500);
    const hoppersCount = Math.round(lkr / 100);
    const teaCount = Math.round(lkr / 80);

    if (coconutsVal) coconutsVal.textContent = coconutsCount.toLocaleString();
    if (tuktuksVal) tuktuksVal.textContent = tuktukCount.toLocaleString();
    if (hoppersVal) hoppersVal.textContent = hoppersCount.toLocaleString();
    if (teaVal) teaVal.textContent = teaCount.toLocaleString();
  }

  // Hook up +/- buttons
  const decBtn = document.getElementById('amount-dec');
  const incBtn = document.getElementById('amount-inc');

  if (decBtn && amountInput) {
    decBtn.addEventListener('click', () => {
      let currentVal = parseInt(amountInput.value) || 0;
      if (currentVal > 1) {
        amountInput.value = currentVal - 1;
        performConversion();
      }
    });
  }

  if (incBtn && amountInput) {
    incBtn.addEventListener('click', () => {
      let currentVal = parseInt(amountInput.value) || 0;
      amountInput.value = currentVal + 1;
      performConversion();
    });
  }

  // Custom Dropdown click handlers
  const dropdown = document.getElementById('custom-currency-dropdown');
  const triggerBtn = document.getElementById('currency-trigger-btn');
  const triggerText = triggerBtn ? triggerBtn.querySelector('.trigger-text') : null;
  const dropdownItems = dropdown ? dropdown.querySelectorAll('.dropdown-item') : [];

  if (triggerBtn && dropdown) {
    triggerBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      dropdown.classList.toggle('active');
    });

    dropdownItems.forEach(item => {
      item.addEventListener('click', (e) => {
        e.stopPropagation();
        const value = item.dataset.value;
        
        // Update value of hidden input
        if (currencySelect) {
          currencySelect.value = value;
        }
        
        // Update trigger button UI
        if (triggerText) {
          triggerText.textContent = value;
        }
        
        // Remove and set selection highlight
        dropdownItems.forEach(i => i.classList.remove('selected'));
        item.classList.add('selected');
        
        // Close dropdown & calculate
        dropdown.classList.remove('active');
        performConversion();
      });
    });

    // Close dropdown on clicking outside
    document.addEventListener('click', () => {
      dropdown.classList.remove('active');
    });
  }

  if (amountInput) {
    amountInput.addEventListener('input', performConversion);
    performConversion();
  }
}
