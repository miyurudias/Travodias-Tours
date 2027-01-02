/* ──────────────────────────────────────────────────────────────────────────
   TRAVODIAS TOURS & TRAVELS — DYNAMIC PACKAGES & ADVANCED ESTIMATOR
   ────────────────────────────────────────────────────────────────────────── */

// 1. TOUR PACKAGES DATA SOURCE
const TOUR_PACKAGES = [
  {
    id: 'pearl',
    title: 'Pearl of the Ocean',
    tag: 'Signature Grand Loop',
    tagIcon: 'fa-award',
    duration: 10,
    basePrice: 1499,
    difficulty: 'Moderate',
    theme: 'Classic',
    description: 'Our flagship 10-day private itinerary. Combines ancient cultural triangles, the tea train ride through mist-filled Ella, leopards in Yala Safari, and a sunset bastions walk in Downsouth Fort.',
    route: ['Colombo', 'Kandy', 'Sigiriya', 'Ella', 'Yala', 'Downsouth', 'Colombo'],
    itinerary: [
      { day: 1, title: 'Welcome to Sri Lanka (Colombo arrival)', content: 'Your private English-speaking driver greets you at Colombo Airport. Transfer to your luxury beachfront hotel, settle in, and enjoy a fresh King Coconut drink while resting from your flight.' },
      { day: 2, title: 'Historical Kandy Temple & Lake Walk', content: 'Drive into the foothills to Kandy. Tour the sacred Temple of the Sacred Tooth Relic, stroll Kandy Lake, and see a traditional Kandyan fire-walking dance performance.' },
      { day: 3, title: 'The Ancient Fortress of Sigiriya', content: 'Embark on an excursion to climb the massive volcanic plug of Lion Rock Sigiriya, explore terraced gardens, and tour the Dambulla Cave frescoes.' },
      { day: 4, title: 'Highland Train Ride to Ella', content: 'Board the vintage carriage for the Kandy-Ella railway line, crossing high brick viaducts, tea estates, and misty mountain tunnels. Settle in Ella.' },
      { day: 5, title: "Little Adam's Peak & Nine Arch Bridge", content: "Trek to Little Adam's Peak for sunrise views, walk along the Nine Arch Bridge, and enjoy a local cooking class in the village." },
      { day: 6, title: 'Deep Wilds Yala Safari Jeep', content: 'Travel down the mountains to Yala. Take an afternoon safari in a private open-top 4x4 jeep to spot leopards, elephants, and crocodiles.' },
      { day: 7, title: 'Downsouth Fort & Surf Beaches (Days 7-9)', content: 'Transfer to Downsouth. Wander the colonial streets of Dutch Fort, stroll along the ocean ramparts, and spend days relaxing on Mirissa\'s beaches.' },
      { day: 10, title: 'Colombo City & Departure', content: 'Drive back to Colombo for shopping and city sights before heading to the airport for your flight back home. Safe travels!' }
    ],
    inclusions: [
      'Private AC Chauffeur Car',
      'English-speaking Driver Guide',
      'Airport pickup & drop transfers',
      'Selected hotel stays + breakfasts',
      'Safari jeep, train tickets, admissions'
    ],
    activities: [
      { id: 'sigiriya_ticket', name: 'Sigiriya Rock Entry Ticket', price: 36 },
      { id: 'yala_safari', name: 'Yala Jeep Safari & Entry Fee', price: 80 },
      { id: 'whale_watching', name: 'Mirissa Whale Watching Cruise', price: 60 }
    ]
  },
  {
    id: 'culture',
    title: 'Cultural Triangle',
    tag: 'Heritage Loop',
    tagIcon: 'fa-gopuram',
    duration: 5,
    basePrice: 699,
    difficulty: 'Relaxed',
    theme: 'Heritage',
    description: 'Immerse yourself in centuries of royal history and relics. This 5-day private excursion guides you through the ruins of Anuradhapura, Polonnaruwa, Dambulla caves, and Sigiriya Lion Rock.',
    route: ['Colombo', 'Sigiriya', 'Anuradhapura', 'Polonnaruwa', 'Kandy', 'Colombo'],
    itinerary: [
      { day: 1, title: 'Colombo Airport to Sigiriya Plains', content: 'Arrive and transfer immediately to Sigiriya. Check into your jungle villa and relax in the evening with a traditional rice and curry dinner.' },
      { day: 2, title: 'Sigiriya Lion Rock Citadel & Frescoes', content: 'Ascend the famous Lion Rock in the morning. Discover Sigiriya sky-maidens and gardens. Tour the Dambulla Cave temples in the afternoon.' },
      { day: 3, title: 'Sacred Ruins of Anuradhapura', content: 'Take a guided tour of Anuradhapura, the 4th-century BC capital, home to giant brick stupas and the sacred Jaya Sri Maha Bodhi tree.' },
      { day: 4, title: 'Ancient City Polonnaruwa & Minneriya', content: 'Tour the medieval ruins of Polonnaruwa by bicycle. Take a jeep safari in Minneriya National Park to watch wild elephant herds.' },
      { day: 5, title: 'Kandy Temple & Departure', content: 'Visit the Kandy Temple of the Tooth Relic in the morning. Drive back to the airport for your evening departure flight.' }
    ],
    inclusions: [
      'Private AC Chauffeur Car',
      'English-speaking Driver Guide',
      'Airport pickup & drop transfers',
      'Selected hotel stays + breakfasts',
      'Admissions to ruins & heritage sites'
    ],
    activities: [
      { id: 'sigiriya_ticket', name: 'Sigiriya Rock Entry Ticket', price: 36 },
      { id: 'polonnaruwa_bike', name: 'Polonnaruwa Cycling & Guide', price: 25 },
      { id: 'minneriya_safari', name: 'Minneriya Elephant Safari', price: 65 }
    ]
  },
  {
    id: 'adventure',
    title: 'Ocean Adventure',
    tag: 'Active Adventure',
    tagIcon: 'fa-water',
    duration: 7,
    basePrice: 899,
    difficulty: 'Active',
    theme: 'Adventure',
    description: 'Designed for active travelers. Surf Weligama breaks, hike hidden peaks in Ella, raft down Kitulgala rapids, and snorkel Pigeon Island coral reefs.',
    route: ['Weligama', 'Downsouth Fort', 'Kitulgala', 'Ella', 'Trincomalee', 'Colombo'],
    itinerary: [
      { day: 1, title: 'Arrival & Coastal Surf Weligama', content: 'Arrive and head directly to Weligama. Settle into your beach hostel/resort. Enjoy an afternoon beginner-friendly surf lesson.' },
      { day: 2, title: 'Downsouth Fort Snorkeling & Diving', content: 'Take a morning dive/snorkel to Downsouth\'s historic shipwrecks. Walk Fort ramparts and explore street cafes in the evening.' },
      { day: 3, title: 'Whitewater Rafting Kitulgala', content: 'Drive to Kitulgala, the adventure capital. Raft down white-water rapids of the Kelani River and hike jungle waterfalls.' },
      { day: 4, title: 'Hiking peaks in Ella', content: 'Transfer to Ella. Hike the steep trails up Ella Rock and zip-line over the tea valleys.' },
      { day: 5, title: 'Trincomalee Beach & Hot Springs', content: 'Drive north to Trincomalee. Settle on Nilaveli Beach, visit Swami Rock temples, and bathe in Kanniya hot wells.' },
      { day: 6, title: 'Pigeon Island Snorkeling Coral Reefs', content: 'Take a speed-boat to Pigeon Island. Snorkel with sea turtles, blacktip reef sharks, and hundreds of tropical fish species.' },
      { day: 7, title: 'Drive to Colombo & Departure', content: 'Drive back to Colombo for final shopping and transfer to the airport for your flight home.' }
    ],
    inclusions: [
      'Private AC Chauffeur Car',
      'English-speaking Driver Guide',
      'Airport pickup & drop transfers',
      'Selected hotel stays + breakfasts',
      'Surf lessons, rafting, and park entries'
    ],
    activities: [
      { id: 'weligama_surf', name: 'Private 2-Hour Surf Lesson', price: 30 },
      { id: 'kitulgala_rafting', name: 'Whitewater Rafting Package', price: 40 },
      { id: 'pigeon_island', name: 'Pigeon Island Speedboat & Snorkel', price: 35 }
    ]
  },
  {
    id: 'wildlife',
    title: 'Wild & Scenic Ceylon',
    tag: 'Wildlife & Nature Safaris',
    tagIcon: 'fa-paw',
    duration: 8,
    basePrice: 1099,
    difficulty: 'Moderate',
    theme: 'Wildlife',
    description: 'A wildlife-focused journey through Sri Lanka\'s top national parks, biosphere reserves, and bird sanctuaries, combined with key scenic landmarks.',
    route: ['Colombo', 'Wilpattu', 'Sigiriya', 'Nuwara Eliya', 'Yala', 'Colombo'],
    itinerary: [
      { day: 1, title: 'Arrival & Wilpattu Jungle Lodge', content: 'Welcome to Sri Lanka! Drive to Wilpattu National Park boundaries and check into a rustic luxury jungle lodge. Drift off to sleep to wilderness calls.' },
      { day: 2, title: 'Wilpattu National Park Jeep Safari', content: 'Embark on an early morning safari in Wilpattu, Sri Lanka\'s largest park, famous for leopards, sloth bears, and forest lakes.' },
      { day: 3, title: 'Sigiriya Rock and Minneriya Giants', content: 'Climb Sigiriya Rock in the morning. In the afternoon, watch the seasonal elephant gathering at Minneriya National Park.' },
      { day: 4, title: 'Scenic Drive to Nuwara Eliya Highlands', content: 'Drive up winding roads past cascading waterfalls to Nuwara Eliya, situated at 1,800m elevation. Spot highland bird species.' },
      { day: 5, title: 'Horton Plains Trek & World\'s End', content: 'Trek through alpine grasslands and cloud forests to the dramatic 880m drop at World\'s End. Observe native Sambur deer.' },
      { day: 6, title: 'Yala National Park Wildlife Safari', content: 'Descend to the dry plains of Yala. Take an afternoon jeep safari to look for leopards lounging on rocky outcrops.' },
      { day: 7, title: 'Bundala Wetland Reserve Safari', content: 'Take a boat or jeep safari in Bundala, a Ramsar wetland site hosting thousands of colorful migratory flamingos and storks.' },
      { day: 8, title: 'Colombo Sightseeing & Departure', content: 'Drive back to Colombo for a colonial-era highlight city tour before taking your departure flight.' }
    ],
    inclusions: [
      'Private AC Chauffeur Car',
      'English-speaking Driver Guide',
      'Airport pickup & drop transfers',
      'Selected hotel stays + breakfasts',
      'National Park entry permits & safari jeeps'
    ],
    activities: [
      { id: 'wilpattu_jeep', name: 'Wilpattu Private Safari Upgrade', price: 75 },
      { id: 'horton_plains', name: 'Horton Plains Entrance & Guide', price: 30 },
      { id: 'bundala_safari', name: 'Bundala Wetland Boat Safari', price: 45 }
    ]
  },
  {
    id: 'tea',
    title: 'Highland Tea Trails & Escapes',
    tag: 'Luxury Highlands',
    tagIcon: 'fa-mug-hot',
    duration: 6,
    basePrice: 949,
    difficulty: 'Relaxed',
    theme: 'Highlands',
    description: 'Retrace the historical tea trails, stay in colonial heritage bungalows, and ride the scenic train through mist-draped tea hills.',
    route: ['Colombo', 'Hatton', 'Nuwara Eliya', 'Ella', 'Kandy', 'Colombo'],
    itinerary: [
      { day: 1, title: 'Colombo to Hatton Tea Valley', content: 'Transfer to the serene Hatton valley, surrounded by vast green fields. Check into a restored colonial tea planter bungalow.' },
      { day: 2, title: 'Tea Plucking & factory Experience', content: 'Join local tea pluckers in the fields, learn the art of picking "two leaves and a bud," and tour a working vintage tea factory.' },
      { day: 3, title: 'Nuwara Eliya "Little England" Tour', content: 'Drive past waterfalls to Nuwara Eliya. Explore Gregory Lake, the red-brick Post Office, and enjoy a premium high tea.' },
      { day: 4, title: 'Scenic Ella Highlands Exploration', content: 'Take the iconic train to Ella. Walk up Little Adam\'s Peak for sunset and visit the Nine Arch Bridge.' },
      { day: 5, title: 'Royal Botanical Gardens & Kandy City', content: 'Travel to Kandy. Visit the lush Peradeniya Botanical Gardens and pay respects at the Temple of the Sacred Tooth Relic.' },
      { day: 6, title: 'Colombo Return & Departure', content: 'Drive down to Colombo. Grab souvenirs and spices at Dutch Hospital before transferring to the airport.' }
    ],
    inclusions: [
      'Private AC Chauffeur Car',
      'English-speaking Driver Guide',
      'Airport transfers & train tickets',
      'Bungalow & heritage hotel stays + breakfasts',
      'Factory tour & tea tasting sessions'
    ],
    activities: [
      { id: 'high_tea', name: 'Premium High Tea at Grand Hotel', price: 45 },
      { id: 'botanical_garden', name: 'Peradeniya Botanical Garden Entry', price: 20 },
      { id: 'ella_zipline', name: 'Flying Ravana Mega Zipline', price: 35 }
    ]
  },
  {
    id: 'beach',
    title: 'Sun-Kissed Coastlines',
    tag: 'Beach & Marine Life',
    tagIcon: 'fa-umbrella-beach',
    duration: 9,
    basePrice: 1199,
    difficulty: 'Relaxed',
    theme: 'Beaches',
    description: 'A relaxing sun-drenched itinerary along the golden beaches of the south coast, focused on marine life, water sports, and seaside dining.',
    route: ['Colombo', 'Bentota', 'Downsouth', 'Mirissa', 'Tangalle', 'Colombo'],
    itinerary: [
      { day: 1, title: 'Colombo to Bentota Beach Resort', content: 'Arrive and transfer to Bentota. Settle into your beachfront resort and watch a glorious golden sunset over the Indian Ocean.' },
      { day: 2, title: 'Madu River Safari & Turtle Hatchery', content: 'Glide through mangrove tunnels on a boat safari in Madu River. Visit a local sea turtle sanctuary to release baby turtles.' },
      { day: 3, title: 'Historic Downsouth Fort & Coastal Walk', content: 'Travel to Downsouth. Tour the UNESCO-listed Dutch Fort, browse boutiques, and walk the sea-facing ramparts.' },
      { day: 4, title: 'Transfer to Mirissa Beach', content: 'Drive to Mirissa. Settle in and enjoy sunset drinks at coconut tree hill, followed by dinner on the beach.' },
      { day: 5, title: 'Whale & Dolphin Watching Excursion', content: 'Take an early morning cruise into the deep ocean to spot blue whales, sperm whales, and spinning dolphins.' },
      { day: 6, title: 'Tangalle Secluded Beach Retreat', content: 'Head further south to Tangalle, known for quiet bays and wild ocean views. Relax at your luxury villa.' },
      { day: 7, title: 'Leisure Day: Surf & Spa', content: 'Spend the day enjoying a traditional Ayurvedic body massage or trying out surf breaks in nearby Hiriketiya Bay.' },
      { day: 8, title: 'Beach Hammock & Lagoon Cruise', content: 'A complete rest day. Take an evening kayak cruise through the mangrove lagoon of Tangalle.' },
      { day: 9, title: 'Colombo Departure', content: 'Drive back to Colombo for last-minute shopping at Barefoot before your flight home.' }
    ],
    inclusions: [
      'Private AC Chauffeur Car',
      'English-speaking Driver Guide',
      'Airport transfers',
      'Beach resort stays + breakfasts',
      'River safaris & turtle hatchery admissions'
    ],
    activities: [
      { id: 'whale_watching_mirissa', name: 'Mirissa Blue Whale Cruise', price: 55 },
      { id: 'water_sports_bentota', name: 'Jet Ski & Water Sports Bundle', price: 65 },
      { id: 'ayurveda_spa', name: '1-Hour Full Body Ayurvedic Spa', price: 50 }
    ]
  },
  {
    id: 'north',
    title: 'Northern Heritage & Pristine Beaches',
    tag: 'Cultural & Off-the-Beaten-Path',
    tagIcon: 'fa-map-location-dot',
    duration: 8,
    basePrice: 1249,
    difficulty: 'Active',
    theme: 'Heritage',
    description: 'Uncover the rich heritage of the northern peninsula, experience Tamil culture, visit remote islands, and relax on untouched white-sand beaches.',
    route: ['Colombo', 'Anuradhapura', 'Jaffna', 'Trincomalee', 'Colombo'],
    itinerary: [
      { day: 1, title: 'Colombo to Anuradhapura Ancient Ruins', content: 'Travel to Anuradhapura. Explore the sacred brick stupas and rock carvings of Sri Lanka\'s first ancient capital.' },
      { day: 2, title: 'Scenic Drive to Jaffna Peninsula', content: 'Drive north across the Elephant Pass to Jaffna. Notice the changing landscapes, colorful kovils, and palmyrah trees.' },
      { day: 3, title: 'Nallur Kovil & Jaffna Fort Tour', content: 'Visit the magnificent golden-towered Nallur Kandaswamy Kovil. Explore the star-shaped Dutch Fort of Jaffna.' },
      { day: 4, title: 'Boat Ride to Delft Island', content: 'Take a navy ferry to remote Delft Island. See wild horses, baobab trees, and unique walls made of coral rock.' },
      { day: 5, title: 'Transfer to Trincomalee Beach', content: 'Drive southeast to Trincomalee. Settle on the white sands of Nilaveli Beach and rest.' },
      { day: 6, title: 'Pigeon Island Snorkeling & Koneswaram', content: 'Snorkel in Pigeon Island marine sanctuary. Later, climb Swami Rock to visit the historic cliffside Koneswaram Hindu Temple.' },
      { day: 7, title: 'Nilaveli Beach Rest Day', content: 'Enjoy a free day of leisure. Sunbathe, swim, and dine on fresh crab curry by the sea.' },
      { day: 8, title: 'Trinco to Colombo Departure', content: 'Drive across the central plains back to Colombo airport for your evening flight home.' }
    ],
    inclusions: [
      'Private AC Chauffeur Car',
      'English-speaking Driver Guide',
      'Airport transfers & ferry tickets',
      'Hotel stays + breakfasts',
      'Jaffna and Delft Island guided tours'
    ],
    activities: [
      { id: 'delft_jeep', name: 'Delft Island Jeep & Guide Upgrade', price: 40 },
      { id: 'trinco_snorkeling', name: 'Pigeon Island Snorkeling Ticket', price: 35 },
      { id: 'jaffna_cooking', name: 'Authentic Jaffna Crab Curry Class', price: 30 }
    ]
  }
];

