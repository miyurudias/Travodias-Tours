/* ──────────────────────────────────────────────────────────────────────────
   TRAVODIAS TOURS & TRAVELS — GLOBAL SCRIPTS (NAVBAR & MOBILE DRAWER)
   ────────────────────────────────────────────────────────────────────────── */

document.addEventListener('DOMContentLoaded', () => {
  initNavbar();
  initMobileMenu();
  initThemeSwitcher();
  initTravoChat();
});

/* ─── MOBILE NAVIGATION MENU ─── */
function initMobileMenu() {
  const hamburger = document.querySelector('.hamburger');
  const navLinks = document.querySelector('.nav-links');
  
  if (hamburger && navLinks) {
    // Create backdrop overlay dynamically if it doesn't exist
    let overlay = document.querySelector('.nav-overlay');
    if (!overlay) {
      overlay = document.createElement('div');
      overlay.className = 'nav-overlay';
      document.body.appendChild(overlay);
    }

    hamburger.addEventListener('click', () => {
      const isOpen = navLinks.classList.toggle('mobile-open');
      hamburger.classList.toggle('active');
      overlay.classList.toggle('active', isOpen);
      document.body.classList.toggle('nav-open', isOpen);
    });
    
    overlay.addEventListener('click', () => {
      navLinks.classList.remove('mobile-open');
      hamburger.classList.remove('active');
      overlay.classList.remove('active');
      document.body.classList.remove('nav-open');
    });

    // Close mobile menu when a link is clicked
    navLinks.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => {
        navLinks.classList.remove('mobile-open');
        hamburger.classList.remove('active');
        overlay.classList.remove('active');
        document.body.classList.remove('nav-open');
      });
    });
  }
}

/* ─── NAVBAR SCROLL & ACTIVE LINK HIGHLIGHTS ─── */
function initNavbar() {
  const nav = document.getElementById('nav');
  if (nav) {
    window.addEventListener('scroll', () => {
      if (window.scrollY > 50) {
        nav.classList.add('scrolled');
      } else {
        nav.classList.remove('scrolled');
      }
    }, { passive: true });
  }

  // Highlight active link in navbar based on current page
  const path = window.location.pathname;
  const page = path.substring(path.lastIndexOf('/') + 1) || 'index.html';
  
  document.querySelectorAll('.nav-links a').forEach(link => {
    const href = link.getAttribute('href');
    if (href === page || (page === 'index.html' && href === 'index.html')) {
      link.classList.add('active');
    } else {
      link.classList.remove('active');
    }
  });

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

/* ─── THEME SWITCHER (LIGHT/DARK) ─── */
function initThemeSwitcher() {
  const toggleBtn = document.querySelector('.theme-toggle-btn');
  if (!toggleBtn) return;

  // Retrieve current theme from localStorage, default to dark
  const currentTheme = localStorage.getItem('theme') || 'dark';
  
  if (currentTheme === 'dark') {
    document.documentElement.classList.add('dark-theme');
  } else {
    document.documentElement.classList.remove('dark-theme');
  }

  toggleBtn.addEventListener('click', () => {
    document.documentElement.classList.toggle('dark-theme');
    
    // Save to localStorage
    if (document.documentElement.classList.contains('dark-theme')) {
      localStorage.setItem('theme', 'dark');
    } else {
      localStorage.setItem('theme', 'light');
    }
  });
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
