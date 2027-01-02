<?php
/**
 * Travodias Tours — Tour Package Manager
 */

require_once __DIR__ . '/db.php';

// Handle Theme Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['theme_action'])) {
    $theme_action = $_POST['theme_action'];
    $name = trim($_POST['theme_name'] ?? '');
    
    if ($theme_action === 'add') {
        if (!empty($name)) {
            // Keep capitalisation format for themes (Classic, Heritage, etc.)
            $name_clean = ucfirst(preg_replace('/[^a-zA-Z0-9 ]/', '', $name));
            try {
                $stmt = $pdo->prepare("INSERT INTO `categories` (`type`, `name`) VALUES ('package', ?)");
                $stmt->execute([$name_clean]);
                $success = 'Theme added successfully';
            } catch (PDOException $e) {
                $error = 'Theme already exists';
            }
        }
    } elseif ($theme_action === 'rename') {
        $old_name = trim($_POST['old_theme_name'] ?? '');
        if (!empty($name) && !empty($old_name)) {
            $new_clean = ucfirst(preg_replace('/[^a-zA-Z0-9 ]/', '', $name));
            $pdo->beginTransaction();
            try {
                $stmt = $pdo->prepare("UPDATE `categories` SET `name` = ? WHERE `name` = ? AND `type` = 'package'");
                $stmt->execute([$new_clean, $old_name]);
                
                $stmt = $pdo->prepare("UPDATE `packages` SET `theme` = ? WHERE `theme` = ?");
                $stmt->execute([$new_clean, $old_name]);
                
                $pdo->commit();
                $success = 'Theme renamed successfully';
            } catch (PDOException $e) {
                $pdo->rollBack();
                $error = 'Error renaming theme: ';
            }
        }
    } elseif ($theme_action === 'delete') {
        if (!empty($name)) {
            $pdo->beginTransaction();
            try {
                $stmt = $pdo->prepare("DELETE FROM `categories` WHERE `name` = ? AND `type` = 'package'");
                $stmt->execute([$name]);
                
                $stmt = $pdo->prepare("UPDATE `packages` SET `theme` = 'Classic' WHERE `theme` = ?");
                $stmt->execute([$name]);
                
                $pdo->commit();
                $success = 'Theme deleted successfully';
            } catch (PDOException $e) {
                $pdo->rollBack();
                $error = 'Error deleting theme: ';
            }
        }
    }
}

$error = '';
$success = '';

