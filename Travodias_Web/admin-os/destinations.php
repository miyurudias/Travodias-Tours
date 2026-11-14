<?php
/**
 * Travodias Tours — Destination Manager
 */

require_once __DIR__ . '/db.php';

// Handle Category Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['category_action'])) {
    $cat_action = $_POST['category_action'];
    $name = trim($_POST['category_name'] ?? '');
    
    if ($cat_action === 'add') {
        if (!empty($name)) {
            $name_slug = strtolower(preg_replace('/[^a-zA-Z0-9-]/', '', $name));
            try {
                $stmt = $pdo->prepare("INSERT INTO `categories` (`type`, `name`) VALUES ('destination', ?)");
                $stmt->execute([$name_slug]);
                $success = 'Category added successfully';
            } catch (PDOException $e) {
                $error = 'Category already exists';
            }
        }
    } elseif ($cat_action === 'rename') {
        $old_name = trim($_POST['old_category_name'] ?? '');
        if (!empty($name) && !empty($old_name)) {
            $new_slug = strtolower(preg_replace('/[^a-zA-Z0-9-]/', '', $name));
            $pdo->beginTransaction();
            try {
                $stmt = $pdo->prepare("UPDATE `categories` SET `name` = ? WHERE `name` = ? AND `type` = 'destination'");
                $stmt->execute([$new_slug, $old_name]);
                
                $stmt = $pdo->prepare("UPDATE `destinations` SET `category` = ? WHERE `category` = ?");
                $stmt->execute([$new_slug, $old_name]);
                
                $pdo->commit();
                $success = 'Category renamed successfully';
            } catch (PDOException $e) {
                $pdo->rollBack();
                $error = 'Error renaming category: ' . $e->getMessage();
            }
        }
    } elseif ($cat_action === 'delete') {
        if (!empty($name)) {
            $pdo->beginTransaction();
            try {
                $stmt = $pdo->prepare("DELETE FROM `categories` WHERE `name` = ? AND `type` = 'destination'");
                $stmt->execute([$name]);
                
                $stmt = $pdo->prepare("UPDATE `destinations` SET `category` = 'general' WHERE `category` = ?");
                $stmt->execute([$name]);
                
                $pdo->commit();
                $success = 'Category deleted successfully';
            } catch (PDOException $e) {
                $pdo->rollBack();
                $error = 'Error deleting category: ' . $e->getMessage();
            }
        }
    }
}

$error = '';
$success = '';

// Handle Delete Destination
if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id) {
        // Find image path to delete it
        $stmt = $pdo->prepare("SELECT `image_path` FROM `destinations` WHERE `id` = ?");
        $stmt->execute([$id]);
        $image = $stmt->fetchColumn();
        
        if ($image && file_exists(__DIR__ . '/../' . $image)) {
            // Keep assets standard images safe, only delete custom ones if needed
            if (strpos($image, 'assets/sigiriya_rock.png') === false && 
                strpos($image, 'assets/kandy_temple.png') === false &&
                strpos($image, 'assets/ella_train.png') === false &&
                strpos($image, 'assets/galle_fort.png') === false &&
                strpos($image, 'assets/yala_safari.png') === false &&
                strpos($image, 'assets/trinco_beach.png') === false &&
                strpos($image, 'assets/colombo_city.png') === false &&
                strpos($image, 'assets/jaffna_fort.png') === false) {
                unlink(__DIR__ . '/../' . $image);
            }
        }
        
        $stmt = $pdo->prepare("DELETE FROM `destinations` WHERE `id` = ?");
        $stmt->execute([$id]);
        $success = 'Destination deleted successfully';
    }
}

