<?php require_once __DIR__ . '/includes/bootstrap.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Travel FAQs &amp; Culture Guide | Travodias Tours</title>

  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

  <!-- Stylesheets -->
  <link rel="stylesheet" href="css/global.css">
  <link rel="stylesheet" href="css/nav.css">
  <link rel="stylesheet" href="css/faq.css">

  <!-- html2canvas for snapshot downloads -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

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
        <span class="lbl-tag"><i class="fa-solid fa-circle-question"></i> Traveler Assistance</span>
        <h2 class="sec-title">FAQs &amp; <em>Guides</em></h2>
        <p class="inner-desc">Your ultimate companion to navigating Sri Lanka. Explore essential FAQs, master local cultural norms, and use our smart interactive packing checklist to prepare for your journey.</p>
      </div>
      <div class="hero-collage">
        <div class="collage-item">
          <div class="collage-img" style="background-image: url('assets/tuktuk_adventure.png');"></div>
          <div class="collage-caption">Getting Around</div>
        </div>
        <div class="collage-item">
          <div class="collage-img" style="background-image: url('assets/lankan_hoppers.png');"></div>
          <div class="collage-caption">Cuisine &amp; Spice</div>
        </div>
        <div class="collage-item">
          <div class="collage-img" style="background-image: url('assets/jaffna_temple.png');"></div>
          <div class="collage-caption">Temple Manners</div>
        </div>
        <div class="collage-item">
          <div class="collage-img" style="background-image: url('assets/local_tea_moment.png');"></div>
          <div class="collage-caption">Local Moments</div>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══════════════════ FAQ ACCORDIONS ═══════════════════ -->
  <section style="background-color: var(--bg-dark); padding-bottom: 60px;">
    <div class="container">

      <!-- FAQ Search Bar -->
      <div class="faq-search-container">
        <div class="search-input-wrapper">
          <i class="fa-solid fa-magnifying-glass search-icon"></i>
          <input type="text" id="faq-search" placeholder="Search FAQs by keyword (e.g. visa, spicy, temples, weather)...">
          <button id="faq-search-clear" class="search-clear-btn" style="display: none;"><i class="fa-solid fa-xmark"></i></button>
        </div>
      </div>

      <div class="faq-layout">

        <div class="faq-item">
          <button class="faq-trigger">What is the Sri Lankan head waggle? <i class="fa-solid fa-plus"></i></button>
          <div class="faq-content">
            <div class="faq-inner">
              The famous <strong>sideways head waggle</strong> is a unique cultural gesture in Sri Lanka. It does not mean "No". Instead, it generally means "Yes", "Okay", "I agree", "I understand", or "Sure". The meaning depends on the speed and context. A slow waggle with a smile represents warm agreement.
            </div>
          </div>
        </div>

        <div class="faq-item">
          <button class="faq-trigger">What should I wear when visiting temples? <i class="fa-solid fa-plus"></i></button>
          <div class="faq-content">
            <div class="faq-inner">
              Respect is central to temple visits. Shoulders and knees must be fully covered. Avoid wearing hats or taking photos posing with your back to the Buddha statues (this is considered disrespectful). Shoes must be removed at temple gates. Morning or late afternoon visits are best to avoid walking on hot cobblestones.
            </div>
          </div>
        </div>

        <div class="faq-item">
          <button class="faq-trigger">Is Sri Lankan food too spicy for foreign travelers? <i class="fa-solid fa-plus"></i></button>
          <div class="faq-content">
            <div class="faq-inner">
              It can be! Sri Lankan cuisine uses rich combinations of chili peppers and black pepper. Tourist hotels and restaurants automatically tone down the spice level to 'Tourist Mild'. If you choose to dine at local roadside joints, prepare for real heat and keep a glass of coconut milk or curd close by to ease the fire.
            </div>
          </div>
        </div>

        <div class="faq-item">
          <button class="faq-trigger">When is the best time of year to visit? <i class="fa-solid fa-plus"></i></button>
          <div class="faq-content">
            <div class="faq-inner">
              Sri Lanka experiences two monsoon seasons. The southwest coast and hill country are dry and best from <strong>December to April</strong>. The east coast is sunny and best from <strong>May to September</strong>. This makes Sri Lanka a great holiday destination year-round.
            </div>
          </div>
        </div>

        <div class="faq-item">
          <button class="faq-trigger">Do I need a visa to enter Sri Lanka? <i class="fa-solid fa-plus"></i></button>
          <div class="faq-content">
            <div class="faq-inner">
              Yes, most tourists require an Electronic Travel Authorization (ETA) to enter. You can apply easily online before departure. Ensure your passport is valid for at least six months beyond your stay.
            </div>
          </div>
        </div>

      </div>

      <!-- Ceylon Cultural Insights & Customs Section -->
      <div id="culture-insights" style="margin-top: 80px; border-top: 1px solid var(--border-light); padding-top: 80px;">
        <div class="sec-hdr" style="text-align: center; margin-bottom: 40px;">
          <span class="lbl-tag"><i class="fa-solid fa-hands-praying"></i> Local Customs</span>
          <h3 class="sec-title">Ceylon <em>Cultural Insights</em></h3>
          <div class="gold-divider" style="margin: 16px auto;"></div>
          <p class="sec-desc" style="max-width: 600px; margin: 0 auto; font-size: 14.5px; color: var(--text-secondary);">A few helpful tips to understand local gestures, dining habits, and sacred etiquette in Sri Lanka.</p>
        </div>

        <div class="culture-grid">
          <!-- Card 1: The Sideways Nod (Gestures) -->
          <div class="culture-card" data-insight="nod">
            <div class="culture-card-inner">
              <div class="culture-card-front">
                <span class="culture-category"><i class="fa-solid fa-person-walking-arrow-right"></i> Gestures</span>
                <div class="culture-icon-wrapper">
                  <div class="head-avatar">
                    <div class="head-bobble">🙂</div>
                  </div>
                </div>
                <h4 class="culture-title">The Sideways Nod</h4>
                <p class="culture-preview">What does it mean when a Sri Lankan rolls their head side-to-side?</p>
                <button class="btn-read-more">Learn Gesture <i class="fa-solid fa-chevron-right"></i></button>
              </div>
              <div class="culture-card-back">
                <h4 class="culture-title">The Head Waggle</h4>
                <p class="culture-detail">It does <strong>not</strong> mean "No". It typically means "Yes", "Okay", "I agree", or "Understood". The meaning varies by speed:</p>
                <ul class="culture-points">
                  <li><strong>Slow & Warm:</strong> "Yes, gladly!"</li>
                  <li><strong>Quick Tilt:</strong> "Alright / Understood"</li>
                  <li><strong>Casual Roll:</strong> "Sure / Maybe"</li>
                </ul>
                <div class="demo-animation-trigger">
                  <button class="btn btn-gold btn-sm btn-waggle-play">Simulate <i class="fa-solid fa-play"></i></button>
                </div>
                <button class="btn-card-close"><i class="fa-solid fa-arrow-left"></i> Back</button>
              </div>
            </div>
          </div>

          <!-- Card 2: Hand Dining Taboo (Eating) -->
          <div class="culture-card" data-insight="hand">
            <div class="culture-card-inner">
              <div class="culture-card-front">
                <span class="culture-category"><i class="fa-solid fa-utensils"></i> Dining</span>
                <div class="culture-icon-wrapper">
                  <span class="culture-icon"><i class="fa-solid fa-hand"></i></span>
                </div>
                <h4 class="culture-title">The Right-Hand Rule</h4>
                <p class="culture-preview">Why should you avoid using your left hand when eating or passing items?</p>
                <button class="btn-read-more">Learn Rule <i class="fa-solid fa-chevron-right"></i></button>
              </div>
              <div class="culture-card-back">
                <h4 class="culture-title">The Right-Hand Rule</h4>
                <p class="culture-detail">In Sri Lanka, the left hand is traditionally reserved for personal hygiene. Therefore, it is considered impolite to eat, pass food, or hand over money with the left hand.</p>
                <div class="custom-alert-box positive">
                  <strong>Tip:</strong> Always use your <strong>right hand</strong>. Supporting your right wrist with your left hand is a mark of high respect.
                </div>
                <button class="btn-card-close"><i class="fa-solid fa-arrow-left"></i> Back</button>
              </div>
            </div>
          </div>

          <!-- Card 3: Back to Buddha (Sacred Sites) -->
          <div class="culture-card" data-insight="buddha">
            <div class="culture-card-inner">
              <div class="culture-card-front">
                <span class="culture-category"><i class="fa-solid fa-gopuram"></i> Temples</span>
                <div class="culture-icon-wrapper">
                  <span class="culture-icon camera-warning"><i class="fa-solid fa-camera"></i></span>
                </div>
                <h4 class="culture-title">Photos with Buddha</h4>
                <p class="culture-preview">Why is posing with your back to Buddha statues strictly prohibited?</p>
                <button class="btn-read-more">Learn Protocol <i class="fa-solid fa-chevron-right"></i></button>
              </div>
              <div class="culture-card-back">
                <h4 class="culture-title">Buddha Photo Protocol</h4>
                <p class="culture-detail">Turning your back to a Buddha statue for a photo is considered disrespectful, as it places you above or ignoring the sacred image.</p>
                <div class="custom-alert-box warning">
                  <strong>Rule:</strong> Never turn your back to Buddha. Take pictures of statues alone, or pose facing the statue respectfully from the side.
                </div>
                <button class="btn-card-close"><i class="fa-solid fa-arrow-left"></i> Back</button>
              </div>
            </div>
          </div>

          <!-- Card 4: Tea Estate Etiquette (Highlands) -->
          <div class="culture-card" data-insight="tea">
            <div class="culture-card-inner">
              <div class="culture-card-front">
                <span class="culture-category"><i class="fa-solid fa-leaf"></i> Highlands</span>
                <div class="culture-icon-wrapper">
                  <span class="culture-icon"><i class="fa-solid fa-mug-hot"></i></span>
                </div>
                <h4 class="culture-title">Tea Estate Photos</h4>
                <p class="culture-preview">How to respectfully photograph local tea pluckers in the highlands?</p>
                <button class="btn-read-more">Learn Etiquette <i class="fa-solid fa-chevron-right"></i></button>
              </div>
              <div class="culture-card-back">
                <h4 class="culture-title">Estate Photo Etiquette</h4>
                <p class="culture-detail">Tea pluckers work very hard. Photographing them without asking is impolite. Most are happy to pose, but it's proper to tip (Rs. 100-200) for their time.</p>
                <div class="custom-alert-box positive">
                  <strong>Tip:</strong> Ask "Photo?" with a warm smile first. If they shake their head or roll it negatively, respect their wishes.
                </div>
                <button class="btn-card-close"><i class="fa-solid fa-arrow-left"></i> Back</button>
              </div>
            </div>
          </div>
        </div>

    </div>
  </section>

  <!-- ═══════════════════ TRAVELER CHECKLISTS ═══════════════════ -->
  <section id="checklist" style="background-color: var(--bg-darker); border-top: 1px solid var(--border-light); padding: 80px 0;">
    <div class="container">
      <div class="sec-hdr">
        <span class="lbl-tag"><i class="fa-solid fa-list-check"></i> Pack Your Bags</span>
        <h3 class="sec-title">Traveler <em>Packing Checklist</em></h3>
        <div class="gold-divider"></div>
        <p class="sec-desc">A handy list of essentials to prepare you for Sri Lanka's tropical coasts and chilly mountain hills.</p>
      </div>

      <!-- Checklist capture area (for print & image snapshots) -->
      <div id="checklist-capture-area">
        <!-- Capture Branded Header (visible in prints/downloads) -->
        <div class="capture-header">
          <div class="logo-container">
            <img src="assets/logo/travodias.svg" class="brand-lockup" alt="Travodias Tours &amp; Travels" width="202" height="59">
          </div>
          <h2 class="capture-title">Ceylon Packing Checklist</h2>
        </div>

        <!-- Checklist Controls (Progress & Filters) -->
        <div class="checklist-controls">
          <div class="checklist-progress-container">
            <div class="progress-labels">
              <span class="progress-lbl"><i class="fa-solid fa-suitcase-rolling"></i> My Packing Progress</span>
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

        <div class="checklist-grid">

          <!-- Column 1 -->
          <div class="checklist-card" data-column="docs">
            <h4 class="checklist-title"><i class="fa-solid fa-passport"></i> Documents &amp; Money</h4>
            <ul class="checklist-items">
              <li data-categories="all">
                <label class="chk-label">
                  <input type="checkbox" class="checklist-cb" data-id="doc-passport">
                  <span>Passport (valid &gt; 6 months)</span>
                </label>
              </li>
              <li data-categories="all">
                <label class="chk-label">
                  <input type="checkbox" class="checklist-cb" data-id="doc-visa">
                  <span>Approved Sri Lanka ETA visa printout</span>
                </label>
              </li>
              <li data-categories="all">
                <label class="chk-label">
                  <input type="checkbox" class="checklist-cb" data-id="doc-insurance">
                  <span>Travel insurance documents</span>
                </label>
              </li>
              <li data-categories="all,hike">
                <label class="chk-label">
                  <input type="checkbox" class="checklist-cb" data-id="doc-idp">
                  <span>International Driving Permit (if driving)</span>
                </label>
              </li>
              <li data-categories="all,culture">
                <label class="chk-label">
                  <input type="checkbox" class="checklist-cb" data-id="doc-cash">
                  <span>USD/EUR cash for emergency exchange</span>
                </label>
              </li>
              <li data-categories="all">
                <label class="chk-label">
                  <input type="checkbox" class="checklist-cb" data-id="doc-cards">
                  <span>Visa/Mastercard credit cards</span>
                </label>
              </li>
            </ul>
          </div>

          <!-- Column 2 -->
          <div class="checklist-card" data-column="clothing">
            <h4 class="checklist-title"><i class="fa-solid fa-shirt"></i> Tropical Clothing</h4>
            <ul class="checklist-items">
              <li data-categories="all,beach">
                <label class="chk-label">
                  <input type="checkbox" class="checklist-cb" data-id="cloth-linen">
                  <span>Lightweight linen or cotton shirts</span>
                </label>
              </li>
              <li data-categories="all,culture">
                <label class="chk-label">
                  <input type="checkbox" class="checklist-cb" data-id="cloth-temple">
                  <span>Temple wear (long pants &amp; shoulder cover)</span>
                </label>
              </li>
              <li data-categories="all,hike">
                <label class="chk-label">
                  <input type="checkbox" class="checklist-cb" data-id="cloth-jacket">
                  <span>Light jacket/fleece (chilly Ella evenings)</span>
                </label>
              </li>
              <li data-categories="all,beach">
                <label class="chk-label">
                  <input type="checkbox" class="checklist-cb" data-id="cloth-swim">
                  <span>Swimsuits &amp; UV sun protective rash guards</span>
                </label>
              </li>
              <li data-categories="all,hike">
                <label class="chk-label">
                  <input type="checkbox" class="checklist-cb" data-id="cloth-shoes">
                  <span>Sturdy sneakers or hiking shoes</span>
                </label>
              </li>
              <li data-categories="all,culture,beach">
                <label class="chk-label">
                  <input type="checkbox" class="checklist-cb" data-id="cloth-sandals">
                  <span>Slip-on sandals (easy for temples)</span>
                </label>
              </li>
            </ul>
          </div>

          <!-- Column 3 -->
          <div class="checklist-card" data-column="health">
            <h4 class="checklist-title"><i class="fa-solid fa-kit-medical"></i> Health &amp; Tech</h4>
            <ul class="checklist-items">
              <li data-categories="all,hike,beach">
                <label class="chk-label">
                  <input type="checkbox" class="checklist-cb" data-id="tech-repellent">
                  <span>High-strength insect repellent (DEET)</span>
                </label>
              </li>
              <li data-categories="all,beach">
                <label class="chk-label">
                  <input type="checkbox" class="checklist-cb" data-id="tech-sunscreen">
                  <span>Reef-safe high SPF sunscreen</span>
                </label>
              </li>
              <li data-categories="all">
                <label class="chk-label">
                  <input type="checkbox" class="checklist-cb" data-id="tech-adapter">
                  <span>UK G-type power plug adapter</span>
                </label>
              </li>
              <li data-categories="all,beach,hike">
                <label class="chk-label">
                  <input type="checkbox" class="checklist-cb" data-id="tech-drybag">
                  <span>Waterproof dry bag for boat/safari</span>
                </label>
              </li>
              <li data-categories="all">
                <label class="chk-label">
                  <input type="checkbox" class="checklist-cb" data-id="tech-meds">
                  <span>Personal medication kit &amp; antacids</span>
                </label>
              </li>
              <li data-categories="all,beach">
                <label class="chk-label">
                  <input type="checkbox" class="checklist-cb" data-id="tech-towel">
                  <span>Fast-dry microfibre towels</span>
                </label>
              </li>
            </ul>
          </div>

          <!-- Column 4: Personal Items -->
          <div class="checklist-card custom-items-card" data-column="custom">
            <h4 class="checklist-title"><i class="fa-solid fa-square-plus"></i> Personal Items</h4>
            <ul class="checklist-items" id="custom-checklist-items">
              <!-- Dynamically populated from localStorage -->
            </ul>
            <form id="add-custom-item-form" class="add-item-form" onsubmit="event.preventDefault();">
              <input type="text" id="custom-item-input" placeholder="Add custom item..." required maxlength="40">
              <button type="submit" class="btn-add-item" aria-label="Add item"><i class="fa-solid fa-plus"></i></button>
            </form>
          </div>

        </div>

        <!-- Capture Branded Footer (visible in prints/downloads) -->
        <div class="capture-footer">
          <div class="logo-container">
            <img src="assets/logo/travodias.svg" class="brand-lockup" alt="Travodias Tours &amp; Travels" width="202" height="59">
          </div>
          <p>Your Ceylon Journey Awaits | Book your next tour at <a href="https://travodiastours.com" target="_blank">travodiastours.com</a></p>
        </div>
      </div>

      <!-- Checklist Actions -->
      <div class="checklist-actions">
        <button id="btn-reset-checklist" class="btn btn-ghost btn-sm" style="background: none; border: 1px solid var(--border-light); padding: 8px 16px; border-radius: 6px; font-size: 13px; cursor: pointer;"><i class="fa-solid fa-rotate-left"></i> Reset Checks</button>
        <button id="btn-print-checklist" class="btn btn-gold btn-sm" style="padding: 8px 16px; border-radius: 6px; font-size: 13px; cursor: pointer;"><i class="fa-solid fa-print"></i> Print List</button>
      </div>
    </div>
  </section>

  <!-- ═══════════════════ FOOTER ═══════════════════ -->
  <?php require __DIR__ . '/includes/footer.php'; ?>

  <!-- Custom Confirm Modal -->
  <div id="custom-confirm-modal" class="custom-modal-backdrop">
    <div class="custom-modal-content">
      <div class="custom-modal-header">
        <i class="fa-solid fa-triangle-exclamation modal-warn-icon"></i>
        <h3>Reset Checklist?</h3>
      </div>
      <p class="custom-modal-message">Are you sure you want to reset your packing checklist? This will clear all checked items and permanently delete your personal custom items.</p>
      <div class="custom-modal-actions">
        <button id="btn-confirm-cancel" class="btn btn-modal-cancel">Cancel</button>
        <button id="btn-confirm-reset" class="btn btn-modal-confirm">Yes, Reset</button>
      </div>
    </div>
  </div>

  <!-- Export Options Modal -->
  <div id="custom-export-modal" class="custom-modal-backdrop">
    <div class="custom-modal-content" style="max-width: 500px;">
      <div class="custom-modal-header">
        <i class="fa-solid fa-file-export modal-warn-icon" style="color: var(--gold);"></i>
        <h3>Export Packing Checklist</h3>
      </div>
      <p class="custom-modal-message">Choose how you would like to export your checklist. You can download a self-contained interactive offline website, download a high-res image, or print/save as PDF.</p>

      <div class="export-options-grid">
        <!-- Option 1: Standalone Interactive HTML -->
        <button id="btn-export-html" class="export-opt-btn">
          <i class="fa-solid fa-code opt-icon"></i>
          <span class="opt-separator">|</span>
          <div class="opt-text-wrap">
            <strong>Interactive Offline Checklist</strong>
            <span>Self-contained offline HTML website with same styles &amp; actions</span>
          </div>
        </button>

        <!-- Option 2: Image snap -->
        <button id="btn-export-image" class="export-opt-btn">
          <i class="fa-solid fa-image opt-icon"></i>
          <span class="opt-separator">|</span>
          <div class="opt-text-wrap">
            <strong>Download Image Snap</strong>
            <span>High-res branded PNG file of your checklist</span>
          </div>
        </button>

        <!-- Option 3: PDF / Print -->
        <button id="btn-export-print" class="export-opt-btn">
          <i class="fa-solid fa-print opt-icon"></i>
          <span class="opt-separator">|</span>
          <div class="opt-text-wrap">
            <strong>Print / Save PDF</strong>
            <span>Standard layout with branded header &amp; footer</span>
          </div>
        </button>
      </div>

      <div class="custom-modal-actions" style="margin-top: 24px;">
        <button id="btn-export-close" class="btn btn-modal-cancel">Close</button>
      </div>
    </div>
  </div>

  <!-- ═══════════════════ SCRIPTS ═══════════════════ -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
  <script src="js/global.js"></script>
  <script src="js/animations.js"></script>
  <script src="js/faqs.js"></script>
</body>
</html>
