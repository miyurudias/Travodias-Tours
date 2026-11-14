/**
 * Travodias Tours — Shared Admin UX & Component Helpers
 */

document.addEventListener("DOMContentLoaded", () => {
  initToasts();
  initConfirmDialog();
  initLoadingIndicator();
  initPickers();
  initFormTransitions();
});

/* ──────────────────────────────────────────────────────────────────────────
   1. TOAST ALERTS SYSTEM
   ────────────────────────────────────────────────────────────────────────── */
let toastContainer = null;

function initToasts() {
  // Create toast container if it doesn't exist
  toastContainer = document.getElementById("toast-container");
  if (!toastContainer) {
    toastContainer = document.createElement("div");
    toastContainer.id = "toast-container";
    document.body.appendChild(toastContainer);
  }

  // Intercept PHP server-rendered alerts and convert them to modern toasts
  const phpErrorAlert = document.querySelector(".login-alert");
  if (phpErrorAlert) {
    const text = phpErrorAlert.textContent.replace(/[\n\r]+/g, ' ').trim();
    showToast("Error Occurred", text, "error");
    phpErrorAlert.style.display = "none";
  }

  const phpSuccessAlert = document.querySelector(".badge-closed[style*='display: block']");
  if (phpSuccessAlert) {
    const text = phpSuccessAlert.textContent.replace(/[\n\r]+/g, ' ').trim();
    showToast("Success", text, "success");
    phpSuccessAlert.style.display = "none";
  }
}

/**
 * Trigger a premium glassmorphic toast notification
 * @param {string} title
 * @param {string} message
 * @param {'success'|'error'|'info'} type
 */
function showToast(title, message, type = "info") {
  if (!toastContainer) initToasts();

  const toast = document.createElement("div");
  toast.className = `toast toast-${type}`;

  let icon = "fa-info-circle";
  if (type === "success") icon = "fa-circle-check";
  else if (type === "error") icon = "fa-circle-exclamation";

  toast.innerHTML = `
    <span class="toast-icon"><i class="fa-solid ${icon}"></i></span>
    <div class="toast-content">
      <div class="toast-title">${title}</div>
      <div class="toast-message">${message}</div>
    </div>
    <button class="toast-close" type="button"><i class="fa-solid fa-xmark"></i></button>
  `;

  toastContainer.appendChild(toast);

  // Trigger browser paint to ensure transition works
  setTimeout(() => {
    toast.classList.add("show");
  }, 10);

  // Close button listener
  toast.querySelector(".toast-close").addEventListener("click", () => {
    dismissToast(toast);
  });

  // Auto dismiss after 5 seconds
  setTimeout(() => {
    dismissToast(toast);
  }, 5000);
}

function dismissToast(toast) {
  toast.classList.remove("show");
  setTimeout(() => {
    if (toast.parentNode) {
      toast.parentNode.removeChild(toast);
    }
  }, 400);
}

/* ──────────────────────────────────────────────────────────────────────────
   2. CUSTOM GLASSMORPHIC CONFIRMATION DIALOG
   ────────────────────────────────────────────────────────────────────────── */
let confirmOverlay = null;
let confirmTitleEl = null;
let confirmMsgEl = null;
let confirmYesBtn = null;
let confirmNoBtn = null;
let confirmCallback = null;

