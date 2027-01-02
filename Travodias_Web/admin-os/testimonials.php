<?php
/**
 * Travodias Tours — Testimonial Manager
 */

require_once __DIR__ . '/db.php';

$error = '';
$success = '';

// Handle Delete Testimonial
if (isset($_POST['action']) && $_POST['action'] === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id) {
        $stmt = $pdo->prepare("DELETE FROM `testimonials` WHERE `id` = ?");
        $stmt->execute([$id]);
        $success = 'Testimonial deleted successfully';
    }
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_action'])) {
    $action = $_POST['form_action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    $user_name = trim($_POST['user_name'] ?? '');
    $user_role = trim($_POST['user_role'] ?? '');
    $user_avatar = trim($_POST['user_avatar'] ?? '🌍');
    $review_text = trim($_POST['review_text'] ?? '');
    $rating = (int)($_POST['rating'] ?? 5);
    
    if (empty($user_name) || empty($user_role) || empty($review_text)) {
        $error = 'Please fill in all required fields';
    } else {
        if ($action === 'add') {
            $stmt = $pdo->prepare("INSERT INTO `testimonials` (`user_name`, `user_role`, `user_avatar`, `review_text`, `rating`) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$user_name, $user_role, $user_avatar, $review_text, $rating]);
            $success = 'Testimonial added successfully';
        } elseif ($action === 'edit' && $id) {
            $stmt = $pdo->prepare("UPDATE `testimonials` SET `user_name` = ?, `user_role` = ?, `user_avatar` = ?, `review_text` = ?, `rating` = ? WHERE `id` = ?");
            $stmt->execute([$user_name, $user_role, $user_avatar, $review_text, $rating, $id]);
            $success = 'Testimonial updated successfully';
        }
    }
}

// Fetch all testimonials
$testimonials = $pdo->query("SELECT * FROM `testimonials` ORDER BY `id` ASC")->fetchAll();

require_once __DIR__ . '/header.php';
?>

<div class="admin-header">
  <div class="admin-title-wrap">
    <h1>Guest Reviews & Testimonials</h1>
    <p>Manage visitor testimonials displayed on the home page slider.</p>
  </div>
  <button class="btn btn-gold" onclick="showAddForm()"><i class="fa-solid fa-plus"></i> Add Review</button>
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
    <h2 class="card-title" id="form-title">Add Guest Review</h2>
    <button class="modal-close" onclick="hideForm()"><i class="fa-solid fa-xmark"></i></button>
  </div>
  
  <form action="testimonials.php" method="POST" class="form-grid" style="max-width: 500px;"><?= csrfField() ?>
    <input type="hidden" name="form_action" id="form_action" value="add">
    <input type="hidden" name="id" id="test_id" value="">
    
    <div class="form-group-full">
      <label for="user_name">Guest Name *</label>
      <input type="text" name="user_name" id="test_user_name" class="form-control" placeholder="e.g. Alex & Chloe" required autocomplete="off">
    </div>
    
    <div class="form-group-full">
      <label for="user_role">Role / Description *</label>
      <input type="text" name="user_role" id="test_user_role" class="form-control" placeholder="e.g. Adventure Travelers — Melbourne" required autocomplete="off">
    </div>
    
    <div class="form-group">
      <label for="user_avatar">Flag / Avatar (Emoji) *</label>
      <input type="text" name="user_avatar" id="test_user_avatar" class="form-control emoji-picker" placeholder="e.g. 🇦🇺" value="🌍" required autocomplete="off">
    </div>
    
    <div class="form-group">
      <label for="rating">Rating (Stars) *</label>
      <select name="rating" id="test_rating" class="form-control" required>
        <option value="5">5 Stars</option>
        <option value="4">4 Stars</option>
        <option value="3">3 Stars</option>
        <option value="2">2 Stars</option>
        <option value="1">1 Star</option>
      </select>
    </div>
    
    <div class="form-group-full">
      <label for="review_text">Review Description *</label>
      <textarea name="review_text" id="test_review_text" class="form-control" placeholder="Write review details..." required></textarea>
    </div>
    
    <div class="form-group-full" style="flex-direction: row; justify-content: flex-end; gap: 15px; margin-top: 20px;">
      <button type="button" class="btn btn-outline" onclick="hideForm()">Cancel</button>
      <button type="submit" class="btn btn-gold">Save Review</button>
    </div>
  </form>
</div>

<!-- Listing Table -->
<div class="admin-card">
  <div class="table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Guest</th>
          <th>Rating</th>
          <th>Review Description</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($testimonials)): ?>
          <tr>
            <td colspan="4" style="text-align: center; color: var(--text-muted); padding: 30px;">
              No reviews added. Click "Add Review" above.
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($testimonials as $test): ?>
            <tr>
              <td>
                <div style="display: flex; align-items: center; gap: 10px;">
                  <span style="font-size: 1.4rem;"><?php echo htmlspecialchars($test['user_avatar']); ?></span>
                  <div>
                    <div style="font-weight: 600;"><?php echo htmlspecialchars($test['user_name']); ?></div>
                    <div style="font-size: 0.75rem; color: var(--text-muted);"><?php echo htmlspecialchars($test['user_role']); ?></div>
                  </div>
                </div>
              </td>
              <td>
                <span style="color: var(--gold);">
                  <?php echo str_repeat('★', $test['rating']) . str_repeat('☆', 5 - $test['rating']); ?>
                </span>
              </td>
              <td style="font-size: 0.88rem; color: var(--text-secondary); max-width: 450px;">
                "<?php echo htmlspecialchars($test['review_text']); ?>"
              </td>
              <td>
                <div class="btn-group">
                  <button class="btn btn-outline" style="padding: 6px 12px; font-size: 0.8rem;" 
                          onclick="showEditForm(<?php echo htmlspecialchars(json_encode($test), ENT_QUOTES, 'UTF-8'); ?>)">
                    <i class="fa-solid fa-pen-to-square"></i> Edit
                  </button>
                  <form method="POST" action="testimonials.php" style="display:inline"><?= csrfField() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$test['id'] ?>"><button type="submit" aria-label="Delete" class="btn btn-danger" style="padding: 6px 10px;" 
                     onclick="return confirm('Are you sure you want to delete this guest review?')">
                    <i class="fa-solid fa-trash-can"></i>
                  </button></form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
