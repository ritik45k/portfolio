<?php
$page_title = 'Dashboard';
require 'header.php';
require 'db.php';

$projects_count = $conn->query("SELECT COUNT(*) FROM projects")->fetch_row()[0];
$skills_count   = $conn->query("SELECT COUNT(*) FROM skills")->fetch_row()[0];

$recent_projects = $conn->query("SELECT title, year, created_at FROM projects ORDER BY created_at DESC LIMIT 5");
?>
<div class="page-wrap">
  <div class="page-header">
    <h1>Dashboard</h1>
    <p>Welcome back, <?= htmlspecialchars($_SESSION['admin_user']) ?>. Manage your portfolio content below.</p>
  </div>

  <!-- Stats -->
  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1.2rem;margin-bottom:2.5rem;">
    <div class="card" style="margin:0;text-align:center;padding:2rem;">
      <div style="font-family:'Playfair Display',serif;font-size:3rem;color:var(--gold);line-height:1;"><?= $projects_count ?></div>
      <div style="font-family:'DM Mono',monospace;font-size:0.68rem;letter-spacing:0.2em;text-transform:uppercase;color:var(--muted);margin-top:0.5rem;">Projects</div>
    </div>
    <div class="card" style="margin:0;text-align:center;padding:2rem;">
      <div style="font-family:'Playfair Display',serif;font-size:3rem;color:var(--gold);line-height:1;"><?= $skills_count ?></div>
      <div style="font-family:'DM Mono',monospace;font-size:0.68rem;letter-spacing:0.2em;text-transform:uppercase;color:var(--muted);margin-top:0.5rem;">Skill Categories</div>
    </div>
    <div class="card" style="margin:0;display:flex;flex-direction:column;justify-content:center;align-items:center;gap:0.8rem;padding:2rem;">
      <a href="project_form.php" class="btn-primary" style="width:100%;justify-content:center;">+ Add Project</a>
      <a href="skill_form.php" class="btn-secondary" style="width:100%;justify-content:center;">+ Add Skill</a>
    </div>
  </div>

  <!-- Recent Projects -->
  <div class="card">
    <div class="card-title">Recent Projects</div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Title</th><th>Year</th><th>Added</th><th>Action</th></tr></thead>
        <tbody>
        <?php while ($row = $recent_projects->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($row['title']) ?></td>
            <td><span class="badge"><?= $row['year'] ?></span></td>
            <td style="color:var(--muted);font-size:0.8rem;"><?= date('M d, Y', strtotime($row['created_at'])) ?></td>
            <td><a href="projects.php" class="btn-edit">Manage</a></td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</body></html>
