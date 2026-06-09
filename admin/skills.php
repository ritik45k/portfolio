<?php
$page_title = 'Skills';
require 'header.php';
require 'db.php';

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM skills WHERE id = $id");
    header("Location: skills.php?deleted=1"); exit;
}

$msg = '';
if (isset($_GET['saved']))   $msg = '<div class="alert alert-success">✓ Skill saved successfully.</div>';
if (isset($_GET['deleted'])) $msg = '<div class="alert alert-success">✓ Skill category deleted.</div>';

$skills = $conn->query("SELECT * FROM skills ORDER BY sort_order ASC, created_at ASC");
?>
<div class="page-wrap">
  <div class="page-header" style="display:flex;justify-content:space-between;align-items:flex-end;">
    <div>
      <h1>Skills</h1>
      <p>Manage skill categories and their tags.</p>
    </div>
    <a href="skill_form.php" class="btn-primary">+ Add Skill Category</a>
  </div>

  <?= $msg ?>

  <div class="card">
    <div class="table-wrap">
      <table>
        <thead>
          <tr><th>#</th><th>Category</th><th>Tags</th><th>Order</th><th style="text-align:right;">Actions</th></tr>
        </thead>
        <tbody>
        <?php $i=1; while ($row = $skills->fetch_assoc()): ?>
          <tr>
            <td style="color:var(--muted);font-family:'DM Mono',monospace;font-size:0.75rem;"><?= $i++ ?></td>
            <td style="font-weight:600;color:var(--gold);"><?= htmlspecialchars($row['category']) ?></td>
            <td style="max-width:340px;">
              <?php foreach (explode(',', $row['tags']) as $tag): ?>
                <span class="badge"><?= htmlspecialchars(trim($tag)) ?></span>
              <?php endforeach; ?>
            </td>
            <td style="color:var(--muted);font-family:'DM Mono',monospace;font-size:0.8rem;"><?= $row['sort_order'] ?></td>
            <td style="text-align:right;">
              <a href="skill_form.php?id=<?= $row['id'] ?>" class="btn-edit">Edit</a>
              &nbsp;
              <a href="skills.php?delete=<?= $row['id'] ?>" class="btn-danger" onclick="return confirm('Delete this skill category?')">Delete</a>
            </td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</body></html>