function showAddForm() {
  document.getElementById('form-title').textContent = 'Add Guest Review';
  document.getElementById('form_action').value = 'add';
  document.getElementById('test_id').value = '';
  
  // Clear inputs
  document.getElementById('test_user_name').value = '';
  document.getElementById('test_user_role').value = '';
  document.getElementById('test_user_avatar').value = '🌍';
  document.getElementById('test_rating').value = '5';
  document.getElementById('test_review_text').value = '';
  
  const card = document.getElementById('form-card');
  card.style.display = 'block';
  card.scrollIntoView({ behavior: 'smooth' });
}

function showEditForm(test) {
  document.getElementById('form-title').textContent = 'Edit Review from: ' + test.user_name;
  document.getElementById('form_action').value = 'edit';
  document.getElementById('test_id').value = test.id;
  
  // Fill inputs
  document.getElementById('test_user_name').value = test.user_name;
  document.getElementById('test_user_role').value = test.user_role;
  document.getElementById('test_user_avatar').value = test.user_avatar;
  document.getElementById('test_rating').value = test.rating;
  document.getElementById('test_review_text').value = test.review_text;
  
  const card = document.getElementById('form-card');
  card.style.display = 'block';
  card.scrollIntoView({ behavior: 'smooth' });
}

function hideForm() {
  document.getElementById('form-card').style.display = 'none';
}
</script>

<?php
require_once __DIR__ . '/footer.php';
?>