function initConfirmDialog() {
  confirmOverlay = document.createElement("div");
  confirmOverlay.className = "confirm-overlay";
  confirmOverlay.innerHTML = `
    <div class="confirm-card">
      <div class="confirm-icon-wrap">
        <i class="fa-solid fa-triangle-exclamation"></i>
      </div>
      <div class="confirm-title" id="confirm-title">Are you sure?</div>
      <div class="confirm-msg" id="confirm-msg">This action cannot be undone.</div>
      <div class="confirm-actions">
        <button class="btn btn-outline" id="confirm-btn-no" type="button">Cancel</button>
        <button class="btn btn-danger" id="confirm-btn-yes" type="button" style="background: rgba(239, 68, 68, 0.85); color: white;">Confirm</button>
      </div>
    </div>
  `;

  document.body.appendChild(confirmOverlay);

  confirmTitleEl = document.getElementById("confirm-title");
  confirmMsgEl = document.getElementById("confirm-msg");
  confirmYesBtn = document.getElementById("confirm-btn-yes");
  confirmNoBtn = document.getElementById("confirm-btn-no");

  confirmNoBtn.addEventListener("click", closeConfirmDialog);
  confirmOverlay.addEventListener("click", (e) => {
    if (e.target === confirmOverlay) closeConfirmDialog();
  });

  confirmYesBtn.addEventListener("click", () => {
    if (confirmCallback) confirmCallback();
    closeConfirmDialog();
  });

  // Intercept standard confirm calls on delete/action buttons
  // Look for elements with inline onclick confirm functions
  document.body.addEventListener("click", (e) => {
    const target = e.target.closest("[onclick], [href]");
    if (!target) return;

    // 1. Intercept links with native confirm logic in onclick
    const onclickStr = target.getAttribute("onclick") || "";
    if (onclickStr.includes("confirm(")) {
      e.preventDefault();
      e.stopPropagation();

      // Extract prompt message
      let msg = "Are you sure you want to proceed?";
      const match = onclickStr.match(/confirm\(['"](.*?)['"]\)/);
      if (match && match[1]) {
        msg = match[1];
      }

      showConfirmDialog("Action Confirmation", msg, () => {
        // Temporarily remove onclick to avoid loops, execute action, then restore
        target.removeAttribute("onclick");
        if (target.tagName === "A") {
          showLoading("Processing request...");
          window.location.href = target.href;
        } else if (target.type === "submit" || target.closest("form")) {
          const form = target.closest("form");
          if (form) {
            showLoading("Processing request...");
            // Find submit input name/value and append to form before submit
            if (target.name) {
              const hiddenInput = document.createElement("input");
              hiddenInput.type = "hidden";
              hiddenInput.name = target.name;
              hiddenInput.value = target.value || "1";
              form.appendChild(hiddenInput);
            }
            form.submit();
          }
        } else {
          target.click();
        }
        setTimeout(() => target.setAttribute("onclick", onclickStr), 100);
      });
    }

    // 2. Intercept forms that rely on onsubmit="return confirm(...)"
    const form = target.closest("form");
    if (form && form.getAttribute("onsubmit") && form.getAttribute("onsubmit").includes("confirm(")) {
      const onsubmitStr = form.getAttribute("onsubmit");
      e.preventDefault();
      e.stopPropagation();

      let msg = "Confirm form submission?";
      const match = onsubmitStr.match(/confirm\(['"](.*?)['"]\)/);
      if (match && match[1]) {
        msg = match[1];
      }

      showConfirmDialog("Submit Confirmation", msg, () => {
        showLoading("Processing request...");
        form.removeAttribute("onsubmit");
        form.submit();
        setTimeout(() => form.setAttribute("onsubmit", onsubmitStr), 100);
      });
    }
  }, true);

  // 3. Intercept form submits directly (e.g. keyboard submit)
  document.addEventListener("submit", (e) => {
    const form = e.target;
    const onsubmitStr = form.getAttribute("onsubmit") || "";
    if (onsubmitStr.includes("confirm(")) {
      e.preventDefault();
      e.stopPropagation();

      let msg = "Confirm form submission?";
      const match = onsubmitStr.match(/confirm\(['"](.*?)['"]\)/);
      if (match && match[1]) {
        msg = match[1];
      }

      showConfirmDialog("Action Confirmation", msg, () => {
        showLoading("Processing request...");
        form.removeAttribute("onsubmit");
        form.submit();
        setTimeout(() => form.setAttribute("onsubmit", onsubmitStr), 100);
      });
    }
  }, true);
}

function showConfirmDialog(title, message, onConfirm) {
  confirmTitleEl.textContent = title;
  confirmMsgEl.textContent = message;
  confirmCallback = onConfirm;
  confirmOverlay.classList.add("active");
}

function closeConfirmDialog() {
  confirmOverlay.classList.remove("active");
  confirmCallback = null;
}


/* ──────────────────────────────────────────────────────────────────────────
   3. FORM LOADING INDICATOR
   ────────────────────────────────────────────────────────────────────────── */
let loadingOverlay = null;

function initLoadingIndicator() {
  loadingOverlay = document.createElement("div");
  loadingOverlay.id = "loading-overlay";
  loadingOverlay.innerHTML = `
    <div class="spinner-ring"></div>
    <div class="loading-text" id="loading-text">Saving changes...</div>
  `;
  document.body.appendChild(loadingOverlay);

  // Monitor form submissions
  document.addEventListener("submit", (e) => {
    // Exclude simple search/filter forms
    const form = e.target;
    if (form.classList.contains("filters-row") || form.action.includes("search") || form.method.toLowerCase() === "get") {
      return;
    }

    let text = "Saving changes...";
    // Adapt text based on submit button
    const submitBtn = form.querySelector("button[type='submit'], input[type='submit']");
    if (submitBtn) {
      const btnText = submitBtn.textContent.trim().toLowerCase();
      if (btnText.includes("delete") || btnText.includes("remove")) {
        text = "Deleting item...";
      } else if (btnText.includes("add") || btnText.includes("create")) {
        text = "Creating entry...";
      } else if (btnText.includes("update") || btnText.includes("save")) {
        text = "Updating entry...";
      } else if (btnText.includes("register")) {
        text = "Registering user...";
      }
    }
    showLoading(text);
  });
}

function showLoading(message = "Saving changes...") {
  const textEl = document.getElementById("loading-text");
  if (textEl) textEl.textContent = message;
  if (loadingOverlay) loadingOverlay.classList.add("active");
}

function hideLoading() {
  if (loadingOverlay) loadingOverlay.classList.remove("active");
}


/* ──────────────────────────────────────────────────────────────────────────
   4. CURATED FONTAWESOME ICON & EMOJI PICKERS
   ────────────────────────────────────────────────────────────────────────── */
let pickerOverlay = null;
let pickerTitleEl = null;
let pickerSearchInput = null;
let pickerTabsEl = null;
let pickerGridEl = null;
let activePickerTarget = null; // The input field being updated
let activePickerType = "icon"; // 'icon' or 'emoji'

// Curated Icons Categories
const iconData = {
  "Landmarks": [
    "fa-map-pin", "fa-location-dot", "fa-gopuram", "fa-mountain", "fa-archway",
    "fa-monument", "fa-church", "fa-mosque", "fa-tree", "fa-campground", "fa-compass", "fa-earth-asia"
  ],
  "Activities": [
    "fa-camera-retro", "fa-star", "fa-fire", "fa-binoculars", "fa-person-hiking",
    "fa-water", "fa-umbrella-beach", "fa-fish", "fa-paw", "fa-leaf", "fa-sun", "fa-spa"
  ],
  "Transport": [
    "fa-train", "fa-bus", "fa-car", "fa-van-shuttle", "fa-plane", "fa-ship", "fa-motorcycle", "fa-bicycle"
  ],
  "Accommodations": [
    "fa-hotel", "fa-bed", "fa-utensils", "fa-mug-hot", "fa-martini-glass-citrus"
  ],
  "Utilities": [
    "fa-tag", "fa-heart", "fa-flag", "fa-route", "fa-calendar-days", "fa-clock", "fa-ticket", "fa-wallet"
  ]
};

// Curated Emojis Categories
const emojiData = {
  "Flags": [
    "🌍", "🇬🇧", "🇩🇪", "🇫🇷", "🇦🇺", "🇮🇳", "🇺🇸", "🇨🇦", "🇷🇺", "🇨🇳", "🇯🇵", "🇮🇹", "🇳🇱", "🇨🇭", "🇱🇰"
  ],
  "Travel & Nature": [
    "✈️", "🚢", "🚆", "🛺", "🧗", "🏄", "🏊", "🦁", "🐘", "🐆", "🏖️", "🏞️", "🏕️", "🎒"
  ],
  "Smileys & Symbols": [
    "😊", "😎", "✌️", "🌟", "📸", "🗺️", "👍", "🔥", "❤️", "📍"
  ]
};

function initPickers() {
  // Create picker overlay
  pickerOverlay = document.createElement("div");
  pickerOverlay.className = "picker-modal-overlay";
  pickerOverlay.innerHTML = `
    <div class="picker-modal-card">
      <div class="picker-modal-header">
        <h3 id="picker-title">Select Item</h3>
        <button class="modal-close" id="picker-close-btn" type="button"><i class="fa-solid fa-xmark"></i></button>
      </div>
      <div class="picker-modal-search">
        <input type="text" id="picker-search" class="form-control" placeholder="Search curated list..." autocomplete="off">
      </div>
      <div class="picker-modal-tabs" id="picker-tabs"></div>
      <div class="picker-grid" id="picker-grid"></div>
    </div>
  `;

  document.body.appendChild(pickerOverlay);

  pickerTitleEl = document.getElementById("picker-title");
  pickerSearchInput = document.getElementById("picker-search");
  pickerTabsEl = document.getElementById("picker-tabs");
  pickerGridEl = document.getElementById("picker-grid");

  document.getElementById("picker-close-btn").addEventListener("click", closePicker);
  pickerOverlay.addEventListener("click", (e) => {
    if (e.target === pickerOverlay) closePicker();
  });

  pickerSearchInput.addEventListener("input", (e) => {
    filterCuratedList(e.target.value);
  });

  // Scan and auto-enhance icon-pickers and emoji-pickers
  enhanceInputsWithPickers();
}

function enhanceInputsWithPickers() {
  // Find all inputs for FontAwesome Icons
  document.querySelectorAll("input[name*='icon'], .icon-picker").forEach(input => {
    if (input.dataset.enhanced) return;
    input.dataset.enhanced = "true";
    
    // Hide standard input visually but keep it functional for forms
    input.style.display = "none";

    const container = document.createElement("div");
    container.className = "picker-container";
    
    const previewBtn = document.createElement("button");
    previewBtn.type = "button";
    previewBtn.className = "picker-preview-btn";
    
    const currentVal = input.value || "fa-star";
    previewBtn.innerHTML = `<i class="fa-solid ${currentVal}"></i> <span style="font-size: 0.8rem;">Change</span>`;
    
    // Insert container
    input.parentNode.insertBefore(container, input);
    container.appendChild(input);
    container.appendChild(previewBtn);

    previewBtn.addEventListener("click", () => {
      openPicker(input, "icon");
    });
  });

  // Find all inputs for Emojis
  document.querySelectorAll("input[name*='avatar'], .emoji-picker").forEach(input => {
    if (input.dataset.enhanced) return;
    input.dataset.enhanced = "true";
    
    input.style.display = "none";

    const container = document.createElement("div");
    container.className = "picker-container";
    
    const previewBtn = document.createElement("button");
    previewBtn.type = "button";
    previewBtn.className = "picker-preview-btn";
    
    const currentVal = input.value || "🌍";
    previewBtn.innerHTML = `<span class="emoji-val">${currentVal}</span> <span style="font-size: 0.8rem;">Change</span>`;
    
    input.parentNode.insertBefore(container, input);
    container.appendChild(input);
    container.appendChild(previewBtn);

    previewBtn.addEventListener("click", () => {
      openPicker(input, "emoji");
    });
  });
}

function openPicker(inputElement, type) {
  activePickerTarget = inputElement;
  activePickerType = type;
  pickerSearchInput.value = "";

  if (type === "icon") {
    pickerTitleEl.textContent = "Select FontAwesome Icon";
    pickerSearchInput.placeholder = "Search FontAwesome icons...";
    renderPickerTabs(iconData);
    renderPickerGrid(iconData, Object.keys(iconData)[0]);
  } else {
    pickerTitleEl.textContent = "Select Avatar / Emoji";
    pickerSearchInput.placeholder = "Search emojis...";
    renderPickerTabs(emojiData);
    renderPickerGrid(emojiData, Object.keys(emojiData)[0]);
  }

  pickerOverlay.classList.add("active");
  setTimeout(() => pickerSearchInput.focus(), 100);
}

function closePicker() {
  pickerOverlay.classList.remove("active");
  activePickerTarget = null;
}

function renderPickerTabs(data) {
  pickerTabsEl.innerHTML = "";
  const categories = Object.keys(data);
  
  categories.forEach((cat, idx) => {
    const tabBtn = document.createElement("button");
    tabBtn.type = "button";
    tabBtn.className = `picker-tab-btn ${idx === 0 ? 'active' : ''}`;
    tabBtn.textContent = cat;
    
    tabBtn.addEventListener("click", () => {
      pickerTabsEl.querySelectorAll(".picker-tab-btn").forEach(b => b.classList.remove("active"));
      tabBtn.classList.add("active");
      renderPickerGrid(data, cat);
    });

    pickerTabsEl.appendChild(tabBtn);
  });
}

function renderPickerGrid(data, activeCategory) {
  pickerGridEl.innerHTML = "";
  const items = data[activeCategory] || [];
  
  items.forEach(val => {
    const itemBtn = document.createElement("button");
    itemBtn.type = "button";
    
    if (activePickerType === "icon") {
      itemBtn.className = "picker-item";
      itemBtn.title = val;
      itemBtn.innerHTML = `<i class="fa-solid ${val}"></i><span style="font-size: 0.55rem; margin-top: 4px; overflow: hidden; text-overflow: ellipsis; max-width: 55px; white-space: nowrap;">${val.replace("fa-", "")}</span>`;
    } else {
      itemBtn.className = "picker-item emoji";
      itemBtn.title = val;
      itemBtn.innerHTML = `<span>${val}</span>`;
    }

    itemBtn.addEventListener("click", () => {
      selectItem(val);
    });

    pickerGridEl.appendChild(itemBtn);
  });
}

function filterCuratedList(query) {
  query = query.toLowerCase().trim();
  const data = activePickerType === "icon" ? iconData : emojiData;
  pickerGridEl.innerHTML = "";
  
  // Disable active tab style since we're displaying matching items across categories
  pickerTabsEl.querySelectorAll(".picker-tab-btn").forEach(b => b.classList.remove("active"));

  let found = 0;
  for (const cat in data) {
    data[cat].forEach(val => {
      if (val.toLowerCase().includes(query)) {
        found++;
        const itemBtn = document.createElement("button");
        itemBtn.type = "button";

        if (activePickerType === "icon") {
          itemBtn.className = "picker-item";
          itemBtn.innerHTML = `<i class="fa-solid ${val}"></i><span style="font-size: 0.55rem; margin-top: 4px; overflow: hidden; text-overflow: ellipsis; max-width: 55px; white-space: nowrap;">${val.replace("fa-", "")}</span>`;
        } else {
          itemBtn.className = "picker-item emoji";
          itemBtn.innerHTML = `<span>${val}</span>`;
        }

        itemBtn.addEventListener("click", () => {
          selectItem(val);
        });

        pickerGridEl.appendChild(itemBtn);
      }
    });
  }

  if (found === 0) {
    const noResult = document.createElement("div");
    noResult.style.gridColumn = "1 / -1";
    noResult.style.textAlign = "center";
    noResult.style.padding = "30px";
    noResult.style.color = "var(--text-muted)";
    noResult.textContent = "No matches found in curated list.";
    pickerGridEl.appendChild(noResult);
  }
}

function selectItem(val) {
  if (!activePickerTarget) return;

  activePickerTarget.value = val;
  
  // Update parent container's preview button visual state
  const container = activePickerTarget.closest(".picker-container");
  if (container) {
    const previewBtn = container.querySelector(".picker-preview-btn");
    if (previewBtn) {
      if (activePickerType === "icon") {
        previewBtn.innerHTML = `<i class="fa-solid ${val}"></i> <span style="font-size: 0.8rem;">Change</span>`;
      } else {
        previewBtn.innerHTML = `<span class="emoji-val">${val}</span> <span style="font-size: 0.8rem;">Change</span>`;
      }
    }
  }

  // Trigger change event programmatically just in case
  activePickerTarget.dispatchEvent(new Event("change"));
  closePicker();
}


/* ──────────────────────────────────────────────────────────────────────────
   5. FORM TRANSITIONS & VISUAL EFFECTS
   ────────────────────────────────────────────────────────────────────────── */
function initFormTransitions() {
  // Override showAddForm / showEditForm functions globally where available
  // to toggle .form-edit-mode highlight on form cards.
  const formCard = document.getElementById("form-card");
  if (!formCard) return;

  const originalShowAdd = window.showAddForm;
  if (typeof originalShowAdd === "function") {
    window.showAddForm = function(...args) {
      originalShowAdd.apply(this, args);
      formCard.classList.remove("form-edit-mode");
      
      // Focus on first input
      const firstInput = formCard.querySelector("input:not([type='hidden'])");
      if (firstInput) setTimeout(() => firstInput.focus(), 100);
    };
  }

  const originalShowEdit = window.showEditForm;
  if (typeof originalShowEdit === "function") {
    window.showEditForm = function(...args) {
      originalShowEdit.apply(this, args);
      formCard.classList.add("form-edit-mode");

      // Focus on first input
      const firstInput = formCard.querySelector("input:not([type='hidden'])");
      if (firstInput) setTimeout(() => firstInput.focus(), 100);
    };
  }
}
