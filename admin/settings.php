<?php
$page_title = 'Settings';
require 'header.php';
require 'db.php';

$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current  = $_POST['current_password'] ?? '';
    $new      = $_POST['new_password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    // Fetch current hash
    $stmt = $conn->prepare("SELECT password FROM admin_users WHERE id = ?");
    $stmt->bind_param("i", $_SESSION['admin_id']);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if (!password_verify($current, $user['password'])) {
        $error = "Current password is incorrect.";
    } elseif (strlen($new) < 6) {
        $error = "New password must be at least 6 characters.";
    } elseif ($new !== $confirm) {
        $error = "New passwords do not match.";
    } else {
        $hashed = password_hash($new, PASSWORD_DEFAULT);
        $upd = $conn->prepare("UPDATE admin_users SET password = ? WHERE id = ?");
        $upd->bind_param("si", $hashed, $_SESSION['admin_id']);
        $upd->execute();
        $success = "Password changed successfully.";
    }
}
?>
<div class="page-wrap">
  <div class="page-header">
    <h1>Settings</h1>
    <p>Manage your admin account settings.</p>
  </div>

  <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;align-items:start;">

    <!-- Change Password -->
    <div class="card">
      <div class="card-title">Change Password</div>
      <?php if ($success): ?><div class="alert alert-success">✓ <?= $success ?></div><?php endif; ?>
      <?php if ($error):   ?><div class="alert alert-error">✗ <?= $error ?></div><?php endif; ?>
      <form method="POST">
        <div class="form-group" style="margin-bottom:1rem;">
          <label class="form-label">Current Password</label>
          <input class="form-input" type="password" name="current_password" required>
        </div>
        <div class="form-group" style="margin-bottom:1rem;">
          <label class="form-label">New Password</label>
          <input class="form-input" type="password" name="new_password" id="new_pass" required>
          <span class="form-hint">Minimum 6 characters</span>
        </div>
        <div class="form-group" style="margin-bottom:1.5rem;">
          <label class="form-label">Confirm New Password</label>
          <input class="form-input" type="password" name="confirm_password" id="confirm_pass" required>
          <span id="match-msg" style="font-size:0.72rem;"></span>
        </div>
        <button type="submit" class="btn-primary">Update Password →</button>
      </form>
    </div>

    <!-- Account Info -->
    <div class="card">
      <div class="card-title">Account Info</div>
      <div style="display:flex;flex-direction:column;gap:1rem;">
        <div style="padding:1rem;background:#141f38;border:1px solid var(--border);">
          <div style="font-family:'DM Mono',monospace;font-size:0.62rem;letter-spacing:0.12em;text-transform:uppercase;color:var(--muted);margin-bottom:0.3rem;">Username</div>
          <div style="font-size:0.95rem;color:var(--cream);"><?= htmlspecialchars($_SESSION['admin_user']) ?></div>
        </div>
        <div style="padding:1rem;background:#141f38;border:1px solid var(--border);">
          <div style="font-family:'DM Mono',monospace;font-size:0.62rem;letter-spacing:0.12em;text-transform:uppercase;color:var(--muted);margin-bottom:0.3rem;">Role</div>
          <div style="font-size:0.95rem;color:var(--gold);">Administrator</div>
        </div>
        <div style="padding:1rem;background:#141f38;border:1px solid var(--border);">
          <div style="font-family:'DM Mono',monospace;font-size:0.62rem;letter-spacing:0.12em;text-transform:uppercase;color:var(--muted);margin-bottom:0.3rem;">Session</div>
          <div style="font-size:0.88rem;color:var(--muted);">Active since page load</div>
        </div>
        <a href="logout.php" class="btn-danger" style="justify-content:center;padding:0.75rem;">Logout of Admin Panel</a>
      </div>
    </div>

  </div>
</div>
<script>
  const np = document.getElementById('new_pass');
  const cp = document.getElementById('confirm_pass');
  const msg = document.getElementById('match-msg');
  function checkMatch() {
    if (!cp.value) { msg.textContent=''; return; }
    if (np.value === cp.value) {
      msg.textContent = '✓ Passwords match'; msg.style.color = 'var(--green)';
    } else {
      msg.textContent = '✗ Passwords do not match'; msg.style.color = '#e88';
    }
  }
  np.addEventListener('input', checkMatch);
  cp.addEventListener('input', checkMatch);
</script>
</body></html>