// 2. CONFIGURATION & STATE VARIABLES
const ITEMS_PER_PAGE = 2;
let currentPage = 1;
let filteredPackages = [...TOUR_PACKAGES];
let advancedOpen = false;

// 3. INITIALIZATION ON DOM CONTENT LOADED
document.addEventListener('DOMContentLoaded', () => {
  fetch('api/packages.php')
    .then(res => {
      if (!res.ok) throw new Error('API response error');
      return res.json();
    })
    .then(data => {
      if (data && Array.isArray(data) && data.length > 0) {
        TOUR_PACKAGES.length = 0;
        TOUR_PACKAGES.push(...data);
        
        // Dynamically build theme dropdown options
        const themeSelect = document.getElementById('filter-theme');
        if (themeSelect) {
          const themes = [...new Set(data.map(d => d.theme))];
          
          const themeNames = {
            'Classic': 'Signature & Classic',
            'Heritage': 'Heritage & Culture',
            'Adventure': 'Adventure & Surf',
            'Wildlife': 'Wildlife & Nature',
            'Highlands': 'Highlands & Tea',
            'Beaches': 'Beaches & Coast'
          };
          
          themeSelect.innerHTML = '<option value="all">All Themes</option>';
          themes.forEach(theme => {
            if (!theme) return;
            const displayName = themeNames[theme] || `${theme} Theme`;
            themeSelect.innerHTML += `<option value="${theme}">${displayName}</option>`;
          });
        }
      }
    })
    .catch(err => console.warn('Could not load packages from DB, using fallback local array.', err))
    .finally(() => {
      filteredPackages = [...TOUR_PACKAGES];
      initPackagesSystem();
    });
});

