<?php require_once __DIR__ . '/includes/bootstrap.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Traveler Past Experiences &amp; Gallery | Travodias Tours</title>

  <!-- SEO Metadata -->
  <meta name="description" content="View traveler photos, stories, and testimonials from private Sri Lanka custom tours. Discover Sigiriya hikes, Ella train rides, Yala safaris.">
  <meta name="keywords" content="Sri Lanka gallery, traveler photos, Sri Lanka tours, Ceylon travel diaries, Sigiriya rock, Ella train, Yala safari">

  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

  <!-- Stylesheets -->
  <link rel="stylesheet" href="css/global.css">
  <link rel="stylesheet" href="css/nav.css">
  <link rel="stylesheet" href="css/gallery.css">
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
  <section class="inner-hero" style="padding: 180px 0 80px; border-bottom: 1px solid var(--border-light); position: relative; overflow: hidden;">
    <!-- Large Cinematic Collage Background -->
    <div class="hero-collage-bg">
      <div class="collage-bg-grid">
        <div class="collage-bg-cell" style="background-image: url('assets/sigiriya_rock.png');"></div>
        <div class="collage-bg-cell" style="background-image: url('assets/ella_train.png');"></div>
        <div class="collage-bg-cell" style="background-image: url('assets/downsouth_lighthouse.png');"></div>
        <div class="collage-bg-cell" style="background-image: url('assets/yala_leopard.png');"></div>
        <div class="collage-bg-cell" style="background-image: url('assets/trinco_beach.png');"></div>
        <div class="collage-bg-cell" style="background-image: url('assets/tuktuk_adventure.png');"></div>
        <div class="collage-bg-cell" style="background-image: url('assets/local_tea_moment.png');"></div>
        <div class="collage-bg-cell" style="background-image: url('assets/lankan_hoppers.png');"></div>
        <div class="collage-bg-cell" style="background-image: url('assets/colombo_skyline.png');"></div>
        <div class="collage-bg-cell" style="background-image: url('assets/jaffna_temple.png');"></div>
        <div class="collage-bg-cell" style="background-image: url('assets/kandy_temple.png');"></div>
        <div class="collage-bg-cell" style="background-image: url('assets/sigiriya_rock.png');"></div>
      </div>
      <div class="hero-collage-overlay"></div>
    </div>

    <div class="container" style="position: relative; z-index: 3;">
      <div class="inner-title-wrap" style="text-align: center;">
        <span class="lbl-tag hero-tag"><i class="fa-solid fa-camera-retro"></i> Ceylon Moments</span>
        <h2 class="sec-title hero-title" style="margin-bottom: 12px; font-size: clamp(2.2rem, 5vw, 3.8rem); font-weight: 900; color: #fff; text-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);">Traveler <em>Photo Journal</em></h2>
        <p class="inner-desc hero-desc" style="color: rgba(255, 255, 255, 0.7); max-width: 600px; margin: 0 auto; text-shadow: 0 1px 4px rgba(0, 0, 0, 0.5); font-size: 15px;">A collection of raw, real traveler stories and visual diaries from the heart of Sri Lanka.</p>
      </div>
    </div>
  </section>

  <!-- ═══════════════════ PHOTO JOURNAL GALLERY SECTION ═══════════════════ -->
  <section style="background-color: var(--bg-dark); padding: 80px 0;">
    <div class="container">

      <!-- Gallery Controls Bar -->
      <div class="gallery-controls-bar">
        <!-- Category Filter Tabs -->
        <div class="gallery-filter-wrap">
          <button class="gallery-filter-btn active" data-filter="all">All Moments</button>
          <button class="gallery-filter-btn" data-filter="highlands">Highlands</button>
          <button class="gallery-filter-btn" data-filter="culture">Culture</button>
          <button class="gallery-filter-btn" data-filter="coast">Coast &amp; Wilds</button>
        </div>

        <!-- View Switcher -->
        <div class="gallery-view-switcher">
          <button class="view-btn active" data-view="scrapbook" title="Scrapbook View">
            <i class="fa-solid fa-note-sticky"></i> <span>Scrapbook</span>
          </button>
          <button class="view-btn" data-view="grid" title="Classic Grid View">
            <i class="fa-solid fa-grip"></i> <span>Grid</span>
          </button>
          <button class="view-btn" data-view="minimal" title="Photos Only View">
            <i class="fa-solid fa-images"></i> <span>Photos</span>
          </button>
          <button class="view-btn" data-view="list" title="Detailed Story View">
            <i class="fa-solid fa-list-ul"></i> <span>Stories</span>
          </button>
        </div>
      </div>

      <!-- Gallery Grid -->
      <div class="gallery-grid">

        <!-- Sigiriya -->
        <div class="gallery-card" data-category="culture">
          <div class="gallery-img-wrap">
            <img class="gallery-img" src="assets/sigiriya_rock.png" alt="Traveler Sigiriya Fortress" loading="lazy">
          </div>
          <span class="gallery-tag"><i class="fa-solid fa-landmark"></i> Sigiriya Fortress</span>
          <h4 class="gallery-title">Climbing the Citadel</h4>
          <p class="gallery-quote">"Climbed the Lion Rock at 7:00 AM before the heat set in. The monkeys tried to steal our GoPro, but the views from the summit were out of this world!"</p>
          <div class="gallery-user-bar">
            <div class="gallery-avatar">🇸🇪</div>
            <div class="gallery-user-info">
              <h5>Marcus &amp; Lily</h5>
              <span>Stockholm, Sweden</span>
            </div>
          </div>
        </div>

        <!-- Ella Train -->
        <div class="gallery-card" data-category="highlands">
          <div class="gallery-img-wrap">
            <img class="gallery-img" src="assets/ella_train.png" alt="Traveler Ella train ride" loading="lazy">
          </div>
          <span class="gallery-tag"><i class="fa-solid fa-train"></i> Ella Highlands</span>
          <h4 class="gallery-title">Highland Rail Ride</h4>
          <p class="gallery-quote">"Hanging from the doorway of the blue train winding through the emerald hills of Ella. Pure, unadulterated magic. Strongly recommend booking the observation cabin!"</p>
          <div class="gallery-user-bar">
            <div class="gallery-avatar">🇬🇧</div>
            <div class="gallery-user-info">
              <h5>Emma Watson</h5>
              <span>London, United Kingdom</span>
            </div>
          </div>
        </div>

        <!-- Tuk Tuk Coastal -->
        <div class="gallery-card" data-category="coast">
          <div class="gallery-img-wrap">
            <img class="gallery-img" src="assets/tuktuk_adventure.png" alt="Traveler Tuk Tuk Drive Downsouth" loading="lazy">
          </div>
          <span class="gallery-tag"><i class="fa-solid fa-truck-monster"></i> Downsouth Coast</span>
          <h4 class="gallery-title">Tuk-Tuk Coastal Stroll</h4>
          <p class="gallery-quote">"Rented our own green Tuk-Tuk and drove down the Downsouth coast. Wind in our hair, local music blasting, and coconuts every ten miles."</p>
          <div class="gallery-user-bar">
            <div class="gallery-avatar">🇮🇹</div>
            <div class="gallery-user-info">
              <h5>Mateo &amp; Sofia</h5>
              <span>Milan, Italy</span>
            </div>
          </div>
        </div>

        <!-- Ceylon Tea -->
        <div class="gallery-card" data-category="highlands">
          <div class="gallery-img-wrap">
            <img class="gallery-img" src="assets/local_tea_moment.png" alt="Traveler Ceylon tea morning Ella" loading="lazy">
          </div>
          <span class="gallery-tag"><i class="fa-solid fa-leaf"></i> Ella Hills</span>
          <h4 class="gallery-title">Highland Tea Morning</h4>
          <p class="gallery-quote">"Woke up to early morning mist in the highlands. Drinking fresh hot black tea directly from the estate where it was grown is an experience I will never forget."</p>
          <div class="gallery-user-bar">
            <div class="gallery-avatar">🇯🇵</div>
            <div class="gallery-user-info">
              <h5>Hiroshi Sato</h5>
              <span>Kyoto, Japan</span>
            </div>
          </div>
        </div>

        <!-- Hoppers food -->
        <div class="gallery-card" data-category="culture">
          <div class="gallery-img-wrap">
            <img class="gallery-img" src="assets/lankan_hoppers.png" alt="Traveler Egg Hoppers breakfast" loading="lazy">
          </div>
          <span class="gallery-tag"><i class="fa-solid fa-utensils"></i> Kandy Kitchen</span>
          <h4 class="gallery-title">Egg Hopper Feast</h4>
          <p class="gallery-quote">"Tried egg hoppers with pol sambol on a banana leaf for breakfast. It was so spicy I cried tears of joy. Sri Lankan food is unmatched!"</p>
          <div class="gallery-user-bar">
            <div class="gallery-avatar">🇨🇦</div>
            <div class="gallery-user-info">
              <h5>David Chen</h5>
              <span>Vancouver, Canada</span>
            </div>
          </div>
        </div>

        <!-- Yala Safari -->
        <div class="gallery-card" data-category="coast">
          <div class="gallery-img-wrap">
            <img class="gallery-img" src="assets/yala_leopard.png" alt="Traveler Leopard Safari Yala" loading="lazy">
          </div>
          <span class="gallery-tag"><i class="fa-solid fa-paw"></i> Yala Wilderness</span>
          <h4 class="gallery-title">Spotting the Wild Leopard</h4>
          <p class="gallery-quote">"Lucked out on our very first Yala safari jeep run. We spotted a magnificent leopard resting on a rocky ledge. Truly a wild, beautiful memory."</p>
          <div class="gallery-user-bar">
            <div class="gallery-avatar">🇺🇸</div>
            <div class="gallery-user-info">
              <h5>The Henderson Family</h5>
              <span>New York, USA</span>
            </div>
          </div>
        </div>

        <!-- Downsouth Fort -->
        <div class="gallery-card" data-category="coast">
          <div class="gallery-img-wrap">
            <img class="gallery-img" src="assets/downsouth_lighthouse.png" alt="Traveler Downsouth Fort sunset" loading="lazy">
          </div>
          <span class="gallery-tag"><i class="fa-solid fa-anchor"></i> Downsouth Dutch Fort</span>
          <h4 class="gallery-title">Sunset Rampart Walk</h4>
          <p class="gallery-quote">"Walking along the Dutch Fort ramparts in Downsouth at sunset. The colonial architecture, ocean waves crashing, and local families playing cricket."</p>
          <div class="gallery-user-bar">
            <div class="gallery-avatar">🇫🇷</div>
            <div class="gallery-user-info">
              <h5>Claire &amp; Pierre</h5>
              <span>Paris, France</span>
            </div>
          </div>
        </div>

        <!-- Trinco Beach -->
        <div class="gallery-card" data-category="coast">
          <div class="gallery-img-wrap">
            <img class="gallery-img" src="assets/trinco_beach.png" alt="Traveler Pigeon Island snorkeling" loading="lazy">
          </div>
          <span class="gallery-tag"><i class="fa-solid fa-fish"></i> Trincomalee</span>
          <h4 class="gallery-title">Snorkeling Pigeon Island</h4>
          <p class="gallery-quote">"Snorkeled off Pigeon Island in Trinco. We saw sea turtles, blacktip reef sharks, and stunning coral gardens. The water is crystal clear!"</p>
          <div class="gallery-user-bar">
            <div class="gallery-avatar">🇦🇺</div>
            <div class="gallery-user-info">
              <h5>Liam &amp; Sarah</h5>
              <span>Brisbane, Australia</span>
            </div>
          </div>
        </div>

      </div>

      <!-- Gallery Pagination Controls -->
      <div class="pagination-container gallery-pagination">
        <button class="pag-btn prev-btn" aria-label="Previous Page"><i class="fa-solid fa-chevron-left"></i></button>
        <div class="pag-numbers"></div>
        <button class="pag-btn next-btn" aria-label="Next Page"><i class="fa-solid fa-chevron-right"></i></button>
      </div>

    </div>
  </section>

  <!-- ═══════════════════ FOOTER ═══════════════════ -->
  <?php require __DIR__ . '/includes/footer.php'; ?>

  <!-- Lightbox Modal -->
  <div id="gallery-lightbox" class="lightbox">
    <span class="lightbox-close">&times;</span>
    <button class="lightbox-nav lightbox-prev" aria-label="Previous image"><i class="fa-solid fa-chevron-left"></i></button>
    <div class="lightbox-content">
      <img id="lightbox-img" src="" alt="Enlarged Moment">
      <div class="lightbox-caption">
        <span id="lightbox-tag" class="gallery-tag"></span>
        <h4 id="lightbox-title"></h4>
        <p id="lightbox-quote"></p>
        <div id="lightbox-user" class="gallery-user-bar">
          <!-- Populated by JS -->
        </div>
      </div>
    </div>
    <button class="lightbox-nav lightbox-next" aria-label="Next image"><i class="fa-solid fa-chevron-right"></i></button>
  </div>

  <!-- ═══════════════════ SCRIPTS ═══════════════════ -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
  <script src="js/global.js"></script>
  <script src="js/animations.js"></script>
  <script src="js/gallery.js"></script>
</body>
</html>