// Handle Delete Package
if (isset($_POST['action']) && $_POST['action'] === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id) {
        $stmt = $pdo->prepare("DELETE FROM `packages` WHERE `id` = ?");
        $stmt->execute([$id]);
        $success = 'Tour package deleted successfully';
    }
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_action'])) {
    $action = $_POST['form_action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    $slug = strtolower(preg_replace('/[^a-zA-Z0-9-]/', '', $_POST['slug'] ?? ''));
    $title = trim($_POST['title'] ?? '');
    $tag = trim($_POST['tag'] ?? '');
    $tag_icon = trim($_POST['tag_icon'] ?? 'fa-star');
    $duration = (int)($_POST['duration'] ?? 1);
    $base_price = (int)($_POST['base_price'] ?? 0);
    $difficulty = trim($_POST['difficulty'] ?? 'Moderate');
    
    // Process theme selection
    $theme = trim($_POST['theme_select'] ?? '');
    if ($theme === '__NEW__') {
        $theme_custom = trim($_POST['theme_custom'] ?? '');
        if (!empty($theme_custom)) {
            // Keep capitalisation format for themes (Classic, Heritage, etc.)
            $theme = ucfirst(preg_replace('/[^a-zA-Z0-9 ]/', '', $theme_custom));
            // Automatically register new theme in database
            try {
                $theme_stmt = $pdo->prepare("INSERT INTO `categories` (`type`, `name`) VALUES ('package', ?)");
                $theme_stmt->execute([$theme]);
            } catch (PDOException $ex) {
                // Ignore duplicates
            }
        }
    }
    if (empty($theme)) {
        $theme = 'Classic';
    }
    
    $description = trim($_POST['description'] ?? '');
    
    // Parse Route: Comma-separated -> JSON
    $route_raw = $_POST['route'] ?? '';
    $route_arr = array_filter(array_map('trim', explode(',', $route_raw)));
    $route_json = json_encode(array_values($route_arr));
    
    // Parse Inclusions: Newline-separated -> JSON
    $inc_raw = $_POST['inclusions'] ?? '';
    $inc_arr = array_filter(array_map('trim', explode("\n", $inc_raw)));
    $inc_json = json_encode(array_values($inc_arr));
    
    // Parse Activities: Name:Price newline-separated -> JSON
    $act_raw = $_POST['activities'] ?? '';
    $act_arr = [];
    $act_lines = explode("\n", $act_raw);
    foreach ($act_lines as $line) {
        $line = trim($line);
        if (empty($line)) continue;
        $parts = explode(':', $line);
        if (count($parts) >= 2) {
            $name = trim($parts[0]);
            $price = (int)trim($parts[1]);
            $act_id = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $name));
            $act_arr[] = [
                'id' => $act_id,
                'name' => $name,
                'price' => $price
            ];
        }
    }
    $activities_json = json_encode($act_arr);
    
    // Itinerary JSON (submitted as serialized string from frontend JS)
    $itinerary_json = $_POST['itinerary'] ?? '[]';
    
    if (empty($slug) || empty($title) || empty($description) || $base_price <= 0) {
        $error = 'Please fill in all required fields and set a valid price';
    } else {
        if ($action === 'add') {
            // Check unique slug
            $check = $pdo->prepare("SELECT COUNT(*) FROM `packages` WHERE `slug` = ?");
            $check->execute([$slug]);
            if ($check->fetchColumn() > 0) {
                $error = 'A tour package with this slug already exists';
            } else {
                $stmt = $pdo->prepare("INSERT INTO `packages` 
                    (`slug`, `title`, `tag`, `tag_icon`, `duration`, `base_price`, `difficulty`, `theme`, `description`, `route`, `itinerary`, `inclusions`, `activities`) 
                    VALUES (:slug, :title, :tag, :tag_icon, :duration, :base_price, :difficulty, :theme, :description, :route, :itinerary, :inclusions, :activities)");
                $stmt->execute([
                    'slug' => $slug,
                    'title' => $title,
                    'tag' => $tag,
                    'tag_icon' => $tag_icon,
                    'duration' => $duration,
                    'base_price' => $base_price,
                    'difficulty' => $difficulty,
                    'theme' => $theme,
                    'description' => $description,
                    'route' => $route_json,
                    'itinerary' => $itinerary_json,
                    'inclusions' => $inc_json,
                    'activities' => $activities_json
                ]);
                $success = 'Tour package added successfully';
            }
        } elseif ($action === 'edit' && $id) {
            // Check unique slug
            $check = $pdo->prepare("SELECT COUNT(*) FROM `packages` WHERE `slug` = ? AND `id` != ?");
            $check->execute([$slug, $id]);
            if ($check->fetchColumn() > 0) {
                $error = 'A tour package with this slug already exists';
            } else {
                $stmt = $pdo->prepare("UPDATE `packages` SET 
                    `slug` = :slug, `title` = :title, `tag` = :tag, `tag_icon` = :tag_icon, `duration` = :duration, `base_price` = :base_price, 
                    `difficulty` = :difficulty, `theme` = :theme, `description` = :description, `route` = :route, `itinerary` = :itinerary, 
                    `inclusions` = :inclusions, `activities` = :activities 
                    WHERE `id` = :id");
                $stmt->execute([
                    'slug' => $slug,
                    'title' => $title,
                    'tag' => $tag,
                    'tag_icon' => $tag_icon,
                    'duration' => $duration,
                    'base_price' => $base_price,
                    'difficulty' => $difficulty,
                    'theme' => $theme,
                    'description' => $description,
                    'route' => $route_json,
                    'itinerary' => $itinerary_json,
                    'inclusions' => $inc_json,
                    'activities' => $activities_json,
                    'id' => $id
                ]);
                $success = 'Tour package updated successfully';
            }
        }
    }
}

// Fetch all packages
$packages = $pdo->query("SELECT * FROM `packages` ORDER BY `id` ASC")->fetchAll();

// Fetch distinct themes/vibes from categories table
$themes = $pdo->query("SELECT DISTINCT `name` FROM `categories` WHERE `type` = 'package' ORDER BY `name` ASC")->fetchAll(PDO::FETCH_COLUMN);
if (empty($themes)) {
    $themes = ['Classic', 'Heritage', 'Adventure', 'Wildlife', 'Highlands', 'Beaches'];
}

require_once __DIR__ . '/header.php';
?>

<div class="admin-header">
  <div class="admin-title-wrap">
    <h1>Tour Packages</h1>
    <p>Configure dynamic travel itineraries, prices, features, and activities.</p>
  </div>
  <button class="btn btn-gold" onclick="showAddForm()"><i class="fa-solid fa-plus"></i> Create Package</button>
</div>

<?php if (!empty($error)): ?>
  <div class="login-alert" style="margin-bottom: 20px;">
    <i class="fa-solid fa-circle-exclamation"></i> <?php echo htmlspecialchars($error); ?>
  </div>
<?php endif; ?>

<?php if (!empty($success)): ?>
  <div class="badge badge-closed" style="display: block; padding: 15px; margin-bottom: 20px; text-align: center; border-radius: 8px;">
    <i class="fa-solid fa-circle-check"></i> <?php echo htmlspecialchars($success); ?>
  </div>
<?php endif; ?>

<!-- Form Card (Hidden by Default) -->
<div class="admin-card" id="form-card" style="display: none;">
  <div class="card-header-row" style="margin-bottom: 20px;">
    <h2 class="card-title" id="form-title">Create Tour Package</h2>
    <button class="modal-close" onclick="hideForm()"><i class="fa-solid fa-xmark"></i></button>
  </div>
  
  <form action="packages.php" method="POST" id="pkg-form" class="form-grid" onsubmit="serializeItinerary()"><?= csrfField() ?>
    <input type="hidden" name="form_action" id="form_action" value="add">
    <input type="hidden" name="id" id="pkg_id" value="">
    <input type="hidden" name="itinerary" id="itinerary_json" value="[]">
    
    <div class="form-group">
      <label for="title">Package Name *</label>
      <input type="text" name="title" id="pkg_title" class="form-control" placeholder="e.g. Cultural Triangle Tour" required oninput="generateSlug(this.value)">
    </div>
    
    <div class="form-group">
      <label for="slug">Slug (Unique identifier) *</label>
      <input type="text" name="slug" id="pkg_slug" class="form-control" placeholder="e.g. culture" required>
    </div>
    
    <div class="form-group">
      <label for="tag">Brief Tag *</label>
      <input type="text" name="tag" id="pkg_tag" class="form-control" placeholder="e.g. Heritage Loop" required>
    </div>
    
    <div class="form-group">
      <label for="tag_icon">Tag FontAwesome Icon Class *</label>
      <input type="text" name="tag_icon" id="pkg_tag_icon" class="form-control icon-picker" placeholder="e.g. fa-gopuram" value="fa-star" required>
    </div>
    
    <div class="form-group">
      <label for="duration">Duration (Days) *</label>
      <input type="number" name="duration" id="pkg_duration" class="form-control" min="1" max="30" value="5" required>
    </div>
    
    <div class="form-group">
      <label for="base_price">Base Price ($) *</label>
      <input type="number" name="base_price" id="pkg_base_price" class="form-control" min="1" value="699" required>
    </div>
    
    <div class="form-group">
      <label for="difficulty">Difficulty Level *</label>
      <select name="difficulty" id="pkg_difficulty" class="form-control" required>
        <option value="Relaxed">Relaxed</option>
        <option value="Moderate">Moderate</option>
        <option value="Active">Active</option>
      </select>
    </div>
    
    <div class="form-group">
      <label for="pkg_theme_select">Theme/Vibe *</label>
      <select name="theme_select" id="pkg_theme_select" class="form-control" required onchange="handleThemeSelectChange(this.value)">
        <option value="" disabled selected>-- Select a Theme --</option>
        <?php foreach ($themes as $t): ?>
          <option value="<?php echo htmlspecialchars($t); ?>"><?php echo htmlspecialchars($t); ?></option>
        <?php endforeach; ?>
        <option value="__NEW__" style="color: var(--gold); font-weight: 600;">[ + Add Custom Theme ]</option>
      </select>
    </div>
    
    <div class="form-group" id="new_theme_wrapper" style="display: none;">
      <label for="pkg_theme_custom">Custom Theme Name *</label>
      <input type="text" name="theme_custom" id="pkg_theme_custom" class="form-control" placeholder="e.g. Eco-Tourism">
    </div>
    
    <div class="form-group-full">
      <label for="description">Short Description *</label>
      <textarea name="description" id="pkg_description" class="form-control" placeholder="Brief outline of the package vibe and main sights..." required></textarea>
    </div>
    
    <div class="form-group-full">
      <label for="route">Travel Route (Comma-separated cities) *</label>
      <input type="text" name="route" id="pkg_route" class="form-control" placeholder="e.g. Colombo, Sigiriya, Kandy, Colombo" required>
    </div>
    
    <div class="form-group-full">
      <label for="inclusions">Package Inclusions (One per line) *</label>
      <textarea name="inclusions" id="pkg_inclusions" class="form-control" placeholder="Private AC Chauffeur Car&#10;Driver Guide stays + breakfasts&#10;Sightseeing entry tickets" required></textarea>
    </div>
    
    <div class="form-group-full">
      <label for="activities">Optional Excursions (Format: 'Activity Name:Price' - One per line)</label>
      <textarea name="activities" id="pkg_activities" class="form-control" placeholder="Sigiriya Rock Entry Ticket:36&#10;Minneriya Elephant Safari:65&#10;Polonnaruwa Cycling Tour:25"></textarea>
    </div>
    
    <!-- Itinerary Section Builder -->
    <div class="form-group-full" style="border-top: 1px solid var(--border-light); padding-top: 20px;">
      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
        <label style="font-size: 1.1rem; font-weight: 600; color: var(--gold);">Day-by-Day Itinerary Timeline</label>
        <button type="button" class="btn btn-outline" onclick="addItineraryDay()"><i class="fa-solid fa-plus"></i> Add Day</button>
      </div>
      
      <div id="itinerary-days-container" style="display: flex; flex-direction: column; gap: 15px;">
        <!-- Day boxes added dynamically via JS -->
      </div>
    </div>
    
    <div class="form-group-full" style="flex-direction: row; justify-content: flex-end; gap: 15px; margin-top: 20px; border-top: 1px solid var(--border-light); padding-top: 20px;">
      <button type="button" class="btn btn-outline" onclick="hideForm()">Cancel</button>
      <button type="submit" class="btn btn-gold">Save Package</button>
    </div>
  </form>
</div>

<!-- Listing Grid -->
<div class="admin-card">
  <div class="table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Package / Tag</th>
          <th>Vibe & Difficulty</th>
          <th>Duration</th>
          <th>Base Price</th>
          <th>Route Map</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($packages as $pkg): 
          $route_decoded = json_decode($pkg['route'], true) ?? [];
          $route_str = implode(' &rarr; ', $route_decoded);
        ?>
          <tr>
            <td>
              <div style="font-weight: 600;"><?php echo htmlspecialchars($pkg['title']); ?></div>
              <div style="font-size: 0.75rem; color: var(--gold);"><i class="fa-solid <?php echo htmlspecialchars($pkg['tag_icon']); ?>"></i> <?php echo htmlspecialchars($pkg['tag']); ?></div>
            </td>
            <td>
              <div style="font-weight: 500;"><?php echo htmlspecialchars($pkg['theme']); ?> Theme</div>
              <div style="font-size: 0.8rem; color: var(--text-muted);"><?php echo htmlspecialchars($pkg['difficulty']); ?> activity</div>
            </td>
            <td><strong><?php echo htmlspecialchars($pkg['duration']); ?> Days</strong></td>
            <td><strong style="color: var(--color-closed); font-size: 1.1rem;">$<?php echo htmlspecialchars(number_format($pkg['base_price'])); ?></strong></td>
            <td style="font-size: 0.82rem; color: var(--text-secondary); max-width: 250px;"><?php echo $route_str; ?></td>
            <td>
              <div class="btn-group">
                <button class="btn btn-outline" style="padding: 6px 12px; font-size: 0.8rem;" 
                        onclick="showEditForm(<?php echo htmlspecialchars(json_encode($pkg), ENT_QUOTES, 'UTF-8'); ?>)">
                  <i class="fa-solid fa-pen-to-square"></i> Edit
                </button>
                <form method="POST" action="packages.php" style="display:inline"><?= csrfField() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$pkg['id'] ?>"><button type="submit" aria-label="Delete" class="btn btn-danger" style="padding: 6px 10px;" 
                   onclick="return confirm('Are you sure you want to delete this package?')">
                  <i class="fa-solid fa-trash-can"></i>
                </button></form>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Theme Management Section -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-top: 30px; margin-bottom: 20px;">
  
  <!-- Themes List Card -->
  <div class="admin-card">
    <h2 class="card-title" style="margin-bottom: 15px;"><i class="fa-solid fa-tags" style="color: var(--gold);"></i> Manage Package Themes</h2>
    <p class="card-subtitle" style="margin-bottom: 20px;">Add new themes or rename/delete existing ones. Renaming a theme updates all matching packages instantly.</p>
    
    <div class="table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Theme/Vibe Name</th>
            <th style="text-align: right;">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($themes as $t): ?>
            <tr>
              <td><strong><?php echo htmlspecialchars($t); ?> Theme</strong></td>
              <td style="text-align: right;">
                <div class="btn-group" style="justify-content: flex-end;">
                  <button type="button" class="btn btn-outline" style="padding: 4px 8px; font-size: 0.75rem;" 
                          onclick="renameTheme('<?php echo htmlspecialchars($t); ?>')">
                    <i class="fa-solid fa-pen-to-square"></i> Rename
                  </button>
                  <?php if ($t !== 'Classic'): ?>
                    <form action="packages.php" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this theme? All packages using this theme will be reset to \'Classic\'.')"><?= csrfField() ?>
                      <input type="hidden" name="theme_action" value="delete">
                      <input type="hidden" name="theme_name" value="<?php echo htmlspecialchars($t); ?>">
                      <button type="submit" class="btn btn-danger" style="padding: 4px 6px;" title="Delete Theme">
                        <i class="fa-solid fa-trash-can"></i>
                      </button>
                    </form>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Add Theme Form Card -->
  <div class="admin-card">
    <h2 class="card-title" style="margin-bottom: 15px;"><i class="fa-solid fa-plus-circle" style="color: var(--gold);"></i> Create Theme</h2>
    <p class="card-subtitle" style="margin-bottom: 20px;">Define a new custom theme/vibe for tour packages.</p>
    
    <form action="packages.php" method="POST" style="display: flex; flex-direction: column; gap: 15px;"><?= csrfField() ?>
      <input type="hidden" name="theme_action" value="add">
      <div class="form-group-full">
        <label>Theme Name *</label>
        <input type="text" name="theme_name" class="form-control" placeholder="e.g. Eco-Tourism" required>
      </div>
      <button type="submit" class="btn btn-gold" style="align-self: flex-start; margin-top: 10px;">
        <i class="fa-solid fa-plus"></i> Save Theme
      </button>
    </form>
  </div>