function initPackagesSystem() {
  // Bind search/filter DOM elements
  const searchInput = document.getElementById('pkg-search');
  const themeFilter = document.getElementById('filter-theme');
  const difficultyFilter = document.getElementById('filter-difficulty');
  const durationSlider = document.getElementById('filter-duration');
  const durationVal = document.getElementById('duration-val');
  const priceSlider = document.getElementById('filter-price');
  const priceVal = document.getElementById('price-val');
  const sortSelect = document.getElementById('filter-sort');
  
  const toggleAdvancedBtn = document.getElementById('toggle-advanced');
  const advancedPanel = document.getElementById('advanced-filters-panel');

  // Toggle Advanced Filters Panel
  if (toggleAdvancedBtn && advancedPanel) {
    toggleAdvancedBtn.addEventListener('click', () => {
      advancedOpen = !advancedOpen;
      advancedPanel.style.display = advancedOpen ? 'block' : 'none';
      toggleAdvancedBtn.classList.toggle('active', advancedOpen);
      if (advancedOpen) {
        toggleAdvancedBtn.innerHTML = '<i class="fa-solid fa-xmark"></i> Close Filters';
      } else {
        toggleAdvancedBtn.innerHTML = '<i class="fa-solid fa-sliders"></i> Advanced Filters';
      }
    });
  }

  // Update slider label displays
  if (durationSlider && durationVal) {
    durationSlider.addEventListener('input', () => {
      durationVal.textContent = `${durationSlider.value} Days`;
      applyFilters();
    });
  }
  if (priceSlider && priceVal) {
    priceSlider.addEventListener('input', () => {
      priceVal.textContent = `$${parseInt(priceSlider.value).toLocaleString()}`;
      applyFilters();
    });
  }

  // Listeners for other filters
  if (searchInput) searchInput.addEventListener('input', applyFilters);
  if (themeFilter) themeFilter.addEventListener('change', applyFilters);
  if (difficultyFilter) difficultyFilter.addEventListener('change', applyFilters);
  if (sortSelect) sortSelect.addEventListener('change', applyFilters);

  // Apply the homepage search before rendering the custom controls.
  const params = new URLSearchParams(location.search);
  const destination = params.get('dest')?.toLowerCase();
  if (searchInput && ['sigiriya','kandy','ella','galle','downsouth','yala','trinco','jaffna'].includes(destination)) {
    searchInput.value = ['galle','downsouth'].includes(destination) ? 'Downsouth' : destination;
  }
  const themeOption = Array.from(themeFilter.options).find(o => o.value.toLowerCase() === params.get('vibe'));
  if (themeOption) themeFilter.value = themeOption.value;
  if (['5','7','10'].includes(params.get('duration'))) {
    durationSlider.value = params.get('duration');
    durationVal.textContent = durationSlider.value + ' Days';
  }

  // Parse URL hash for landing links (e.g. #culture, #pearl)
  const initialHash = window.location.hash.replace('#', '');
  if (initialHash) {
    const matchedPkg = TOUR_PACKAGES.find(p => p.id === initialHash);
    if (matchedPkg) {
      if (themeFilter) {
        themeFilter.value = matchedPkg.theme;
      }
      if (searchInput) {
        searchInput.value = matchedPkg.title;
      }
    }
  }

  // Convert static selects to custom dropdowns
  convertSelectsToCustomDropdowns();

  // Initial render
  applyFilters();
}

