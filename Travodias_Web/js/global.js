/* ──────────────────────────────────────────────────────────────────────────
   TRAVODIAS TOURS & TRAVELS — GLOBAL SCRIPTS (NAVBAR & MOBILE DRAWER)
   ────────────────────────────────────────────────────────────────────────── */

document.addEventListener('DOMContentLoaded', () => {
  initNavbar();
  initMobileMenu();
  initTravoChat();
});

/* ─── MOBILE NAVIGATION MENU ─── */
function initMobileMenu() {
  const toggle = document.querySelector('.hamburger');
  const menu = document.querySelector('.nav-links');
  if (!toggle || !menu) return;
  function closeDropdown(except) {
    menu.querySelectorAll('details[open]').forEach(group => {
      if (group !== except) group.open = false;
    });
  }
  document.addEventListener('click', e => closeDropdown(e.target.closest('#site-menu summary')?.parentElement));
  document.addEventListener('focusin', e => closeDropdown(e.target.closest('#site-menu details')));
  const narrow = matchMedia('(max-width: 1050px)');
  const overlay = document.createElement('div');
  overlay.className = 'nav-overlay';
  document.body.appendChild(overlay);
  function setOpen(open) {
    if (!open) closeDropdown();
    menu.classList.toggle('mobile-open', open);
    menu.inert = narrow.matches && !open;
    toggle.classList.toggle('active', open);
    toggle.setAttribute('aria-expanded', String(open));
    overlay.classList.toggle('active', open);
    document.body.classList.toggle('nav-open', open);
  }
  setOpen(false);
  toggle.onclick = () => setOpen(!menu.classList.contains('mobile-open'));
  overlay.onclick = () => setOpen(false);
  menu.addEventListener('click', e => {
    if (e.target.closest('a')) setOpen(false);
  });
  document.addEventListener('keydown', e => {
    const group = menu.querySelector('details[open]');
    if (e.key === 'Escape' && group) {
      closeDropdown();
      group.querySelector('summary').focus();
      return;
    }
    if (e.key === 'Escape' && menu.classList.contains('mobile-open')) {
      setOpen(false);
      toggle.focus();
    }
  });
  narrow.addEventListener('change', () => setOpen(false));
  window.addEventListener('pageshow', () => setOpen(false));
}

// Ignore vertical scrolling, pinch gestures and native horizontal lists.
function onTravelSwipe(element, navigate) {
  let start;
  element.addEventListener('touchstart', e => {
    start = e.touches.length === 1 && !e.target.closest('button, a, input, .filmstrip')
      ? e.touches[0] : null;
  }, { passive: true });
  element.addEventListener('touchcancel', () => { start = null; });
  element.addEventListener('touchend', e => {
    if (!start) return;
    const end = e.changedTouches[0];
    const dx = start.clientX - end.clientX;
    const dy = start.clientY - end.clientY;
    start = null;
    if (Math.abs(dx) > Math.max(50, Math.abs(dy) * 1.5)) navigate(Math.sign(dx));
  }, { passive: true });
}

/* ─── NAVBAR SCROLL & ACTIVE LINK HIGHLIGHTS ─── */
function initNavbar() {
  const nav = document.getElementById('nav');
  if (!nav) return;
  const page = location.pathname.split('/').pop() || 'index.php';
  const links = [...nav.querySelectorAll('.nav-links li:not(.mobile-action) a')];
  const byUrl = new Map(links.map(link => [link.getAttribute('href'), link]));
  const sectionLinks = {
    discovery: 'destinations.php', map3d: 'index.php#map3d',
    'packages-preview': 'packages.php', why: 'index.php#why',
    experiences: 'index.php#experiences', tailor: 'planner.php',
    postcards: 'destinations.php', 'island-gallery': 'gallery.php',
    memories: 'gallery.php', testimonials: 'index.php#why',
    build: 'index.php#build', ready: 'contact.php'
  };
  const sections = page === 'index.php'
    ? [...document.querySelectorAll('section[id]')].filter(section => sectionLinks[section.id])
    : [];
  let selected = null;
  function refreshNav() {
    nav.classList.toggle('scrolled', window.scrollY > 50);
    let current = byUrl.get(page + location.hash) || byUrl.get(page);
    if (sections.length) {
      const marker = Math.max(105, window.innerHeight * 0.33);
      const visible = sections.find(section => {
        const rect = section.getBoundingClientRect();
        return rect.top <= marker && rect.bottom > marker;
      });
      current = visible && byUrl.get(sectionLinks[visible.id]);
    }
    if (selected === current) return;
    if (selected) {
      selected.classList.remove('active');
      selected.removeAttribute('aria-current');
    }
    selected = current;
    if (current) {
      current.classList.add('active');
      current.setAttribute('aria-current', sections.length || current.hash ? 'location' : 'page');
    }
  }
  refreshNav();
  for (const event of ['scroll','resize','pageshow','hashchange','popstate']) {
    window.addEventListener(event, refreshNav, { passive: true });
  }
  // Global 3D mouse tilt parallax on the navigation logo (works on all pages)
  const navLogo = document.querySelector('.logo-container');
  if (navLogo) {
    navLogo.addEventListener('mousemove', (e) => {
      const rect = navLogo.getBoundingClientRect();
      const x = e.clientX - rect.left;
      const y = e.clientY - rect.top;
      
      const xc = rect.width / 2;
      const yc = rect.height / 2;
      
      const rotateY = ((x - xc) / xc) * 15; 
      const rotateX = -((y - yc) / yc) * 15; 
      
      navLogo.style.transform = `perspective(800px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateZ(8px)`;
    });
    
    navLogo.addEventListener('mouseleave', () => {
      navLogo.style.transform = "perspective(800px) rotateX(0deg) rotateY(0deg) translateZ(0px)";
    });
  }
}

