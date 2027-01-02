<?php
/**
 * Travodias Tours — Admin Panel Header
 */

require_once __DIR__ . '/config.php';

// Force authentication
if (!isset($_SESSION['admin_id'])) {
    $dir = dirname($_SERVER['SCRIPT_NAME']);
    $dir = str_replace('\\', '/', $dir);
    if ($dir === '/') {
        $dir = '';
    }
    header('Location: ' . $dir . '/login.php');
    exit;
}

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Travodias Tours — Admin Console</title>
  <link rel="stylesheet" href="admin-style.css?v=travodias2">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="icon" type="image/svg+xml" href="../assets/favicon/favicon.svg?v=round3">
  <script src="../js/time.js"></script>
  <link rel="stylesheet" href="../css/button-states.css">
</head>
<body>

  <div class="admin-layout">
    
    <!-- Sidebar navigation -->
    <aside class="admin-sidebar">
      <div class="brand-row">
        <a href="../index.php"><img src="../assets/logo/travodias.svg" alt="Travodias Tours &amp; Travels"></a>
        <button type="button" class="theme-toggle" aria-label="Toggle theme"><i aria-hidden="true"></i></button>
        <button class="menu-switch" type="button" aria-controls="admin-navigation" aria-expanded="false">Menu</button>
      </div>
      <nav id="admin-navigation" aria-label="Administration">
      
      <ul class="sidebar-nav">
        <li class="sidebar-nav-item <?php echo $current_page == 'index.php' ? 'active' : ''; ?>">
          <a href="index.php">
            <i class="fa-solid fa-chart-line"></i> Dashboard
          </a>
        </li>
        <li class="sidebar-nav-item <?php echo $current_page == 'inquiries.php' ? 'active' : ''; ?>">
          <a href="inquiries.php">
            <i class="fa-solid fa-envelope-open-text"></i> Inquiries
          </a>
        </li>
        <li class="sidebar-nav-item <?php echo $current_page == 'destinations.php' ? 'active' : ''; ?>">
          <a href="destinations.php">
            <i class="fa-solid fa-map-location-dot"></i> Destinations
          </a>
        </li>
        <li class="sidebar-nav-item <?php echo $current_page == 'packages.php' ? 'active' : ''; ?>">
          <a href="packages.php">
            <i class="fa-solid fa-cubes"></i> Tour Packages
          </a>
        </li>
        <li class="sidebar-nav-item <?php echo $current_page == 'moments.php' ? 'active' : ''; ?>">
          <a href="moments.php">
            <i class="fa-solid fa-camera-retro"></i> Photo Journal
          </a>
        </li>
        <li class="sidebar-nav-item <?php echo $current_page == 'faqs.php' ? 'active' : ''; ?>">
          <a href="faqs.php">
            <i class="fa-solid fa-circle-question"></i> FAQ Manager
          </a>
        </li>
        <li class="sidebar-nav-item <?php echo $current_page == 'testimonials.php' ? 'active' : ''; ?>">
          <a href="testimonials.php">
            <i class="fa-solid fa-star"></i> Guest Reviews
          </a>
        </li>
        <li class="sidebar-nav-item <?php echo $current_page == 'users.php' ? 'active' : ''; ?>">
          <a href="users.php">
            <i class="fa-solid fa-users-gear"></i> Admin Users
          </a>
        </li>
      </ul>
      
      <div class="sidebar-footer">
        <div style="margin-bottom: 15px;">
          <form method="POST" action="logout.php"><?= csrfField() ?><button type="submit" class="btn btn-danger" style="width: 100%; padding: 10px; font-size: 0.85rem;">
            <i class="fa-solid fa-right-from-bracket"></i> Sign Out
          </button></form>
        </div>
        
        <div class="admin-profile">
          <div class="admin-avatar">
            <?php echo strtoupper(substr($_SESSION['admin_username'], 0, 1)); ?>
          </div>
          <div>
            <div style="font-weight: 600; color: var(--text-primary);"><?php echo htmlspecialchars($_SESSION['admin_username']); ?></div>
            <div style="font-size: 0.75rem; color: var(--text-muted);">Administrator</div>
          </div>
        </div>
      </div>
      </nav>
    </aside>
    <script>
      const adminMenu = document.querySelector('.menu-switch');
      adminMenu.addEventListener('click', () => {
        const open = adminMenu.getAttribute('aria-expanded') !== 'true';
        adminMenu.setAttribute('aria-expanded', String(open));
        adminMenu.textContent = open ? 'Close' : 'Menu';
        document.getElementById('admin-navigation').classList.toggle('expanded', open);
      });
      document.querySelector('.sidebar-nav-item.active a')?.setAttribute('aria-current', 'page');
    </script>
    
    <!-- Main Content Area -->
    <main class="admin-main">
