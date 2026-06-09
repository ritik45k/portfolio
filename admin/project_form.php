<?php
$page_title = 'Project Form';
require 'header.php';
require 'db.php';

$project = ['id'=>'','title'=>'','year'=>date('Y'),'stack'=>'','description'=>'','points'=>'','sort_order'=>0];
$is_edit = false;

// Load existing project for edit
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $result = $conn->query("SELECT * FROM projects WHERE id = $id");
    if ($row = $result->fetch_assoc()) {
        $project = $row;
        $is_edit = true;
    }
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $year        = trim($_POST['year'] ?? '');
    $stack       = trim($_POST['stack'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $points      = trim($_POST['points'] ?? '');
    $sort_order  = (int)($_POST['sort_order'] ?? 0);

    if (!$title) {
        $error = "Title is required.";
    } else {
        if ($is_edit) {
            $id = (int)$_POST['id'];
            $stmt = $conn->prepare("UPDATE projects SET title=?,year=?,stack=?,description=?,points=?,sort_order=? WHERE id=?");
            $stmt->bind_param("sssssii", $title,$year,$stack,$description,$points,$sort_order,$id);
        } else {
            $stmt = $conn->prepare("INSERT INTO projects (title,year,stack,description,points,sort_order) VALUES (?,?,?,?,?,?)");
            $stmt->bind_param("sssssi", $title,$year,$stack,$description,$points,$sort_order);
        }
        $stmt->execute();
        header("Location: projects.php?saved=1"); exit;
    }
}
?>
<div class="page-wrap">
  <div class="page-header">
    <h1><?= $is_edit ? 'Edit Project' : 'Add Project' ?></h1>
    <p><?= $is_edit ? 'Update the project details below.' : 'Fill in the details to add a new project.' ?></p>
  </div>

  <?php if ($error): ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>

  <div class="card">
    <div class="card-title"><?= $is_edit ? 'Edit' : 'New' ?> Project Details</div>
    <form method="POST">
      <?php if ($is_edit): ?><input type="hidden" name="id" value="<?= $project['id'] ?>"><?php endif; ?>
      <div class="form-grid">
        <div class="form-group">
          <label class="form-label">Project Title *</label>
          <input class="form-input" type="text" name="title" value="<?= htmlspecialchars($project['title']) ?>" placeholder="e.g. Car Rental System" required>
        </div>
        <div class="form-group">
          <label class="form-label">Year</label>
          <input class="form-input" type="text" name="year" value="<?= htmlspecialchars($project['year']) ?>" placeholder="2024">
        </div>
        <div class="form-group span2">
          <label class="form-label">Tech Stack</label>
          <input class="form-input" type="text" name="stack" value="<?= htmlspecialchars($project['stack']) ?>" placeholder="PHP, Laravel, MySQL, JavaScript, Tailwind CSS">
          <span class="form-hint">Separate technologies with commas</span>
        </div>
        <div class="form-group span2">
          <label class="form-label">Short Description</label>
          <input class="form-input" type="text" name="description" value="<?= htmlspecialchars($project['description']) ?>" placeholder="Brief one-line description">
        </div>
        <div class="form-group span2">
          <label class="form-label">Project Points / Bullet Points</label>
          <textarea class="form-textarea" name="points" rows="6" placeholder="Write each point on a new line:&#10;Designed and developed a full-stack application...&#10;Implemented role-based access control...&#10;Built a normalized database schema..."><?= htmlspecialchars($project['points']) ?></textarea>
          <span class="form-hint">Each line becomes one bullet point on the portfolio</span>
        </div>
        <div class="form-group">
          <label class="form-label">Sort Order</label>
          <input class="form-input" type="number" name="sort_order" value="<?= $project['sort_order'] ?>" placeholder="0">
          <span class="form-hint">Lower number = appears first</span>
        </div>
      </div>
      <div class="form-actions">
        <button type="submit" class="btn-primary"><?= $is_edit ? 'Update Project' : 'Add Project' ?> →</button>
        <a href="projects.php" class="btn-secondary">Cancel</a>
      </div>
    </form>
  </div>
</div>
</body></html>
