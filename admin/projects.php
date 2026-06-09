<?php
$page_title = 'Projects';
require 'header.php';
require 'db.php';

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM projects WHERE id = $id");
    header("Location: projects.php?deleted=1"); exit;
}

$msg = '';
if (isset($_GET['saved']))   $msg = '<div class="alert alert-success">✓ Project saved successfully.</div>';
if (isset($_GET['deleted'])) $msg = '<div class="alert alert-success">✓ Project deleted.</div>';

$projects = $conn->query("SELECT * FROM projects ORDER BY sort_order ASC, created_at DESC");
?>
<div class="page-wrap">
  <div class="page-header" style="display:flex;justify-content:space-between;align-items:flex-end;">
    <div>
      <h1>Projects</h1>
      <p>Add, edit, or remove portfolio projects.</p>
    </div>
    <a href="project_form.php" class="btn-primary">+ Add Project</a>
  </div>

  <?= $msg ?>

  <div class="card">
    <div class="table-wrap">
      <table>
        <thead>
          <tr><th>#</th><th>Title</th><th>Year</th><th>Tech Stack</th><th style="text-align:right;">Actions</th></tr>
        </thead>
        <tbody>
        <?php $i=1; while ($row = $projects->fetch_assoc()): ?>
          <tr>
            <td style="color:var(--muted);font-family:'DM Mono',monospace;font-size:0.75rem;"><?= $i++ ?></td>
            <td style="font-weight:500;"><?= htmlspecialchars($row['title']) ?></td>
            <td><span class="badge"><?= htmlspecialchars($row['year']) ?></span></td>
            <td style="max-width:280px;">
              <?php foreach (explode(',', $row['stack']) as $t): ?>
                <span class="badge"><?= htmlspecialchars(trim($t)) ?></span>
              <?php endforeach; ?>
            </td>
            <td style="text-align:right;">
              <a href="project_form.php?id=<?= $row['id'] ?>" class="btn-edit">Edit</a>
              &nbsp;
              <a href="projects.php?delete=<?= $row['id'] ?>" class="btn-danger" onclick="return confirm('Delete this project?')">Delete</a>
            </td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</body></html>
