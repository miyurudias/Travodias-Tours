<?php defined('SITE_READY') || exit; ?>
<nav id="nav">
    <a href="index.php" class="logo-container" aria-label="Travodias home">
      <img src="assets/logo/travodias.svg" class="brand-lockup" alt="Travodias Tours &amp; Travels" width="202" height="59">
    </a>
    <div class="nav-center">
      <ul class="nav-links" id="site-menu">
        <li><details name="travel-menu">
          <summary>Destinations</summary>
          <div class="nav-options places-menu">
            <a href="destinations.php">All destinations</a>
            <a href="destinations.php#sigiriya">Sigiriya</a>
            <a href="destinations.php#kandy">Kandy</a>
            <a href="destinations.php#ella">Ella</a>
            <a href="destinations.php#downsouth">Downsouth</a>
            <a href="destinations.php#yala">Yala</a>
            <a href="destinations.php#trinco">Trincomalee</a>
            <a href="destinations.php#colombo">Colombo</a>
            <a href="destinations.php#jaffna">Jaffna</a>
            <a href="index.php#map3d">Interactive map</a>
          </div>
        </details></li>
        <li><details name="travel-menu">
          <summary>Tours</summary>
          <div class="nav-options">
            <a href="packages.php">Tour Packages</a>
            <a href="planner.php">Trip Planner</a>
            <a href="index.php#build">Build a route</a>
            <a href="faq.php">Guides &amp; FAQs</a>
          </div>
        </details></li>
        <li><a href="index.php#experiences">Experiences</a></li>
        <li><a href="gallery.php">Gallery</a></li>
        <li><a href="index.php#why">About</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li class="mobile-action"><a href="index.php#build">Plan Your Trip</a></li>
        <li class="mobile-action"><a href="https://wa.me/94716524804"><i class="fa-brands fa-whatsapp wa-icon" aria-hidden="true"></i>WhatsApp</a></li>
      </ul>
    </div>
    <div class="nav-tools">
      <div class="theme-switch-wrapper">
        <button type="button" class="theme-toggle" aria-label="Switch to dark mode"><i class="fa-solid fa-moon" aria-hidden="true"></i></button>
      </div>
      <button class="site-search" aria-label="Search Travodias" aria-keyshortcuts="Control+k Meta+k"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span><kbd>Ctrl K</kbd></button>
      <a class="nav-wa" href="https://wa.me/94716524804"><i class="fa-brands fa-whatsapp wa-icon" aria-hidden="true"></i>WhatsApp</a>
      <a href="index.php#build" class="btn btn-gold nav-cta">Plan Your Trip <i class="fa-regular fa-compass"></i></a>
      <button class="hamburger" aria-controls="site-menu" aria-expanded="false" aria-label="Toggle Mobile Navigation Menu">
        <span></span>
        <span></span>
        <span></span>
      </button>
    </div>
  </nav>

  <!-- Floating Assistant -->
  <div class="assistant-widget-group">
    <button class="assistant-chat-btn" aria-label="Ask Travo Chat Assistant">
      <i class="fa-solid fa-comments"></i>
      <span class="chat-btn-text">Ask Travo</span>
    </button>
  </div>

  <!-- Travo Chat Window -->
  <div class="travo-chat-window">
    <div class="chat-header">
      <div class="chat-header-info">
        <div class="chat-avatar">🤖</div>
        <div>
          <h4>Travo AI</h4>
          <span class="chat-status"><span class="status-dot"></span> Online</span>
        </div>
      </div>
      <button class="chat-close-btn">&times;</button>
    </div>
    <div class="chat-messages">
      <div class="chat-message bot">
        Hi there! 👋 I'm <strong>Travo</strong>, your Sri Lanka travel assistant. How can I help you plan your dream Ceylon journey today?
      </div>
    </div>
    <form class="chat-input-area" onsubmit="event.preventDefault();">
      <input type="text" placeholder="Ask Travo something..." class="chat-input-field" required>
      <button type="submit" class="chat-send-btn"><i class="fa-solid fa-paper-plane"></i></button>
    </form>
  </div>