// Handle Add/Edit Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['form_action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    $slug = strtolower(preg_replace('/[^a-zA-Z0-9-]/', '', $_POST['slug'] ?? ''));
    $title = trim($_POST['title'] ?? '');
    
    // Process category selection
    $category = trim($_POST['category_select'] ?? '');
    if ($category === '__NEW__') {
        $category_custom = trim($_POST['category_custom'] ?? '');
        if (!empty($category_custom)) {
            $category = strtolower(preg_replace('/[^a-zA-Z0-9-]/', '', $category_custom));
            // Automatically register new category in database
            try {
                $cat_stmt = $pdo->prepare("INSERT INTO `categories` (`type`, `name`) VALUES ('destination', ?)");
                $cat_stmt->execute([$category]);
            } catch (PDOException $ex) {
                // Ignore duplicates
            }
        }
    }
    
    $region = trim($_POST['region'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $handbook_title = trim($_POST['handbook_title'] ?? '');
    $handbook_content = trim($_POST['handbook_content'] ?? '');
    
    if (empty($slug) || empty($title) || empty($category) || empty($region) || empty($description)) {
        $error = 'Please fill in all required fields';
    } else {
        // Handle Image Upload
        $image_path = $_POST['existing_image'] ?? '';
        
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['image']['tmp_name'];
            $fileName = $_FILES['image']['name'];
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
            if (in_array($fileExtension, $allowedExtensions)) {
                // Name file based on slug to keep assets folder clean
                $newFileName = $slug . '.' . $fileExtension;
                $uploadFileDir = __DIR__ . '/../assets/';
                
                // Ensure assets directory exists
                if (!is_dir($uploadFileDir)) {
                    mkdir($uploadFileDir, 0755, true);
                }
                
                $dest_path = $uploadFileDir . $newFileName;
                if (move_uploaded_file($fileTmpPath, $dest_path)) {
                    $image_path = 'assets/' . $newFileName;
                } else {
                    $error = 'Failed to move uploaded file to assets folder';
                }
            } else {
                $error = 'Invalid image file format. Allowed formats: JPG, JPEG, PNG, WEBP';
            }
        }
        
        if (empty($error)) {
            if ($action === 'add') {
                // Check if slug already exists
                $check = $pdo->prepare("SELECT COUNT(*) FROM `destinations` WHERE `slug` = ?");
                $check->execute([$slug]);
                if ($check->fetchColumn() > 0) {
                    $error = 'A destination with this slug already exists';
                } else {
                    // Use default image if none uploaded
                    if (empty($image_path)) {
                        $image_path = 'assets/sigiriya_rock.png';
                    }
                    
                    $stmt = $pdo->prepare("INSERT INTO `destinations` 
                        (`slug`, `category`, `region`, `title`, `description`, `handbook_title`, `handbook_content`, `image_path`) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$slug, $category, $region, $title, $description, $handbook_title, $handbook_content, $image_path]);
                    $success = 'Destination added successfully';
                }
            } elseif ($action === 'edit' && $id) {
                // Check if slug is taken by another entry
                $check = $pdo->prepare("SELECT COUNT(*) FROM `destinations` WHERE `slug` = ? AND `id` != ?");
                $check->execute([$slug, $id]);
                if ($check->fetchColumn() > 0) {
                    $error = 'A destination with this slug already exists';
                } else {
                    $stmt = $pdo->prepare("UPDATE `destinations` SET 
                        `slug` = ?, `category` = ?, `region` = ?, `title` = ?, `description` = ?, `handbook_title` = ?, `handbook_content` = ?, `image_path` = ? 
                        WHERE `id` = ?");
                    $stmt->execute([$slug, $category, $region, $title, $description, $handbook_title, $handbook_content, $image_path, $id]);
                    $success = 'Destination updated successfully';
                }
            }
        }
    }
}

// Fetch all destinations
$destinations = $pdo->query("SELECT * FROM `destinations` ORDER BY `id` ASC")->fetchAll();

// Fetch distinct categories from categories table
$categories = $pdo->query("SELECT DISTINCT `name` FROM `categories` WHERE `type` = 'destination' ORDER BY `name` ASC")->fetchAll(PDO::FETCH_COLUMN);
if (empty($categories)) {
    $categories = ['heritage', 'highlands', 'beaches', 'safari'];
}

require_once __DIR__ . '/header.php';
?>

<div class="admin-header">
  <div class="admin-title-wrap">
    <h1>Manage Destinations</h1>
    <p>Add, edit, or remove Sri Lankan travel locations featured on the Destinations page.</p>
  </div>
  <button class="btn btn-gold" onclick="showAddForm()"><i class="fa-solid fa-plus"></i> Add Destination</button>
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

