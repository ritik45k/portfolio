<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php"); exit;
}
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title><?= $page_title ?? 'Admin' ?> — Portfolio Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400&display=swap" rel="stylesheet">
  <style>
    :root{--navy:#0a0f1e;--navy2:#0f1729;--navy3:#141f38;--gold:#c9a84c;--gold2:#e8c96a;--cream:#f5f0e8;--muted:#8a95a8;--border:rgba(201,168,76,0.18);--red:#e05555;--green:#55b87a;}
    *{box-sizing:border-box;margin:0;padding:0;}
    body{font-family:'DM Sans',sans-serif;background:var(--navy);color:var(--cream);min-height:100vh;}

    /* NAV */
    nav{position:fixed;top:0;left:0;right:0;z-index:100;display:flex;justify-content:space-between;align-items:center;padding:0 2.5rem;height:62px;background:rgba(10,15,30,0.97);border-bottom:1px solid var(--border);backdrop-filter:blur(10px);}
    .nav-logo{font-family:'Playfair Display',serif;font-size:1.1rem;color:var(--gold);text-decoration:none;}
    .nav-links{display:flex;align-items:center;gap:0.3rem;}
    .nav-links a{font-size:0.78rem;font-weight:500;letter-spacing:0.1em;text-transform:uppercase;color:var(--muted);text-decoration:none;padding:0.45rem 0.9rem;border:1px solid transparent;transition:all 0.2s;}
    .nav-links a:hover,.nav-links a.active{color:var(--gold);border-color:var(--border);}
    .nav-right{display:flex;align-items:center;gap:1rem;}
    .nav-user{font-family:'DM Mono',monospace;font-size:0.68rem;color:var(--muted);letter-spacing:0.1em;}
    .nav-user span{color:var(--gold);}
    .btn-logout{font-size:0.72rem;padding:0.4rem 0.9rem;background:transparent;border:1px solid rgba(200,50,50,0.3);color:#e88;text-decoration:none;letter-spacing:0.1em;text-transform:uppercase;transition:all 0.2s;}
    .btn-logout:hover{background:rgba(200,50,50,0.1);border-color:#e05555;}

    /* VIEW SITE LINK */
    .btn-viewsite{font-size:0.72rem;padding:0.4rem 0.9rem;background:transparent;border:1px solid var(--border);color:var(--gold);text-decoration:none;letter-spacing:0.1em;text-transform:uppercase;transition:all 0.2s;}
    .btn-viewsite:hover{border-color:var(--gold);background:rgba(201,168,76,0.06);}

    /* LAYOUT */
    .page-wrap{padding:5rem 2.5rem 3rem;max-width:1100px;margin:0 auto;}
    .page-header{margin-bottom:2.5rem;padding-bottom:1.5rem;border-bottom:1px solid var(--border);}
    .page-header h1{font-family:'Playfair Display',serif;font-size:2rem;color:var(--cream);}
    .page-header p{color:var(--muted);font-size:0.88rem;margin-top:0.3rem;}

    /* CARDS */
    .card{background:#0f1729;border:1px solid var(--border);padding:2rem;margin-bottom:1.5rem;}
    .card-title{font-family:'DM Mono',monospace;font-size:0.7rem;letter-spacing:0.2em;text-transform:uppercase;color:var(--gold);margin-bottom:1.5rem;}

    /* FORMS */
    .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:1rem;}
    .form-grid.full{grid-template-columns:1fr;}
    .form-group{display:flex;flex-direction:column;gap:0.4rem;}
    .form-group.span2{grid-column:span 2;}
    .form-label{font-family:'DM Mono',monospace;font-size:0.62rem;letter-spacing:0.15em;text-transform:uppercase;color:var(--muted);}
    .form-input,.form-textarea,.form-select{background:#141f38;border:1px solid var(--border);color:var(--cream);padding:0.75rem 0.9rem;font-family:'DM Sans',sans-serif;font-size:0.88rem;outline:none;transition:border-color 0.25s;width:100%;}
    .form-input:focus,.form-textarea:focus,.form-select:focus{border-color:var(--gold);}
    .form-textarea{resize:vertical;min-height:110px;}
    .form-hint{font-size:0.72rem;color:var(--muted);}

    /* BUTTONS */
    .btn-primary{display:inline-flex;align-items:center;gap:0.4rem;padding:0.7rem 1.6rem;background:var(--gold);color:#0a0f1e;font-weight:600;font-size:0.8rem;letter-spacing:0.08em;text-transform:uppercase;border:none;cursor:pointer;text-decoration:none;transition:background 0.2s;}
    .btn-primary:hover{background:var(--gold2);}
    .btn-secondary{display:inline-flex;align-items:center;gap:0.4rem;padding:0.7rem 1.6rem;background:transparent;color:var(--muted);font-weight:500;font-size:0.8rem;letter-spacing:0.08em;text-transform:uppercase;border:1px solid var(--border);cursor:pointer;text-decoration:none;transition:all 0.2s;}
    .btn-secondary:hover{border-color:var(--gold);color:var(--gold);}
    .btn-danger{display:inline-flex;align-items:center;padding:0.5rem 1rem;background:transparent;color:var(--red);font-size:0.75rem;letter-spacing:0.08em;text-transform:uppercase;border:1px solid rgba(200,50,50,0.25);cursor:pointer;text-decoration:none;transition:all 0.2s;}
    .btn-danger:hover{background:rgba(200,50,50,0.1);}
    .btn-edit{display:inline-flex;align-items:center;padding:0.5rem 1rem;background:transparent;color:var(--gold);font-size:0.75rem;letter-spacing:0.08em;text-transform:uppercase;border:1px solid var(--border);cursor:pointer;text-decoration:none;transition:all 0.2s;}
    .btn-edit:hover{border-color:var(--gold);}
    .form-actions{display:flex;gap:0.8rem;margin-top:1.5rem;align-items:center;}

    /* TABLE */
    .table-wrap{overflow-x:auto;}
    table{width:100%;border-collapse:collapse;}
    th{font-family:'DM Mono',monospace;font-size:0.62rem;letter-spacing:0.15em;text-transform:uppercase;color:var(--muted);padding:0.7rem 1rem;text-align:left;border-bottom:1px solid var(--border);}
    td{padding:0.9rem 1rem;border-bottom:1px solid rgba(201,168,76,0.07);font-size:0.87rem;vertical-align:middle;}
    tr:last-child td{border-bottom:none;}
    tr:hover td{background:rgba(201,168,76,0.03);}

    /* ALERT */
    .alert{padding:0.85rem 1.1rem;font-size:0.85rem;margin-bottom:1.5rem;border:1px solid;}
    .alert-success{background:rgba(85,184,122,0.08);border-color:rgba(85,184,122,0.3);color:var(--green);}
    .alert-error{background:rgba(200,50,50,0.08);border-color:rgba(200,50,50,0.3);color:#e88;}

    /* BADGE */
    .badge{display:inline-block;font-family:'DM Mono',monospace;font-size:0.65rem;padding:0.2rem 0.6rem;background:rgba(201,168,76,0.1);border:1px solid rgba(201,168,76,0.2);color:var(--gold);margin:0.15rem;}
  </style>
</head>
<body>
<nav>
  <a href="dashboard.php" class="nav-logo">Portfolio Admin</a>
  <div class="nav-links">
    <a href="dashboard.php" class="<?= $current_page==='dashboard.php'?'active':'' ?>">Dashboard</a>
    <a href="projects.php" class="<?= $current_page==='projects.php'||$current_page==='project_form.php'?'active':'' ?>">Projects</a>
    <a href="skills.php" class="<?= $current_page==='skills.php'||$current_page==='skill_form.php'?'active':'' ?>">Skills</a>
    <a href="settings.php" class="<?= $current_page==='settings.php'?'active':'' ?>">Settings</a>
  </div>
  <div class="nav-right">
    <div class="nav-user">Logged in as <span><?= htmlspecialchars($_SESSION['admin_user']) ?></span></div>
    <a href="../index.php" target="_blank" class="btn-viewsite">View Site</a>
    <a href="logout.php" class="btn-logout">Logout</a>
  </div>
</nav>
