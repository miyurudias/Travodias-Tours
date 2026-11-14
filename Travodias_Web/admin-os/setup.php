<?php
/**
 * Travodias Tours & Travels — Database Initializer & Seeder (Extended)
 */

function setup_database($pdo) {
    // 1. Create Admins Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `admins` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `username` VARCHAR(50) NOT NULL UNIQUE,
        `password_hash` VARCHAR(255) NOT NULL,
        `email` VARCHAR(100) NOT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    // 2. Create Inquiries Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `inquiries` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `first_name` VARCHAR(100) NOT NULL,
        `last_name` VARCHAR(100) NOT NULL,
        `email` VARCHAR(100) NOT NULL,
        `phone` VARCHAR(30) NOT NULL,
        `travelers` VARCHAR(50) NOT NULL,
        `travel_date` DATE NOT NULL,
        `interest_package` VARCHAR(100) NOT NULL,
        `requests` TEXT,
        `reference_code` VARCHAR(20) NOT NULL UNIQUE,
        `status` VARCHAR(20) DEFAULT 'New',
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    // 3. Create Destinations Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `destinations` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `slug` VARCHAR(50) NOT NULL UNIQUE,
        `category` VARCHAR(50) NOT NULL,
        `region` VARCHAR(100) NOT NULL,
        `title` VARCHAR(100) NOT NULL,
        `description` TEXT NOT NULL,
        `handbook_title` VARCHAR(100) NOT NULL,
        `handbook_content` TEXT NOT NULL,
        `image_path` VARCHAR(255) NOT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    // 4. Create Tour Packages Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `packages` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `slug` VARCHAR(50) NOT NULL UNIQUE,
        `title` VARCHAR(100) NOT NULL,
        `tag` VARCHAR(100) NOT NULL,
        `tag_icon` VARCHAR(50) NOT NULL DEFAULT 'fa-star',
        `duration` INT NOT NULL,
        `base_price` INT NOT NULL,
        `difficulty` VARCHAR(30) NOT NULL,
        `theme` VARCHAR(30) NOT NULL,
        `description` TEXT NOT NULL,
        `route` TEXT NOT NULL,
        `itinerary` TEXT NOT NULL,
        `inclusions` TEXT NOT NULL,
        `activities` TEXT NOT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    // 5. Create Traveler Moments Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `moments` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `slug` VARCHAR(50) NOT NULL UNIQUE,
        `category` VARCHAR(50) NOT NULL,
        `tag` VARCHAR(100) NOT NULL,
        `tag_icon` VARCHAR(50) NOT NULL,
        `title` VARCHAR(100) NOT NULL,
        `quote` TEXT NOT NULL,
        `user_avatar` VARCHAR(10) NOT NULL,
        `user_name` VARCHAR(100) NOT NULL,
        `user_location` VARCHAR(100) NOT NULL,
        `image_path` VARCHAR(255) NOT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    // 6. Create FAQs Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `faqs` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `category` VARCHAR(50) NOT NULL DEFAULT 'General',
        `question` VARCHAR(255) NOT NULL,
        `answer` TEXT NOT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    // 7. Create Testimonials Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `testimonials` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `user_name` VARCHAR(50) NOT NULL,
        `user_role` VARCHAR(100) NOT NULL,
        `user_avatar` VARCHAR(10) NOT NULL,
        `review_text` TEXT NOT NULL,
        `rating` INT DEFAULT 5,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    // 8. Create Categories Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `categories` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `type` VARCHAR(50) NOT NULL,
        `name` VARCHAR(100) NOT NULL,
        UNIQUE KEY `type_name` (`type`, `name`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    // Seed default admin
    $count = $pdo->query("SELECT COUNT(*) FROM `admins`")->fetchColumn();
    if ($count == 0) {
        $username = 'travo_miyuru';
        $password = 'Travo@2000.MSD';
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $email = 'miyuru@travodiastours.com';
        $stmt = $pdo->prepare("INSERT INTO `admins` (`username`, `password_hash`, `email`) VALUES (?, ?, ?)");
        $stmt->execute([$username, $hash, $email]);
    }

    // Seed default destinations
    $destCount = $pdo->query("SELECT COUNT(*) FROM `destinations`")->fetchColumn();
    if ($destCount == 0) {
        $destinations = [
            ['sigiriya', 'heritage', 'Cultural Triangle', 'Sigiriya Lion Rock', 'Rising 200 meters abruptly above the surrounding green plains, Sigiriya is an archaeological masterpiece. Created by King Kasyapa in the 5th century, the citadel features advanced terraced gardens, symmetry pools, historical mirror walls, and towering lion claws carved directly into the bedrock.', 'Monkey Warning', 'The gray langurs and macaque monkeys patrolling the stairs are professional thieves. They do not care about your camera gear; they want your water bottle and sunglasses. Hold onto your belongings!', 'assets/sigiriya_rock.png'],
            ['kandy', 'heritage', 'Central Province', 'Kandy Hill Capital', "As the final capital of the Sinhalese kings, Kandy is the spiritual heartland of Sri Lanka. Set around a peaceful central lake, the city houses the Sri Dalada Maligawa (Temple of the Sacred Tooth Relic), where Buddha's tooth is preserved. It is a center of historical pageants, drumming, and tea gardens.", 'Temple Sarong Fashion', 'Shoes are removed at the gate (beware of hot cobblestones under the sun). Shoulders and knees must be fully covered. If you forget, our driver will happily outfit you in a local sarong that may or may not clash with your shirt.', 'assets/kandy_temple.png'],
            ['ella', 'highlands', 'Uva Highlands', 'Ella Mountain Valley', 'Ella is a mountain village famed for its cooler highlands climate and hiking paths. Key attractions include the colonial brick Nine Arch Bridge (where steam trains roll past tea estates), Ravana Falls, and panoramic ridges like Little Adam\'s Peak and Ella Rock.', 'Train Selfie Alert', 'Hanging out the side of the train carriage is a local tradition for the perfect travel photo. Please hold on with both hands; Ceylon tea branch whipping is surprisingly painful at 30km/h.', 'assets/ella_train.png'],
            ['galle', 'beaches', 'Southern Province', 'Galle Fort & Coast', 'Galle Fort is a UNESCO-listed walled city originally built by the Portuguese in 1588 and extensively fortified by the Dutch. Today, its cobblestone streets host beautiful colonial villas, art boutiques, jewelry shops, and cafes alongside towering ocean ramparts.', 'Lighthouse Shadows', 'Taking sunset photographs near the iconic white lighthouse is a must. If a local youth offers to dive off the ramparts into the shallow wave rocks for a tip, thank them and decline—we prefer our travelers and locals keeping their limbs intact!', 'assets/galle_fort.png'],
            ['yala', 'safari', 'Southeast Wilds', 'Yala National Park', 'Yala has one of the highest leopard densities in the world. Its semi-arid scrublands, lagoons, and rocky monoliths run right up to the Indian Ocean, hosting wild elephants, sloth bears, spotted deer, and hundreds of bird species.', 'No Leopard Selfies', 'Do not lean out of your open-top safari jeep to get a closer leopard photo. They look like big sleepy cats, but they are apex predators. Always follow your driver-guide\'s safety instructions.', 'assets/yala_safari.png'],
            ['trinco', 'beaches', 'Eastern Province', 'Trincomalee Beach', 'Trincomalee is a tranquil beach paradise featuring Nilaveli\'s white sands, Pigeon Island\'s coral reefs, and the historic cliffside Koneswaram temple overlooking one of the deepest natural harbors in the world.', 'Pigeon Island Snorkel', 'Fringing coral reefs of Pigeon Island are home to sea turtles and harmless blacktip reef sharks. Do not touch or step on the coral—they are delicate ecosystems that take decades to grow.', 'assets/trinco_beach.png'],
            ['colombo', 'heritage', 'Western Province', 'Colombo Capital', 'Colombo is the commercial hub of Sri Lanka. It features colonial buildings like the Dutch Hospital alongside modern skyscrapers, bustling markets in Pettah, and beautiful ocean views along Galle Face Green.', 'Tuk-Tuk Grand Prix', 'Three-wheelers are the fastest way to get around Colombo. Ensure you use a metered tuk-tuk, hold onto your bags, and prepare for an exciting ride through chaotic city traffic.', 'assets/colombo_city.png'],
            ['jaffna', 'heritage', 'Northern Province', 'Jaffna Cultural Capital', 'Jaffna offers a rich cultural experience distinct from the south. Famous for its star-shaped Dutch Fort, vibrant Hindu temples like Nallur Kovil, Delft Island\'s wild horses, and delicious northern crab curries.', 'Nallur Kovil Walk', 'Men must remove their shirts to enter the Nallur Kovil temple grounds. Ensure respect by keeping quiet, turning off cameras, and dressed modestly.', 'assets/jaffna_fort.png']
        ];
        $stmt = $pdo->prepare("INSERT INTO `destinations` (`slug`, `category`, `region`, `title`, `description`, `handbook_title`, `handbook_content`, `image_path`) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        foreach ($destinations as $d) {
            $stmt->execute($d);
        }
    }

    // Seed default packages
    $pkgCount = $pdo->query("SELECT COUNT(*) FROM `packages`")->fetchColumn();
    if ($pkgCount == 0) {
        $packages = [
            [
                'slug' => 'pearl', 'title' => 'Pearl of the Ocean', 'tag' => 'Signature Grand Loop', 'tag_icon' => 'fa-award', 'duration' => 10, 'base_price' => 1499, 'difficulty' => 'Moderate', 'theme' => 'Classic',
                'description' => 'Our flagship 10-day private itinerary. Combines ancient cultural triangles, the tea train ride through mist-filled Ella, leopards in Yala Safari, and a sunset bastions walk in Galle Fort.',
                'route' => json_encode(['Colombo', 'Kandy', 'Sigiriya', 'Ella', 'Yala', 'Galle', 'Colombo']),
                'itinerary' => json_encode([
                    ['day' => 1, 'title' => 'Welcome to Sri Lanka (Colombo arrival)', 'content' => 'Your private English-speaking driver greets you at Colombo Airport. Transfer to your luxury beachfront hotel, settle in, and enjoy a fresh King Coconut drink while resting from your flight.'],
                    ['day' => 2, 'title' => 'Historical Kandy Temple & Lake Walk', 'content' => 'Drive into the foothills to Kandy. Tour the sacred Temple of the Sacred Tooth Relic, stroll Kandy Lake, and see a traditional Kandyan fire-walking dance performance.'],
                    ['day' => 3, 'title' => 'The Ancient Fortress of Sigiriya', 'content' => 'Embark on an excursion to climb the massive volcanic plug of Lion Rock Sigiriya, explore terraced gardens, and tour the Dambulla Cave frescoes.'],
                    ['day' => 4, 'title' => 'Highland Train Ride to Ella', 'content' => 'Board the vintage carriage for the Kandy-Ella railway line, crossing high brick viaducts, tea estates, and misty mountain tunnels. Settle in Ella.'],
                    ['day' => 5, 'title' => "Little Adam's Peak & Nine Arch Bridge", 'content' => "Trek to Little Adam's Peak for sunrise views, walk along the Nine Arch Bridge, and enjoy a local cooking class in the village."],
                    ['day' => 6, 'title' => 'Deep Wilds Yala Safari Jeep', 'content' => 'Travel down the mountains to Yala. Take an afternoon safari in a private open-top 4x4 jeep to spot leopards, elephants, and crocodiles.'],
                    ['day' => 7, 'title' => 'Galle Fort & Surf Beaches (Days 7-9)', 'content' => 'Transfer to Galle. Wander the colonial streets of Dutch Fort, stroll along the ocean ramparts, and spend days relaxing on Mirissa\'s beaches.'],
                    ['day' => 10, 'title' => 'Colombo City & Departure', 'content' => 'Drive back to Colombo for shopping and city sights before heading to the airport for your flight back home. Safe travels!']
                ]),
                'inclusions' => json_encode(['Private AC Chauffeur Car', 'English-speaking Driver Guide', 'Airport pickup & drop transfers', 'Selected hotel stays + breakfasts', 'Safari jeep, train tickets, admissions']),
                'activities' => json_encode([
                    ['id' => 'sigiriya_ticket', 'name' => 'Sigiriya Rock Entry Ticket', 'price' => 36],
                    ['id' => 'yala_safari', 'name' => 'Yala Jeep Safari & Entry Fee', 'price' => 80],
                    ['id' => 'whale_watching', 'name' => 'Mirissa Whale Watching Cruise', 'price' => 60]
                ])
            ],
            [
                'slug' => 'culture', 'title' => 'Cultural Triangle', 'tag' => 'Heritage Loop', 'tag_icon' => 'fa-gopuram', 'duration' => 5, 'base_price' => 699, 'difficulty' => 'Relaxed', 'theme' => 'Heritage',
                'description' => 'Immerse yourself in centuries of royal history and relics. This 5-day private excursion guides you through the ruins of Anuradhapura, Polonnaruwa, Dambulla caves, and Sigiriya Lion Rock.',
                'route' => json_encode(['Colombo', 'Sigiriya', 'Anuradhapura', 'Polonnaruwa', 'Kandy', 'Colombo']),
                'itinerary' => json_encode([
                    ['day' => 1, 'title' => 'Colombo Airport to Sigiriya Plains', 'content' => 'Arrive and transfer immediately to Sigiriya. Check into your jungle villa and relax in the evening with a traditional rice and curry dinner.'],
                    ['day' => 2, 'title' => 'Sigiriya Lion Rock Citadel & Frescoes', 'content' => 'Ascend the famous Lion Rock in the morning. Discover Sigiriya sky-maidens and gardens. Tour the Dambulla Cave temples in the afternoon.'],
                    ['day' => 3, 'title' => 'Sacred Ruins of Anuradhapura', 'content' => 'Take a guided tour of Anuradhapura, the 4th-century BC capital, home to giant brick stupas and the sacred Jaya Sri Maha Bodhi tree.'],
                    ['day' => 4, 'title' => 'Ancient City Polonnaruwa & Minneriya', 'content' => 'Tour the medieval ruins of Polonnaruwa by bicycle. Take a jeep safari in Minneriya National Park to watch wild elephant herds.'],
                    ['day' => 5, 'title' => 'Kandy Temple & Departure', 'content' => 'Visit the Kandy Temple of the Tooth Relic in the morning. Drive back to the airport for your evening departure flight.']
                ]),
                'inclusions' => json_encode(['Private AC Chauffeur Car', 'English-speaking Driver Guide', 'Airport pickup & drop transfers', 'Selected hotel stays + breakfasts', 'Admissions to ruins & heritage sites']),
                'activities' => json_encode([
                    ['id' => 'sigiriya_ticket', 'name' => 'Sigiriya Rock Entry Ticket', 'price' => 36],
                    ['id' => 'polonnaruwa_bike', 'name' => 'Polonnaruwa Cycling & Guide', 'price' => 25],
                    ['id' => 'minneriya_safari', 'name' => 'Minneriya Elephant Safari', 'price' => 65]
                ])
            ],
            [
                'slug' => 'adventure', 'title' => 'Ocean Adventure', 'tag' => 'Active Adventure', 'tag_icon' => 'fa-water', 'duration' => 7, 'base_price' => 899, 'difficulty' => 'Active', 'theme' => 'Adventure',
                'description' => 'Designed for active travelers. Surf Weligama breaks, hike hidden peaks in Ella, raft down Kitulgala rapids, and snorkel Pigeon Island coral reefs.',
                'route' => json_encode(['Weligama', 'Galle Fort', 'Kitulgala', 'Ella', 'Trincomalee', 'Colombo']),
                'itinerary' => json_encode([
                    ['day' => 1, 'title' => 'Arrival & Coastal Surf Weligama', 'content' => 'Arrive and head directly to Weligama. Settle into your beach hostel/resort. Enjoy an afternoon beginner-friendly surf lesson.'],
                    ['day' => 2, 'title' => 'Galle Fort Snorkeling & Diving', 'content' => 'Take a morning dive/snorkel to Galle\'s historic shipwrecks. Walk Fort ramparts and explore street cafes in the evening.'],
                    ['day' => 3, 'title' => 'Whitewater Rafting Kitulgala', 'content' => 'Drive to Kitulgala, the adventure capital. Raft down white-water rapids of the Kelani River and hike jungle waterfalls.'],
                    ['day' => 4, 'title' => 'Hiking peaks in Ella', 'content' => 'Transfer to Ella. Hike the steep trails up Ella Rock and zip-line over the tea valleys.'],
                    ['day' => 5, 'title' => 'Trincomalee Beach & Hot Springs', 'content' => 'Drive north to Trincomalee. Settle on Nilaveli Beach, visit Swami Rock temples, and bathe in Kanniya hot wells.'],
                    ['day' => 6, 'title' => 'Pigeon Island Snorkeling Coral Reefs', 'content' => 'Take a speed-boat to Pigeon Island. Snorkel with sea turtles, blacktip reef sharks, and hundreds of tropical fish species.'],
                    ['day' => 7, 'title' => 'Drive to Colombo & Departure', 'content' => 'Drive back to Colombo for final shopping and transfer to the airport for your flight home.']
                ]),
                'inclusions' => json_encode(['Private AC Chauffeur Car', 'English-speaking Driver Guide', 'Airport pickup & drop transfers', 'Selected hotel stays + breakfasts', 'Surf lessons, rafting, and park entries']),
                'activities' => json_encode([
                    ['id' => 'weligama_surf', 'name' => 'Private 2-Hour Surf Lesson', 'price' => 30],
                    ['id' => 'kitulgala_rafting', 'name' => 'Whitewater Rafting Package', 'price' => 40],
                    ['id' => 'pigeon_island', 'name' => 'Pigeon Island Speedboat & Snorkel', 'price' => 35]
                ])
            ],
            [
                'slug' => 'wildlife', 'title' => 'Wild & Scenic Ceylon', 'tag' => 'Wildlife & Nature Safaris', 'tag_icon' => 'fa-paw', 'duration' => 8, 'base_price' => 1099, 'difficulty' => 'Moderate', 'theme' => 'Wildlife',
                'description' => 'A wildlife-focused journey through Sri Lanka\'s top national parks, biosphere reserves, and bird sanctuaries, combined with key scenic landmarks.',
                'route' => json_encode(['Colombo', 'Wilpattu', 'Sigiriya', 'Nuwara Eliya', 'Yala', 'Colombo']),
                'itinerary' => json_encode([
                    ['day' => 1, 'title' => 'Arrival & Wilpattu Jungle Lodge', 'content' => 'Welcome to Sri Lanka! Drive to Wilpattu National Park boundaries and check into a rustic luxury jungle lodge. Drift off to sleep to wilderness calls.'],
                    ['day' => 2, 'title' => 'Wilpattu National Park Jeep Safari', 'content' => 'Embark on an early morning safari in Wilpattu, Sri Lanka\'s largest park, famous for leopards, sloth bears, and forest lakes.'],
                    ['day' => 3, 'title' => 'Sigiriya Rock and Minneriya Giants', 'content' => 'Climb Sigiriya Rock in the morning. In the afternoon, watch the seasonal elephant gathering at Minneriya National Park.'],
                    ['day' => 4, 'title' => 'Scenic Drive to Nuwara Eliya Highlands', 'content' => 'Drive up winding roads past cascading waterfalls to Nuwara Eliya, situated at 1,800m elevation. Spot highland bird species.'],
                    ['day' => 5, 'title' => 'Horton Plains Trek & World\'s End', 'content' => 'Trek through alpine grasslands and cloud forests to the dramatic 880m drop at World\'s End. Observe native Sambur deer.'],
                    ['day' => 6, 'title' => 'Yala National Park Wildlife Safari', 'content' => 'Descend to the dry plains of Yala. Take an afternoon jeep safari to look for leopards lounging on rocky outcrops.'],
                    ['day' => 7, 'title' => 'Bundala Wetland Reserve Safari', 'content' => 'Take a boat or jeep safari in Bundala, a Ramsar wetland site hosting thousands of colorful migratory flamingos and storks.'],
                    ['day' => 8, 'title' => 'Colombo Sightseeing & Departure', 'content' => 'Drive back to Colombo for a colonial-era highlight city tour before taking your departure flight.']
                ]),
                'inclusions' => json_encode(['Private AC Chauffeur Car', 'English-speaking Driver Guide', 'Airport pickup & drop transfers', 'Selected hotel stays + breakfasts', 'National Park entry permits & safari jeeps']),
                'activities' => json_encode([
                    ['id' => 'wilpattu_jeep', 'name' => 'Wilpattu Private Safari Upgrade', 'price' => 75],
                    ['id' => 'horton_plains', 'name' => 'Horton Plains Entrance & Guide', 'price' => 30],
                    ['id' => 'bundala_safari', 'name' => 'Bundala Wetland Boat Safari', 'price' => 45]
                ])
            ],
            [
                'slug' => 'tea', 'title' => 'Highland Tea Trails & Escapes', 'tag' => 'Luxury Highlands', 'tag_icon' => 'fa-mug-hot', 'duration' => 6, 'base_price' => 949, 'difficulty' => 'Relaxed', 'theme' => 'Highlands',
                'description' => 'Retrace the historical tea trails, stay in colonial heritage bungalows, and ride the scenic train through mist-draped tea hills.',
                'route' => json_encode(['Colombo', 'Hatton', 'Nuwara Eliya', 'Ella', 'Kandy', 'Colombo']),
                'itinerary' => json_encode([
                    ['day' => 1, 'title' => 'Colombo to Hatton Tea Valley', 'content' => 'Transfer to the serene Hatton valley, surrounded by vast green fields. Check into a restored colonial tea planter bungalow.'],
                    ['day' => 2, 'title' => 'Tea Plucking & factory Experience', 'content' => 'Join local tea pluckers in the fields, learn the art of picking "two leaves and a bud," and tour a working vintage tea factory.'],
                    ['day' => 3, 'title' => 'Nuwara Eliya "Little England" Tour', 'content' => 'Drive past waterfalls to Nuwara Eliya. Explore Gregory Lake, the red-brick Post Office, and enjoy a premium high tea.'],
                    ['day' => 4, 'title' => 'Scenic Ella Highlands Exploration', 'content' => 'Take the iconic train to Ella. Walk up Little Adam\'s Peak for sunset and visit the Nine Arch Bridge.'],
                    ['day' => 5, 'title' => 'Royal Botanical Gardens & Kandy City', 'content' => 'Travel to Kandy. Visit the lush Peradeniya Botanical Gardens and pay respects at the Temple of the Sacred Tooth Relic.'],
                    ['day' => 6, 'title' => 'Colombo Return & Departure', 'content' => 'Drive down to Colombo. Grab souvenirs and spices at Dutch Hospital before transferring to the airport.']
                ]),
                'inclusions' => json_encode(['Private AC Chauffeur Car', 'English-speaking Driver Guide', 'Airport transfers & train tickets', 'Bungalow & heritage hotel stays + breakfasts', 'Factory tour & tea tasting sessions']),
                'activities' => json_encode([
                    ['id' => 'high_tea', 'name' => 'Premium High Tea at Grand Hotel', 'price' => 45],
                    ['id' => 'botanical_garden', 'name' => 'Peradeniya Botanical Garden Entry', 'price' => 20],
                    ['id' => 'ella_zipline', 'name' => 'Flying Ravana Mega Zipline', 'price' => 35]
                ])
            ],
            [
                'slug' => 'beach', 'title' => 'Sun-Kissed Coastlines', 'tag' => 'Beach & Marine Life', 'tag_icon' => 'fa-umbrella-beach', 'duration' => 9, 'base_price' => 1199, 'difficulty' => 'Relaxed', 'theme' => 'Beaches',
                'description' => 'A relaxing sun-drenched itinerary along the golden beaches of the south coast, focused on marine life, water sports, and seaside dining.',
                'route' => json_encode(['Colombo', 'Bentota', 'Galle', 'Mirissa', 'Tangalle', 'Colombo']),
                'itinerary' => json_encode([
                    ['day' => 1, 'title' => 'Colombo to Bentota Beach Resort', 'content' => 'Arrive and transfer to Bentota. Settle into your beachfront resort and watch a glorious golden sunset over the Indian Ocean.'],
                    ['day' => 2, 'title' => 'Madu River Safari & Turtle Hatchery', 'content' => 'Glide through mangrove tunnels on a boat safari in Madu River. Visit a local sea turtle sanctuary to release baby turtles.'],
                    ['day' => 3, 'title' => 'Historic Galle Fort & Coastal Walk', 'content' => 'Travel to Galle. Tour the UNESCO-listed Dutch Fort, browse boutiques, and walk the sea-facing ramparts.'],
                    ['day' => 4, 'title' => 'Transfer to Mirissa Beach', 'content' => 'Drive to Mirissa. Settle in and enjoy sunset drinks at coconut tree hill, followed by dinner on the beach.'],
                    ['day' => 5, 'title' => 'Whale & Dolphin Watching Excursion', 'content' => 'Take an early morning cruise into the deep ocean to spot blue whales, sperm whales, and spinning dolphins.'],
                    ['day' => 6, 'title' => 'Tangalle Secluded Beach Retreat', 'content' => 'Head further south to Tangalle, known for quiet bays and wild ocean views. Relax at your luxury villa.'],
                    ['day' => 7, 'title' => 'Leisure Day: Surf & Spa', 'content' => 'Spend the day enjoying a traditional Ayurvedic body massage or trying out surf breaks in nearby Hiriketiya Bay.'],
                    ['day' => 8, 'title' => 'Beach Hammock & Lagoon Cruise', 'content' => 'A complete rest day. Take an evening kayak cruise through the mangrove lagoon of Tangalle.'],
                    ['day' => 9, 'title' => 'Colombo Departure', 'content' => 'Drive back to Colombo for last-minute shopping at Barefoot before your flight home.']
                ]),
                'inclusions' => json_encode(['Private AC Chauffeur Car', 'English-speaking Driver Guide', 'Airport transfers', 'Beach resort stays + breakfasts', 'River safaris & turtle hatchery admissions']),
                'activities' => json_encode([
                    ['id' => 'whale_watching_mirissa', 'name' => 'Mirissa Blue Whale Cruise', 'price' => 55],
                    ['id' => 'water_sports_bentota', 'name' => 'Jet Ski & Water Sports Bundle', 'price' => 65],
                    ['id' => 'ayurveda_spa', 'name' => '1-Hour Full Body Ayurvedic Spa', 'price' => 50]
                ])
            ],
            [
                'slug' => 'north', 'title' => 'Northern Heritage & Pristine Beaches', 'tag' => 'Cultural & Off-the-Beaten-Path', 'tag_icon' => 'fa-map-location-dot', 'duration' => 8, 'base_price' => 1249, 'difficulty' => 'Active', 'theme' => 'Heritage',
                'description' => 'Uncover the rich heritage of the northern peninsula, experience Tamil culture, visit remote islands, and relax on untouched white-sand beaches.',
                'route' => json_encode(['Colombo', 'Anuradhapura', 'Jaffna', 'Trincomalee', 'Colombo']),
                'itinerary' => json_encode([
                    ['day' => 1, 'title' => 'Colombo to Anuradhapura Ancient Ruins', 'content' => 'Travel to Anuradhapura. Explore the sacred brick stupas and rock carvings of Sri Lanka\'s first ancient capital.'],
                    ['day' => 2, 'title' => 'Scenic Drive to Jaffna Peninsula', 'content' => 'Drive north across the Elephant Pass to Jaffna. Notice the changing landscapes, colorful kovils, and palmyrah trees.'],
                    ['day' => 3, 'title' => 'Nallur Kovil & Jaffna Fort Tour', 'content' => 'Visit the magnificent golden-towered Nallur Kandaswamy Kovil. Explore the star-shaped Dutch Fort of Jaffna.'],
                    ['day' => 4, 'title' => 'Boat Ride to Delft Island', 'content' => 'Take a navy ferry to remote Delft Island. See wild horses, baobab trees, and unique walls made of coral rock.'],
                    ['day' => 5, 'title' => 'Transfer to Trincomalee Beach', 'content' => 'Drive southeast to Trincomalee. Settle on the white sands of Nilaveli Beach and rest.'],
                    ['day' => 6, 'title' => 'Pigeon Island Snorkeling & Koneswaram', 'content' => 'Snorkel in Pigeon Island marine sanctuary. Later, climb Swami Rock to visit the historic cliffside Koneswaram Hindu Temple.'],
                    ['day' => 7, 'title' => 'Nilaveli Beach Rest Day', 'content' => 'Enjoy a free day of leisure. Sunbathe, swim, and dine on fresh crab curry by the sea.'],
                    ['day' => 8, 'title' => 'Trinco to Colombo Departure', 'content' => 'Drive across the central plains back to Colombo airport for your evening flight home.']
                ]),
                'inclusions' => json_encode(['Private AC Chauffeur Car', 'English-speaking Driver Guide', 'Airport transfers & ferry tickets', 'Hotel stays + breakfasts', 'Jaffna and Delft Island guided tours']),
                'activities' => json_encode([
                    ['id' => 'delft_jeep', 'name' => 'Delft Island Jeep & Guide Upgrade', 'price' => 40],
                    ['id' => 'trinco_snorkeling', 'name' => 'Pigeon Island Snorkeling Ticket', 'price' => 35],
                    ['id' => 'jaffna_cooking', 'name' => 'Authentic Jaffna Crab Curry Class', 'price' => 30]
                ])
            ]
        ];
        $stmt = $pdo->prepare("INSERT INTO `packages` (`slug`, `title`, `tag`, `tag_icon`, `duration`, `base_price`, `difficulty`, `theme`, `description`, `route`, `itinerary`, `inclusions`, `activities`) VALUES (:slug, :title, :tag, :tag_icon, :duration, :base_price, :difficulty, :theme, :description, :route, :itinerary, :inclusions, :activities)");
        foreach ($packages as $p) {
            $stmt->execute($p);
        }
    }

    // Seed default moments
    $momentsCount = $pdo->query("SELECT COUNT(*) FROM `moments`")->fetchColumn();
    if ($momentsCount == 0) {
        $moments = [
            ['sigiriya', 'culture', 'Sigiriya Fortress', 'fa-landmark', 'Climbing the Citadel', 'Climbed the Lion Rock at 7:00 AM before the heat set in. The monkeys tried to steal our GoPro, but the views from the summit were out of this world!', '🇸🇪', 'Marcus & Lily', 'Stockholm, Sweden', 'assets/sigiriya_rock.png'],
            ['ella-train', 'highlands', 'Ella Highlands', 'fa-train', 'Highland Rail Ride', 'Hanging from the doorway of the blue train winding through the emerald hills of Ella. Pure, unadulterated magic. Strongly recommend booking the observation cabin!', '🇬🇧', 'Emma Watson', 'London, United Kingdom', 'assets/ella_train.png'],
            ['tuktuk-galle', 'coast', 'Galle Coast', 'fa-truck-monster', 'Tuk-Tuk Coastal Stroll', 'Rented our own green Tuk-Tuk and drove down the Galle coast. Wind in our hair, local music blasting, and coconuts every ten miles.', '🇮🇹', 'Mateo & Sofia', 'Milan, Italy', 'assets/tuktuk_adventure.png'],
            ['tea-ella', 'highlands', 'Ella Hills', 'fa-leaf', 'Highland Tea Morning', 'Woke up to early morning mist in the highlands. Drinking fresh hot black tea directly from the estate where it was grown is an experience I will never forget.', '🇯🇵', 'Hiroshi Sato', 'Kyoto, Japan', 'assets/local_tea_moment.png'],
            ['hoppers-kandy', 'culture', 'Kandy Kitchen', 'fa-utensils', 'Egg Hopper Feast', 'Tried egg hoppers with pol sambol on a banana leaf for breakfast. It was so spicy I cried tears of joy. Sri Lankan food is unmatched!', '🇨🇦', 'David Chen', 'Vancouver, Canada', 'assets/lankan_hoppers.png'],
            ['yala-leopard', 'coast', 'Yala Wilderness', 'fa-paw', 'Spotting the Wild Leopard', 'Lucked out on our very first Yala safari jeep run. We spotted a magnificent leopard resting on a rocky ledge. Truly a wild, beautiful memory.', '🇺🇸', 'The Henderson Family', 'New York, USA', 'assets/yala_leopard.png'],
            ['galle-lighthouse', 'coast', 'Galle Dutch Fort', 'fa-anchor', 'Sunset Rampart Walk', 'Walking along the Dutch Fort ramparts in Galle at sunset. The colonial architecture, ocean waves crashing, and local families playing cricket.', '🇫🇷', 'Claire & Pierre', 'Paris, France', 'assets/galle_lighthouse.png'],
            ['trinco-snorkel', 'coast', 'Trincomalee', 'fa-fish', 'Snorkeling Pigeon Island', 'Snorkeled off Pigeon Island in Trinco. We saw sea turtles, blacktip reef sharks, and stunning coral gardens. The water is crystal clear!', '🇦🇺', 'Liam & Sarah', 'Brisbane, Australia', 'assets/trinco_beach.png']
        ];
        $stmt = $pdo->prepare("INSERT INTO `moments` (`slug`, `category`, `tag`, `tag_icon`, `title`, `quote`, `user_avatar`, `user_name`, `user_location`, `image_path`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        foreach ($moments as $m) {
            $stmt->execute($m);
        }
    }

    // Seed default FAQs
    $faqCount = $pdo->query("SELECT COUNT(*) FROM `faqs`")->fetchColumn();
    if ($faqCount == 0) {
        $faqs = [
            ['General', 'What is the Sri Lankan head waggle?', 'The famous sideways head waggle is a unique cultural gesture in Sri Lanka. It does not mean "No". Instead, it generally means "Yes", "Okay", "I agree", "I understand", or "Sure". The meaning depends on the speed and context. A slow waggle with a smile represents warm agreement.'],
            ['Etiquette', 'What should I wear when visiting temples?', 'Respect is central to temple visits. Shoulders and knees must be fully covered. Avoid wearing hats or taking photos posing with your back to the Buddha statues (this is considered disrespectful). Shoes must be removed at temple gates. Morning or late afternoon visits are best to avoid walking on hot cobblestones.'],
            ['Dining', 'Is Sri Lankan food too spicy for foreign travelers?', 'It can be! Sri Lankan cuisine uses rich combinations of chili peppers and black pepper. Tourist hotels and restaurants automatically tone down the spice level to \'Tourist Mild\'. If you choose to dine at local roadside joints, prepare for real heat and keep a glass of coconut milk or curd close by to ease the fire.'],
            ['Season', 'When is the best time of year to visit?', 'Sri Lanka experiences two monsoon seasons. The southwest coast and hill country are dry and best from December to April. The east coast is sunny and best from May to September. This makes Sri Lanka a great holiday destination year-round.'],
            ['Visa', 'Do I need a visa to enter Sri Lanka?', 'Yes, most tourists require an Electronic Travel Authorization (ETA) to enter. You can apply easily online before departure. Ensure your passport is valid for at least six months beyond your stay.']
        ];
        $stmt = $pdo->prepare("INSERT INTO `faqs` (`category`, `question`, `answer`) VALUES (?, ?, ?)");
        foreach ($faqs as $f) {
            $stmt->execute($f);
        }
    }

    // Seed default Testimonials
    $testCount = $pdo->query("SELECT COUNT(*) FROM `testimonials`")->fetchColumn();
    if ($testCount == 0) {
        $testimonials = [
            ['Alex & Chloe', 'Adventure Travelers — Melbourne', '🇦🇺', 'Lost my hat to a Sigiriya monkey, ate curry that made me see the future, and had the absolute time of my life. 10/10 would do it again.', 5],
            ['The Stern Family', 'Family Vacation — Munich', '🇩🇪', 'We have traveled to over 60 countries, and Sri Lanka with Travodias ranks in our top three. The wildlife safaris, food, and driver Priya were world-class.', 5],
            ['Aline & Jean', 'Honeymoon Couple — Geneva', '🇨🇭', 'The train ride from Kandy to Ella was visual magic. The hotels selected by the agency were stunning. Highly professional service throughout.', 5],
            ['Niels & Freja', 'Luxury Tour — Copenhagen', '🇩🇰', 'Travodias planned our honeymoon down to the absolute finest details. The private AC car and knowledgeable chauffeur made traveling stress-free.', 5]
        ];
        $stmt = $pdo->prepare("INSERT INTO `testimonials` (`user_name`, `user_role`, `user_avatar`, `review_text`, `rating`) VALUES (?, ?, ?, ?, ?)");
        foreach ($testimonials as $t) {
            $stmt->execute($t);
        }
    }

    // Seed default Categories
    $catCount = $pdo->query("SELECT COUNT(*) FROM `categories`")->fetchColumn();
    if ($catCount == 0) {
        $defaultCats = [
            ['destination', 'heritage'],
            ['destination', 'highlands'],
            ['destination', 'beaches'],
            ['destination', 'safari'],
            ['package', 'Classic'],
            ['package', 'Heritage'],
            ['package', 'Adventure'],
            ['package', 'Wildlife'],
            ['package', 'Highlands'],
            ['package', 'Beaches'],
            ['moment', 'culture'],
            ['moment', 'highlands'],
            ['moment', 'coast'],
            ['moment', 'safari']
        ];
        $stmt = $pdo->prepare("INSERT INTO `categories` (`type`, `name`) VALUES (?, ?)");
        foreach ($defaultCats as $c) {
            $stmt->execute($c);
        }
    }
}