</div>

<script>
let itineraryDays = [];

function showAddForm() {
  document.getElementById('form-title').textContent = 'Create Tour Package';
  document.getElementById('form_action').value = 'add';
  document.getElementById('pkg_id').value = '';
  document.getElementById('itinerary_json').value = '[]';
  
  // Clear inputs
  document.getElementById('pkg_title').value = '';
  document.getElementById('pkg_slug').value = '';
  document.getElementById('pkg_tag').value = '';
  document.getElementById('pkg_tag_icon').value = 'fa-star';
  document.getElementById('pkg_duration').value = '5';
  document.getElementById('pkg_base_price').value = '699';
  document.getElementById('pkg_difficulty').value = 'Moderate';
  
  // Reset Theme Dropdown
  document.getElementById('pkg_theme_select').value = '';
  handleThemeSelectChange('');
  
  document.getElementById('pkg_description').value = '';
  document.getElementById('pkg_route').value = '';
  document.getElementById('pkg_inclusions').value = '';
  document.getElementById('pkg_activities').value = '';
  
  // Clear Itinerary days
  itineraryDays = [];
  renderItineraryDays();
  
  const card = document.getElementById('form-card');
  card.style.display = 'block';
  card.scrollIntoView({ behavior: 'smooth' });
}

function showEditForm(pkg) {
  document.getElementById('form-title').textContent = 'Edit Tour Package: ' + pkg.title;
  document.getElementById('form_action').value = 'edit';
  document.getElementById('pkg_id').value = pkg.id;
  document.getElementById('itinerary_json').value = pkg.itinerary;
  
  // Fill inputs
  document.getElementById('pkg_title').value = pkg.title;
  document.getElementById('pkg_slug').value = pkg.slug;
  document.getElementById('pkg_tag').value = pkg.tag;
  document.getElementById('pkg_tag_icon').value = pkg.tag_icon;
  document.getElementById('pkg_duration').value = pkg.duration;
  document.getElementById('pkg_base_price').value = pkg.base_price;
  document.getElementById('pkg_difficulty').value = pkg.difficulty;
  
  // Fill Theme Dropdown
  const select = document.getElementById('pkg_theme_select');
  let optionExists = false;
  for (let i = 0; i < select.options.length; i++) {
    if (select.options[i].value === pkg.theme) {
      optionExists = true;
      break;
    }
  }
  if (optionExists) {
    select.value = pkg.theme;
    handleThemeSelectChange(pkg.theme);
  } else {
    select.value = '__NEW__';
    handleThemeSelectChange('__NEW__');
    document.getElementById('pkg_theme_custom').value = pkg.theme;
  }
  
  document.getElementById('pkg_description').value = pkg.description;
  
  // Fill route (JSON -> comma separated)
  const routeArr = JSON.parse(pkg.route || '[]');
  document.getElementById('pkg_route').value = routeArr.join(', ');
  
  // Fill inclusions (JSON -> newline separated)
  const incArr = JSON.parse(pkg.inclusions || '[]');
  document.getElementById('pkg_inclusions').value = incArr.join('\n');
  
  // Fill activities (JSON objects -> newline separated Name:Price)
  const actArr = JSON.parse(pkg.activities || '[]');
  const actLines = actArr.map(a => `${a.name}:${a.price}`);
  document.getElementById('pkg_activities').value = actLines.join('\n');
  
  // Fill itinerary
  itineraryDays = JSON.parse(pkg.itinerary || '[]');
  renderItineraryDays();
  
  const card = document.getElementById('form-card');
  card.style.display = 'block';
  card.scrollIntoView({ behavior: 'smooth' });
}

