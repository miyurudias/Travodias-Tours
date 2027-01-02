<?php require_once __DIR__ . '/includes/bootstrap.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sri Lanka Destinations | Travodias Tours</title>

  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

  <!-- Stylesheets -->
  <link rel="stylesheet" href="css/global.css">
  <link rel="stylesheet" href="css/nav.css">
  <link rel="stylesheet" href="css/destinations.css">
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
        <span class="lbl-tag"><i class="fa-solid fa-map"></i> Explore Ceylon</span>
        <h1 class="sec-title">Where will you <em>stop?</em></h1>
        <p class="inner-desc">Start among the tea hills in Ella or head straight for the coast. Add places in the order you’d like to visit them, then choose your travel dates with our team.</p>
      </div>
      <div class="hero-collage">
        <div class="collage-item">
          <div class="collage-img" style="background-image: url('assets/sigiriya_rock.png');"></div>
          <div class="collage-caption">Sigiriya</div>
        </div>
        <div class="collage-item">
          <div class="collage-img" style="background-image: url('assets/ella_train.png');"></div>
          <div class="collage-caption">Ella</div>
        </div>
        <div class="collage-item">
          <div class="collage-img" style="background-image: url('assets/trinco_beach.png');"></div>
          <div class="collage-caption">Trinco</div>
        </div>
        <div class="collage-item">
          <div class="collage-img" style="background-image: url('assets/yala_leopard.png');"></div>
          <div class="collage-caption">Yala</div>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══════════════════ DETAILED DESTINATIONS LIST ═══════════════════ -->
  <section style="background-color: var(--bg-dark); padding-top: 80px;">
    <div class="container">

      <aside class="route-strip" aria-label="Your Sri Lanka route">
        <div><small>MY SRI LANKA ROUTE</small>
          <p id="saved-stops" aria-live="polite">Add a stop below to start your route.</p>
        </div>
        <a href="index.php#build">Review route →</a>
      </aside>
      <div class="destination-tabs">
        <button class="dest-tab-btn active" data-filter="all"><i class="fa-solid fa-globe"></i> All Attractions</button>
        <button class="dest-tab-btn" data-filter="heritage"><i class="fa-solid fa-gopuram"></i> Heritage</button>
        <button class="dest-tab-btn" data-filter="highlands"><i class="fa-solid fa-leaf"></i> Highlands &amp; Tea</button>
        <button class="dest-tab-btn" data-filter="safari"><i class="fa-solid fa-paw"></i> Safaris &amp; Nature</button>
        <button class="dest-tab-btn" data-filter="beaches"><i class="fa-solid fa-umbrella-beach"></i> Beaches</button>
      </div>

      <div class="destinations-detail-grid">

        <!-- Sigiriya -->
        <div class="dest-detail-row" id="sigiriya" data-category="heritage">
          <div class="dest-detail-img-wrap">
            <img class="dest-detail-img" src="assets/sigiriya_rock.png" alt="Sigiriya Lion Rock Fortress" loading="lazy">
          </div>
          <div class="dest-detail-info">
            <span class="dest-detail-region"><i class="fa-solid fa-location-dot"></i> Cultural Triangle</span>
            <h3 class="dest-detail-name">Sigiriya Lion Rock</h3>
            <p class="dest-detail-desc">Rising 200 meters abruptly above the surrounding green plains, Sigiriya is an archaeological masterpiece. Created by King Kasyapa in the 5th century, the citadel features advanced terraced gardens, symmetry pools, historical mirror walls, and towering lion claws carved directly into the bedrock.</p>
            <div class="dest-detail-humor">
              <strong><i class="fa-solid fa-book-open"></i> HANDBOOK NOTE &mdash; Monkey Warning</strong> The gray langurs and macaque monkeys patrolling the stairs are professional thieves. They do not care about your camera gear; they want your water bottle and sunglasses. Hold onto your belongings!
            </div>
            <a href="contact.php?interest=Custom+Private+Tour&amp;request=Let%27s+plan+an+excursion+to+Sigiriya!" class="btn btn-gold" style="align-self: flex-start; margin-top: 14px;">Inquire Excursion <i class="fa-solid fa-chevron-right"></i></a>
          </div>
        </div>

        <!-- Kandy -->
        <div class="dest-detail-row" id="kandy" data-category="heritage">
          <div class="dest-detail-img-wrap">
            <img class="dest-detail-img" src="assets/kandy_temple.png" alt="Kandy Temple of the Tooth" loading="lazy">
          </div>
          <div class="dest-detail-info">
            <span class="dest-detail-region"><i class="fa-solid fa-location-dot"></i> Central Province</span>
            <h3 class="dest-detail-name">Kandy Hill Capital</h3>
            <p class="dest-detail-desc">As the final capital of the Sinhalese kings, Kandy is the spiritual heartland of Sri Lanka. Set around a peaceful central lake, the city houses the Sri Dalada Maligawa (Temple of the Sacred Tooth Relic), where Buddha's tooth is preserved. It is a center of historical pageants, drumming, and tea gardens.</p>
            <div class="dest-detail-humor">
              <strong><i class="fa-solid fa-book-open"></i> HANDBOOK NOTE &mdash; Temple Sarong Fashion</strong> Shoes are removed at the gate (beware of hot cobblestones under the sun). Shoulders and knees must be fully covered. If you forget, our driver will happily outfit you in a local sarong that may or may not clash with your shirt.
            </div>
            <a href="contact.php?interest=Cultural+Triangle+Tour&amp;request=Plan+a+Kandy+cultural+tour!" class="btn btn-gold" style="align-self: flex-start; margin-top: 14px;">Inquire Excursion <i class="fa-solid fa-chevron-right"></i></a>
          </div>
        </div>

        <!-- Ella -->
        <div class="dest-detail-row" id="ella" data-category="highlands">
          <div class="dest-detail-img-wrap">
            <img class="dest-detail-img" src="assets/ella_train.png" alt="Nine Arch Bridge Ella" loading="lazy">
          </div>
          <div class="dest-detail-info">
            <span class="dest-detail-region"><i class="fa-solid fa-location-dot"></i> Uva Highlands</span>
            <h3 class="dest-detail-name">Ella Mountain Valley</h3>
            <p class="dest-detail-desc">Ella is a mountain village famed for its cooler highlands climate and hiking paths. Key attractions include the colonial brick Nine Arch Bridge (where steam trains roll past tea estates), Ravana Falls, and panoramic ridges like Little Adam's Peak and Ella Rock.</p>
            <div class="dest-detail-humor">
              <strong><i class="fa-solid fa-book-open"></i> HANDBOOK NOTE &mdash; Train Selfie Alert</strong> Hanging out the side of the train carriage is a local tradition for the perfect travel photo. Please hold on with both hands; Ceylon tea branch whipping is surprisingly painful at 30km/h.
            </div>
            <a href="contact.php?interest=Ocean+Adventure+Package&amp;request=I+want+to+do+the+Ella+train+and+hike!" class="btn btn-gold" style="align-self: flex-start; margin-top: 14px;">Inquire Excursion <i class="fa-solid fa-chevron-right"></i></a>
          </div>
        </div>

        <!-- Downsouth Fort -->
        <div class="dest-detail-row" id="downsouth" data-category="beaches">
          <div class="dest-detail-img-wrap">
            <img class="dest-detail-img" src="assets/downsouth_lighthouse.png" alt="Downsouth Fort Lighthouse" loading="lazy">
          </div>
          <div class="dest-detail-info">
            <span class="dest-detail-region"><i class="fa-solid fa-location-dot"></i> Southern Coast</span>
            <h3 class="dest-detail-name">Downsouth Dutch Fort</h3>
            <p class="dest-detail-desc">Founded by Portuguese explorers in the 16th century and fortified by the Dutch in the 17th century, Downsouth Fort is a living UNESCO World Heritage site. Wander cobbled streets lined with Dutch-colonial houses, modern craft shops, and bastions overlooking the Indian Ocean.</p>
            <div class="dest-detail-humor">
              <strong><i class="fa-solid fa-book-open"></i> HANDBOOK NOTE &mdash; Cliff Jump Caution</strong> Local boys leap off the ramparts into narrow rocky channels for tips. It looks amazing. Please do not attempt to replicate this unless you possess biological gills and an iron skeleton.
            </div>
            <a href="contact.php?interest=Pearl+of+the+Ocean+%2810+Days%29&amp;request=Let%27s+add+Downsouth+Fort+to+our+itinerary!" class="btn btn-gold" style="align-self: flex-start; margin-top: 14px;">Inquire Excursion <i class="fa-solid fa-chevron-right"></i></a>
          </div>
        </div>

        <!-- Yala -->
        <div class="dest-detail-row" id="yala" data-category="safari">
          <div class="dest-detail-img-wrap">
            <img class="dest-detail-img" src="assets/yala_leopard.png" alt="Yala Leopard Safari" loading="lazy">
          </div>
          <div class="dest-detail-info">
            <span class="dest-detail-region"><i class="fa-solid fa-location-dot"></i> Southern Wilds</span>
            <h3 class="dest-detail-name">Yala Wilderness</h3>
            <p class="dest-detail-desc">Yala National Park hosts a diverse array of wildlife. From coastal lagoons to scrub forests, the reserve contains wild elephants, peacocks, deer, wild boars, and the world's highest density of leopards (Panthera pardus kotiya).</p>
            <div class="dest-detail-humor">
              <strong><i class="fa-solid fa-book-open"></i> HANDBOOK NOTE &mdash; Leopard Work Hours</strong> Leopards are cats. They sleep in branches and operate on their own timelines. If they choose to stay hidden, enjoy the elephants and boars who actually show up for their shift.
            </div>
            <a href="contact.php?interest=Pearl+of+the+Ocean+%2810+Days%29&amp;request=Book+a+Yala+leopard+safari!" class="btn btn-gold" style="align-self: flex-start; margin-top: 14px;">Inquire Excursion <i class="fa-solid fa-chevron-right"></i></a>
          </div>
        </div>

        <!-- Trincomalee -->
        <div class="dest-detail-row" id="trinco" data-category="beaches">
          <div class="dest-detail-img-wrap">
            <img class="dest-detail-img" src="assets/trinco_beach.png" alt="Trincomalee Beach" loading="lazy">
          </div>
          <div class="dest-detail-info">
            <span class="dest-detail-region"><i class="fa-solid fa-location-dot"></i> Eastern Coast</span>
            <h3 class="dest-detail-name">Trincomalee</h3>
            <p class="dest-detail-desc">Boasting one of the largest natural harbors globally, Trincomalee features calm turquoise waters, hot springs, and Koneswaram temple on Swami Rock. Offshore, Pigeon Island National Park is home to coral reefs, sea turtles, and blacktip reef sharks.</p>
            <div class="dest-detail-humor">
              <strong><i class="fa-solid fa-book-open"></i> HANDBOOK NOTE &mdash; Shark Friendly</strong> Yes, reef sharks live around Pigeon Island. No, they do not eat tourists. They are vegetarian-leaning bottom dwellers. Do not poke them.
            </div>
            <a href="contact.php?interest=Ocean+Adventure+Package&amp;request=Plan+a+snorkeling+excursion+in+Trinco!" class="btn btn-gold" style="align-self: flex-start; margin-top: 14px;">Inquire Excursion <i class="fa-solid fa-chevron-right"></i></a>
          </div>
        </div>

        <!-- Colombo -->
        <div class="dest-detail-row" id="colombo" data-category="heritage">
          <div class="dest-detail-img-wrap">
            <img class="dest-detail-img" src="assets/colombo_skyline.png" alt="Colombo Skyline" loading="lazy">
          </div>
          <div class="dest-detail-info">
            <span class="dest-detail-region"><i class="fa-solid fa-location-dot"></i> Western Province</span>
            <h3 class="dest-detail-name">Colombo</h3>
            <p class="dest-detail-desc">Colombo is a bustling metropolis reflecting a mixture of colonial British, Dutch, and Portuguese history, alongside new modern skyscrapers, lake walks, local street food at the Colombo seafront, and shopping districts.</p>
            <div class="dest-detail-humor">
              <strong><i class="fa-solid fa-book-open"></i> HANDBOOK NOTE &mdash; Tuk-Tuk Haggling</strong> Taxis are cheap but check that the meter is running, or agree on the price before boarding. If the driver claims the meter is broken, prepare to pay double or sponsor his daughter's upcoming wedding.
            </div>
            <a href="contact.php?interest=Custom+Private+Tour&amp;request=Plan+a+Colombo+city+tour!" class="btn btn-gold" style="align-self: flex-start; margin-top: 14px;">Inquire Excursion <i class="fa-solid fa-chevron-right"></i></a>
          </div>
        </div>

        <!-- Jaffna -->
        <div class="dest-detail-row" id="jaffna" data-category="heritage">
          <div class="dest-detail-img-wrap">
            <img class="dest-detail-img" src="assets/jaffna_temple.png" alt="Jaffna Kovil" loading="lazy">
          </div>
          <div class="dest-detail-info">
            <span class="dest-detail-region"><i class="fa-solid fa-location-dot"></i> Northern Province</span>
            <h3 class="dest-detail-name">Jaffna Peninsula</h3>
            <p class="dest-detail-desc">A remote region rich in Tamil cultural heritage, Jaffna features palmyra palm vistas, shallow lagoons, Dutch fortresses, and colorful Hindu temples. The Nallur Kandaswamy temple is a site of major festival processions.</p>
            <div class="dest-detail-humor">
              <strong><i class="fa-solid fa-book-open"></i> HANDBOOK NOTE &mdash; Jaffna Crab Spice</strong> The famous Jaffna Crab Curry is legendary for its rich spice content. It will clear your sinuses instantly and may summon clouds. Keep milk close.
            </div>
            <a href="contact.php?interest=Custom+Private+Tour&amp;request=Plan+a+tour+to+the+cultural+North+Jaffna!" class="btn btn-gold" style="align-self: flex-start; margin-top: 14px;">Inquire Excursion <i class="fa-solid fa-chevron-right"></i></a>
          </div>
        </div>

      </div>

      <!-- Pagination Controls -->
      <div class="pagination-container">
        <button class="pag-btn prev-btn" aria-label="Previous Page"><i class="fa-solid fa-chevron-left"></i></button>
        <div class="pag-numbers"></div>
        <button class="pag-btn next-btn" aria-label="Next Page"><i class="fa-solid fa-chevron-right"></i></button>
      </div>

    </div>
  </section>

  <!-- ═══════════════════ FOOTER ═══════════════════ -->
  <?php require __DIR__ . '/includes/footer.php'; ?>

   <!-- ═══════════════════ SCRIPTS ═══════════════════ -->
   <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <script src="js/global.js"></script>
    <script src="js/animations.js"></script>
    <script src="js/destinations.js"></script>
</body>
</html>