// 4. APPLY FILTERS & SORT
function applyFilters() {
  const searchInput = document.getElementById('pkg-search');
  const themeFilter = document.getElementById('filter-theme');
  const difficultyFilter = document.getElementById('filter-difficulty');
  const durationSlider = document.getElementById('filter-duration');
  const priceSlider = document.getElementById('filter-price');
  const sortSelect = document.getElementById('filter-sort');

  const query = searchInput ? searchInput.value.toLowerCase().trim().replace(/\bgalle\b/g, 'downsouth') : '';
  const theme = themeFilter ? themeFilter.value : 'all';
  const difficulty = difficultyFilter ? difficultyFilter.value : 'all';
  const maxDuration = durationSlider ? parseInt(durationSlider.value) : 15;
  const maxPrice = priceSlider ? parseInt(priceSlider.value) : 1600;
  const sortBy = sortSelect ? sortSelect.value : 'recommended';

  // Perform filter operations
  filteredPackages = TOUR_PACKAGES.filter(pkg => {
    // 1. Text Query (Search in Title, Description, Route and Itinerary)
    const matchesQuery = !query || 
      pkg.title.toLowerCase().includes(query) ||
      pkg.description.toLowerCase().includes(query) ||
      pkg.route.some(r => r.toLowerCase().includes(query)) ||
      pkg.itinerary.some(item => item.title.toLowerCase().includes(query) || item.content.toLowerCase().includes(query));

    // 2. Theme Filter
    const matchesTheme = theme === 'all' || pkg.theme === theme;

    // 3. Difficulty Filter
    const matchesDifficulty = difficulty === 'all' || pkg.difficulty === difficulty;

    // 4. Duration Filter
    const matchesDuration = pkg.duration <= maxDuration;

    // 5. Price Filter
    const matchesPrice = pkg.basePrice <= maxPrice;

    return matchesQuery && matchesTheme && matchesDifficulty && matchesDuration && matchesPrice;
  });

  // Apply Sorting
  if (sortBy === 'price-asc') {
    filteredPackages.sort((a, b) => a.basePrice - b.basePrice);
  } else if (sortBy === 'price-desc') {
    filteredPackages.sort((a, b) => b.basePrice - a.basePrice);
  } else if (sortBy === 'duration-asc') {
    filteredPackages.sort((a, b) => a.duration - b.duration);
  } else if (sortBy === 'duration-desc') {
    filteredPackages.sort((a, b) => b.duration - a.duration);
  } else {
    // Recommended - keep original sequence/order
    filteredPackages.sort((a, b) => {
      const idxA = TOUR_PACKAGES.findIndex(p => p.id === a.id);
      const idxB = TOUR_PACKAGES.findIndex(p => p.id === b.id);
      return idxA - idxB;
    });
  }

  // Update Filter Chips display
  renderFilterChips(query, theme, difficulty, maxDuration, maxPrice);

  // Reset page and render
  currentPage = 1;
  renderPackagesList();
}

