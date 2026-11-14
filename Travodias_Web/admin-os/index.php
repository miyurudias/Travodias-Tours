<?php
/**
 * Travodias Tours — Admin Dashboard Home
 */

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/header.php';

// Get counts
$totalInquiries = $pdo->query("SELECT COUNT(*) FROM `inquiries`")->fetchColumn();
$newInquiries = $pdo->query("SELECT COUNT(*) FROM `inquiries` WHERE `status` = 'New'")->fetchColumn();
$totalDestinations = $pdo->query("SELECT COUNT(*) FROM `destinations`")->fetchColumn();
$totalPackages = $pdo->query("SELECT COUNT(*) FROM `packages`")->fetchColumn();
$totalMoments = $pdo->query("SELECT COUNT(*) FROM `moments`")->fetchColumn();
$totalFaqs = $pdo->query("SELECT COUNT(*) FROM `faqs`")->fetchColumn();
$totalTestimonials = $pdo->query("SELECT COUNT(*) FROM `testimonials`")->fetchColumn();

// Get count by status for the chart
$statusCounts = [
    'New' => 0,
    'In Progress' => 0,
    'Contacted' => 0,
    'Closed' => 0
];
$statusStmt = $pdo->query("SELECT `status`, COUNT(*) as count FROM `inquiries` GROUP BY `status`");
while ($row = $statusStmt->fetch()) {
    $statusCounts[$row['status']] = (int)$row['count'];
}

// Find max count for chart scaling
$maxCount = max(array_values($statusCounts));
if ($maxCount === 0) $maxCount = 1;

// Get 5 recent inquiries
$recentInquiries = $pdo->query("SELECT * FROM `inquiries` ORDER BY `id` DESC LIMIT 5")->fetchAll();
?>

<div class="admin-header">
  <div class="admin-title-wrap">
    <h1>Dashboard</h1>
    <p>Welcome to your Travodias Ceylon Tour Manager panel.</p>
  </div>
  <div style="font-size: 0.9rem; color: var(--text-secondary); background: var(--bg-glass-card); padding: 8px 16px; border-radius: 8px; border: 1px solid var(--border-light);">
    <i class="fa-solid fa-calendar-days"></i> <?php echo date('l, d F Y'); ?>
  </div>
</div>

<!-- Stats Grid -->
<div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
  <div class="stat-card">
    <div class="stat-info">
      <h3>Total Inquiries</h3>
      <div class="stat-value"><?php echo $totalInquiries; ?></div>
    </div>
    <div class="stat-icon">
      <i class="fa-solid fa-envelope"></i>
    </div>
  </div>
  
  <div class="stat-card">
    <div class="stat-info">
      <h3>New Inquiries</h3>
      <div class="stat-value" style="color: var(--color-new);"><?php echo $newInquiries; ?></div>
    </div>
    <div class="stat-icon" style="border-color: rgba(56, 189, 248, 0.4); background: rgba(56, 189, 248, 0.08);">
      <i class="fa-solid fa-bell" style="color: var(--color-new);"></i>
    </div>
  </div>
  
  <div class="stat-card">
    <div class="stat-info">
      <h3>Tour Packages</h3>
      <div class="stat-value"><?php echo $totalPackages; ?></div>
    </div>
    <div class="stat-icon">
      <i class="fa-solid fa-cubes"></i>
    </div>
  </div>
  
  <div class="stat-card">
    <div class="stat-info">
      <h3>Photo Journal</h3>
      <div class="stat-value"><?php echo $totalMoments; ?></div>
    </div>
    <div class="stat-icon">
      <i class="fa-solid fa-camera-retro"></i>
    </div>
  </div>
  
  <div class="stat-card">
    <div class="stat-info">
      <h3>FAQ Accordions</h3>
      <div class="stat-value"><?php echo $totalFaqs; ?></div>
    </div>
    <div class="stat-icon">
      <i class="fa-solid fa-circle-question"></i>
    </div>
  </div>
  
  <div class="stat-card">
    <div class="stat-info">
      <h3>Guest Reviews</h3>
      <div class="stat-value"><?php echo $totalTestimonials; ?></div>
    </div>
    <div class="stat-icon">
      <i class="fa-solid fa-star"></i>
    </div>
  </div>
</div>

