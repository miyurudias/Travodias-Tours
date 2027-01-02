<?php
/**
 * Travodias Tours — Inquiry Manager
 */

require_once __DIR__ . '/db.php';

// Handle Action: Status Update
if (isset($_POST['action']) && $_POST['action'] === 'update_status') {
    $id = (int)($_POST['id'] ?? 0);
    $status = $_POST['status'] ?? '';
    
    $validStatuses = ['New', 'In Progress', 'Contacted', 'Closed'];
    if ($id && in_array($status, $validStatuses)) {
        $stmt = $pdo->prepare("UPDATE `inquiries` SET `status` = ? WHERE `id` = ?");
        $stmt->execute([$status, $id]);
    }
    header('Location: inquiries.php');
    exit;
}

// Handle Action: Delete Inquiry
if (isset($_POST['action']) && $_POST['action'] === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id) {
        $stmt = $pdo->prepare("DELETE FROM `inquiries` WHERE `id` = ?");
        $stmt->execute([$id]);
    }
    header('Location: inquiries.php');
    exit;
}

// Fetch Search and Filter parameters
$search = trim($_GET['search'] ?? '');
$status_filter = trim($_GET['status'] ?? '');

$query = "SELECT * FROM `inquiries` WHERE 1=1";
$params = [];

if (!empty($search)) {
    $query .= " AND (`first_name` LIKE :search1 OR `last_name` LIKE :search2 OR `email` LIKE :search3 OR `phone` LIKE :search4 OR `reference_code` LIKE :search5)";
    for ($i = 1; $i <= 5; $i++) $params["search$i"] = "%{$search}%";
}

if (!empty($status_filter)) {
    $query .= " AND `status` = :status";
    $params['status'] = $status_filter;
}

$query .= " ORDER BY `id` DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$inquiries = $stmt->fetchAll();

require_once __DIR__ . '/header.php';
?>

<div class="admin-header">
  <div class="admin-title-wrap">
    <h1>Trip Inquiries</h1>
    <p>Manage bookings, preferences, and communicate with travelers.</p>
  </div>
</div>

<!-- Filters & Search -->
<div class="admin-card">
  <form action="inquiries.php" method="GET" class="filters-row">
    <div class="search-wrap">
      <i class="fa-solid fa-magnifying-glass search-icon"></i>
      <input type="text" name="search" class="form-control search-input" placeholder="Search by name, email, ref code..." value="<?php echo htmlspecialchars($search); ?>">
    </div>
    
    <div class="filter-controls">
      <select name="status" class="form-control" onchange="this.form.submit()">
        <option value="">All Statuses</option>
        <option value="New" <?php echo $status_filter === 'New' ? 'selected' : ''; ?>>New</option>
        <option value="In Progress" <?php echo $status_filter === 'In Progress' ? 'selected' : ''; ?>>In Progress</option>
        <option value="Contacted" <?php echo $status_filter === 'Contacted' ? 'selected' : ''; ?>>Contacted</option>
        <option value="Closed" <?php echo $status_filter === 'Closed' ? 'selected' : ''; ?>>Closed</option>
      </select>
      
      <?php if (!empty($search) || !empty($status_filter)): ?>
        <a href="inquiries.php" class="btn btn-outline">Clear Filters</a>
      <?php endif; ?>
      <button type="submit" class="btn btn-gold">Filter</button>
    </div>
  </form>
</div>