// 5. RENDER CHIPS FOR ACTIVE FILTERS
function renderFilterChips(query, theme, difficulty, maxDuration, maxPrice) {
  const container = document.getElementById('active-filters-container');
  if (!container) return;

  container.innerHTML = '';
  let activeCount = 0;

  const addChip = (label, onClear) => {
    activeCount++;
    const chip = document.createElement('div');
    chip.className = 'filter-chip';
    chip.textContent = label + ' ';
    chip.insertAdjacentHTML('beforeend', '<button class="chip-clear" aria-label="Clear filter">&times;</button>');
    chip.querySelector('.chip-clear').addEventListener('click', onClear);
    container.appendChild(chip);
  };

  if (query) {
    addChip(`Search: "${query}"`, () => {
      document.getElementById('pkg-search').value = '';
      applyFilters();
    });
  }

  if (theme !== 'all') {
    addChip(`Theme: ${theme}`, () => {
      document.getElementById('filter-theme').value = 'all';
      applyFilters();
    });
  }

  if (difficulty !== 'all') {
    addChip(`Pace: ${difficulty}`, () => {
      document.getElementById('filter-difficulty').value = 'all';
      applyFilters();
    });
  }

  if (maxDuration < 15) {
    addChip(`Max Duration: ${maxDuration} Days`, () => {
      document.getElementById('filter-duration').value = 15;
      document.getElementById('duration-val').textContent = '15 Days';
      applyFilters();
    });
  }

  if (maxPrice < 1600) {
    addChip(`Budget: Under $${maxPrice}`, () => {
      document.getElementById('filter-price').value = 1600;
      document.getElementById('price-val').textContent = '$1,600';
      applyFilters();
    });
  }

  if (activeCount > 0) {
    const clearAll = document.createElement('button');
    clearAll.className = 'btn-clear-all-chips';
    clearAll.textContent = 'Clear All';
    clearAll.addEventListener('click', () => {
      if (document.getElementById('pkg-search')) document.getElementById('pkg-search').value = '';
      if (document.getElementById('filter-theme')) document.getElementById('filter-theme').value = 'all';
      if (document.getElementById('filter-difficulty')) document.getElementById('filter-difficulty').value = 'all';
      if (document.getElementById('filter-duration')) {
        document.getElementById('filter-duration').value = 15;
        document.getElementById('duration-val').textContent = '15 Days';
      }
      if (document.getElementById('filter-price')) {
        document.getElementById('filter-price').value = 1600;
        document.getElementById('price-val').textContent = '$1,600';
      }
      applyFilters();
    });
    container.appendChild(clearAll);
    container.style.display = 'flex';
  } else {
    container.style.display = 'none';
  }
}

