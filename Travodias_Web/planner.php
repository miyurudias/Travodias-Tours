<?php require_once __DIR__ . '/includes/bootstrap.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bespoke Trip Builder | Travodias Tours</title>

  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

  <!-- Stylesheets -->
  <link rel="stylesheet" href="css/global.css">
  <link rel="stylesheet" href="css/nav.css">
  <link rel="stylesheet" href="css/planner.css">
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
        <span class="lbl-tag"><i class="fa-solid fa-wand-magic-sparkles"></i> Customize Your Route</span>
        <h2 class="sec-title">Interactive <em>Itinerary Builder</em></h2>
        <p class="inner-desc">Design your bespoke Sri Lankan adventure in six simple steps. Choose your companion, travel vibe, duration, and comfort preferences to reveal your custom boarding pass, recommended route, and cost estimation.</p>
      </div>
      <div class="hero-collage">
        <div class="collage-item">
          <div class="collage-img" style="background-image: url('assets/tuktuk_adventure.png');"></div>
          <div class="collage-caption">Explore</div>
        </div>
        <div class="collage-item">
          <div class="collage-img" style="background-image: url('assets/sigiriya_rock.png');"></div>
          <div class="collage-caption">Heritage</div>
        </div>
        <div class="collage-item">
          <div class="collage-img" style="background-image: url('assets/ella_train.png');"></div>
          <div class="collage-caption">Highlands</div>
        </div>
        <div class="collage-item">
          <div class="collage-img" style="background-image: url('assets/downsouth_lighthouse.png');"></div>
          <div class="collage-caption">Beaches</div>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══════════════════ BOARDING PASS ITINERARY WIZARD ═══════════════════ -->
  <section style="background-color: var(--bg-dark); padding-bottom: 60px;">
    <div class="container">

      <div class="planner-card">
        <!-- 6 Steps -->
        <div class="planner-steps">
          <div class="planner-progress-line" id="planner-progress-line"></div>
          <div class="step-indicator active" data-step="0">1</div>
          <div class="step-indicator" data-step="1">2</div>
          <div class="step-indicator" data-step="2">3</div>
          <div class="step-indicator" data-step="3">4</div>
          <div class="step-indicator" data-step="4">5</div>
          <div class="step-indicator" data-step="5">6</div>
        </div>

        <!-- Summary Bar -->
        <div class="planner-summary-bar" id="planner-summary-bar">
          <div class="summary-tag" data-summary="companion"><i class="fa-solid fa-user"></i> Companion</div>
          <div class="summary-tag" data-summary="vibe"><i class="fa-solid fa-wand-magic-sparkles"></i> Theme</div>
          <div class="summary-tag" data-summary="duration"><i class="fa-solid fa-calendar-days"></i> Duration</div>
          <div class="summary-tag" data-summary="budget"><i class="fa-solid fa-credit-card"></i> Budget</div>
          <div class="summary-tag" data-summary="diet"><i class="fa-solid fa-utensils"></i> Diet</div>
          <div class="summary-tag" data-summary="spice"><i class="fa-solid fa-pepper-hot"></i> Spice</div>
        </div>

        <!-- Step 1: Companion -->
        <div class="planner-step-content active" data-step="companion">
          <h4 class="step-title">Who is joining you on this trip?</h4>
          <div class="option-grid">
            <div class="option-card" data-type="companion" data-value="solo">
              <span class="option-icon"><i class="fa-solid fa-user"></i></span>
              <p class="option-label">Solo Traveler</p>
              <p class="option-desc">Just me and the road</p>
            </div>
            <div class="option-card" data-type="companion" data-value="couple">
              <span class="option-icon"><i class="fa-solid fa-user-friends"></i></span>
              <p class="option-label">Couple</p>
              <p class="option-desc">Romantic landscapes</p>
            </div>
            <div class="option-card" data-type="companion" data-value="family">
              <span class="option-icon"><i class="fa-solid fa-people-roof"></i></span>
              <p class="option-label">Family</p>
              <p class="option-desc">Kid-friendly paths</p>
            </div>
            <div class="option-card" data-type="companion" data-value="friends">
              <span class="option-icon"><i class="fa-solid fa-users"></i></span>
              <p class="option-label">Group / Friends</p>
              <p class="option-desc">Memories &amp; adventure</p>
            </div>
          </div>
        </div>

        <!-- Step 2: Vibe -->
        <div class="planner-step-content" data-step="vibe">
          <h4 class="step-title">What is your main vacation theme?</h4>
          <div class="option-grid">
            <div class="option-card" data-type="vibe" data-value="adventure">
              <span class="option-icon"><i class="fa-solid fa-person-hiking"></i></span>
              <p class="option-label">Active Adventure</p>
              <p class="option-desc">Hiking, surfing, rafting</p>
            </div>
            <div class="option-card" data-type="vibe" data-value="heritage">
              <span class="option-icon"><i class="fa-solid fa-landmark"></i></span>
              <p class="option-label">Culture &amp; History</p>
              <p class="option-desc">Ancient ruins &amp; temples</p>
            </div>
            <div class="option-card" data-type="vibe" data-value="wildlife">
              <span class="option-icon"><i class="fa-solid fa-paw"></i></span>
              <p class="option-label">Nature &amp; Wildlife</p>
              <p class="option-desc">Safari jeep excursions</p>
            </div>
            <div class="option-card" data-type="vibe" data-value="ayurveda">
              <span class="option-icon"><i class="fa-solid fa-leaf"></i></span>
              <p class="option-label">Wellness &amp; Ayurveda</p>
              <p class="option-desc">Detox, yoga &amp; wellness</p>
            </div>
          </div>
        </div>

        <!-- Step 3: Duration -->
        <div class="planner-step-content" data-step="duration">
          <h4 class="step-title">How many days are you staying?</h4>
          <div class="option-grid">
            <div class="option-card" data-type="duration" data-value="3">
              <span class="option-icon"><i class="fa-solid fa-sun"></i></span>
              <p class="option-label">Short escape</p><p class="option-desc">3 Days</p>
            </div>
            <div class="option-card" data-type="duration" data-value="5">
              <span class="option-icon"><i class="fa-solid fa-clock"></i></span>
              <p class="option-label">Express Highlight</p>
              <p class="option-desc">5 Days (Fast Loop)</p>
            </div>
            <div class="option-card" data-type="duration" data-value="7">
              <span class="option-icon"><i class="fa-solid fa-calendar-week"></i></span>
              <p class="option-label">Island week</p><p class="option-desc">7 Days</p>
            </div>
            <div class="option-card" data-type="duration" data-value="10">
              <span class="option-icon"><i class="fa-solid fa-calendar-days"></i></span>
              <p class="option-label">Grand Standard</p>
              <p class="option-desc">10 Days (Recommended)</p>
            </div>
            <div class="option-card" data-type="duration" data-value="14">
              <span class="option-icon"><i class="fa-solid fa-map"></i></span>
              <p class="option-label">Ceylon Deep Dive</p>
              <p class="option-desc">14 Days (Full Island)</p>
            </div>
          </div>
        </div>

        <!-- Step 4: Budget Tier -->
        <div class="planner-step-content" data-step="budget">
          <h4 class="step-title">Select your budget tier class</h4>
          <div class="option-grid">
            <div class="option-card" data-type="budget" data-value="backpacker">
              <span class="option-icon"><i class="fa-solid fa-compass"></i></span>
              <p class="option-label">Standard Comfort</p>
              <p class="option-desc">Charming heritage hotels</p>
            </div>
            <div class="option-card" data-type="budget" data-value="comfort">
              <span class="option-icon"><i class="fa-solid fa-hotel"></i></span>
              <p class="option-label">Boutique Luxury</p>
              <p class="option-desc">4★ handpicked eco-villas</p>
            </div>
            <div class="option-card" data-type="budget" data-value="luxury">
              <span class="option-icon"><i class="fa-solid fa-crown"></i></span>
              <p class="option-label">Luxury Elite</p>
              <p class="option-desc">5★ private ocean suites</p>
            </div>
          </div>
        </div>

        <!-- Step 5: Dietary profile -->
        <div class="planner-step-content" data-step="diet">
          <h4 class="step-title">Specify your dietary food preference</h4>
          <div class="option-grid">
            <div class="option-card" data-type="diet" data-value="standard">
              <span class="option-icon"><i class="fa-solid fa-bowl-rice"></i></span>
              <p class="option-label">Curry-Lover</p>
              <p class="option-desc">No dietary constraints</p>
            </div>
            <div class="option-card" data-type="diet" data-value="vegan">
              <span class="option-icon"><i class="fa-solid fa-carrot"></i></span>
              <p class="option-label">Vegan / Vegetarian</p>
              <p class="option-desc">Plant-based meals</p>
            </div>
            <div class="option-card" data-type="diet" data-value="halal">
              <span class="option-icon"><i class="fa-solid fa-certificate"></i></span>
              <p class="option-label">Halal Dining</p>
              <p class="option-desc">Strictly halal meals</p>
            </div>
            <div class="option-card" data-type="diet" data-value="gluten">
              <span class="option-icon"><i class="fa-solid fa-wheat-asear"></i></span>
              <p class="option-label">Gluten-Free</p>
              <p class="option-desc">No gluten/wheat items</p>
            </div>
          </div>
        </div>

        <!-- Step 6: Spice Tolerance -->
        <div class="planner-step-content" data-step="spice">
          <h4 class="step-title">Choose your curry spice tolerance</h4>
          <div class="option-grid">
            <div class="option-card" data-type="spice" data-value="tourist">
              <span class="option-icon"><i class="fa-solid fa-glass-water"></i></span>
              <p class="option-label">Tourist Mild</p>
              <p class="option-desc">Zero heat, keep it safe</p>
            </div>
            <div class="option-card" data-type="spice" data-value="brave">
              <span class="option-icon"><i class="fa-solid fa-pepper-hot"></i></span>
              <p class="option-label">Brave Expat</p>
              <p class="option-desc">Give me some spice heat</p>
            </div>
            <div class="option-card" data-type="spice" data-value="local">
              <span class="option-icon"><i class="fa-solid fa-pepper-hot"></i><i class="fa-solid fa-pepper-hot"></i></span>
              <p class="option-label">True Lankan</p>
              <p class="option-desc">Local level spice, sweat welcome</p>
            </div>
            <div class="option-card" data-type="spice" data-value="grandma">
              <span class="option-icon"><i class="fa-solid fa-fire"></i></span>
              <p class="option-label">Lankan Grandma</p>
              <p class="option-desc">Maximum heat level. Warning triggers!</p>
            </div>
          </div>
          <div id="spice-warning" class="spice-warning"></div>
        </div>

        <!-- Boarding Pass output -->
        <div id="boarding-pass-wrap"></div>

        <div class="planner-nav">
          <button id="planner-prev" class="btn btn-ghost"><i class="fa-solid fa-chevron-left"></i> Back</button>
          <button id="planner-next" class="btn btn-gold" style="margin-left:auto;" disabled>Next <i class="fa-solid fa-chevron-right"></i></button>
        </div>
      </div>

    </div>
  </section>

  <!-- ═══════════════════ TRAVELER UTILITY TOOLKIT ═══════════════════ -->
  <section id="toolkit" style="background-color: var(--bg-darker); padding: 80px 0; border-top: 1px solid var(--border-light);">
    <div class="container">
      <div class="sec-hdr">
        <span class="lbl-tag">Dashboard Tools</span>
        <h3 class="sec-title">Traveler <em>Utility Toolkit</em></h3>
        <div class="gold-divider"></div>
        <p class="sec-desc">Keep track of the local weather and convert your spending currency into fun Sri Lankan equivalents.</p>
      </div>

      <div class="toolkit-layout">
        <!-- Weather simulator -->
        <div class="tool-box">
          <h4 class="tool-title"><i class="fa-solid fa-cloud-sun-rain"></i> Live Climate Feed</h4>
          <div class="weather-grid">
            <div class="weather-card" data-city="colombo"><div class="weather-city-info"><span class="weather-city-name">Colombo</span><span class="weather-desc">Sunny</span></div><span class="weather-temp">30°C</span></div>
            <div class="weather-card" data-city="kandy"><div class="weather-city-info"><span class="weather-city-name">Kandy</span><span class="weather-desc">Misty</span></div><span class="weather-temp">24°C</span></div>
            <div class="weather-card" data-city="sigiriya"><div class="weather-city-info"><span class="weather-city-name">Sigiriya</span><span class="weather-desc">Clear</span></div><span class="weather-temp">29°C</span></div>
            <div class="weather-card" data-city="ella"><div class="weather-city-info"><span class="weather-city-name">Ella</span><span class="weather-desc">Chilly</span></div><span class="weather-temp">18°C</span></div>
            <div class="weather-card" data-city="downsouth"><div class="weather-city-info"><span class="weather-city-name">Downsouth Fort</span><span class="weather-desc">Breezy</span></div><span class="weather-temp">28°C</span></div>
            <div class="weather-card" data-city="trinco"><div class="weather-city-info"><span class="weather-city-name">Trincomalee</span><span class="weather-desc">Sunny</span></div><span class="weather-temp">32°C</span></div>
          </div>
        </div>

        <!-- Currency calculator -->
        <div class="tool-box">
          <h4 class="tool-title"><i class="fa-solid fa-money-bill-transfer"></i> Tuk-Tuk Rate Converter</h4>
          <div class="converter-card">
            <div class="converter-row">
              <div class="input-currency-wrap">
                <label for="currency-amount">Amount</label>
                <div class="custom-amount-control">
                  <button type="button" class="amount-btn amount-dec" id="amount-dec"><i class="fa-solid fa-minus"></i></button>
                  <input type="number" id="currency-amount" value="10" min="1">
                  <button type="button" class="amount-btn amount-inc" id="amount-inc"><i class="fa-solid fa-plus"></i></button>
                </div>
              </div>
              <div class="currency-arrow" style="margin-top: 30px;"><i class="fa-solid fa-right-long"></i></div>
              <div class="input-currency-wrap">
                <label>Select Currency</label>
                <div class="custom-dropdown" id="custom-currency-dropdown">
                  <input type="hidden" id="currency-select" value="USD">
                  <button class="dropdown-trigger" type="button" id="currency-trigger-btn">
                    <span class="trigger-text">USD</span>
                    <i class="fa-solid fa-chevron-down"></i>
                  </button>
                  <ul class="dropdown-menu">
                    <li data-value="USD" class="dropdown-item selected">USD</li>
                    <li data-value="EUR" class="dropdown-item">EUR</li>
                    <li data-value="GBP" class="dropdown-item">GBP</li>
                    <li data-value="AUD" class="dropdown-item">AUD</li>
                  </ul>
                </div>
              </div>
            </div>

            <!-- Converted results card -->
            <div class="converter-results-card">
              <span>Estimated Value</span>
              <p id="converted-amount">3,000 LKR</p>
            </div>

            <!-- Funny local equivalents scale -->
            <div class="tuktuk-rate-card">
              <h5>Ceylon Purchasing Power</h5>
              <div class="tuktuk-scales-grid">
                <div class="tuktuk-scale-item">
                  <span><i class="fa-solid fa-seedling"></i> Fresh King Coconuts</span>
                  <strong id="scale-hoppers">0</strong>
                </div>
                <div class="tuktuk-scale-item">
                  <span><i class="fa-solid fa-taxi"></i> Average Tuk-Tuk Rides</span>
                  <strong id="scale-tuktuks">0</strong>
                </div>
                <div class="tuktuk-scale-item">
                  <span><i class="fa-solid fa-bowl-food"></i> Egg Hoppers (Bites)</span>
                  <strong id="scale-coconuts">0</strong>
                </div>
                <div class="tuktuk-scale-item">
                  <span><i class="fa-solid fa-mug-hot"></i> Cups of Ceylon Ginger Tea</span>
                  <strong id="scale-tea">0</strong>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══════════════════ FOOTER ═══════════════════ -->
  <?php require __DIR__ . '/includes/footer.php'; ?>

  <!-- ═══════════════════ SCRIPTS ═══════════════════ -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
  <script src="js/global.js"></script>
  <script src="js/animations.js"></script>
  <script src="js/planner.js"></script>
  <script src="js/toolkit.js"></script>
</body>
</html>
