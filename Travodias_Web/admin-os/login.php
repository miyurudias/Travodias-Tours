<?php
/**
 * Travodias Tours — Admin Login Screen
 */

require_once __DIR__ . '/config.php';

// Redirect if already logged in
if (isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/db.php';
    
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    if (empty($username) || empty($password)) {
        $error = 'Please fill in all fields';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM `admins` WHERE `username` = ?");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();
        
        if ($admin && password_verify($password, $admin['password_hash'])) {
            // Login successful
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_email'] = $admin['email'];
            
            header('Location: index.php');
            exit;
        } else {
            $error = 'Invalid username or password';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login — Travodias Tours</title>
  <link rel="stylesheet" href="admin-style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="login-container">

  <div class="login-card">
    <div class="login-logo-container" style="display: flex; align-items: center; justify-content: center; gap: 14px; margin-bottom: 10px;">
      <img src="../assets/logo.svg" alt="Travodias Logo" style="width: 46px; height: 46px;">
      <div style="display: flex; flex-direction: column; text-align: left;">
        <h1 style="font-family: var(--font-sans); font-size: 1.5rem; font-weight: 800; letter-spacing: 1px; color: var(--text-primary); margin: 0; line-height: 1.1;">TRAVOD<span style="color: var(--gold);">IAS</span></h1>
        <span style="font-family: var(--font-sans); font-size: 0.75rem; text-transform: uppercase; letter-spacing: 2px; color: var(--text-muted); font-weight: 600;">Tours &amp; Travels</span>
      </div>
    </div>
    
    <div style="text-align: center;">
      <h2 style="font-family: var(--font-serif); font-size: 1.5rem; margin-bottom: 5px;">Welcome Back</h2>
      <p style="color: var(--text-muted); font-size: 0.85rem;">Sign in to access your Ceylon Tour Manager</p>
    </div>
    
    <?php if (!empty($error)): ?>
      <div class="login-alert">
        <i class="fa-solid fa-circle-exclamation"></i> <?php echo htmlspecialchars($error); ?>
      </div>
    <?php endif; ?>
    
    <form action="login.php" method="POST" style="display: flex; flex-direction: column; gap: 20px;">
      <div class="form-group">
        <label for="username"><i class="fa-solid fa-user"></i> Username</label>
        <input type="text" name="username" id="username" class="form-control" placeholder="Enter username" required autocomplete="off">
      </div>
      
      <div class="form-group">
        <label for="password"><i class="fa-solid fa-lock"></i> Password</label>
        <input type="password" name="password" id="password" class="form-control" placeholder="Enter password" required>
      </div>
      
      <button type="submit" class="btn btn-gold" style="width: 100%; margin-top: 10px; padding: 14px;">
        Sign In <i class="fa-solid fa-arrow-right-to-bracket"></i>
      </button>
    </form>
    
    <div style="text-align: center; font-size: 0.8rem; color: var(--text-muted);">
      &copy; <?php echo date('Y'); ?> Travodias Tours. All rights reserved.
    </div>
  </div>

</body>
</html>