// 6. RENDER DYNAMIC LIST OF CARDS (WITH PAGINATION)
function renderPackagesList() {
  const wrap = document.querySelector('.packages-list-wrap');
  if (!wrap) return;

  wrap.innerHTML = '';

  if (filteredPackages.length === 0) {
    wrap.innerHTML = `
      <div class="no-packages-found">
        <i class="fa-solid fa-search-minus no-pkg-icon"></i>
        <h3>No Tour Packages Found</h3>
        <p>We couldn't find any tour packages matching your search criteria. Try adjusting your sliders, removing filter tags, or searching for other destinations.</p>
        <button class="btn btn-gold reset-filters-btn">Reset All Filters</button>
      </div>
    `;
    wrap.querySelector('.reset-filters-btn').addEventListener('click', () => {
      const search = document.getElementById('pkg-search');
      const theme = document.getElementById('filter-theme');
      const diff = document.getElementById('filter-difficulty');
      const dur = document.getElementById('filter-duration');
      const prc = document.getElementById('filter-price');
      
      if (search) search.value = '';
      if (theme) theme.value = 'all';
      if (diff) diff.value = 'all';
      if (dur) {
        dur.value = 15;
        document.getElementById('duration-val').textContent = '15 Days';
      }
      if (prc) {
        prc.value = 1600;
        document.getElementById('price-val').textContent = '$1,600';
      }
      applyFilters();
    });
    
    renderPagination(0);
    return;
  }

  const startIndex = (currentPage - 1) * ITEMS_PER_PAGE;
  const endIndex = Math.min(startIndex + ITEMS_PER_PAGE, filteredPackages.length);
  const pageItems = filteredPackages.slice(startIndex, endIndex);

  pageItems.forEach(pkg => {
    const card = document.createElement('div');
    card.className = 'package-detail-card active';
    card.id = pkg.id;

    const timelineHTML = pkg.route.map((node, i) => {
      const arrow = i < pkg.route.length - 1 ? '<span class="route-arrow">➔</span>' : '';
      return `<span class="route-node">${node}</span>${arrow}`;
    }).join('');

    const inclusionsHTML = pkg.inclusions.map(inc => {
      return `<li><i class="fa-solid fa-check" style="color: var(--emerald); margin-right: 8px;"></i> ${inc}</li>`;
    }).join('');

    const activitiesHTML = pkg.activities.map(act => {
      return `
        <label class="checkbox-container">
          <input type="checkbox" class="addon-checkbox" data-price="${act.price}" data-id="${act.id}" data-name="${act.name}">
          <span class="checkbox-custom"></span>
          <span class="addon-details">
            <span class="addon-name">${act.name}</span>
            <span class="addon-price">+$${act.price} / px</span>
          </span>
        </label>
      `;
    }).join('');

    const itineraryHTML = pkg.itinerary.map((day, idx) => {
      const openClass = idx === 0 ? 'open' : '';
      const maxHeightStyle = idx === 0 ? 'style="max-height: 500px;"' : '';
      return `
        <div class="itinerary-day ${openClass}">
          <button class="day-trigger">Day ${day.day ? day.day : (idx + 1)}: ${day.title} <i class="fa-solid fa-chevron-down"></i></button>
          <div class="day-content" ${maxHeightStyle}>
            <div class="day-inner">${day.content}</div>
          </div>
        </div>
      `;
    }).join('');

    card.innerHTML = `
      <div class="package-detail-left">
        <span class="lbl-tag" style="color: var(--gold);"><i class="fa-solid ${pkg.tagIcon}"></i> ${pkg.tag}</span>
        <h3 class="package-detail-title">${pkg.title} <span class="title-duration">(${pkg.duration} Days)</span></h3>
        <p class="sec-desc" style="margin: 0; max-width: 100%;">${pkg.description}</p>
        
        <!-- Route Timeline -->
        <div class="route-timeline">
          ${timelineHTML}
        </div>
        
        <div class="itinerary-accordion">
          <h4 style="font-size: 15px; text-transform: uppercase; letter-spacing: 1.5px; color: var(--text-muted); margin-bottom: 10px;">Day-by-Day Itinerary</h4>
          ${itineraryHTML}
        </div>
      </div>
      
      <div class="package-detail-right">
        <div class="pricing-calculator-box" data-base-price="${pkg.basePrice}" data-pkg-id="${pkg.id}" data-pkg-name="${pkg.title} (${pkg.duration} Days)" data-duration="${pkg.duration}">
          <h4 class="calc-title"><i class="fa-solid fa-calculator"></i> Custom Price Estimator</h4>
          
          <div class="calc-row">
            <label>
              <span>Chauffeur Passenger Count</span>
              <span class="calc-highlight"><span class="calc-travelers-val">2</span> Guests</span>
            </label>
            <input type="range" class="calc-travelers" min="1" max="10" value="2">
          </div>

          <div class="calc-row">
            <label><span>Hotel Standard Tier Selection</span></label>
            <div class="hotel-tier-grid">
              <div class="hotel-tier-card" data-multiplier="0.8">3★ Heritage</div>
              <div class="hotel-tier-card selected" data-multiplier="1.0">4★ Boutique</div>
              <div class="hotel-tier-card" data-multiplier="1.45">5★ Luxury</div>
            </div>
          </div>

          <div class="calc-row">
            <label><span>Meal Plan Selection</span></label>
            <div class="select-wrapper">
              <select class="calc-meals">
                <option value="bb" data-add="0">Breakfast Only (Included)</option>
                <option value="hb" data-add="20">Half Board (+$20/day per guest)</option>
                <option value="fb" data-add="45">Full Board (+$45/day per guest)</option>
              </select>
              <i class="fa-solid fa-chevron-down select-arrow"></i>
            </div>
          </div>

          <div class="calc-row">
            <label><span>Travel Season Selection</span></label>
            <div class="select-wrapper">
              <select class="calc-season">
                <option value="standard" data-mult="1.0">Standard Season (May - Nov)</option>
                <option value="peak" data-mult="1.15">Peak Holiday Season (Dec - Apr) (+15%)</option>
                <option value="monsoon" data-mult="0.85">Monsoon Promo Discount (-15%)</option>
              </select>
              <i class="fa-solid fa-chevron-down select-arrow"></i>
            </div>
          </div>

          <div class="calc-row" style="margin-bottom: 24px;">
            <label><span>Add-on Guided Experiences</span></label>
            <div class="addons-list">
              ${activitiesHTML}
            </div>
          </div>

          <div class="calc-breakdown-box">
            <h5 class="breakdown-title"><i class="fa-solid fa-receipt"></i> Estimator Quote Breakdown</h5>
            <ul class="breakdown-list">
              <li>
                <span>Tour &amp; Chauffeur Base</span>
                <span class="breakdown-val val-base">$0</span>
              </li>
              <li>
                <span>Season Rate Adjustment</span>
                <span class="breakdown-val val-season">+$0</span>
              </li>
              <li>
                <span>Selected Meal Plan</span>
                <span class="breakdown-val val-meals">+$0</span>
              </li>
              <li>
                <span>Guided Experiences</span>
                <span class="breakdown-val val-addons">+$0</span>
              </li>
            </ul>
          </div>

          <div class="calc-total-box">
            <span>Total Estimated Price:</span>
            <p class="calc-total-amount">$0</p>
          </div>
        </div>

        <div class="inclusions-card">
          <h4 class="inclusions-title"><i class="fa-solid fa-circle-check"></i> Package Inclusions</h4>
          <ul class="inclusions-list">
            ${inclusionsHTML}
          </ul>
        </div>
        
        <div class="calculator-ctas">
          <a href="contact.php" class="btn btn-gold book-pkg-btn" style="width: 100%;">Book Private Trip <i class="fa-solid fa-calendar-check"></i></a>
          <a href="https://wa.me/94716524804" class="btn btn-ghost whatsapp-pkg-btn" target="_blank" style="width: 100%;"><i class="fa-brands fa-whatsapp"></i> WhatsApp Inquiry</a>
        </div>
      </div>
    `;

    wrap.appendChild(card);
    initCardInteractivity(card);
  });

  // Convert selects inside dynamically rendered cards
  convertSelectsToCustomDropdowns(wrap);

  renderPagination(filteredPackages.length);
}