function hideForm() {
  document.getElementById('form-card').style.display = 'none';
}

function generateSlug(text) {
  if (document.getElementById('form_action').value === 'edit') return;
  const slug = text
    .toString()
    .toLowerCase()
    .normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '')
    .replace(/\s+/g, '-')
    .replace(/[^\w\-]+/g, '')
    .replace(/\-\-+/g, '-')
    .replace(/^-+/, '')
    .replace(/-+$/, '');
  document.getElementById('pkg_slug').value = slug;
}

function handleThemeSelectChange(val) {
  const wrap = document.getElementById('new_theme_wrapper');
  const input = document.getElementById('pkg_theme_custom');
  if (val === '__NEW__') {
    wrap.style.display = 'block';
    input.required = true;
    input.focus();
  } else {
    wrap.style.display = 'none';
    input.required = false;
    input.value = '';
  }
}

// Itinerary Dynamic Controls
function addItineraryDay() {
  const nextDayNum = itineraryDays.length + 1;
  itineraryDays.push({
    day: nextDayNum,
    title: `Day ${nextDayNum} Excursion`,
    content: ''
  });
  renderItineraryDays();
}

function removeItineraryDay(index) {
  itineraryDays.splice(index, 1);
  // Re-index remaining days
  itineraryDays.forEach((d, idx) => {
    d.day = idx + 1;
  });
  renderItineraryDays();
}

