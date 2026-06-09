<?php
$page_title = 'Skill Form';
require 'header.php';
require 'db.php';

$skill = ['id'=>'','category'=>'','tags'=>'','sort_order'=>0];
$is_edit = false;

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $result = $conn->query("SELECT * FROM skills WHERE id = $id");
    if ($row = $result->fetch_assoc()) {
        $skill = $row;
        $is_edit = true;
    }
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category   = trim($_POST['category'] ?? '');
    $tags       = trim($_POST['tags'] ?? '');
    $sort_order = (int)($_POST['sort_order'] ?? 0);

    if (!$category || !$tags) {
        $error = "Category and tags are required.";
    } else {
        if ($is_edit) {
            $id = (int)$_POST['id'];
            $stmt = $conn->prepare("UPDATE skills SET category=?,tags=?,sort_order=? WHERE id=?");
            $stmt->bind_param("ssii", $category,$tags,$sort_order,$id);
        } else {
            $stmt = $conn->prepare("INSERT INTO skills (category,tags,sort_order) VALUES (?,?,?)");
            $stmt->bind_param("ssi", $category,$tags,$sort_order);
        }
        $stmt->execute();
        header("Location: skills.php?saved=1"); exit;
    }
}
?>
<div class="page-wrap">
  <div class="page-header">
    <h1><?= $is_edit ? 'Edit Skill Category' : 'Add Skill Category' ?></h1>
    <p><?= $is_edit ? 'Update this skill category.' : 'Add a new skill category and its tags.' ?></p>
  </div>

  <?php if ($error): ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>

  <div class="card">
    <div class="card-title"><?= $is_edit ? 'Edit' : 'New' ?> Skill Category</div>
    <form method="POST">
      <?php if ($is_edit): ?><input type="hidden" name="id" value="<?= $skill['id'] ?>"><?php endif; ?>
      <div class="form-grid">
        <div class="form-group">
          <label class="form-label">Category Name *</label>
          <input class="form-input" type="text" name="category" value="<?= htmlspecialchars($skill['category']) ?>" placeholder="e.g. Frontend, Backend, Tools" required>
        </div>
        <div class="form-group">
          <label class="form-label">Sort Order</label>
          <input class="form-input" type="number" name="sort_order" value="<?= $skill['sort_order'] ?>" placeholder="1">
          <span class="form-hint">Lower number = appears first</span>
        </div>
        <div class="form-group span2">
          <label class="form-label">Tags / Technologies *</label>
          <textarea class="form-textarea" name="tags" rows="4" placeholder="HTML5, CSS3, JavaScript, Tailwind CSS, Responsive Design" required><?= htmlspecialchars($skill['tags']) ?></textarea>
          <span class="form-hint">Separate each skill/technology with a comma</span>
        </div>
      </div>

      <!-- Live Preview -->
      <div style="margin-top:1.5rem;padding:1.2rem;background:#141f38;border:1px solid var(--border);">
        <div style="font-family:'DM Mono',monospace;font-size:0.62rem;letter-spacing:0.15em;text-transform:uppercase;color:var(--muted);margin-bottom:0.8rem;">Preview</div>
        <div id="preview-tags" style="display:flex;flex-wrap:wrap;gap:0.4rem;"></div>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn-primary"><?= $is_edit ? 'Update Skill' : 'Add Skill' ?> →</button>
        <a href="skills.php" class="btn-secondary">Cancel</a>
      </div>
    </form>
  </div>
</div>
<script>
  const tagsInput = document.querySelector('textarea[name="tags"]');
  const preview   = document.getElementById('preview-tags');
  function updatePreview() {
    const tags = tagsInput.value.split(',').map(t => t.trim()).filter(Boolean);
    preview.innerHTML = tags.map(t =>
      `<span style="font-size:0.78rem;padding:0.3rem 0.75rem;background:rgba(201,168,76,0.07);border:1px solid rgba(201,168,76,0.15);color:#b8c4d4;">${t}</span>`
    ).join('');
  }
  tagsInput.addEventListener('input', updatePreview);
  updatePreview();
</script>
</body></html>