// 7. CARD INTERACTIVITY (ACCORDIONS & ESTIMATOR LOGIC)
function initCardInteractivity(card) {
  const accordions = card.querySelectorAll('.itinerary-day');
  accordions.forEach(day => {
    const trigger = day.querySelector('.day-trigger');
    const content = day.querySelector('.day-content');
    
    if (trigger && content) {
      trigger.addEventListener('click', () => {
        const isOpen = day.classList.contains('open');
        
        card.querySelectorAll('.itinerary-day').forEach(other => {
          other.classList.remove('open');
          other.querySelector('.day-content').style.maxHeight = null;
        });
        
        if (!isOpen) {
          day.classList.add('open');
          content.style.maxHeight = content.scrollHeight + "px";
        }
      });
    }
  });

  const calcBox = card.querySelector('.pricing-calculator-box');
  if (!calcBox) return;

  const costSlider = calcBox.querySelector('.calc-travelers');
  const hotelCards = calcBox.querySelectorAll('.hotel-tier-card');
  const valDisplay = calcBox.querySelector('.calc-travelers-val');
  
  const mealSelect = calcBox.querySelector('.calc-meals');
  const seasonSelect = calcBox.querySelector('.calc-season');
  const addonCheckboxes = calcBox.querySelectorAll('.addon-checkbox');

  const bBase = calcBox.querySelector('.val-base');
  const bSeason = calcBox.querySelector('.val-season');
  const bMeals = calcBox.querySelector('.val-meals');
  const bAddons = calcBox.querySelector('.val-addons');
  
  const totalDisplay = calcBox.querySelector('.calc-total-amount');

  const detailRight = card.querySelector('.package-detail-right');
  const bookBtn = detailRight ? detailRight.querySelector('.book-pkg-btn') : null;
  const whatsappBtn = detailRight ? detailRight.querySelector('.whatsapp-pkg-btn') : null;

  const baseCostPerPerson = parseFloat(calcBox.dataset.basePrice) || 1000;
  const pkgName = calcBox.dataset.pkgName || '';
  const duration = parseInt(calcBox.dataset.duration) || 7;

  let selectedHotelMultiplier = 1.0; 
  let hotelName = '4★ Boutique';

  function updateCalculatedPrice() {
    if (!costSlider) return;

    const travelers = parseInt(costSlider.value);
    if (valDisplay) valDisplay.textContent = travelers;

    const volumeDiscount = Math.max(0.78, 1 - (travelers - 1) * 0.04);
    const perPersonPrice = baseCostPerPerson * selectedHotelMultiplier * volumeDiscount;
    const baseSubtotal = Math.round(perPersonPrice * travelers);
    
    const seasonMultiplier = seasonSelect ? parseFloat(seasonSelect.options[seasonSelect.selectedIndex].dataset.mult) : 1.0;
    const seasonCost = Math.round(baseSubtotal * (seasonMultiplier - 1));
    const finalBaseWithSeason = baseSubtotal + seasonCost;

    const mealAddRate = mealSelect ? parseFloat(mealSelect.options[mealSelect.selectedIndex].dataset.add) : 0;
    const mealsSubtotal = Math.round(mealAddRate * travelers * duration);

    let addonsSubtotal = 0;
    const selectedAddonsList = [];
    addonCheckboxes.forEach(chk => {
      if (chk.checked) {
        const addonPrice = parseFloat(chk.dataset.price);
        addonsSubtotal += addonPrice * travelers;
        selectedAddonsList.push(chk.dataset.name);
      }
    });

    const totalCost = finalBaseWithSeason + mealsSubtotal + addonsSubtotal;

    if (bBase) bBase.textContent = `$${baseSubtotal.toLocaleString()}`;
    if (bSeason) {
      if (seasonCost >= 0) {
        bSeason.textContent = `+$${seasonCost.toLocaleString()}`;
        bSeason.style.color = seasonCost > 0 ? 'var(--saffron)' : 'var(--text-muted)';
      } else {
        bSeason.textContent = `-$${Math.abs(seasonCost).toLocaleString()}`;
        bSeason.style.color = 'var(--emerald)';
      }
    }
    if (bMeals) bMeals.textContent = `+$${mealsSubtotal.toLocaleString()}`;
    if (bAddons) bAddons.textContent = `+$${addonsSubtotal.toLocaleString()}`;

    if (totalDisplay) {
      totalDisplay.textContent = `$${totalCost.toLocaleString()}`;
    }

    const mealName = mealSelect ? mealSelect.options[mealSelect.selectedIndex].text.split(' (')[0] : 'Breakfast Only';
    const seasonName = seasonSelect ? seasonSelect.options[seasonSelect.selectedIndex].text.split(' (')[0] : 'Standard Season';
    
    if (bookBtn) {
      const bookingParams = new URLSearchParams({
        interest: pkgName,
        duration: calcBox.dataset.duration,
        travelers: travelers + (travelers === 1 ? ' Guest' : ' Guests'),
        tier: hotelName,
        meals: mealName,
        season: seasonName,
        addons: selectedAddonsList.join(', ') || 'None',
        amount: `$${totalCost.toLocaleString()}`
      });
      bookBtn.href = `contact.php?${bookingParams.toString()}`;
    }

    if (whatsappBtn) {
      const addonText = selectedAddonsList.length > 0 ? `\n- Activities: ${selectedAddonsList.join(', ')}` : '';
      const waMessage = `Hi Travodias! I am interested in booking the "${pkgName}" private tour.\n\nSummary of options:\n- Guests: ${travelers}\n- Class: ${hotelName}\n- Meal plan: ${mealName}\n- Season: ${seasonName}${addonText}\n\nEstimated quote: $${totalCost.toLocaleString()}`;
      whatsappBtn.href = `https://wa.me/94716524804?text=${encodeURIComponent(waMessage)}`;
    }
  }

  if (costSlider) costSlider.addEventListener('input', updateCalculatedPrice);
  if (mealSelect) mealSelect.addEventListener('change', updateCalculatedPrice);
  if (seasonSelect) seasonSelect.addEventListener('change', updateCalculatedPrice);
  
  addonCheckboxes.forEach(chk => {
    chk.addEventListener('change', updateCalculatedPrice);
  });

  hotelCards.forEach(card => {
    card.addEventListener('click', () => {
      hotelCards.forEach(c => c.classList.remove('selected'));
      card.classList.add('selected');
      
      selectedHotelMultiplier = parseFloat(card.dataset.multiplier);
      hotelName = card.textContent.trim();
      updateCalculatedPrice();
    });
  });

  updateCalculatedPrice();
}