<!-- Form Section (Hidden by Default) -->
<div class="admin-card" id="form-card" style="display: none;">
  <div class="card-header-row" style="margin-bottom: 20px;">
    <h2 class="card-title" id="form-title">Add New Destination</h2>
    <button class="modal-close" onclick="hideForm()"><i class="fa-solid fa-xmark"></i></button>
  </div>
  
  <form action="destinations.php" method="POST" enctype="multipart/form-data" class="form-grid">
    <input type="hidden" name="form_action" id="form_action" value="add">
    <input type="hidden" name="id" id="dest_id" value="">
    <input type="hidden" name="existing_image" id="dest_existing_image" value="">
    
    <div class="form-group">
      <label for="title">Destination Title *</label>
      <input type="text" name="title" id="dest_title" class="form-control" placeholder="e.g. Sigiriya Lion Rock" required oninput="generateSlug(this.value)">
    </div>
    
    <div class="form-group">
      <label for="slug">Slug (URL identifier) *</label>
      <input type="text" name="slug" id="dest_slug" class="form-control" placeholder="e.g. sigiriya" required>
    </div>
    
    <div class="form-group">
      <label for="dest_category_select">Category *</label>
      <select name="category_select" id="dest_category_select" class="form-control" required onchange="handleCategorySelectChange(this.value)">
        <option value="" disabled selected>-- Select a Category --</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?php echo htmlspecialchars($cat); ?>"><?php echo htmlspecialchars(ucfirst($cat)); ?></option>
        <?php endforeach; ?>
        <option value="__NEW__" style="color: var(--gold); font-weight: 600;">[ + Add Custom Category ]</option>
      </select>
    </div>
    
    <div class="form-group" id="new_category_wrapper" style="display: none;">
      <label for="dest_category_custom">Custom Category Name *</label>
      <input type="text" name="category_custom" id="dest_category_custom" class="form-control" placeholder="e.g. wildlife-trails">
    </div>
    
    <div class="form-group">
      <label for="region">Region *</label>
      <input type="text" name="region" id="dest_region" class="form-control" placeholder="e.g. Cultural Triangle" required>
    </div>
    
    <div class="form-group-full">
      <label for="description">Detailed Description *</label>
      <textarea name="description" id="dest_description" class="form-control" placeholder="Enter description text..." required></textarea>
    </div>
    
    <div class="form-group">
      <label for="handbook_title">Handbook Note Title</label>
      <input type="text" name="handbook_title" id="dest_handbook_title" class="form-control" placeholder="e.g. Monkey Warning">
    </div>
    
    <div class="form-group">
      <label for="handbook_content">Handbook Note Content</label>
      <input type="text" name="handbook_content" id="dest_handbook_content" class="form-control" placeholder="Note description details...">
    </div>
    
    <div class="form-group-full">
      <label for="image">Destination Image (Allowed formats: JPG, PNG, WEBP)</label>
      <input type="file" name="image" id="dest_image" class="form-control">
      <div id="image-preview-wrap" style="display: none; margin-top: 10px;">
        <p style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 5px;">Current Image:</p>
        <img id="image-preview" src="" alt="Preview" style="max-height: 100px; border-radius: 8px; border: 1px solid var(--border-light);">
      </div>
    </div>
    
    <div class="form-group-full" style="flex-direction: row; justify-content: flex-end; gap: 15px; margin-top: 20px;">
      <button type="button" class="btn btn-outline" onclick="hideForm()">Cancel</button>
      <button type="submit" class="btn btn-gold">Save Destination</button>
    </div>
  </form>
</div>