<!-- Inquiries Table -->
<div class="admin-card">
  <div class="table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Ref Code</th>
          <th>Received At</th>
          <th>Client Name</th>
          <th>Travel Date</th>
          <th>Selected Package</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($inquiries)): ?>
          <tr>
            <td colspan="7" style="text-align: center; color: var(--text-muted); padding: 40px;">
              No matching inquiries found.
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($inquiries as $inq): ?>
            <tr>
              <td style="font-weight: 600; color: var(--gold);"><?php echo htmlspecialchars($inq['reference_code']); ?></td>
              <td><?php echo date('d M Y H:i', strtotime($inq['created_at'])); ?></td>
              <td>
                <div style="font-weight: 600;"><?php echo htmlspecialchars($inq['first_name'] . ' ' . $inq['last_name']); ?></div>
                <div style="font-size: 0.75rem; color: var(--text-muted);"><?php echo htmlspecialchars($inq['email']); ?> | <?php echo htmlspecialchars($inq['phone']); ?></div>
              </td>
              <td><?php echo date('d M Y', strtotime($inq['travel_date'])); ?></td>
              <td><?php echo htmlspecialchars($inq['interest_package']); ?></td>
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
                  <button type="button" class="btn btn-outline" style="padding: 6px 12px; font-size: 0.8rem;" 
                          onclick="openInquiryModal(<?php echo htmlspecialchars(json_encode($inq), ENT_QUOTES, 'UTF-8'); ?>)">
                    <i class="fa-solid fa-eye"></i> View
                  </button>
                  
                  <form method="POST" action="inquiries.php"><?= csrfField() ?><input type="hidden" name="action" value="update_status"><input type="hidden" name="id" value="<?= (int)$inq['id'] ?>"><select name="status" class="form-control" style="padding: 4px 8px; font-size: 0.8rem; height: auto;" 
                          onchange="this.form.submit()">
                    <option value="New" <?php echo $inq['status'] === 'New' ? 'selected' : ''; ?>>New</option>
                    <option value="In Progress" <?php echo $inq['status'] === 'In Progress' ? 'selected' : ''; ?>>In Progress</option>
                    <option value="Contacted" <?php echo $inq['status'] === 'Contacted' ? 'selected' : ''; ?>>Contacted</option>
                    <option value="Closed" <?php echo $inq['status'] === 'Closed' ? 'selected' : ''; ?>>Closed</option>
                  </select></form>
                  
                  <form method="POST" action="inquiries.php" style="display:inline"><?= csrfField() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$inq['id'] ?>"><button type="submit" aria-label="Delete" class="btn btn-danger" style="padding: 6px 10px;" 
                     onclick="return confirm('Are you sure you want to delete this inquiry?')">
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

<!-- Detail Modal Overlay -->
<div class="modal-overlay" id="inquiry-modal" onclick="closeInquiryModal()">
  <div class="modal-card" onclick="event.stopPropagation()">
    <div class="modal-header">
      <h2 style="font-family: var(--font-serif);"><i class="fa-solid fa-receipt"></i> Inquiry Details (<span id="modal-ref"></span>)</h2>
      <button class="modal-close" onclick="closeInquiryModal()"><i class="fa-solid fa-xmark"></i></button>
    </div>
    
    <div class="modal-body">
      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
        <div>
          <h4 style="color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase;">Client Name</h4>
          <p style="font-size: 1.1rem; font-weight: 600;" id="modal-client-name"></p>
        </div>
        <div>
          <h4 style="color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase;">Received At</h4>
          <p id="modal-received-date"></p>
        </div>
        <div>
          <h4 style="color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase;">Email Address</h4>
          <p><a href="" id="modal-email-link" style="color: var(--gold); font-weight: 500;"></a></p>
        </div>
        <div>
          <h4 style="color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase;">Phone Number</h4>
          <p id="modal-phone"></p>
        </div>
        <div>
          <h4 style="color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase;">Travel Date</h4>
          <p id="modal-travel-date" style="font-weight: 500;"></p>
        </div>
        <div>
          <h4 style="color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase;">Travelers</h4>
          <p id="modal-travelers"></p>
        </div>
        <div style="grid-column: 1 / -1;">
          <h4 style="color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase;">Selected Package / Subject</h4>
          <p style="font-size: 1.1rem; font-weight: 600; color: var(--gold);" id="modal-package"></p>
        </div>
        <div style="grid-column: 1 / -1;">
          <h4 style="color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase;">Special Requests & Preferences</h4>
          <div style="background: rgba(255,255,255,0.03); border: 1px solid var(--border-light); border-radius: 8px; padding: 15px; font-size: 0.95rem; white-space: pre-wrap;" id="modal-requests"></div>
        </div>
      </div>
      
      <div style="border-top: 1px solid var(--border-light); padding-top: 20px; display: flex; justify-content: space-between; align-items: center;">
        <div>
          <span class="badge" id="modal-status-badge"></span>
        </div>
        
        <div class="btn-group">
          <!-- WhatsApp Contact Button -->
          <a href="" id="modal-whatsapp-contact" target="_blank" class="btn btn-whatsapp">
            <i class="fa-brands fa-whatsapp"></i> Chat on WhatsApp
          </a>
          
          <!-- Mailto Contact Button -->
          <a href="" id="modal-email-contact" class="btn btn-email">
            <i class="fa-solid fa-envelope"></i> Send Email Response
          </a>
          
          <button type="button" class="btn btn-outline" onclick="closeInquiryModal()">Close</button>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
