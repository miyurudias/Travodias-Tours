<?php
/**
 * Travodias Tours — Admin User Manager
 */

require_once __DIR__ . '/db.php';

$error = '';
$success = '';

// Handle Delete Admin
if (isset($_POST['action']) && $_POST['action'] === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id) {
        if ($id === (int)$_SESSION['admin_id']) {
            $error = 'Self-deletion is forbidden. You cannot delete your own active administrator account.';
        } else {
            $stmt = $pdo->prepare("DELETE FROM `admins` WHERE `id` = ?");
            $stmt->execute([$id]);
            $success = 'Administrator deleted successfully';
        }
    }
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_action'])) {
    $action = $_POST['form_action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    // Sanitize username
    $username = preg_replace('/[^a-zA-Z0-9_]/', '', $username);
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100 || strlen($username) > 50) {
        $error = 'Enter a valid username and email.';
    } elseif ($password !== '' && (strlen($password) < 15 || strlen($password) > 72)) {
        $error = 'Use a password between 15 and 72 bytes.';
    } elseif (empty($username) || empty($email)) {
        $error = 'Please fill in all required fields';
    } else {
        if ($action === 'add') {
            if (empty($password)) {
                $error = 'Password is required for new administrators';
            } else {
                // Check if username is taken
                $check = $pdo->prepare("SELECT COUNT(*) FROM `admins` WHERE `username` = ?");
                $check->execute([$username]);
                if ($check->fetchColumn() > 0) {
                    $error = 'Username is already registered';
                } else {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("INSERT INTO `admins` (`username`, `email`, `password_hash`) VALUES (?, ?, ?)");
                    $stmt->execute([$username, $email, $hash]);
                    $success = 'Administrator created successfully';
                }
            }
        } elseif ($action === 'edit' && $id) {
            // Check if username is taken by another admin
            $check = $pdo->prepare("SELECT COUNT(*) FROM `admins` WHERE `username` = ? AND `id` != ?");
            $check->execute([$username, $id]);
            if ($check->fetchColumn() > 0) {
                $error = 'Username is already registered';
            } else {
                // Update basic fields
                $stmt = $pdo->prepare("UPDATE `admins` SET `username` = ?, `email` = ? WHERE `id` = ?");
                $stmt->execute([$username, $email, $id]);
                
                // Update password if a new one is typed
                if (!empty($password)) {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("UPDATE `admins` SET `password_hash` = ? WHERE `id` = ?");
                    $stmt->execute([$hash, $id]);
                }
                
                // If editing self, update active session name
                if ($id === (int)$_SESSION['admin_id']) {
                    $_SESSION['admin_username'] = $username;
                    $_SESSION['admin_email'] = $email;
                }
                
                $success = 'Administrator details updated successfully';
            }
        }
    }
}

// Fetch all admins
$admins = $pdo->query("SELECT * FROM `admins` ORDER BY `id` ASC")->fetchAll();

require_once __DIR__ . '/header.php';
?>

