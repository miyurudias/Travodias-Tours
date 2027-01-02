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
    limitRequests('login', 10, 900);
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
            session_regenerate_id(true);
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
            $_SESSION['account_version'] = hash('sha256', $admin['password_hash']);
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
  <link rel="stylesheet" href="admin-style.css?v=travodias2">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="icon" type="image/svg+xml" href="../assets/favicon/favicon.svg?v=round3">
  <script src="../js/time.js"></script>
  <link rel="stylesheet" href="../css/button-states.css">
</head>
<body class="login-container">

  <main class="login-shell">
    <div class="login-photo"><span>Sigiriya, Sri Lanka</span></div>
    <section class="login-card" aria-labelledby="sign-in">
      <div class="brand-row">
        <a href="../index.php"><img src="../assets/logo/travodias.svg" alt="Travodias Tours &amp; Travels"></a>
        <button type="button" class="theme-toggle" aria-label="Toggle theme"><i aria-hidden="true"></i></button>
      </div>
      <div>
        <p class="eyebrow">Administration</p>
        <h1 id="sign-in">Welcome back</h1>
        <p>Sign in to manage your tours and inquiries.</p>
      </div>

    <?php if (!empty($error)): ?>
      <div class="login-alert" role="alert">
        <i class="fa-solid fa-circle-exclamation"></i> <?php echo htmlspecialchars($error); ?>
      </div>
    <?php endif; ?>
    
    <form action="login.php" method="POST" style="display: flex; flex-direction: column; gap: 20px;"><?= csrfField() ?>
      <div class="form-group">
        <label for="username"><i class="fa-solid fa-user"></i> Username</label>
        <input type="text" name="username" id="username" class="form-control" placeholder="Enter username" required autocomplete="username">
      </div>
      
      <div class="form-group">
        <label for="password"><i class="fa-solid fa-lock"></i> Password</label>
        <input type="password" name="password" id="password" class="form-control" placeholder="Enter password" autocomplete="current-password" required>
      </div>
      
      <button type="submit" class="btn btn-gold" style="width: 100%; margin-top: 10px; padding: 14px;">
        Sign In <i class="fa-solid fa-arrow-right-to-bracket"></i>
      </button>
    </form>
    
    <a class="back-link" href="../index.php">← Back to Travodias</a>
    </section>
  </main>
</body>
</html>