<!-- Listing Table -->
<div class="admin-card">
  <div class="table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Thumbnail</th>
          <th>Title / Slug</th>
          <th>Category</th>
          <th>Region</th>
          <th>Handbook Note</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($destinations as $dest): ?>
          <tr>
            <td>
              <img src="../<?php echo htmlspecialchars($dest['image_path']); ?>" class="img-thumb" alt="">
            </td>
            <td>
              <div style="font-weight: 600;"><?php echo htmlspecialchars($dest['title']); ?></div>
              <div style="font-size: 0.75rem; color: var(--text-muted);">Slug: <?php echo htmlspecialchars($dest['slug']); ?></div>
            </td>
            <td style="text-transform: capitalize;"><?php echo htmlspecialchars($dest['category']); ?></td>
            <td><?php echo htmlspecialchars($dest['region']); ?></td>
            <td>
              <?php if (!empty($dest['handbook_title'])): ?>
                <strong><?php echo htmlspecialchars($dest['handbook_title']); ?></strong>: 
                <span style="font-size: 0.8rem; color: var(--text-muted);"><?php echo htmlspecialchars(substr($dest['handbook_content'], 0, 50)) . '...'; ?></span>
              <?php else: ?>
                <em style="color: var(--text-muted);">None</em>
              <?php endif; ?>
            </td>
            <td>
              <div class="btn-group">
                <button class="btn btn-outline" style="padding: 6px 12px; font-size: 0.8rem;" 
                        onclick="showEditForm(<?php echo htmlspecialchars(json_encode($dest), ENT_QUOTES, 'UTF-8'); ?>)">
                  <i class="fa-solid fa-pen-to-square"></i> Edit
                </button>
                <a href="destinations.php?action=delete&id=<?php echo $dest['id']; ?>" class="btn btn-danger" style="padding: 6px 10px;" 
                   onclick="return confirm('Are you sure you want to delete this destination? The image file will also be deleted.')">
                  <i class="fa-solid fa-trash-can"></i>
                </a>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Category Management Section -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-top: 30px; margin-bottom: 20px;">
  
  <!-- Categories List Card -->
  <div class="admin-card">
    <h2 class="card-title" style="margin-bottom: 15px;"><i class="fa-solid fa-tags" style="color: var(--gold);"></i> Manage Destination Categories</h2>
    <p class="card-subtitle" style="margin-bottom: 20px;">Add new categories or rename/delete existing ones. Renaming a category updates all matching destinations instantly.</p>
    
    <div class="table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Category Name</th>
            <th>Type Slug</th>
            <th style="text-align: right;">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($categories as $cat): ?>
            <tr>
              <td><strong><?php echo htmlspecialchars(ucfirst($cat)); ?></strong></td>
              <td><code><?php echo htmlspecialchars($cat); ?></code></td>
              <td style="text-align: right;">
                <div class="btn-group" style="justify-content: flex-end;">
                  <button type="button" class="btn btn-outline" style="padding: 4px 8px; font-size: 0.75rem;" 
                          onclick="renameCategory('<?php echo htmlspecialchars($cat); ?>')">
                    <i class="fa-solid fa-pen-to-square"></i> Rename
                  </button>
                  <?php if ($cat !== 'general'): ?>
                    <form action="destinations.php" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this category? All destinations in this category will be reset to \'general\'.')">
                      <input type="hidden" name="category_action" value="delete">
                      <input type="hidden" name="category_name" value="<?php echo htmlspecialchars($cat); ?>">
                      <button type="submit" class="btn btn-danger" style="padding: 4px 6px;" title="Delete Category">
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

  <!-- Add Category Form Card -->
  <div class="admin-card">
    <h2 class="card-title" style="margin-bottom: 15px;"><i class="fa-solid fa-plus-circle" style="color: var(--gold);"></i> Create Category</h2>
    <p class="card-subtitle" style="margin-bottom: 20px;">Define a new custom category for travel locations.</p>
    
    <form action="destinations.php" method="POST" style="display: flex; flex-direction: column; gap: 15px;">
      <input type="hidden" name="category_action" value="add">
      <div class="form-group-full">
        <label>Category Name *</label>
        <input type="text" name="category_name" class="form-control" placeholder="e.g. Wildlife Trails" required>
      </div>
      <button type="submit" class="btn btn-gold" style="align-self: flex-start; margin-top: 10px;">
        <i class="fa-solid fa-plus"></i> Save Category
      </button>
    </form>
  </div>
</div>