/* ─── TRAVO CHAT ASSISTANT (PREVIEW) ─── */
function initTravoChat() {
  const chatBtn = document.querySelector('.assistant-chat-btn');
  const chatWindow = document.querySelector('.travo-chat-window');
  const closeBtn = document.querySelector('.chat-close-btn');
  const chatForm = document.querySelector('.chat-input-area');
  const inputField = document.querySelector('.chat-input-field');
  const messagesContainer = document.querySelector('.chat-messages');

  const widgetGroup = document.querySelector('.assistant-widget-group');

  if (!chatBtn || !chatWindow) return;

  // Toggle chat window visibility
  chatBtn.addEventListener('click', () => {
    const isActive = chatWindow.classList.toggle('active');
    if (widgetGroup) {
      widgetGroup.classList.toggle('chat-active', isActive);
    }
  });

  if (closeBtn) {
    closeBtn.addEventListener('click', () => {
      chatWindow.classList.remove('active');
      if (widgetGroup) {
        widgetGroup.classList.remove('chat-active');
      }
    });
  }

  // Handle messages submit
  if (chatForm && inputField && messagesContainer) {
    chatForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const text = inputField.value.trim();
      if (!text) return;

      appendMessage(text, 'user');
      inputField.value = '';

      // Append typing indicator
      const typingDiv = document.createElement('div');
      typingDiv.className = 'chat-message bot typing';
      typingDiv.innerHTML = '<span class="dot"></span><span class="dot"></span><span class="dot"></span>';
      messagesContainer.appendChild(typingDiv);
      messagesContainer.scrollTop = messagesContainer.scrollHeight;

      // Mock bot typing and response delay
      setTimeout(() => {
        // Remove typing indicator
        if (typingDiv.parentNode) {
          typingDiv.parentNode.removeChild(typingDiv);
        }
        const response = getMockBotResponse(text);
        appendMessage(response, 'bot');
      }, 950);
    });
  }

  function appendMessage(text, sender) {
    const messageDiv = document.createElement('div');
    messageDiv.className = `chat-message ${sender}`;
    messageDiv.textContent = text;
    messagesContainer.appendChild(messageDiv);
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
  }

  function getMockBotResponse(query) {
    const q = query.toLowerCase();
    if (q.includes('price') || q.includes('cost') || q.includes('pack')) {
      return "We offer custom-tailored private tour packages ranging from budget-luxury to ultimate-luxury. You can check our pre-made itineraries in 'Tour Packages' or use the 'Trip Planner' to build your own!";
    }
    if (q.includes('contact') || q.includes('call') || q.includes('phone') || q.includes('email')) {
      return "You can reach us at info@travodiastours.com or call +94 71 652 4804. Alternatively, click the WhatsApp Chat button in the footer for immediate chauffeur dispatch!";
    }
    if (q.includes('hello') || q.includes('hi') || q.includes('hey')) {
      return "Hello! Feel free to ask me about Sri Lanka destinations, itineraries, or travel guides.";
    }
    return "Thank you for asking! I'm currently running in preview mode. Our destination specialists are available to answer your detailed travel inquiries. You can send a request via the 'Contact Us' page!";
  }
}

