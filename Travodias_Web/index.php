<?php require_once __DIR__ . '/includes/bootstrap.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TRAVODIAS Tours & Travels | Sri Lanka Inbound Travel Agency</title>

  <!-- SEO Metadata -->
  <meta name="description" content="Embark on luxury private journeys through Sri Lanka. Explore Sigiriya Rock, tea hills, leopard safaris, and beaches with your dedicated driver.">
  <meta name="keywords" content="Sri Lanka tours, Sri Lanka private driver, Sigiriya, Ella train, Yala safari, Downsouth Fort, Trincomalee, Jaffna, Ceylon tea">
  <meta name="author" content="Travodias Tours">

  <!-- Font Awesome Vector Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

  <!-- Stylesheets -->
  <link rel="stylesheet" href="css/global.css">
  <link rel="stylesheet" href="css/nav.css">
  <link rel="stylesheet" href="css/index.css">
  <link rel="stylesheet" href="css/time.css">
  <link rel="stylesheet" href="css/island.css">
  <script src="js/time.js"></script>
  <link rel="icon" type="image/svg+xml" href="assets/favicon/favicon.svg?v=round3">
  <link rel="stylesheet" href="css/button-states.css">
</head>
<body>

  <!-- ═══════════════════ NAVIGATION HEADER ═══════════════════ -->
  <?php require __DIR__ . '/includes/navigation.php'; ?>

  <!-- ═══════════════════ HERO SECTION ═══════════════════ -->
  <section id="hero">
    <div class="arrival"><small>TRAVODIAS &nbsp; / &nbsp; WELCOME TO</small><strong>SRI LANKA</strong><span>YOU &nbsp; · · · ✈ · · · &nbsp; CMB</span><button>Skip intro ↗</button></div>
    <div class="hero-slideshow"></div><div class="hero-overlay"></div>
    <div class="spotlight">
      <span class="ribbon"></span><h2></h2><p></p>
      <div class="actions"><a class="sunrise" href="destinations.php">Explore destination ↗</a><a href="packages.php">Discover tours</a><a href="planner.php">Build your itinerary</a></div>
    </div>
    <div class="slide-tools" role="group" aria-label="Destination slideshow">
      <button type="button" aria-label="Previous destination"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg></button>
      <div class="slide-position">
        <strong></strong><span class="slide-track" aria-hidden="true"></span><span class="slide-count"></span>
      </div>
      <button type="button" aria-label="Pause slideshow"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14M16 5v14"/></svg></button>
      <button type="button" aria-label="Next destination"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg></button>
    </div>
    <div class="filmstrip"></div>
  </section>

  <!-- Quick-Search Wizard -->
  <div class="search-wizard-wrap">
    <form class="search-wizard-form" onsubmit="event.preventDefault(); handleQuickSearch();">
      <div class="search-field custom-select-wrapper">
        <i class="fa-solid fa-location-dot field-icon"></i>
        <div class="field-inputs">
          <label>Where to?</label>
          <div class="custom-select-trigger">
            <span class="selected-text">All of Sri Lanka</span>
            <i class="fa-solid fa-chevron-down select-chevron"></i>
          </div>
          <select aria-label="Destination" id="search-dest" style="display: none;">
            <option value="all">All of Sri Lanka</option>
            <option value="sigiriya">Sigiriya Rock</option>
            <option value="kandy">Kandy City</option>
            <option value="ella">Ella Highlands</option>
            <option value="downsouth">Downsouth Fort</option>
            <option value="yala">Yala Safari</option>
            <option value="trinco">Trincomalee</option>
            <option value="jaffna">Jaffna Peninsula</option>
          </select>
          <div class="custom-options-panel">
            <div class="custom-option active" data-value="all">All of Sri Lanka</div>
            <div class="custom-option" data-value="sigiriya">Sigiriya Rock</div>
            <div class="custom-option" data-value="kandy">Kandy City</div>
            <div class="custom-option" data-value="ella">Ella Highlands</div>
            <div class="custom-option" data-value="downsouth">Downsouth Fort</div>
            <div class="custom-option" data-value="yala">Yala Safari</div>
            <div class="custom-option" data-value="trinco">Trincomalee</div>
            <div class="custom-option" data-value="jaffna">Jaffna Peninsula</div>
          </div>
        </div>
      </div>

      <div class="search-divider-vertical"></div>

      <div class="search-field custom-select-wrapper">
        <i class="fa-solid fa-calendar-days field-icon"></i>
        <div class="field-inputs">
          <label>How long?</label>
          <div class="custom-select-trigger">
            <span class="selected-text">Any duration</span>
            <i class="fa-solid fa-chevron-down select-chevron"></i>
          </div>
          <select aria-label="Duration" id="search-duration" style="display: none;">
            <option value="all">Any duration</option>
            <option value="5">5 Days (Express)</option>
            <option value="7">7 Days (Standard)</option>
            <option value="10">10 Days (Signature)</option>
          </select>
          <div class="custom-options-panel">
            <div class="custom-option active" data-value="all">Any duration</div>
            <div class="custom-option" data-value="5">5 Days (Express)</div>
            <div class="custom-option" data-value="7">7 Days (Standard)</div>
            <div class="custom-option" data-value="10">10 Days (Signature)</div>
          </div>
        </div>
      </div>

      <div class="search-divider-vertical"></div>

      <div class="search-field custom-select-wrapper">
        <i class="fa-solid fa-compass field-icon"></i>
        <div class="field-inputs">
          <label>Travel style</label>
          <div class="custom-select-trigger">
            <span class="selected-text">All themes</span>
            <i class="fa-solid fa-chevron-down select-chevron"></i>
          </div>
          <select aria-label="Travel style" id="search-style" style="display: none;">
            <option value="all">All themes</option>
            <option value="adventure">Active Adventure</option>
            <option value="heritage">Culture &amp; History</option>
            <option value="wildlife">Nature &amp; Wildlife</option>
          </select>
          <div class="custom-options-panel">
            <div class="custom-option active" data-value="all">All themes</div>
            <div class="custom-option" data-value="adventure">Active Adventure</div>
            <div class="custom-option" data-value="heritage">Culture &amp; History</div>
            <div class="custom-option" data-value="wildlife">Nature &amp; Wildlife</div>
          </div>
        </div>
      </div>

      <button type="submit" class="btn btn-gold search-submit-btn">
        <i class="fa-solid fa-magnifying-glass"></i> <span>Find Tours</span>
      </button>
    </form>
  </div>

  <!-- ═══════════════════ HIGHLIGHTS TICKER ═══════════════════ -->
  <div class="ticker-container">
    <div class="ticker-wrap">
      <div class="ticker-track">
        <span class="ticker-item"><span class="ticker-dot"></span>Sigiriya Rock Fortress</span>
        <span class="ticker-item"><span class="ticker-dot"></span>Temple of the Tooth — Kandy</span>
        <span class="ticker-item"><span class="ticker-dot"></span>Ella Nine Arch Bridge</span>
        <span class="ticker-item"><span class="ticker-dot"></span>Downsouth Dutch Fort Lighthouse</span>
        <span class="ticker-item"><span class="ticker-dot"></span>Yala National Park Safari</span>
        <span class="ticker-item"><span class="ticker-dot"></span>Mirissa Whale Watching</span>
        <span class="ticker-item"><span class="ticker-dot"></span>Adam's Peak Pilgrimage</span>
        <span class="ticker-item"><span class="ticker-dot"></span>Trincomalee Beaches</span>
        <span class="ticker-item"><span class="ticker-dot"></span>Ayurveda Wellness Retreats</span>
        <span class="ticker-item"><span class="ticker-dot"></span>Scenic Tea Country Train</span>
        <!-- Duplicated for seamless marquee looping -->
        <span class="ticker-item"><span class="ticker-dot"></span>Sigiriya Rock Fortress</span>
        <span class="ticker-item"><span class="ticker-dot"></span>Temple of the Tooth — Kandy</span>
        <span class="ticker-item"><span class="ticker-dot"></span>Ella Nine Arch Bridge</span>
        <span class="ticker-item"><span class="ticker-dot"></span>Downsouth Dutch Fort Lighthouse</span>
        <span class="ticker-item"><span class="ticker-dot"></span>Yala National Park Safari</span>
        <span class="ticker-item"><span class="ticker-dot"></span>Mirissa Whale Watching</span>
        <span class="ticker-item"><span class="ticker-dot"></span>Adam's Peak Pilgrimage</span>
        <span class="ticker-item"><span class="ticker-dot"></span>Trincomalee Beaches</span>
        <span class="ticker-item"><span class="ticker-dot"></span>Ayurveda Wellness Retreats</span>
        <span class="ticker-item"><span class="ticker-dot"></span>Scenic Tea Country Train</span>
      </div>
    </div>
  </div>

  <!-- ═══════════════════ TRUST & BADGES BAR ═══════════════════ -->
  <div class="trust-badge-bar">
    <div class="container trust-container">
      <div class="trust-item">
        <i class="fa-solid fa-shield-halved trust-icon"></i>
        <div>
          <h4 class="trust-title">SLTDA Licensed Agency</h4>
          <p class="trust-desc">Officially Approved Operator (No. TOCO/00124)</p>
        </div>
      </div>
      <div class="trust-divider-v"></div>
      <div class="trust-item">
        <i class="fa-brands fa-tripadvisor trust-icon"></i>
        <div>
          <h4 class="trust-title">5.0 TripAdvisor Rating</h4>
          <p class="trust-desc">Top 1% Traveler Choice Inbound Specialist</p>
        </div>
      </div>
      <div class="trust-divider-v"></div>
      <div class="trust-item">
        <i class="fa-solid fa-car-side trust-icon"></i>
        <div>
          <h4 class="trust-title">Private AC Transport</h4>
          <p class="trust-desc">Dedicated English Chauffeur-Guide Included</p>
        </div>
      </div>
    </div>
  </div>

  <!-- ═══════════════════ 3D RELIEF MAP OF SRI LANKA ═══════════════════ -->
  <section id="discovery" class="container split"></section>
  <section id="map3d">
    <div class="container">
      <div class="sec-hdr animated">
        <span class="lbl-tag">Island Geography</span>
        <h3 class="sec-title">Sri Lanka <em>At A Glance</em></h3>
        <div class="gold-divider"></div>
        <p class="sec-desc">A teardrop island packed with diverse micro-climates and ruins. Pick a place to explore its landscape on the 3D map.</p>
      </div>

      <div class="island-filters"></div><div class="city-tabs"></div>
      <div class="map-layout">
        <!-- 3D Canvas wrapper -->
        <div class="map-viewport-wrapper">
          <canvas id="map-canvas"></canvas>
          <div class="map-ui-overlay">
            <div class="map-ui-top">
              <span class="map-ui-title"><i class="fa-solid fa-cube"></i> Interactive Relief Map</span>
              <span class="map-ui-compass">N</span>
            </div>
            <div class="map-ui-side-controls">
              <button type="button" class="map-ctrl-btn ctrl-style" aria-label="Switch Map Theme" title="Switch Map Theme">
                <i class="fa-solid fa-palette"></i>
              </button>
              <button type="button" class="map-ctrl-btn ctrl-zoom-in" aria-label="Zoom In" title="Zoom In">
                <i class="fa-solid fa-plus"></i>
              </button>
              <button type="button" class="map-ctrl-btn ctrl-zoom-out" aria-label="Zoom Out" title="Zoom Out">
                <i class="fa-solid fa-minus"></i>
              </button>
              <button type="button" class="map-ctrl-btn ctrl-reset" aria-label="Reset View" title="Reset View">
                <i class="fa-solid fa-rotate-right"></i>
              </button>
            </div>
            <div class="map-ui-bottom">
              6.9271° N · 79.8612° E
            </div>
          </div> <!-- Close map-ui-overlay -->

          <!-- Projector overlay HTML pin label -->
          <div id="map-tooltip" class="map-floating-tooltip">
            <div class="tooltip-name">COLOMBO</div>
            <div class="tooltip-region">Western Province · Colombo District</div>
            <div class="tooltip-latlon">6.9271° N · 79.8612° E</div>
          </div>
        </div> <!-- Close map-viewport-wrapper -->

        <!-- Scroll-aligned panels -->
        <div class="map-scroll-cities">

          <div class="city-panel" data-city="colombo">
            <span class="city-index">01 / West Coast</span>
            <h4 class="city-title">Colombo</h4>
            <p class="city-subtitle">Gateway to the Island</p>
            <p class="city-description">Sri Lanka's oceanfront commercial hub. Colonial-era buildings stand tall alongside sleek skyscrapers, tea salons, and the Colombo seafront market.</p>
            <div class="city-tags-wrap">
              <span class="city-tag"><i class="fa-solid fa-city"></i> Capital</span>
              <span class="city-tag"><i class="fa-solid fa-store"></i> Shopping</span>
              <span class="city-tag"><i class="fa-solid fa-martini-glass-citrus"></i> Nightlife</span>
            </div>
          </div>

          <div class="city-panel" data-city="kandy">
            <span class="city-index">02 / Central Province</span>
            <h4 class="city-title">Kandy</h4>
            <p class="city-subtitle">Sacred Hill Capital</p>
            <p class="city-description">Last royal kingdom capital. Nestled around Kandy Lake, it houses the legendary gold-roofed Temple of the Sacred Tooth Relic, ringed by tropical hills.</p>
            <div class="city-tags-wrap">
              <span class="city-tag"><i class="fa-solid fa-gopuram"></i> Temples</span>
              <span class="city-tag"><i class="fa-solid fa-water"></i> Lakeside</span>
              <span class="city-tag"><i class="fa-solid fa-masks-theater"></i> Culture</span>
            </div>
          </div>

          <div class="city-panel" data-city="sigiriya">
            <span class="city-index">03 / Cultural Triangle</span>
            <h4 class="city-title">Sigiriya</h4>
            <p class="city-subtitle">The Lion Rock Fortress</p>
            <p class="city-description">A UNESCO-listed ancient palace citadel perched atop a sheer 200m volcanic plug, complete with mirror walls, landscaped terraced pools, and historic maiden paintings.</p>
            <div class="city-tags-wrap">
              <span class="city-tag"><i class="fa-solid fa-monument"></i> UNESCO</span>
              <span class="city-tag"><i class="fa-solid fa-mountain-sun"></i> Citadel</span>
              <span class="city-tag"><i class="fa-solid fa-person-hiking"></i> Hiking</span>
            </div>
          </div>

          <div class="city-panel" data-city="ella">
            <span class="city-index">04 / Mountain Highlands</span>
            <h4 class="city-title">Ella</h4>
            <p class="city-subtitle">Tea Country Escape</p>
            <p class="city-description">Cool mist-laden mountain peak escape. Ella is famous for rolling tea estates, the colonial Nine Arch Bridge, Ella Rock treks, and hiking vistas.</p>
            <div class="city-tags-wrap">
              <span class="city-tag"><i class="fa-solid fa-person-hiking"></i> Trekking</span>
              <span class="city-tag"><i class="fa-solid fa-train"></i> Train Ride</span>
              <span class="city-tag"><i class="fa-solid fa-leaf"></i> Tea Estates</span>
            </div>
          </div>

          <div class="city-panel" data-city="yala">
            <span class="city-index">05 / Deep South Coast</span>
            <h4 class="city-title">Yala</h4>
            <p class="city-subtitle">Wild Heart of Sri Lanka</p>
            <p class="city-description">Scrub forests meet ocean dunes. Holds the highest leopard population density globally, alongside herds of wild elephants, sloth bears, and crocodiles.</p>
            <div class="city-tags-wrap">
              <span class="city-tag"><i class="fa-solid fa-paw"></i> leopards</span>
              <span class="city-tag"><i class="fa-solid fa-truck-monster"></i> Safari Jeep</span>
              <span class="city-tag"><i class="fa-solid fa-feather-pointed"></i> Birdlife</span>
            </div>
          </div>

          <div class="city-panel" data-city="downsouth">
            <span class="city-index">06 / Southern Coast</span>
            <h4 class="city-title">Downsouth</h4>
            <p class="city-subtitle">Colonial Coastal Bastion</p>
            <p class="city-description">A fully intact 17th-century Dutch colonial fort city. Cobbled streets, boutique hotels, cafes, and lighthouse sunset ramparts overlooking coral reefs.</p>
            <div class="city-tags-wrap">
              <span class="city-tag"><i class="fa-solid fa-anchor"></i> UNESCO Fort</span>
              <span class="city-tag"><i class="fa-solid fa-umbrella-beach"></i> Beaches</span>
              <span class="city-tag"><i class="fa-solid fa-shop"></i> Boutiques</span>
            </div>
          </div>

          <div class="city-panel" data-city="trinco">
            <span class="city-index">07 / East Coast</span>
            <h4 class="city-title">Trincomalee</h4>
            <p class="city-subtitle">Turquoise Coral Bays</p>
            <p class="city-description">Crystal clear bays of the east coast. Famous for clifftop Hindu shrines, snorkeling off Pigeon Island, and deep-sea blue whale watching expeditions.</p>
            <div class="city-tags-wrap">
              <span class="city-tag"><i class="fa-solid fa-fish"></i> Snorkeling</span>
              <span class="city-tag"><i class="fa-solid fa-ship"></i> Whale Watch</span>
              <span class="city-tag"><i class="fa-solid fa-dharmachakra"></i> Temples</span>
            </div>
          </div>

          <div class="city-panel" data-city="jaffna">
            <span class="city-index">08 / Northern Border</span>
            <h4 class="city-title">Jaffna</h4>
            <p class="city-subtitle">Cultural Tamil North</p>
            <p class="city-description">A distinct, vibrant peninsula featuring towering red-and-gold Hindu temples, palmyra-lined flats, lagoons, and unique Jaffna spices.</p>
            <div class="city-tags-wrap">
              <span class="city-tag"><i class="fa-solid fa-gopuram"></i> Heritage</span>
              <span class="city-tag"><i class="fa-solid fa-shrimp"></i> Seafood</span>
              <span class="city-tag"><i class="fa-solid fa-plane"></i> Remote Isles</span>
            </div>
          </div>

        </div>
      </div>
    </div>
  </section>

  <!-- ═══════════════════ FEATURED TOUR PACKAGES ═══════════════════ -->
  <section id="packages-preview" style="background-color: var(--bg-darker); border-top: 1px solid var(--border-light);">
    <div class="container">
      <div class="sec-hdr animated">
        <span class="lbl-tag">Curated Itineraries</span>
        <h3 class="sec-title">Featured <em>Private Packages</em></h3>
        <div class="gold-divider"></div>
        <p class="sec-desc">Handcrafted private loops. Managed by a dedicated driver-guide in luxury vehicles. Explore the previews and view full day-by-day itineraries.</p>
      </div>

      <div class="featured-pkgs-grid">

        <!-- Package 1 -->
        <div class="featured-pkg-card">
          <div class="featured-pkg-img-wrap">
            <img class="featured-pkg-img" src="assets/sigiriya_rock.png" alt="Cultural Triangle Tour Preview" loading="lazy">
          </div>
          <div class="featured-pkg-body">
            <span class="featured-pkg-tag"><i class="fa-solid fa-landmark"></i> 5 Days · Heritage &amp; History</span>
            <h4 class="featured-pkg-title">Cultural Triangle</h4>
            <p class="featured-pkg-desc">Journey through the root antiquities of Sri Lanka. Explore rock caves, giant brick monasteries, and medieval palace ruins.</p>
            <div class="featured-pkg-footer">
              <div class="featured-pkg-price">
                <sub>Private Tour From</sub>
                <p>$699 <sub>/person</sub></p>
              </div>
              <a href="packages.php#culture" class="btn btn-ghost" style="padding: 10px 20px; font-size: 11px;">View Itinerary</a>
            </div>
          </div>
        </div>

        <!-- Package 2 -->
        <div class="featured-pkg-card" style="border-color: var(--gold); box-shadow: 0 0 25px rgba(200, 160, 32, 0.1);">
          <div class="featured-pkg-img-wrap">
            <img class="featured-pkg-img" src="assets/ella_train.png" alt="Pearl of the Ocean Preview" loading="lazy">
          </div>
          <div class="featured-pkg-body">
            <span class="featured-pkg-tag" style="color: var(--gold);"><i class="fa-solid fa-star"></i> 10 Days · Classic Grand loop</span>
            <h4 class="featured-pkg-title">Pearl of the Ocean</h4>
            <p class="featured-pkg-desc">Our ultimate Sri Lanka loop. Highlights historical structures, the tea country train ride, wildlife safaris, and beach strolls.</p>
            <div class="featured-pkg-footer">
              <div class="featured-pkg-price">
                <sub>Private Tour From</sub>
                <p style="color: var(--gold);">$1,499 <sub>/person</sub></p>
              </div>
              <a href="packages.php#pearl" class="btn btn-gold" style="padding: 10px 20px; font-size: 11px;">View Itinerary</a>
            </div>
          </div>
        </div>

        <!-- Package 3 -->
        <div class="featured-pkg-card">
          <div class="featured-pkg-img-wrap">
            <img class="featured-pkg-img" src="assets/trinco_beach.png" alt="Ocean Adventure Preview" loading="lazy">
          </div>
          <div class="featured-pkg-body">
            <span class="featured-pkg-tag"><i class="fa-solid fa-water"></i> 7 Days · Adventure &amp; Beaches</span>
            <h4 class="featured-pkg-title">Ocean Adventure</h4>
            <p class="featured-pkg-desc">Surf the coastlines, snorkel offshore coral reserves, trek mountain ridges, and hike cascades in Ella.</p>
            <div class="featured-pkg-footer">
              <div class="featured-pkg-price">
                <sub>Private Tour From</sub>
                <p>$899 <sub>/person</sub></p>
              </div>
              <a href="packages.php#adventure" class="btn btn-ghost" style="padding: 10px 20px; font-size: 11px;">View Itinerary</a>
            </div>
          </div>
        </div>

      </div>

      <div style="text-align: center; margin-top: 50px;">
        <a href="packages.php" class="btn btn-ghost">Compare All Packages <i class="fa-solid fa-arrow-right"></i></a>
      </div>
    </div>
  </section>

  <!-- ═══════════════════ CORE EXPERIENCES GRID ═══════════════════ -->
  <section id="why" class="ink"></section>
  <section id="experiences" style="background-color: var(--bg-dark);">
    <div class="container">
      <div class="sec-hdr animated">
        <span class="lbl-tag">Only in Sri Lanka</span>
        <h3 class="sec-title">Experience <em>Sri Lanka</em><br>with every sense.</h3>
        <div class="gold-divider"></div>
        <p class="sec-desc">Bespoke activities we customize into every itinerary to connect you to local flavors and guides.</p>
      </div>

      <div class="exp-grid">
        <div class="exp-card"><span class="exp-icon"><i class="fa-solid fa-fish-fins"></i></span><h4 class="exp-title">Whale Watching</h4><p class="exp-desc">Spot blue whales and dolphin pods off the Mirissa shelves in the warm Indian Ocean.</p></div>
        <div class="exp-card"><span class="exp-icon"><i class="fa-solid fa-paw"></i></span><h4 class="exp-title">Wildlife Safari</h4><p class="exp-desc">Track wild leopards, sloth bears, and elephant herds in Yala and Minneriya.</p></div>
        <div class="exp-card"><span class="exp-icon"><i class="fa-solid fa-train"></i></span><h4 class="exp-title">Scenic Train Rides</h4><p class="exp-desc">Ride the vintage Kandy to Ella train winding past cascading mountain streams and tea estates.</p></div>
        <div class="exp-card"><span class="exp-icon"><i class="fa-solid fa-gopuram"></i></span><h4 class="exp-title">Ancient Shrines</h4><p class="exp-desc">Walk through sacred Buddhist forest shrines and towering Hindu temples.</p></div>
        <div class="exp-card"><span class="exp-icon"><i class="fa-solid fa-utensils"></i></span><h4 class="exp-title">Curry &amp; Sambol</h4><p class="exp-desc">Join local families in Kandy to grind Ceylon spices, scrape coconuts, and bake hoppers.</p></div>
        <div class="exp-card"><span class="exp-icon"><i class="fa-solid fa-leaf"></i></span><h4 class="exp-title">Ayurveda Wellness</h4><p class="exp-desc">Detoxify body and mind with herbal vapor baths, oils, and Ayurvedic therapists.</p></div>
        <div class="exp-card"><span class="exp-icon"><i class="fa-solid fa-water"></i></span><h4 class="exp-title">Surf &amp; Snorkel</h4><p class="exp-desc">Surf Weligama bay and dive coral reefs surrounding remote Pigeon Island.</p></div>
        <div class="exp-card"><span class="exp-icon"><i class="fa-solid fa-mountain"></i></span><h4 class="exp-title">Massif Trekking</h4><p class="exp-desc">Ascend Adam's Peak at sunrise or trek the paths of the Knuckles Range.</p></div>
      </div>
    </div>
  </section>

  <!-- ═══════════════════ CLIENT TESTIMONIALS ═══════════════════ -->
  <section id="tailor" class="ink"></section>
  <section id="postcards"></section>
  <section id="island-gallery" class="container"></section>
  <section id="memories" class="ink"></section>
  <section id="testimonials" style="background-color: var(--bg-darker); border-top: 1px solid var(--border-light);">
    <div class="container">
      <div class="sec-hdr animated">
        <span class="lbl-tag">Verified Guest Reviews</span>
        <h3 class="sec-title">What Our <em>Travelers Say</em></h3>
        <div class="gold-divider"></div>
      </div>

      <div class="testimonials-track-wrapper">
        <div class="testimonials-track" id="testimonials-track">

          <div class="testimonial-card">
            <div class="stars-rating">★★★★★</div>
            <p class="testimonial-text">"Lost my hat to a Sigiriya monkey, ate curry that made me see the future, and had the absolute time of my life. 10/10 would do it again."</p>
            <div class="client-profile">
              <div class="client-avatar-flag">🇩🇪</div>
              <div>
                <h4 class="client-info-name">Hans &amp; Elke Mueller</h4>
                <span class="client-info-location">Frankfurt, Germany</span>
              </div>
            </div>
          </div>

          <div class="testimonial-card">
            <div class="stars-rating">★★★★★</div>
            <p class="testimonial-text">"We have traveled to over 60 countries, and Sri Lanka with Travodias ranks in our top three. The wildlife safaris, food, and driver Priya were world-class."</p>
            <div class="client-profile">
              <div class="client-avatar-flag">🇦🇺</div>
              <div>
                <h4 class="client-info-name">James &amp; Sarah Thompson</h4>
                <span class="client-info-location">Sydney, Australia</span>
              </div>
            </div>
          </div>

          <div class="testimonial-card">
            <div class="stars-rating">★★★★★</div>
            <p class="testimonial-text">"The train ride from Kandy to Ella was visual magic. The hotels selected by the agency were stunning. Highly professional service throughout."</p>
            <div class="client-profile">
              <div class="client-avatar-flag">🇫🇷</div>
              <div>
                <h4 class="client-info-name">Sophie Beaumont</h4>
                <span class="client-info-location">Paris, France</span>
              </div>
            </div>
          </div>

          <div class="testimonial-card">
            <div class="stars-rating">★★★★★</div>
            <p class="testimonial-text">"Travodias planned our honeymoon down to the absolute finest details. The private AC car and knowledgeable chauffeur made traveling stress-free."</p>
            <div class="client-profile">
              <div class="client-avatar-flag">🇬🇧</div>
              <div>
                <h4 class="client-info-name">David &amp; Natasha Patel</h4>
                <span class="client-info-location">London, United Kingdom</span>
              </div>
            </div>
          </div>

        </div>
      </div>

      <div class="slider-pagination">
        <div class="pagination-dot active" data-idx="0"></div>
        <div class="pagination-dot" data-idx="1"></div>
      </div>
    </div>
  </section>

  <!-- ═══════════════════ FOOTER ═══════════════════ -->
  <section id="build" class="container"></section>
  <section id="ready" class="ink"></section>
  <?php require __DIR__ . '/includes/footer.php'; ?>

  <!-- ═══════════════════ SCRIPTS ═══════════════════ -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r134/three.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/three@0.134.0/examples/js/controls/OrbitControls.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
  <script src="js/global.js"></script>
  <script src="js/animations.js"></script>
  <script src="js/island.js"></script>
  <script src="js/hero.js"></script>
  <script src="js/map.js"></script>
  <script src="js/testimonials.js"></script>
</body>
</html>
