<?php
/**
 * Travodias Tours — FAQs Manager
 */

require_once __DIR__ . '/db.php';

$error = '';
$success = '';

// Handle Delete FAQ
if (isset($_POST['action']) && $_POST['action'] === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id) {
        $stmt = $pdo->prepare("DELETE FROM `faqs` WHERE `id` = ?");
        $stmt->execute([$id]);
        $success = 'FAQ item deleted successfully';
    }
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_action'])) {
    $action = $_POST['form_action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    $category = trim($_POST['category'] ?? 'General');
    $question = trim($_POST['question'] ?? '');
    $answer = trim($_POST['answer'] ?? '');
    
    if (empty($question) || empty($answer)) {
        $error = 'Please fill in all required fields';
    } else {
        if ($action === 'add') {
            $stmt = $pdo->prepare("INSERT INTO `faqs` (`category`, `question`, `answer`) VALUES (?, ?, ?)");
            $stmt->execute([$category, $question, $answer]);
            $success = 'FAQ item added successfully';
        } elseif ($action === 'edit' && $id) {
            $stmt = $pdo->prepare("UPDATE `faqs` SET `category` = ?, `question` = ?, `answer` = ? WHERE `id` = ?");
            $stmt->execute([$category, $question, $answer, $id]);
            $success = 'FAQ item updated successfully';
        }
    }
}

// Fetch all FAQs
$faqs = $pdo->query("SELECT * FROM `faqs` ORDER BY `id` ASC")->fetchAll();

require_once __DIR__ . '/header.php';
?>

<div class="admin-header">
  <div class="admin-title-wrap">
    <h1>Frequently Asked Questions</h1>
    <p>Manage the accordion Q&A list displayed on the FAQs & Guides page.</p>
  </div>
  <button class="btn btn-gold" onclick="showAddForm()"><i class="fa-solid fa-plus"></i> Add FAQ</button>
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
    <h2 class="card-title" id="form-title">Add New FAQ</h2>
    <button class="modal-close" onclick="hideForm()"><i class="fa-solid fa-xmark"></i></button>
  </div>
  
  <form action="faqs.php" method="POST" class="form-grid" style="max-width: 600px;"><?= csrfField() ?>
    <input type="hidden" name="form_action" id="form_action" value="add">
    <input type="hidden" name="id" id="faq_id" value="">
    
    <div class="form-group-full">
      <label for="category">FAQ Category *</label>
      <select name="category" id="faq_category" class="form-control" required>
        <option value="General">General Info</option>
        <option value="Etiquette">Sacred Etiquette</option>
        <option value="Dining">Dining & Spice</option>
        <option value="Season">Seasons & Monsoons</option>
        <option value="Visa">Visa & Entry</option>
      </select>
    </div>
    
    <div class="form-group-full">
      <label for="question">Question Text *</label>
      <input type="text" name="question" id="faq_question" class="form-control" placeholder="e.g. Do I need a visa?" required autocomplete="off">
    </div>
    
    <div class="form-group-full">
      <label for="answer">Answer description * (Supports basic HTML like &lt;strong&gt;)</label>
      <textarea name="answer" id="faq_answer" class="form-control" placeholder="Write answer text details..." required></textarea>
    </div>
    
    <div class="form-group-full" style="flex-direction: row; justify-content: flex-end; gap: 15px; margin-top: 20px;">
      <button type="button" class="btn btn-outline" onclick="hideForm()">Cancel</button>
      <button type="submit" class="btn btn-gold">Save FAQ</button>
    </div>
  </form>
</div>

<!-- Listing Table -->
<div class="admin-card">
  <div class="table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Category</th>
          <th>Question</th>
          <th>Answer Detail</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($faqs)): ?>
          <tr>
            <td colspan="5" style="text-align: center; color: var(--text-muted); padding: 30px;">
              No FAQs created. Click "Add FAQ" above.
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($faqs as $faq): ?>
            <tr>
              <td>#<?php echo $faq['id']; ?></td>
              <td><span class="badge badge-progress" style="padding: 4px 8px; font-size: 0.72rem;"><?php echo htmlspecialchars($faq['category']); ?></span></td>
              <td style="font-weight: 600; font-size: 0.95rem; max-width: 250px;"><?php echo htmlspecialchars($faq['question']); ?></td>
              <td style="font-size: 0.85rem; color: var(--text-secondary); max-width: 400px;"><?php echo strip_tags($faq['answer']); ?></td>
              <td>
                <div class="btn-group">
                  <button class="btn btn-outline" style="padding: 6px 12px; font-size: 0.8rem;" 
                          onclick="showEditForm(<?php echo htmlspecialchars(json_encode($faq), ENT_QUOTES, 'UTF-8'); ?>)">
                    <i class="fa-solid fa-pen-to-square"></i> Edit
                  </button>
                  <form method="POST" action="faqs.php" style="display:inline"><?= csrfField() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$faq['id'] ?>"><button type="submit" aria-label="Delete" class="btn btn-danger" style="padding: 6px 10px;" 
                     onclick="return confirm('Are you sure you want to delete this FAQ item?')">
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
  document.getElementById('form-title').textContent = 'Add New FAQ';
  document.getElementById('form_action').value = 'add';
  document.getElementById('faq_id').value = '';
  
  // Clear inputs
  document.getElementById('faq_category').value = 'General';
  document.getElementById('faq_question').value = '';
  document.getElementById('faq_answer').value = '';
  
  const card = document.getElementById('form-card');
  card.style.display = 'block';
  card.scrollIntoView({ behavior: 'smooth' });
}

function showEditForm(faq) {
  document.getElementById('form-title').textContent = 'Edit FAQ: ' + faq.question;
  document.getElementById('form_action').value = 'edit';
  document.getElementById('faq_id').value = faq.id;
  
  // Fill inputs
  document.getElementById('faq_category').value = faq.category;
  document.getElementById('faq_question').value = faq.question;
  document.getElementById('faq_answer').value = faq.answer;
  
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