<!-- Row 2: Charts & Recent Inquiries -->
<div class="dashboard-row">
  
  <!-- Recent Inquiries Card -->
  <div class="admin-card">
    <div class="card-header-row">
      <div>
        <h2 class="card-title">Recent Trip Inquiries</h2>
        <p class="card-subtitle">Showing the 5 latest customer submissions</p>
      </div>
      <a href="inquiries.php" class="btn btn-outline btn-gold" style="font-size: 0.8rem; padding: 6px 12px;">
        View All <i class="fa-solid fa-arrow-right"></i>
      </a>
    </div>
    
    <div class="table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Ref Code</th>
            <th>Client</th>
            <th>Package</th>
            <th>Travel Date</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($recentInquiries)): ?>
            <tr>
              <td colspan="6" style="text-align: center; color: var(--text-muted); padding: 30px;">
                No inquiries received yet.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($recentInquiries as $inq): ?>
              <tr>
                <td style="font-weight: 600; color: var(--gold);"><?php echo htmlspecialchars($inq['reference_code']); ?></td>
                <td>
                  <div style="font-weight: 500;"><?php echo htmlspecialchars($inq['first_name'] . ' ' . $inq['last_name']); ?></div>
                  <div style="font-size: 0.75rem; color: var(--text-muted);"><?php echo htmlspecialchars($inq['email']); ?></div>
                </td>
                <td><?php echo htmlspecialchars($inq['interest_package']); ?></td>
                <td><?php echo date('d M Y', strtotime($inq['travel_date'])); ?></td>
                <td>
                  <?php 
                    $badgeClass = 'badge-new';
                    if ($inq['status'] === 'In Progress') $badgeClass = 'badge-progress';
                    elseif ($inq['status'] === 'Contacted') $badgeClass = 'badge-contacted';
                    elseif ($inq['status'] === 'Closed') $badgeClass = 'badge-closed';
                  ?>
                  <span class="badge <?php echo $badgeClass; ?>"><?php echo htmlspecialchars($inq['status']); ?></span>
                </td>
                <td>
                  <div class="btn-group">
                    <?php
                      // Encode message text for WhatsApp
                      $waText = "Hi " . htmlspecialchars($inq['first_name']) . ", this is Miyuru Sandeepa from Travodias Tours regarding your inquiry " . htmlspecialchars($inq['reference_code']) . " for " . htmlspecialchars($inq['interest_package']) . ". How can we assist you today?";
                      $cleanPhone = preg_replace('/[^0-9]/', '', $inq['phone']);
                      // Ensure international format (if no country code, prefix Sri Lanka +94)
                      if (strlen($cleanPhone) == 9 && $cleanPhone[0] == '7') {
                          $cleanPhone = '94' . $cleanPhone;
                      } elseif (strlen($cleanPhone) == 10 && $cleanPhone[0] == '0') {
                          $cleanPhone = '94' . substr($cleanPhone, 1);
                      }
                    ?>
                    <a href="https://wa.me/<?php echo $cleanPhone; ?>?text=<?php echo urlencode($waText); ?>" target="_blank" class="btn btn-whatsapp" title="Contact via WhatsApp" style="padding: 6px 10px;">
                      <i class="fa-brands fa-whatsapp"></i>
                    </a>
                    <a href="mailto:<?php echo htmlspecialchars($inq['email']); ?>?subject=Travodias%20Tours%20Inquiry%20<?php echo htmlspecialchars($inq['reference_code']); ?>&body=Hi%20<?php echo htmlspecialchars($inq['first_name']); ?>," class="btn btn-email" title="Send Email" style="padding: 6px 10px;">
                      <i class="fa-solid fa-envelope"></i>
                    </a>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
  
  <!-- Inquiry Status Distribution Card -->
  <div class="admin-card">
    <div>
      <h2 class="card-title">Inquiry Statuses</h2>
      <p class="card-subtitle">Current status breakdown</p>
    </div>
    
    <div class="chart-container">
      <?php foreach ($statusCounts as $status => $count): 
        $heightPct = ($count / $maxCount) * 100;
        $barColor = 'var(--gold)';
        if ($status === 'New') $barColor = 'var(--color-new)';
        elseif ($status === 'In Progress') $barColor = 'var(--color-progress)';
        elseif ($status === 'Contacted') $barColor = 'var(--color-contacted)';
        elseif ($status === 'Closed') $barColor = 'var(--color-closed)';
      ?>
        <div class="chart-bar-wrap">
          <span style="font-size: 0.8rem; font-weight: 600; color: <?php echo $barColor; ?>;"><?php echo $count; ?></span>
          <div class="chart-bar" style="height: <?php echo $heightPct; ?>%; background-color: <?php echo $barColor; ?>;"></div>
          <span class="chart-label"><?php echo $status; ?></span>
        </div>
      <?php endforeach; ?>
    </div>
    
    <div style="display: flex; flex-direction: column; gap: 10px; font-size: 0.85rem; color: var(--text-secondary); margin-top: 10px;">
      <div style="display: flex; justify-content: space-between;">
        <span><i class="fa-solid fa-circle" style="color: var(--color-new); font-size: 0.6rem; margin-right: 5px;"></i> New Inquiries:</span>
        <span style="font-weight: 600;"><?php echo $statusCounts['New']; ?></span>
      </div>
      <div style="display: flex; justify-content: space-between;">
        <span><i class="fa-solid fa-circle" style="color: var(--color-progress); font-size: 0.6rem; margin-right: 5px;"></i> In Progress:</span>
        <span style="font-weight: 600;"><?php echo $statusCounts['In Progress']; ?></span>
      </div>
      <div style="display: flex; justify-content: space-between;">
        <span><i class="fa-solid fa-circle" style="color: var(--color-contacted); font-size: 0.6rem; margin-right: 5px;"></i> Contacted:</span>
        <span style="font-weight: 600;"><?php echo $statusCounts['Contacted']; ?></span>
      </div>
      <div style="display: flex; justify-content: space-between;">
        <span><i class="fa-solid fa-circle" style="color: var(--color-closed); font-size: 0.6rem; margin-right: 5px;"></i> Closed/Completed:</span>
        <span style="font-weight: 600;"><?php echo $statusCounts['Closed']; ?></span>
      </div>
    </div>
  </div>

</div>

<?php
require_once __DIR__ . '/footer.php';
?>
