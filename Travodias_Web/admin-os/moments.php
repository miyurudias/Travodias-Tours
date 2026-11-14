<?php
/**
 * Travodias Tours — Moments Manager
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
                $stmt = $pdo->prepare("INSERT INTO `categories` (`type`, `name`) VALUES ('moment', ?)");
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
                $stmt = $pdo->prepare("UPDATE `categories` SET `name` = ? WHERE `name` = ? AND `type` = 'moment'");
                $stmt->execute([$new_slug, $old_name]);
                
                $stmt = $pdo->prepare("UPDATE `moments` SET `category` = ? WHERE `category` = ?");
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
                $stmt = $pdo->prepare("DELETE FROM `categories` WHERE `name` = ? AND `type` = 'moment'");
                $stmt->execute([$name]);
                
                $stmt = $pdo->prepare("UPDATE `moments` SET `category` = 'general' WHERE `category` = ?");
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

// Handle Delete Moment
if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id) {
        $stmt = $pdo->prepare("SELECT `image_path` FROM `moments` WHERE `id` = ?");
        $stmt->execute([$id]);
        $image = $stmt->fetchColumn();
        
        if ($image && file_exists(__DIR__ . '/../' . $image)) {
            // Protect seeder default files
            if (strpos($image, 'assets/sigiriya_rock.png') === false && 
                strpos($image, 'assets/ella_train.png') === false &&
                strpos($image, 'assets/tuktuk_adventure.png') === false &&
                strpos($image, 'assets/local_tea_moment.png') === false &&
                strpos($image, 'assets/lankan_hoppers.png') === false &&
                strpos($image, 'assets/yala_leopard.png') === false &&
                strpos($image, 'assets/galle_lighthouse.png') === false &&
                strpos($image, 'assets/trinco_beach.png') === false) {
                unlink(__DIR__ . '/../' . $image);
            }
        }
        
        $stmt = $pdo->prepare("DELETE FROM `moments` WHERE `id` = ?");
        $stmt->execute([$id]);
        $success = 'Moment deleted successfully';
    }
}

// Handle Add/Edit Form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['form_action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    $slug = strtolower(preg_replace('/[^a-zA-Z0-9-]/', '', $_POST['slug'] ?? ''));
    
    // Process category selection
    $category = trim($_POST['category_select'] ?? '');
    if ($category === '__NEW__') {
        $category_custom = trim($_POST['category_custom'] ?? '');
        if (!empty($category_custom)) {
            $category = strtolower(preg_replace('/[^a-zA-Z0-9-]/', '', $category_custom));
            // Automatically register new category in database
            try {
                $cat_stmt = $pdo->prepare("INSERT INTO `categories` (`type`, `name`) VALUES ('moment', ?)");
                $cat_stmt->execute([$category]);
            } catch (PDOException $ex) {
                // Ignore duplicates
            }
        }
    }
    if (empty($category)) {
        $category = 'general';
    }
    $tag = trim($_POST['tag'] ?? '');
    $tag_icon = trim($_POST['tag_icon'] ?? 'fa-landmark');
    $title = trim($_POST['title'] ?? '');
    $quote = trim($_POST['quote'] ?? '');
    $user_avatar = trim($_POST['user_avatar'] ?? '🌍');
    $user_name = trim($_POST['user_name'] ?? '');
    $user_location = trim($_POST['user_location'] ?? '');
    
    if (empty($slug) || empty($title) || empty($tag) || empty($quote) || empty($user_name)) {
        $error = 'Please fill in all required fields';
    } else {
        $image_path = $_POST['existing_image'] ?? '';
        
        // Handle Image Upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['image']['tmp_name'];
            $fileName = $_FILES['image']['name'];
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
            if (in_array($fileExtension, $allowedExtensions)) {
                $newFileName = 'moment_' . $slug . '.' . $fileExtension;
                $uploadFileDir = __DIR__ . '/../assets/';
                
                if (!is_dir($uploadFileDir)) {
                    mkdir($uploadFileDir, 0755, true);
                }
                
                $dest_path = $uploadFileDir . $newFileName;
                if (move_uploaded_file($fileTmpPath, $dest_path)) {
                    $image_path = 'assets/' . $newFileName;
                } else {
                    $error = 'Failed to move uploaded file';
                }
            } else {
                $error = 'Invalid image file format. Allowed formats: JPG, JPEG, PNG, WEBP';
            }
        }
        
        if (empty($error)) {
            if ($action === 'add') {
                $check = $pdo->prepare("SELECT COUNT(*) FROM `moments` WHERE `slug` = ?");
                $check->execute([$slug]);
                if ($check->fetchColumn() > 0) {
                    $error = 'A moment with this slug already exists';
                } else {
                    if (empty($image_path)) {
                        $image_path = 'assets/sigiriya_rock.png';
                    }
                    $stmt = $pdo->prepare("INSERT INTO `moments` 
                        (`slug`, `category`, `tag`, `tag_icon`, `title`, `quote`, `user_avatar`, `user_name`, `user_location`, `image_path`) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$slug, $category, $tag, $tag_icon, $title, $quote, $user_avatar, $user_name, $user_location, $image_path]);
                    $success = 'Moment added successfully';
                }
            } elseif ($action === 'edit' && $id) {
                $check = $pdo->prepare("SELECT COUNT(*) FROM `moments` WHERE `slug` = ? AND `id` != ?");
                $check->execute([$slug, $id]);
                if ($check->fetchColumn() > 0) {
                    $error = 'A moment with this slug already exists';
                } else {
                    $stmt = $pdo->prepare("UPDATE `moments` SET 
                        `slug` = ?, `category` = ?, `tag` = ?, `tag_icon` = ?, `title` = ?, `quote` = ?, `user_avatar` = ?, `user_name` = ?, `user_location` = ?, `image_path` = ? 
                        WHERE `id` = ?");
                    $stmt->execute([$slug, $category, $tag, $tag_icon, $title, $quote, $user_avatar, $user_name, $user_location, $image_path, $id]);
                    $success = 'Moment updated successfully';
                }
            }
        }
    }
}

// Fetch all moments
$moments = $pdo->query("SELECT * FROM `moments` ORDER BY `id` ASC")->fetchAll();

// Fetch distinct categories from categories table
$categories = $pdo->query("SELECT DISTINCT `name` FROM `categories` WHERE `type` = 'moment' ORDER BY `name` ASC")->fetchAll(PDO::FETCH_COLUMN);
if (empty($categories)) {
    $categories = ['culture', 'highlands', 'coast', 'safari'];
}

require_once __DIR__ . '/header.php';
?>

<div class="admin-header">
  <div class="admin-title-wrap">
    <h1>Traveler Moments (Photo Journal)</h1>
    <p>Manage visitor photos, quotes, categories, and tags on the Traveler Photo Journal gallery.</p>
  </div>
  <button class="btn btn-gold" onclick="showAddForm()"><i class="fa-solid fa-plus"></i> Add Moment</button>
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

<!-- Form Card -->
<div class="admin-card" id="form-card" style="display: none;">
  <div class="card-header-row" style="margin-bottom: 20px;">
    <h2 class="card-title" id="form-title">Add New Moment</h2>
    <button class="modal-close" onclick="hideForm()"><i class="fa-solid fa-xmark"></i></button>
  </div>
  
  <form action="moments.php" method="POST" enctype="multipart/form-data" class="form-grid">
    <input type="hidden" name="form_action" id="form_action" value="add">
    <input type="hidden" name="id" id="moment_id" value="">
    <input type="hidden" name="existing_image" id="moment_existing_image" value="">
    
    <div class="form-group">
      <label for="title">Title / Headline *</label>
      <input type="text" name="title" id="moment_title" class="form-control" placeholder="e.g. Climbing the Citadel" required oninput="generateSlug(this.value)">
    </div>
    
    <div class="form-group">
      <label for="slug">Slug (Unique URL ID) *</label>
      <input type="text" name="slug" id="moment_slug" class="form-control" placeholder="e.g. climbing-citadel" required>
    </div>
    
    <div class="form-group">
      <label for="moment_category_select">Category *</label>
      <select name="category_select" id="moment_category_select" class="form-control" required onchange="handleCategorySelectChange(this.value)">
        <option value="" disabled selected>-- Select a Category --</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?php echo htmlspecialchars($cat); ?>"><?php echo htmlspecialchars(ucfirst($cat)); ?></option>
        <?php endforeach; ?>
        <option value="__NEW__" style="color: var(--gold); font-weight: 600;">[ + Add Custom Category ]</option>
      </select>
    </div>
    
    <div class="form-group" id="new_category_wrapper" style="display: none;">
      <label for="moment_category_custom">Custom Category Name *</label>
      <input type="text" name="category_custom" id="moment_category_custom" class="form-control" placeholder="e.g. wildlife-trails">
    </div>
    
    <div class="form-group">
      <label for="tag">Destination Tag *</label>
      <input type="text" name="tag" id="moment_tag" class="form-control" placeholder="e.g. Sigiriya Fortress" required>
    </div>
    
    <div class="form-group">
      <label for="tag_icon">Tag Icon Class *</label>
      <input type="text" name="tag_icon" id="moment_tag_icon" class="form-control icon-picker" placeholder="e.g. fa-landmark" value="fa-landmark" required>
    </div>
    
    <div class="form-group">
      <label for="user_avatar">User Avatar (Country Flag Emoji) *</label>
      <input type="text" name="user_avatar" id="moment_user_avatar" class="form-control emoji-picker" placeholder="e.g. 🇬🇧" value="🌍" required>
    </div>
    
    <div class="form-group">
      <label for="user_name">Visitor Name *</label>
      <input type="text" name="user_name" id="moment_user_name" class="form-control" placeholder="e.g. Marcus & Lily" required>
    </div>
    
    <div class="form-group">
      <label for="user_location">Visitor Origin *</label>
      <input type="text" name="user_location" id="moment_user_location" class="form-control" placeholder="e.g. Stockholm, Sweden" required>
    </div>
    
    <div class="form-group-full">
      <label for="quote">Visitor Quote / Captions *</label>
      <textarea name="quote" id="moment_quote" class="form-control" placeholder="Enter quote..." required></textarea>
    </div>
    
    <div class="form-group-full">
      <label for="image">Visitor Photo *</label>
      <input type="file" name="image" id="moment_image" class="form-control">
      <div id="image-preview-wrap" style="display: none; margin-top: 10px;">
        <p style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 5px;">Current Image:</p>
        <img id="image-preview" src="" alt="Preview" style="max-height: 100px; border-radius: 8px; border: 1px solid var(--border-light);">
      </div>
    </div>
    
    <div class="form-group-full" style="flex-direction: row; justify-content: flex-end; gap: 15px; margin-top: 20px;">
      <button type="button" class="btn btn-outline" onclick="hideForm()">Cancel</button>
      <button type="submit" class="btn btn-gold">Save Moment</button>
    </div>
  </form>
</div>

<!-- Listing Table -->
<div class="admin-card">
  <div class="table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Photo</th>
          <th>Title / Category</th>
          <th>Tag</th>
          <th>Quote</th>
          <th>Visitor Details</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($moments as $mom): ?>
          <tr>
            <td>
              <img src="../<?php echo htmlspecialchars($mom['image_path']); ?>" class="img-thumb" alt="">
            </td>
            <td>
              <div style="font-weight: 600;"><?php echo htmlspecialchars($mom['title']); ?></div>
              <div style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase;">Category: <?php echo htmlspecialchars($mom['category']); ?></div>
            </td>
            <td>
              <span style="font-size: 0.85rem;"><i class="fa-solid <?php echo htmlspecialchars($mom['tag_icon']); ?>" style="color: var(--gold); margin-right: 5px;"></i> <?php echo htmlspecialchars($mom['tag']); ?></span>
            </td>
            <td style="font-size: 0.82rem; color: var(--text-secondary); max-width: 250px;">
              "<?php echo htmlspecialchars(substr($mom['quote'], 0, 70)) . '...'; ?>"
            </td>
            <td>
              <div style="display: flex; align-items: center; gap: 8px;">
                <span style="font-size: 1.2rem;"><?php echo htmlspecialchars($mom['user_avatar']); ?></span>
                <div>
                  <div style="font-weight: 500;"><?php echo htmlspecialchars($mom['user_name']); ?></div>
                  <div style="font-size: 0.75rem; color: var(--text-muted);"><?php echo htmlspecialchars($mom['user_location']); ?></div>
                </div>
              </div>
            </td>
            <td>
              <div class="btn-group">
                <button class="btn btn-outline" style="padding: 6px 12px; font-size: 0.8rem;" 
                        onclick="showEditForm(<?php echo htmlspecialchars(json_encode($mom), ENT_QUOTES, 'UTF-8'); ?>)">
                  <i class="fa-solid fa-pen-to-square"></i> Edit
                </button>
                <a href="moments.php?action=delete&id=<?php echo $mom['id']; ?>" class="btn btn-danger" style="padding: 6px 10px;" 
                   onclick="return confirm('Are you sure you want to delete this traveler moment?')">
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
    <h2 class="card-title" style="margin-bottom: 15px;"><i class="fa-solid fa-tags" style="color: var(--gold);"></i> Manage Moment Categories</h2>
    <p class="card-subtitle" style="margin-bottom: 20px;">Add new categories or rename/delete existing ones. Renaming a category updates all matching photo journal posts instantly.</p>
    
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
                    <form action="moments.php" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this category? All photo journal posts in this category will be reset to \'general\'.')">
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
    <p class="card-subtitle" style="margin-bottom: 20px;">Define a new custom category for traveler journal moments.</p>
    
    <form action="moments.php" method="POST" style="display: flex; flex-direction: column; gap: 15px;">
      <input type="hidden" name="category_action" value="add">
      <div class="form-group-full">
        <label>Category Name *</label>
        <input type="text" name="category_name" class="form-control" placeholder="e.g. Hiking & Camping" required>
      </div>
      <button type="submit" class="btn btn-gold" style="align-self: flex-start; margin-top: 10px;">
        <i class="fa-solid fa-plus"></i> Save Category
      </button>
    </form>
  </div>
</div>

<script>
function showAddForm() {
  document.getElementById('form-title').textContent = 'Add New Moment';
  document.getElementById('form_action').value = 'add';
  document.getElementById('moment_id').value = '';
  document.getElementById('moment_existing_image').value = '';
  
  // Clear inputs
  document.getElementById('moment_title').value = '';
  document.getElementById('moment_slug').value = '';
  
  // Reset Category Dropdowns
  document.getElementById('moment_category_select').value = '';
  handleCategorySelectChange('');
  
  document.getElementById('moment_tag').value = '';
  document.getElementById('moment_tag_icon').value = 'fa-landmark';
  document.getElementById('moment_user_avatar').value = '🌍';
  document.getElementById('moment_user_name').value = '';
  document.getElementById('moment_user_location').value = '';
  document.getElementById('moment_quote').value = '';
  document.getElementById('moment_image').value = '';
  
  document.getElementById('image-preview-wrap').style.display = 'none';
  
  const card = document.getElementById('form-card');
  card.style.display = 'block';
  card.scrollIntoView({ behavior: 'smooth' });
}

function showEditForm(mom) {
  document.getElementById('form-title').textContent = 'Edit Moment: ' + mom.title;
  document.getElementById('form_action').value = 'edit';
  document.getElementById('moment_id').value = mom.id;
  document.getElementById('moment_existing_image').value = mom.image_path;
  
  // Fill inputs
  document.getElementById('moment_title').value = mom.title;
  document.getElementById('moment_slug').value = mom.slug;
  
  // Fill Category Dropdown
  const select = document.getElementById('moment_category_select');
  let optionExists = false;
  for (let i = 0; i < select.options.length; i++) {
    if (select.options[i].value === mom.category) {
      optionExists = true;
      break;
    }
  }
  if (optionExists) {
    select.value = mom.category;
    handleCategorySelectChange(mom.category);
  } else {
    select.value = '__NEW__';
    handleCategorySelectChange('__NEW__');
    document.getElementById('moment_category_custom').value = mom.category;
  }
  
  document.getElementById('moment_tag').value = mom.tag;
  document.getElementById('moment_tag_icon').value = mom.tag_icon;
  document.getElementById('moment_user_avatar').value = mom.user_avatar;
  document.getElementById('moment_user_name').value = mom.user_name;
  document.getElementById('moment_user_location').value = mom.user_location;
  document.getElementById('moment_quote').value = mom.quote;
  document.getElementById('moment_image').value = '';
  
  // Set preview
  if (mom.image_path) {
    document.getElementById('image-preview').src = '../' + mom.image_path;
    document.getElementById('image-preview-wrap').style.display = 'block';
  } else {
    document.getElementById('image-preview-wrap').style.display = 'none';
  }
  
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
  document.getElementById('moment_slug').value = slug;
}

function handleCategorySelectChange(val) {
  const wrap = document.getElementById('new_category_wrapper');
  const input = document.getElementById('moment_category_custom');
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
    form.action = 'moments.php';
    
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