<div class="admin-header">
  <div class="admin-title-wrap">
    <h1>Administrator Settings</h1>
    <p>Configure backend user access, register new operators, and modify accounts.</p>
  </div>
  <button class="btn btn-gold" onclick="showAddForm()"><i class="fa-solid fa-user-plus"></i> Register Admin</button>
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
    <h2 class="card-title" id="form-title">Register Administrator</h2>
    <button class="modal-close" onclick="hideForm()"><i class="fa-solid fa-xmark"></i></button>
  </div>
  
  <form action="users.php" method="POST" class="form-grid" style="max-width: 500px;"><?= csrfField() ?>
    <input type="hidden" name="form_action" id="form_action" value="add">
    <input type="hidden" name="id" id="user_id" value="">
    
    <div class="form-group-full">
      <label for="username">Username * (letters, numbers, underscore only)</label>
      <input type="text" name="username" id="user_username" class="form-control" placeholder="e.g. tour_manager" required autocomplete="off">
    </div>
    
    <div class="form-group-full">
      <label for="email">Email Address *</label>
      <input type="email" name="email" id="user_email" class="form-control" placeholder="e.g. miyuru@travodiastours.com" required autocomplete="off">
    </div>
    
    <div class="form-group-full">
      <label for="password" id="pass-label">Password *</label>
      <input type="password" name="password" id="user_password" class="form-control" placeholder="Enter secure password">
      <span style="font-size: 0.78rem; color: var(--text-muted); margin-top: 4px;" id="pass-help">For security, make passwords at least 8 characters long.</span>
    </div>
    
    <div class="form-group-full" style="flex-direction: row; justify-content: flex-end; gap: 15px; margin-top: 20px;">
      <button type="button" class="btn btn-outline" onclick="hideForm()">Cancel</button>
      <button type="submit" class="btn btn-gold">Save Administrator</button>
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
          <th>Avatar</th>
          <th>Username</th>
          <th>Email Address</th>
          <th>Registered At</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($admins as $adm): ?>
          <tr>
            <td>#<?php echo $adm['id']; ?></td>
            <td>
              <div class="admin-avatar" style="width: 32px; height: 32px; font-size: 0.8rem;">
                <?php echo strtoupper(substr($adm['username'], 0, 1)); ?>
              </div>
            </td>
            <td>
              <strong style="font-size: 1rem;"><?php echo htmlspecialchars($adm['username']); ?></strong>
              <?php if ((int)$adm['id'] === (int)$_SESSION['admin_id']): ?>
                <span class="badge badge-closed" style="padding: 2px 6px; font-size: 0.6rem; vertical-align: middle; margin-left: 5px;">Active Session</span>
              <?php endif; ?>
            </td>
            <td><?php echo htmlspecialchars($adm['email']); ?></td>
            <td><?php echo date('d M Y, H:i', strtotime($adm['created_at'])); ?></td>
            <td>
              <div class="btn-group">
                <button class="btn btn-outline" style="padding: 6px 12px; font-size: 0.8rem;" 
                        onclick="showEditForm(<?php echo htmlspecialchars(json_encode($adm), ENT_QUOTES, 'UTF-8'); ?>)">
                  <i class="fa-solid fa-user-pen"></i> Edit
                </button>
                
                <?php if ((int)$adm['id'] !== (int)$_SESSION['admin_id']): ?>
                  <form method="POST" action="users.php" style="display:inline"><?= csrfField() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$adm['id'] ?>"><button type="submit" aria-label="Delete" class="btn btn-danger" style="padding: 6px 10px;" 
                     onclick="return confirm('Are you sure you want to delete this administrator account?')">
                    <i class="fa-solid fa-trash-can"></i>
                  </button></form>
                <?php else: ?>
                  <button class="btn btn-danger" style="padding: 6px 10px; opacity: 0.4; cursor: not-allowed;" title="Self-deletion disabled" disabled>
                    <i class="fa-solid fa-trash-can"></i>
                  </button>
                <?php endif; ?>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
function showAddForm() {
  document.getElementById('form-title').textContent = 'Register Administrator';
  document.getElementById('form_action').value = 'add';
  document.getElementById('user_id').value = '';
  
  // Set inputs
  document.getElementById('user_username').value = '';
  document.getElementById('user_email').value = '';
  document.getElementById('user_password').value = '';
  document.getElementById('user_password').required = true;
  document.getElementById('pass-label').textContent = 'Password *';
  document.getElementById('pass-help').textContent = 'For security, make passwords at least 8 characters long.';
  
  const card = document.getElementById('form-card');
  card.style.display = 'block';
  card.scrollIntoView({ behavior: 'smooth' });
}

function showEditForm(user) {
  document.getElementById('form-title').textContent = 'Edit Administrator: ' + user.username;
  document.getElementById('form_action').value = 'edit';
  document.getElementById('user_id').value = user.id;
  
  // Fill inputs
  document.getElementById('user_username').value = user.username;
  document.getElementById('user_email').value = user.email;
  document.getElementById('user_password').value = '';
  document.getElementById('user_password').required = false; // Optional when editing
  document.getElementById('pass-label').textContent = 'New Password (Optional)';
  document.getElementById('pass-help').textContent = 'Leave password blank if you do not want to change it.';
  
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