function openInquiryModal(inq) {
  document.getElementById('modal-ref').textContent = inq.reference_code;
  document.getElementById('modal-client-name').textContent = inq.first_name + ' ' + inq.last_name;
  
  // Format Date
  const recDate = new Date(inq.created_at);
  document.getElementById('modal-received-date').textContent = recDate.toLocaleDateString('en-US', { day: 'numeric', month: 'short', year: 'numeric' }) + ' ' + recDate.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
  
  document.getElementById('modal-email-link').href = "mailto:" + inq.email;
  document.getElementById('modal-email-link').textContent = inq.email;
  document.getElementById('modal-phone').textContent = inq.phone;
  
  const travDate = new Date(inq.travel_date);
  document.getElementById('modal-travel-date').textContent = travDate.toLocaleDateString('en-US', { day: 'numeric', month: 'short', year: 'numeric' });
  document.getElementById('modal-travelers').textContent = inq.travelers;
  document.getElementById('modal-package').textContent = inq.interest_package;
  document.getElementById('modal-requests').textContent = inq.requests || "No special preferences or comments added.";
  
  // Set badge
  const badge = document.getElementById('modal-status-badge');
  badge.className = 'badge';
  badge.textContent = inq.status;
  if (inq.status === 'New') badge.classList.add('badge-new');
  else if (inq.status === 'In Progress') badge.classList.add('badge-progress');
  else if (inq.status === 'Contacted') badge.classList.add('badge-contacted');
  else if (inq.status === 'Closed') badge.classList.add('badge-closed');
  
  // Setup WhatsApp link
  const cleanPhone = inq.phone.replace(/[^0-9]/g, '');
  let finalPhone = cleanPhone;
  if (cleanPhone.length === 9 && cleanPhone[0] === '7') {
      finalPhone = '94' + cleanPhone;
  } else if (cleanPhone.length === 10 && cleanPhone[0] === '0') {
      finalPhone = '94' + cleanPhone.substring(1);
  }
  const waMsg = "Hi " + inq.first_name + ", this is Miyuru Sandeepa from Travodias Tours regarding your inquiry " + inq.reference_code + " for the \"" + inq.interest_package + "\". Let's build your perfect Ceylon getaway!";
  document.getElementById('modal-whatsapp-contact').href = "https://wa.me/" + finalPhone + "?text=" + encodeURIComponent(waMsg);
  
  // Setup Email contact link
  const emailSubject = "Travodias Tours — Booking Inquiry " + inq.reference_code;
  const emailBody = "Hi " + inq.first_name + ",\n\nThank you for choosing Travodias Tours & Travels. We have received your booking inquiry " + inq.reference_code + " for the \"" + inq.interest_package + "\".\n\n[Add your response here]\n\nBest regards,\nMiyuru Sandeepa\nCeylon Travel Specialist\nTravodias Tours";
  document.getElementById('modal-email-contact').href = "mailto:" + inq.email + "?subject=" + encodeURIComponent(emailSubject) + "&body=" + encodeURIComponent(emailBody);
  
  // Show Modal
  document.getElementById('inquiry-modal').classList.add('active');
}

function closeInquiryModal() {
  document.getElementById('inquiry-modal').classList.remove('active');
}
</script>

<?php
require_once __DIR__ . '/footer.php';
?>