// 8. PAGINATION CONTROLS GENERATOR
function renderPagination(totalItems) {
  const container = document.getElementById('pagination-wrap');
  if (!container) return;

  container.innerHTML = '';

  const totalPages = Math.ceil(totalItems / ITEMS_PER_PAGE);
  if (totalPages <= 1) {
    container.style.display = 'none';
    return;
  }

  container.style.display = 'flex';

  const prevBtn = document.createElement('button');
  prevBtn.className = `pag-btn prev-btn ${currentPage === 1 ? 'disabled' : ''}`;
  prevBtn.innerHTML = `<i class="fa-solid fa-arrow-left"></i> Prev`;
  if (currentPage > 1) {
    prevBtn.addEventListener('click', () => {
      currentPage--;
      renderPackagesList();
      scrollToFilterBar();
    });
  }
  container.appendChild(prevBtn);

  const pagesWrap = document.createElement('span');
  pagesWrap.className = 'pag-pages';
  for (let i = 1; i <= totalPages; i++) {
    const pageNumBtn = document.createElement('button');
    pageNumBtn.className = `pag-num-btn ${currentPage === i ? 'active' : ''}`;
    pageNumBtn.textContent = i;
    pageNumBtn.addEventListener('click', () => {
      currentPage = i;
      renderPackagesList();
      scrollToFilterBar();
    });
    pagesWrap.appendChild(pageNumBtn);
  }
  container.appendChild(pagesWrap);

  const nextBtn = document.createElement('button');
  nextBtn.className = `pag-btn next-btn ${currentPage === totalPages ? 'disabled' : ''}`;
  nextBtn.innerHTML = `Next <i class="fa-solid fa-arrow-right"></i>`;
  if (currentPage < totalPages) {
    nextBtn.addEventListener('click', () => {
      currentPage++;
      renderPackagesList();
      scrollToFilterBar();
    });
  }
  container.appendChild(nextBtn);
}

function scrollToFilterBar() {
  const searchPanel = document.querySelector('.search-filter-panel');
  if (searchPanel) {
    const offset = searchPanel.getBoundingClientRect().top + window.scrollY - 100;
    window.scrollTo({ top: offset, behavior: 'smooth' });
  }
}

// 9. CUSTOM SELECT / DROPDOWN DECORATOR
function convertSelectsToCustomDropdowns(parentContainer = document) {
  const selects = parentContainer.querySelectorAll('select:not(.customized-select)');
  
  selects.forEach(select => {
    select.classList.add('customized-select');
    select.style.display = 'none';

    const wrapper = document.createElement('div');
    wrapper.className = 'custom-select-wrapper';
    
    const trigger = document.createElement('div');
    trigger.className = 'custom-select-trigger';
    
    const selectedOption = select.options[select.selectedIndex];
    const triggerText = document.createElement('span');
    triggerText.textContent = selectedOption ? selectedOption.text : '';
    
    const triggerArrow = document.createElement('i');
    triggerArrow.className = 'fa-solid fa-chevron-down custom-select-arrow';
    
    trigger.appendChild(triggerText);
    trigger.appendChild(triggerArrow);
    wrapper.appendChild(trigger);

    const optionsContainer = document.createElement('div');
    optionsContainer.className = 'custom-select-options-list';

    Array.from(select.options).forEach((opt, idx) => {
      const customOption = document.createElement('div');
      customOption.className = `custom-select-option ${opt.selected ? 'selected' : ''}`;
      customOption.textContent = opt.text;
      customOption.dataset.value = opt.value;
      customOption.dataset.index = idx;

      customOption.addEventListener('click', (e) => {
        e.stopPropagation();
        
        optionsContainer.querySelectorAll('.custom-select-option').forEach(el => el.classList.remove('selected'));
        customOption.classList.add('selected');
        
        select.selectedIndex = idx;
        triggerText.textContent = opt.text;
        wrapper.classList.remove('open');
        
        select.dispatchEvent(new Event('change', { bubbles: true }));
      });

      optionsContainer.appendChild(customOption);
    });

    select.addEventListener('change', () => {
      triggerText.textContent = select.selectedOptions[0].text;
      Array.from(optionsContainer.children).forEach((item, i) =>
        item.classList.toggle('selected', i === select.selectedIndex));
    });
    wrapper.appendChild(optionsContainer);
    select.parentNode.insertBefore(wrapper, select.nextSibling);

    trigger.addEventListener('click', (e) => {
      e.stopPropagation();
      document.querySelectorAll('.custom-select-wrapper').forEach(w => {
        if (w !== wrapper) w.classList.remove('open');
      });
      wrapper.classList.toggle('open');
    });
  });
}

// Global click handler to close dropdowns when clicking outside
document.addEventListener('click', () => {
  document.querySelectorAll('.custom-select-wrapper').forEach(w => {
    w.classList.remove('open');
  });
});
