<?php
session_start();
if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php"); exit;
}

require 'db.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    if ($username && $password) {
        $stmt = $conn->prepare("SELECT id, password FROM admin_users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_user'] = $username;
            header("Location: dashboard.php"); exit;
        } else {
            $error = "Invalid username or password.";
        }
    } else {
        $error = "Please fill in all fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Admin Login — Portfolio</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400&display=swap" rel="stylesheet">
  <style>
    :root{--navy:#0a0f1e;--navy2:#0f1729;--gold:#c9a84c;--gold2:#e8c96a;--cream:#f5f0e8;--muted:#8a95a8;--border:rgba(201,168,76,0.18);}
    *{box-sizing:border-box;margin:0;padding:0;}
    body{font-family:'DM Sans',sans-serif;background:var(--navy);color:var(--cream);min-height:100vh;display:flex;align-items:center;justify-content:center;}
    .login-wrap{width:100%;max-width:420px;padding:1rem;}
    .login-logo{font-family:'Playfair Display',serif;font-size:1.5rem;color:var(--gold);text-align:center;margin-bottom:0.4rem;}
    .login-sub{text-align:center;font-size:0.8rem;color:var(--muted);letter-spacing:0.15em;text-transform:uppercase;font-family:'DM Mono',monospace;margin-bottom:2.5rem;}
    .login-card{background:#0f1729;border:1px solid var(--border);padding:2.5rem;}
    .login-card h2{font-family:'Playfair Display',serif;font-size:1.4rem;margin-bottom:1.8rem;color:var(--cream);}
    .form-group{margin-bottom:1.2rem;}
    .form-label{display:block;font-family:'DM Mono',monospace;font-size:0.65rem;letter-spacing:0.15em;text-transform:uppercase;color:var(--muted);margin-bottom:0.4rem;}
    .form-input{width:100%;background:#141f38;border:1px solid var(--border);color:var(--cream);padding:0.85rem 1rem;font-family:'DM Sans',sans-serif;font-size:0.9rem;outline:none;transition:border-color 0.25s;}
    .form-input:focus{border-color:var(--gold);}
    .btn{width:100%;padding:0.9rem;background:var(--gold);color:#0a0f1e;font-weight:600;font-size:0.85rem;letter-spacing:0.08em;text-transform:uppercase;border:none;cursor:pointer;transition:background 0.25s;}
    .btn:hover{background:var(--gold2);}
    .error{background:rgba(200,50,50,0.1);border:1px solid rgba(200,50,50,0.3);color:#e88;font-size:0.82rem;padding:0.75rem 1rem;margin-bottom:1.2rem;}
  </style>
</head>
<body>
<div class="login-wrap">
  <div class="login-logo">Ritik Vishwakarma</div>
  <div class="login-sub">Portfolio Admin</div>
  <div class="login-card">
    <h2>Sign In</h2>
    <?php if ($error): ?><div class="error"><?= $error ?></div><?php endif; ?>
    <form method="POST">
      <div class="form-group">
        <label class="form-label">Username</label>
        <input class="form-input" type="text" name="username" required autofocus>
      </div>
      <div class="form-group">
        <label class="form-label">Password</label>
        <input class="form-input" type="password" name="password" required>
      </div>
      <button class="btn" type="submit">Login →</button>
    </form>
  </div>
</div>
</body>
</html>
