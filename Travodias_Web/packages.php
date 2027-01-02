<?php require_once __DIR__ . '/includes/bootstrap.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tour Packages | Travodias Tours</title>

  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

  <!-- Stylesheets -->
  <link rel="stylesheet" href="css/global.css">
  <link rel="stylesheet" href="css/nav.css">
  <link rel="stylesheet" href="css/packages.css">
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
        <span class="lbl-tag"><i class="fa-solid fa-plane-departure"></i> Ceylon Journeys</span>
        <h2 class="sec-title">Our <em>Tour Packages</em></h2>
        <p class="inner-desc">Embark on a customized private journey. Discover historical ruins, wildlife safaris, misty high mountain peaks, and sun-kissed beaches tailored to your style.</p>
      </div>
      <div class="hero-collage">
        <div class="collage-item">
          <div class="collage-img" style="background-image: url('assets/sigiriya_rock.png');"></div>
          <div class="collage-caption">Culture</div>
        </div>
        <div class="collage-item">
          <div class="collage-img" style="background-image: url('assets/local_tea_moment.png');"></div>
          <div class="collage-caption">Highlands</div>
        </div>
        <div class="collage-item">
          <div class="collage-img" style="background-image: url('assets/trinco_beach.png');"></div>
          <div class="collage-caption">Beaches</div>
        </div>
        <div class="collage-item">
          <div class="collage-img" style="background-image: url('assets/yala_leopard.png');"></div>
          <div class="collage-caption">Wildlife</div>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══════════════════ TOUR PACKAGES SECTION ═══════════════════ -->
  <section style="background-color: var(--bg-dark); padding-top: 80px;">
    <div class="container">

      <!-- Search and Filter Panel -->
      <div class="search-filter-panel">
        <div class="filter-main-row">
          <div class="search-box">
            <i class="fa-solid fa-magnifying-glass search-icon"></i>
            <input type="text" id="pkg-search" placeholder="Search by destination (e.g. Ella, Downsouth), activities, or name...">
          </div>
          <div class="filter-dropdown-group">
            <div class="select-wrapper">
              <select id="filter-theme">
                <option value="all">All Themes</option>
                <option value="Classic">Signature &amp; Classic</option>
                <option value="Heritage">Heritage &amp; Culture</option>
                <option value="Adventure">Adventure &amp; Surf</option>
                <option value="Wildlife">Wildlife &amp; Nature</option>
                <option value="Highlands">Highlands &amp; Tea</option>
                <option value="Beaches">Beaches &amp; Coast</option>
              </select>
              <i class="fa-solid fa-chevron-down select-arrow"></i>
            </div>
            <div class="select-wrapper">
              <select id="filter-difficulty">
                <option value="all">All Paces</option>
                <option value="Relaxed">Relaxed Pace</option>
                <option value="Moderate">Moderate Pace</option>
                <option value="Active">Active / Challenging</option>
              </select>
              <i class="fa-solid fa-chevron-down select-arrow"></i>
            </div>
          </div>
          <button class="btn-toggle-advanced" id="toggle-advanced">
            <i class="fa-solid fa-sliders"></i> Advanced Filters
          </button>
        </div>

        <!-- Advanced Filters Drawer -->
        <div class="filter-advanced-row" id="advanced-filters-panel" style="display: none;">
          <div class="advanced-grid">
            <div class="advanced-col">
              <label class="slider-label">
                <span>Max Duration:</span>
                <span class="slider-val" id="duration-val">15 Days</span>
              </label>
              <input type="range" id="filter-duration" min="5" max="15" value="15">
            </div>
            <div class="advanced-col">
              <label class="slider-label">
                <span>Max Base Price:</span>
                <span class="slider-val" id="price-val">$1,600</span>
              </label>
              <input type="range" id="filter-price" min="600" max="1600" step="50" value="1600">
            </div>
            <div class="advanced-col">
              <label class="input-label">Sort Packages By:</label>
              <div class="select-wrapper">
                <select id="filter-sort">
                  <option value="recommended">Recommended</option>
                  <option value="price-asc">Price: Low to High</option>
                  <option value="price-desc">Price: High to Low</option>
                  <option value="duration-asc">Duration: Short to Long</option>
                  <option value="duration-desc">Duration: Long to Short</option>
                </select>
                <i class="fa-solid fa-chevron-down select-arrow"></i>
              </div>
            </div>
          </div>
        </div>

        <!-- Active Filter Chips -->
        <div class="active-filters-row" id="active-filters-container" style="display: none;">
          <!-- Filter chips dynamically populated by JS -->
        </div>
      </div>

      <!-- Packages List Wrapper (populated dynamically) -->
      <div class="packages-list-wrap">
        <!-- Rendered by JS -->
      </div>

      <!-- Pagination controls -->
      <div class="pagination-container" id="pagination-wrap" style="display: none;">
        <!-- Pagination buttons populated dynamically by JS -->
      </div>

    </div>
  </section>

  <!-- ═══════════════════ FOOTER ═══════════════════ -->
  <?php require __DIR__ . '/includes/footer.php'; ?>

  <!-- ═══════════════════ SCRIPTS ═══════════════════ -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
  <script src="js/global.js"></script>
  <script src="js/animations.js"></script>
  <script src="js/packages.js"></script>
</body>
</html>