(() => {
  const footer = document.querySelector('footer');
  footer.insertAdjacentHTML('afterbegin', `<div class="container end-trip"><h2>Let’s plan something <em>unforgettable.</em></h2><div><a href="https://wa.me/94716524804">WhatsApp ↗</a> <a href="tel:+94716524804">Call us ↗</a> <a href="mailto:info@travodiastours.com">Email ↗</a><br><time class="island-clock"></time></div></div>`);
  const clock = new Intl.DateTimeFormat('en-US',{timeZone:'Asia/Colombo',hour:'numeric',minute:'2-digit'});
  function tick() {
    footer.querySelector('time').textContent = clock.format(new Date()) + ' · Sri Lanka';
  }
  tick();
  setInterval(tick, 30000);
  const search = document.createElement('dialog');
  search.className = 'quick-find';
  search.innerHTML = '<form method="dialog"><button aria-label="Close search">×</button></form><input type="search" aria-label="Search pages and destinations" placeholder="Search places, tours and guides" autofocus><div></div>';
  document.body.append(search);
  const links = [...document.querySelectorAll('.nav-links a, footer .footer-links-list a')];
  const entries = new Map(links.map(a => [a.textContent.trim(),a.href]));
  for (const [name,id] of Object.entries({'Interactive map':'map3d','Experiences':'experiences','Build a route':'build','About Travodias':'why','Island gallery':'island-gallery','Jaffna':'jaffna','Colombo':'colombo'})) {
    entries.set(name, (['jaffna','colombo'].includes(id) ? 'destinations' : 'index') + '.php#' + id);
  }
  const field = search.querySelector('input');
  const results = search.querySelector('div');
  field.oninput = () => {
    results.replaceChildren();
    for (const [name,url] of entries) {
      if (!name.toLowerCase().includes(field.value.trim().toLowerCase())) continue;
      const a = document.createElement('a');
      a.href = url;
      a.textContent = name;
      a.onclick = event => {
        search.close();
        const target = document.getElementById(a.hash.slice(1));
        if (target && a.pathname.endsWith('/index.php')) {
          event.preventDefault();
          history.pushState(null, '', a.hash);
          window.dispatchEvent(new Event('hashchange'));
          target.scrollIntoView({behavior:'instant'});
        }
      };
      results.append(a);
    }
    if (!results.children.length) results.textContent = 'No matches. Try Ella or tours.';
  };
  const searchButton = document.querySelector('.site-search');
  if (/Mac|iPhone|iPad/.test(navigator.platform)) searchButton.querySelector('kbd').textContent = '⌘ K';
  document.addEventListener('keydown', e => {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
      e.preventDefault();
      if (!search.open) searchButton.click();
    }
  });
  searchButton.onclick = () => {
    field.value = '';
    field.oninput();
    search.showModal();
    field.focus();
  };
})();
// Only destination identifiers are stored. Personal enquiry data stays in the form.
const tripStops = (() => {
  const names = {sigiriya:'Sigiriya', kandy:'Kandy', ella:'Ella', downsouth:'Downsouth',
    yala:'Yala', trinco:'Trincomalee', colombo:'Colombo', jaffna:'Jaffna'};
  const key = 'travodias.stops';
  let ids = [];
  try {
    const saved = JSON.parse(localStorage.getItem(key));
    if (Array.isArray(saved)) ids = [...new Set(saved.filter(id =>
      typeof id === 'string' && Object.hasOwn(names, id)))];
  } catch {}
  function set(next) {
    ids = next.filter(id => Object.hasOwn(names, id));
    try { localStorage.setItem(key, JSON.stringify(ids)); } catch {}
    const strip = document.getElementById('saved-stops');
    if (strip) strip.textContent = ids.map(id => names[id]).join(' → ') || 'Add a stop below to start your route.';
    document.querySelectorAll('.nav-cta,.mobile-action a[href="index.php#build"]').forEach(link => {
      link.firstChild.textContent = ids.length ? 'My route (' + ids.length + ') ' : 'Plan Your Trip ';
    });
  }
  set(ids);
  window.addEventListener('pageshow', event => {
    if (!event.persisted) return;
    try {
      if (localStorage.getItem(key) !== JSON.stringify(ids) && !document.getElementById('booking-form')) {
        location.reload();
      }
    } catch {}
  });
  return {names, set, get ids(){return [...ids]}, get route(){return ids.map(id => names[id])}};
})();
