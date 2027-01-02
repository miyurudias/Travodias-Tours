<?php require_once __DIR__ . '/includes/bootstrap.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us &amp; Booking Request | Travodias Tours</title>

  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

  <!-- Stylesheets -->
  <link rel="stylesheet" href="css/global.css">
  <link rel="stylesheet" href="css/nav.css">
  <link rel="stylesheet" href="css/contact.css">
  <link rel="stylesheet" href="css/time.css">
  <link rel="stylesheet" href="css/island.css">
  <script src="js/time.js"></script>
  <link rel="icon" type="image/svg+xml" href="assets/favicon/favicon.svg?v=round3">
  <link rel="stylesheet" href="css/button-states.css">
</head>
<body>

  <!-- ═══════════════════ NAVIGATION HEADER ═══════════════════ -->
  <?php require __DIR__ . '/includes/navigation.php'; ?>

  <!-- ═══════════════════ INNER HERO ═══════════════════ -->
  <section class="inner-hero">
    <div class="container">
      <div class="inner-title-wrap">
        <span class="lbl-tag"><i class="fa-solid fa-address-book"></i> Connect With Us</span>
        <h2 class="sec-title">Plan Your <em>Sri Lanka Trip</em></h2>
        <p class="inner-desc">Ready to craft your custom Ceylon getaway? Get in touch with our destination specialists to design a tailor-made itinerary that matches your travel style and preferences perfectly.</p>
      </div>
      <div class="hero-image-wrap">
        <div class="hero-image-frame">
          <img src="assets/contact_planning.png" alt="Travel planning workspace with map of Sri Lanka, passport, camera and coffee" class="hero-img">
        </div>
      </div>
    </div>
  </section>

  <!-- ═══════════════════ CONTACT & BOOKING FORM ═══════════════════ -->
  <section style="background-color: var(--bg-dark); padding-bottom: 80px;">
    <div class="container">

      <div class="contact-layout">
        <!-- Info Column -->
        <div class="contact-info-block">
          <div class="info-item">
            <div class="info-icon"><i class="fa-solid fa-map-location-dot"></i></div>
            <div class="info-details">
              <label>Head Office Address</label>
              <p>Colombo 03, Sri Lanka</p>
            </div>
          </div>
          <div class="info-item">
            <div class="info-icon"><i class="fa-solid fa-phone"></i></div>
            <div class="info-details">
              <label>Phone / Chauffeur Dispatch</label>
              <p>+94 71 652 4804</p>
            </div>
          </div>
          <div class="info-item">
            <div class="info-icon"><i class="fa-solid fa-envelope"></i></div>
            <div class="info-details">
              <label>Inquiry Email Address</label>
              <p>info@travodiastours.com</p>
            </div>
          </div>
          <div class="info-item">
            <div class="info-icon"><i class="fa-solid fa-clock"></i></div>
            <div class="info-details">
              <label>Office Active Hours</label>
              <p>Mon–Sat: 8:00 AM – 7:00 PM IST<br>Sun: 9:00 AM – 4:00 PM IST</p>
            </div>
          </div>

          <div class="certifications-row">
            <span class="cert-badge"><i class="fa-solid fa-id-card"></i> SLTDA Licensed</span>
            <span class="cert-badge"><i class="fa-solid fa-shield-halved"></i> THASL Member</span>
            <span class="cert-badge"><i class="fa-solid fa-star"></i> TripAdvisor Rated</span>
          </div>

          <a href="https://wa.me/94716524804" class="btn btn-whatsapp" target="_blank" style="margin-top: 10px; max-width: 320px;">
            <i class="fa-brands fa-whatsapp" style="font-size: 18px; margin-right: 8px;"></i>
            Chat instantly on WhatsApp
          </a>
        </div>

        <!-- Booking Form Column -->
        <div class="contact-form-panel">
          <!-- Itinerary Summary Card (Dynamically populated) -->
          <div id="itinerary-summary-card" class="itinerary-summary-card" style="display: none;">
            <div class="summary-card-header">
              <div class="summary-card-badge"><i class="fa-solid fa-receipt"></i> Selected Itinerary</div>
              <div class="summary-card-price" id="summary-price">$0</div>
            </div>
            <div class="summary-card-body">
              <h4 id="summary-title">Bespoke Ceylon Tour</h4>

              <div class="summary-details-grid">
                <div class="summary-detail-item" id="summary-travelers-wrap">
                  <span class="detail-label"><i class="fa-solid fa-users"></i> Travelers</span>
                  <span class="detail-val" id="summary-travelers">-</span>
                </div>
                <div class="summary-detail-item" id="summary-tier-wrap">
                  <span class="detail-label"><i class="fa-solid fa-hotel"></i> Hotel Class</span>
                  <span class="detail-val" id="summary-tier">-</span>
                </div>
                <div class="summary-detail-item" id="summary-duration-wrap">
                  <span class="detail-label"><i class="fa-solid fa-calendar-days"></i> Duration</span>
                  <span class="detail-val" id="summary-duration">-</span>
                </div>
              </div>

              <div class="summary-route-wrap" id="summary-route-wrap" style="display: none;">
                <span class="detail-label"><i class="fa-solid fa-route"></i> Proposed Route</span>
                <p class="summary-route" id="summary-route">-</p>
              </div>

              <div class="summary-preferences-list" id="summary-preferences-list" style="display: none;">
                <!-- Pref tags will go here -->
              </div>
            </div>
            <div class="summary-card-footer">
              <span>Form pre-filled below</span>
              <button type="button" class="clear-summary-btn" onclick="clearSummaryCard()"><i class="fa-solid fa-trash-can"></i> Reset</button>
            </div>
          </div>

          <form id="booking-form" onsubmit="event.preventDefault(); submitBookingForm();">
            <div class="form-grid-2">
              <div class="form-field">
                <label>First Name</label>
                <div class="input-icon-wrapper">
                  <i class="fa-solid fa-user"></i>
                  <input type="text" id="firstname-input" placeholder="John" required>
                </div>
              </div>
              <div class="form-field">
                <label>Last Name</label>
                <div class="input-icon-wrapper">
                  <i class="fa-solid fa-user-tag"></i>
                  <input type="text" id="lastname-input" placeholder="Smith" required>
                </div>
              </div>
            </div>
            <div class="form-field" style="margin-bottom: 20px;">
              <label>Email Address</label>
              <div class="input-icon-wrapper">
                <i class="fa-solid fa-envelope"></i>
                <input type="email" id="email-input" placeholder="john@example.com" required>
              </div>
            </div>
            <div class="form-grid-2">
              <div class="form-field">
                <label>Phone Number (WhatsApp Preferred)</label>
                <div class="input-icon-wrapper">
                  <i class="fa-solid fa-phone"></i>
                  <input type="tel" id="phone-input" placeholder="+94 71 652 4804" required>
                </div>
              </div>
              <div class="form-field">
                <label>Nationality</label>
                <div class="input-icon-wrapper">
                  <i class="fa-solid fa-flag"></i>
                  <input type="text" id="nationality-input" placeholder="United Kingdom" required>
                </div>
              </div>
            </div>
            <div class="form-grid-2">
              <div class="form-field">
                <label>Estimated Travel Date</label>
                <div class="input-icon-wrapper custom-datepicker-wrapper">
                  <i class="fa-solid fa-calendar-days select-icon"></i>
                  <input type="text" id="date-display" placeholder="Select Travel Date" readonly required>
                  <input type="hidden" id="date-input">

                  <div class="custom-calendar-dropdown">
                    <div class="calendar-header">
                      <button type="button" class="calendar-nav-btn prev-month" aria-label="Previous Month">
                        <i class="fa-solid fa-chevron-left"></i>
                      </button>
                      <span class="calendar-month-year">June 2026</span>
                      <button type="button" class="calendar-nav-btn next-month" aria-label="Next Month">
                        <i class="fa-solid fa-chevron-right"></i>
                      </button>
                    </div>
                    <div class="calendar-weekdays">
                      <span>Mo</span><span>Tu</span><span>We</span><span>Th</span><span>Fr</span><span>Sa</span><span>Su</span>
                    </div>
                    <div class="calendar-days">
                      <!-- Dynamically populated by JS -->
                    </div>
                  </div>
                </div>
              </div>
              <div class="form-field">
                <label>Number of Guests</label>
                <div class="input-icon-wrapper custom-select-wrapper" id="travelers-custom-wrapper">
                  <i class="fa-solid fa-users select-icon"></i>
                  <select id="travelers-select" style="display: none;" required>
                    <option value="1 Person">1 Person</option>
                    <option value="2 People" selected>2 People</option>
                    <option value="3–5 People">3–5 People</option>
                    <option value="6–10 People">6–10 People</option>
                    <option value="Group 10+">Group 10+</option>
                  </select>
                  <div class="custom-select-trigger">
                    <span>2 People</span>
                    <i class="fa-solid fa-chevron-down arrow-icon"></i>
                  </div>
                  <div class="custom-select-dropdown">
                    <div class="custom-option" data-value="1 Person">1 Person</div>
                    <div class="custom-option selected" data-value="2 People">2 People</div>
                    <div class="custom-option" data-value="3–5 People">3–5 People</div>
                    <div class="custom-option" data-value="6–10 People">6–10 People</div>
                    <div class="custom-option" data-value="Group 10+">Group 10+</div>
                  </div>
                </div>
              </div>
            </div>
            <div class="form-field">
              <label>Package of Interest</label>
              <div class="input-icon-wrapper custom-select-wrapper" id="interest-custom-wrapper">
                <i class="fa-solid fa-suitcase-rolling select-icon"></i>
                <select id="interest-select" style="display: none;" required>
                  <option value="Pearl of the Ocean (10 Days)">Pearl of the Ocean (10 Days)</option>
                  <option value="Cultural Triangle Tour">Cultural Triangle Tour</option>
                  <option value="Ocean Adventure Package">Ocean Adventure Package</option>
                  <option value="Ayurveda Wellness Retreat">Ayurveda Wellness Retreat</option>
                  <option value="Custom Private Tour">Custom Private Tour</option>
                </select>
                <div class="custom-select-trigger">
                  <span>Pearl of the Ocean (10 Days)</span>
                  <i class="fa-solid fa-chevron-down arrow-icon"></i>
                </div>
                <div class="custom-select-dropdown">
                  <div class="custom-option selected" data-value="Pearl of the Ocean (10 Days)">Pearl of the Ocean (10 Days)</div>
                  <div class="custom-option" data-value="Cultural Triangle Tour">Cultural Triangle Tour</div>
                  <div class="custom-option" data-value="Ocean Adventure Package">Ocean Adventure Package</div>
                  <div class="custom-option" data-value="Ayurveda Wellness Retreat">Ayurveda Wellness Retreat</div>
                  <div class="custom-option" data-value="Custom Private Tour">Custom Private Tour</div>
                </div>
              </div>
            </div>
            <div class="form-field">
              <label>Special Requests / Notes</label>
              <div class="input-icon-wrapper textarea-wrapper">
                <i class="fa-solid fa-pen-to-square"></i>
                <textarea id="requests-text" placeholder="Tell us about your preferences (budget constraints, diet, driver requirements, child seats)..."></textarea>
              </div>
            </div>
            <button type="submit" id="booking-submit-btn" class="btn btn-gold" style="width: 100%;">✦ Send Inquiry</button>
          </form>
        </div>
      </div>

    </div>
  </section>

  <!-- ═══════════════════ FOOTER ═══════════════════ -->
  <?php require __DIR__ . '/includes/footer.php'; ?>

  <!-- Success Modal Overlay -->
  <div id="success-modal" class="modal-overlay">
    <div class="modal-card">
      <div class="modal-header-glow"></div>
      <div class="modal-icon"><i class="fa-solid fa-circle-check"></i></div>
      <h3 class="modal-title">Inquiry Received!</h3>
      <p class="modal-subtitle">Your Ceylon adventure is now in motion.</p>

      <div class="modal-info-box">
        <p style="margin-bottom: 8px; display: flex; align-items: center; justify-content: center; gap: 8px;">
          <strong>Booking Reference:</strong> 
          <span id="modal-ref-code" style="font-family: monospace; color: var(--gold); font-weight: 700; font-size: 1.05rem;">TRV-8942X</span>
          <button type="button" id="copy-ref-btn" onclick="copyReferenceCode()" style="background: rgba(200, 160, 32, 0.08); border: 1px solid rgba(200, 160, 32, 0.2); padding: 4px 8px; border-radius: 4px; color: var(--gold); cursor: pointer; font-size: 0.78rem; display: inline-flex; align-items: center; gap: 4px; transition: all 0.2s;" title="Copy to Clipboard">
            <i class="fa-solid fa-copy"></i> <span>Copy</span>
          </button>
        </p>
        <p id="modal-details-summary">We have received your custom itinerary details. One of our destination specialists will review your preferences and get in touch with you shortly.</p>
      </div>

      <div class="modal-actions">
        <a href="#" id="modal-whatsapp-btn" target="_blank" class="btn btn-whatsapp">
          <i class="fa-brands fa-whatsapp" style="font-size: 18px; margin-right: 6px;"></i> Speed up via WhatsApp
        </a>
        <button type="button" onclick="closeSuccessModal()" class="btn btn-outline-gold">Close Window</button>
      </div>
    </div>
  </div>

  <!-- ═══════════════════ SCRIPTS ═══════════════════ -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
  <script src="js/global.js"></script>
  <script src="js/animations.js"></script>
  <script src="js/contact.js"></script>
</body>
</html>