<script>
function showAddForm() {
  document.getElementById('form-title').textContent = 'Add New Destination';
  document.getElementById('form_action').value = 'add';
  document.getElementById('dest_id').value = '';
  document.getElementById('dest_existing_image').value = '';
  
  // Clear inputs
  document.getElementById('dest_title').value = '';
  document.getElementById('dest_slug').value = '';
  
  // Reset Category Dropdowns
  document.getElementById('dest_category_select').value = '';
  handleCategorySelectChange('');
  
  document.getElementById('dest_region').value = '';
  document.getElementById('dest_description').value = '';
  document.getElementById('dest_handbook_title').value = '';
  document.getElementById('dest_handbook_content').value = '';
  document.getElementById('dest_image').value = '';
  
  document.getElementById('image-preview-wrap').style.display = 'none';
  
  // Scroll and show
  const card = document.getElementById('form-card');
  card.style.display = 'block';
  card.scrollIntoView({ behavior: 'smooth' });
}

function showEditForm(dest) {
  document.getElementById('form-title').textContent = 'Edit Destination: ' + dest.title;
  document.getElementById('form_action').value = 'edit';
  document.getElementById('dest_id').value = dest.id;
  document.getElementById('dest_existing_image').value = dest.image_path;
  
  // Fill inputs
  document.getElementById('dest_title').value = dest.title;
  document.getElementById('dest_slug').value = dest.slug;
  
  // Fill Category Dropdown
  const select = document.getElementById('dest_category_select');
  let optionExists = false;
  for (let i = 0; i < select.options.length; i++) {
    if (select.options[i].value === dest.category) {
      optionExists = true;
      break;
    }
  }
  if (optionExists) {
    select.value = dest.category;
    handleCategorySelectChange(dest.category);
  } else {
    select.value = '__NEW__';
    handleCategorySelectChange('__NEW__');
    document.getElementById('dest_category_custom').value = dest.category;
  }
  
  document.getElementById('dest_region').value = dest.region;
  document.getElementById('dest_description').value = dest.description;
  document.getElementById('dest_handbook_title').value = dest.handbook_title;
  document.getElementById('dest_handbook_content').value = dest.handbook_content;
  document.getElementById('dest_image').value = '';
  
  // Set preview
  if (dest.image_path) {
    document.getElementById('image-preview').src = '../' + dest.image_path;
    document.getElementById('image-preview-wrap').style.display = 'block';
  } else {
    document.getElementById('image-preview-wrap').style.display = 'none';
  }
  
  // Scroll and show
  const card = document.getElementById('form-card');
  card.style.display = 'block';
  card.scrollIntoView({ behavior: 'smooth' });
}

function hideForm() {
  document.getElementById('form-card').style.display = 'none';
}

function generateSlug(text) {
  if (document.getElementById('form_action').value === 'edit') return; // Don't auto-modify slug when editing
  const slug = text
    .toString()
    .toLowerCase()
    .normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '') // remove accents
    .replace(/\s+/g, '-')           // replace spaces with -
    .replace(/[^\w\-]+/g, '')       // remove all non-word chars
    .replace(/\-\-+/g, '-')         // replace multiple - with single -
    .replace(/^-+/, '')             // trim - from start
    .replace(/-+$/, '');            // trim - from end
  document.getElementById('dest_slug').value = slug;
}

function handleCategorySelectChange(val) {
  const wrap = document.getElementById('new_category_wrapper');
  const input = document.getElementById('dest_category_custom');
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

function renameCategory(oldName) {
  const newName = prompt("Enter a new name for category '" + oldName + "':", oldName);
  if (newName && newName.trim() !== "" && newName.trim().toLowerCase() !== oldName.toLowerCase()) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'destinations.php';
    
    const actionInput = document.createElement('input');
    actionInput.type = 'hidden';
    actionInput.name = 'category_action';
    actionInput.value = 'rename';
    form.appendChild(actionInput);
    
    const oldInput = document.createElement('input');
    oldInput.type = 'hidden';
    oldInput.name = 'old_category_name';
    oldInput.value = oldName;
    form.appendChild(oldInput);
    
    const newInput = document.createElement('input');
    newInput.type = 'hidden';
    newInput.name = 'category_name';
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