function updateDayField(index, field, value) {
  itineraryDays[index][field] = value;
}

function renderItineraryDays() {
  const container = document.getElementById('itinerary-days-container');
  container.innerHTML = '';
  
  if (itineraryDays.length === 0) {
    container.innerHTML = `<div style="text-align: center; color: var(--text-muted); font-size: 0.9rem; padding: 20px; border: 1px dashed var(--border-light); border-radius: 8px;">No days added yet. Click "Add Day" above to populate the timeline.</div>`;
    return;
  }
  
  itineraryDays.forEach((d, idx) => {
    const box = document.createElement('div');
    box.className = 'itinerary-day-box';
    box.innerHTML = `
      <button type="button" class="remove-day-btn" onclick="removeItineraryDay(${idx})"><i class="fa-solid fa-trash-can"></i> Delete Day ${d.day}</button>
      <div style="font-weight: 600; color: var(--gold); font-size: 1rem; margin-bottom: 5px;">Day ${d.day} Settings</div>
      <div class="form-group">
        <label>Day Title</label>
        <input type="text" class="form-control" value="${d.title.replace(/"/g, '&quot;')}" placeholder="e.g. Hiking peaks in Ella" oninput="updateDayField(${idx}, 'title', this.value)">
      </div>
      <div class="form-group" style="margin-top: 10px;">
        <label>Day Activity Description</label>
        <textarea class="form-control" placeholder="Detail what the client does on this day..." oninput="updateDayField(${idx}, 'content', this.value)">${d.content}</textarea>
      </div>
    `;
    container.appendChild(box);
  });
}

function serializeItinerary() {
  document.getElementById('itinerary_json').value = JSON.stringify(itineraryDays);
}

function renameTheme(oldName) {
  const newName = prompt("Enter a new name for package theme '" + oldName + "':", oldName);
  if (newName && newName.trim() !== "" && newName.trim().toLowerCase() !== oldName.toLowerCase()) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'packages.php';
    
    const actionInput = document.createElement('input');
    actionInput.type = 'hidden';
    actionInput.name = 'theme_action';
    actionInput.value = 'rename';
    form.appendChild(actionInput);
    
    const oldInput = document.createElement('input');
    oldInput.type = 'hidden';
    oldInput.name = 'old_theme_name';
    oldInput.value = oldName;
    form.appendChild(oldInput);
    
    const newInput = document.createElement('input');
    newInput.type = 'hidden';
    newInput.name = 'theme_name';
    newInput.value = newName.trim();
    form.appendChild(newInput);
    
    document.body.appendChild(form);
    form.submit();
  }
}
</script>

<?php
require_once __DIR__ . '/footer.php';
?>
