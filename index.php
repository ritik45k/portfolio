<?php
require_once __DIR__ . '/admin/db.php';

$name     = "Ritik Vishwakarma";
$role     = "Full-Stack Web Developer";
$tagline  = "BCA Student · Fresher · Problem Solver";
$location = "Prayagraj, Uttar Pradesh, India";
$email    = "ritikofficial995@gmail.com";
$phone    = "+91-9250098732";
$linkedin = "https://linkedin.com/in/ritik-vishwakarma-440940347";
$github   = "https://github.com/ritik45k";

$summary = "Motivated and detail-oriented BCA student (2023–2026) with strong hands-on experience in full-stack web development. Proficient in building scalable, responsive web applications using modern frontend and backend technologies. Passionate about writing clean, efficient code and delivering practical solutions.";

// Load skills from DB
$skills = [];
$skills_result = $conn->query("SELECT * FROM skills ORDER BY sort_order ASC");
while ($row = $skills_result->fetch_assoc()) {
    $skills[$row['category']] = array_map('trim', explode(',', $row['tags']));
}

// Load projects from DB
$projects = [];
$projects_result = $conn->query("SELECT * FROM projects ORDER BY sort_order ASC, created_at DESC");
while ($row = $projects_result->fetch_assoc()) {
    $projects[] = [
        "title"  => $row['title'],
        "year"   => $row['year'],
        "stack"  => array_map('trim', explode(',', $row['stack'])),
        "points" => array_values(array_filter(array_map('trim', explode("\n", $row['points'])))),
    ];
}

$education = [
  [
    "degree"  => "Bachelor of Computer Applications (BCA)",
    "inst"    => "United Institute of Management, Prayagraj",
    "period"  => "2023 – 2026 (Expected)",
    "courses" => "DSA, DBMS, Web Technologies, OOP, Computer Networks, Software Engineering, OS",
  ],
  [
    "degree"  => "Senior Secondary (10th & 12th)",
    "inst"    => "St. Vishna R.R.N Public School, Prayagraj",
    "period"  => "Completed 2023",
    "courses" => "",
  ],
];

$achievements = [
  "Completed Full-Stack Web Development curriculum via freeCodeCamp and W3Schools.",
  "Built and deployed multiple end-to-end web applications across the full software development lifecycle.",
  "Participated in college-level technical fests, coding competitions, and hackathons.",
  "Consistently self-learning new frameworks and tools through official documentation and online resources.",
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= $name ?> — Portfolio</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
  <style>
    :root {
      --navy:    #0a0f1e;
      --navy2:   #0f1729;
      --navy3:   #141f38;
      --gold:    #c9a84c;
      --gold2:   #e8c96a;
      --cream:   #f5f0e8;
      --muted:   #8a95a8;
      --border:  rgba(201,168,76,0.18);
      --card:    rgba(15,23,41,0.85);
      --glow:    0 0 40px rgba(201,168,76,0.08);
    }
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    html { scroll-behavior: smooth; }

    body {
      font-family: 'DM Sans', sans-serif;
      background: var(--navy);
      color: var(--cream);
      line-height: 1.7;
      overflow-x: hidden;
    }

    /* ---------- NAV ---------- */
    nav {
      position: fixed; top: 0; left: 0; right: 0; z-index: 100;
      display: flex; justify-content: space-between; align-items: center;
      padding: 1.2rem 5vw;
      background: rgba(10,15,30,0.92);
      backdrop-filter: blur(12px);
      border-bottom: 1px solid var(--border);
    }
    .nav-logo {
      font-family: 'Playfair Display', serif;
      font-size: 1.3rem;
      color: var(--gold);
      letter-spacing: 0.04em;
    }
    .nav-links { display: flex; gap: 2.2rem; list-style: none; }
    .nav-links a {
      font-size: 0.82rem;
      font-weight: 500;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--muted);
      text-decoration: none;
      transition: color 0.25s;
    }
    .nav-links a:hover { color: var(--gold2); }

    /* ---------- HERO ---------- */
    #hero {
      min-height: 100vh;
      display: flex; align-items: center;
      padding: 0 5vw;
      position: relative;
      overflow: hidden;
    }
    .hero-bg {
      position: absolute; inset: 0; z-index: 0;
      background:
        radial-gradient(ellipse 70% 60% at 80% 40%, rgba(201,168,76,0.06) 0%, transparent 70%),
        radial-gradient(ellipse 50% 50% at 20% 70%, rgba(20,31,56,0.9) 0%, transparent 80%);
    }
    .hero-grid {
      position: absolute; inset: 0; z-index: 0;
      background-image:
        linear-gradient(rgba(201,168,76,0.04) 1px, transparent 1px),
        linear-gradient(90deg, rgba(201,168,76,0.04) 1px, transparent 1px);
      background-size: 60px 60px;
      mask-image: radial-gradient(ellipse 80% 80% at 50% 50%, black 0%, transparent 80%);
    }
    .hero-content { position: relative; z-index: 1; max-width: 780px; }
    .hero-eyebrow {
      display: inline-flex; align-items: center; gap: 0.7rem;
      font-family: 'DM Mono', monospace;
      font-size: 0.75rem;
      letter-spacing: 0.2em;
      text-transform: uppercase;
      color: var(--gold);
      margin-bottom: 1.6rem;
    }
    .hero-eyebrow::before {
      content: '';
      display: block; width: 36px; height: 1px;
      background: var(--gold);
    }
    .hero-name {
      font-family: 'Playfair Display', serif;
      font-size: clamp(3rem, 7vw, 5.5rem);
      font-weight: 900;
      line-height: 1.05;
      color: var(--cream);
      margin-bottom: 0.5rem;
    }
    .hero-name span { color: var(--gold); }
    .hero-role {
      font-size: clamp(1rem, 2.5vw, 1.4rem);
      color: var(--muted);
      font-weight: 300;
      margin-bottom: 1.8rem;
      letter-spacing: 0.03em;
    }
    .hero-summary {
      max-width: 560px;
      font-size: 0.97rem;
      color: #a8b4c4;
      line-height: 1.8;
      margin-bottom: 2.5rem;
    }
    .hero-actions { display: flex; gap: 1rem; flex-wrap: wrap; }
    .btn-primary {
      display: inline-flex; align-items: center; gap: 0.5rem;
      padding: 0.85rem 2rem;
      background: var(--gold);
      color: var(--navy);
      font-weight: 600;
      font-size: 0.85rem;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      text-decoration: none;
      border: none; cursor: pointer;
      transition: background 0.25s, transform 0.2s;
    }
    .btn-primary:hover { background: var(--gold2); transform: translateY(-2px); }
    .btn-outline {
      display: inline-flex; align-items: center; gap: 0.5rem;
      padding: 0.85rem 2rem;
      background: transparent;
      color: var(--gold);
      font-weight: 600;
      font-size: 0.85rem;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      text-decoration: none;
      border: 1px solid var(--border);
      cursor: pointer;
      transition: border-color 0.25s, color 0.25s, transform 0.2s;
    }
    .btn-outline:hover { border-color: var(--gold); color: var(--gold2); transform: translateY(-2px); }
    .hero-socials {
      position: absolute; right: 5vw; top: 50%; transform: translateY(-50%);
      display: flex; flex-direction: column; gap: 1.4rem;
      z-index: 1;
    }
    .hero-socials a {
      font-family: 'DM Mono', monospace;
      font-size: 0.65rem;
      letter-spacing: 0.18em;
      text-transform: uppercase;
      color: var(--muted);
      text-decoration: none;
      writing-mode: vertical-rl;
      transition: color 0.25s;
    }
    .hero-socials a:hover { color: var(--gold); }
    .scroll-indicator {
      position: absolute; bottom: 2.5rem; left: 5vw;
      display: flex; align-items: center; gap: 0.8rem;
      font-family: 'DM Mono', monospace;
      font-size: 0.65rem;
      letter-spacing: 0.2em;
      color: var(--muted);
      text-transform: uppercase;
      z-index: 1;
      animation: bounce 2s ease-in-out infinite;
    }
    @keyframes bounce {
      0%, 100% { transform: translateY(0); }
      50%       { transform: translateY(6px); }
    }

    /* ---------- SECTIONS ---------- */
    section { padding: 7rem 5vw; }
    .section-label {
      font-family: 'DM Mono', monospace;
      font-size: 0.7rem;
      letter-spacing: 0.25em;
      text-transform: uppercase;
      color: var(--gold);
      margin-bottom: 1rem;
      display: flex; align-items: center; gap: 0.8rem;
    }
    .section-label::after {
      content: ''; flex: 1; max-width: 60px;
      height: 1px; background: var(--gold); opacity: 0.4;
    }
    .section-title {
      font-family: 'Playfair Display', serif;
      font-size: clamp(2rem, 4vw, 3rem);
      font-weight: 700;
      color: var(--cream);
      margin-bottom: 3.5rem;
      line-height: 1.2;
    }
    .section-divider {
      width: 100%; height: 1px;
      background: linear-gradient(90deg, transparent, var(--border), transparent);
    }

    /* ---------- SKILLS ---------- */
    #skills { background: var(--navy2); }
    .skills-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
      gap: 1.5rem;
    }
    .skill-card {
      background: var(--card);
      border: 1px solid var(--border);
      padding: 1.8rem;
      position: relative;
      overflow: hidden;
      transition: border-color 0.3s, box-shadow 0.3s;
    }
    .skill-card::before {
      content: '';
      position: absolute; top: 0; left: 0; right: 0; height: 2px;
      background: linear-gradient(90deg, transparent, var(--gold), transparent);
      opacity: 0;
      transition: opacity 0.3s;
    }
    .skill-card:hover { border-color: rgba(201,168,76,0.4); box-shadow: var(--glow); }
    .skill-card:hover::before { opacity: 1; }
    .skill-category {
      font-family: 'DM Mono', monospace;
      font-size: 0.68rem;
      letter-spacing: 0.2em;
      text-transform: uppercase;
      color: var(--gold);
      margin-bottom: 1rem;
    }
    .skill-tags { display: flex; flex-wrap: wrap; gap: 0.5rem; }
    .skill-tag {
      font-size: 0.78rem;
      padding: 0.3rem 0.75rem;
      background: rgba(201,168,76,0.07);
      border: 1px solid rgba(201,168,76,0.15);
      color: #b8c4d4;
      font-weight: 500;
      transition: background 0.2s, color 0.2s;
    }
    .skill-tag:hover { background: rgba(201,168,76,0.14); color: var(--gold2); }

    /* ---------- PROJECTS ---------- */
    #projects { background: var(--navy); }
    .projects-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(380px, 1fr)); gap: 2rem; }
    .project-card {
      background: var(--card);
      border: 1px solid var(--border);
      padding: 2.5rem;
      position: relative;
      overflow: hidden;
      transition: transform 0.3s, box-shadow 0.3s, border-color 0.3s;
    }
    .project-card::after {
      content: '';
      position: absolute; bottom: 0; left: 0; right: 0; height: 3px;
      background: linear-gradient(90deg, var(--gold), var(--gold2));
      transform: scaleX(0); transform-origin: left;
      transition: transform 0.3s;
    }
    .project-card:hover { transform: translateY(-6px); box-shadow: 0 20px 60px rgba(0,0,0,0.4); border-color: rgba(201,168,76,0.3); }
    .project-card:hover::after { transform: scaleX(1); }
    .project-num {
      font-family: 'Playfair Display', serif;
      font-size: 4rem;
      font-weight: 900;
      color: rgba(201,168,76,0.07);
      position: absolute; top: 1.2rem; right: 1.8rem;
      line-height: 1;
    }
    .project-year {
      font-family: 'DM Mono', monospace;
      font-size: 0.68rem;
      color: var(--gold);
      letter-spacing: 0.15em;
      margin-bottom: 0.7rem;
    }
    .project-title {
      font-family: 'Playfair Display', serif;
      font-size: 1.6rem;
      font-weight: 700;
      color: var(--cream);
      margin-bottom: 1.4rem;
    }
    .project-stack { display: flex; flex-wrap: wrap; gap: 0.4rem; margin-bottom: 1.6rem; }
    .stack-tag {
      font-size: 0.72rem;
      padding: 0.2rem 0.6rem;
      background: rgba(201,168,76,0.1);
      border: 1px solid rgba(201,168,76,0.2);
      color: var(--gold);
      font-family: 'DM Mono', monospace;
    }
    .project-points { list-style: none; display: flex; flex-direction: column; gap: 0.7rem; }
    .project-points li {
      font-size: 0.87rem;
      color: #8a95a8;
      padding-left: 1.2rem;
      position: relative;
      line-height: 1.6;
    }
    .project-points li::before {
      content: '→';
      position: absolute; left: 0;
      color: var(--gold);
      font-size: 0.75rem;
    }

    /* ---------- ABOUT ---------- */
    #about { background: var(--navy3); }
    .about-grid { display: grid; grid-template-columns: 1fr 1.4fr; gap: 5rem; align-items: start; }
    .about-edu { display: flex; flex-direction: column; gap: 1.5rem; }
    .edu-card {
      background: var(--card);
      border: 1px solid var(--border);
      padding: 1.8rem;
      border-left: 3px solid var(--gold);
      transition: box-shadow 0.3s;
    }
    .edu-card:hover { box-shadow: var(--glow); }
    .edu-degree {
      font-family: 'Playfair Display', serif;
      font-size: 1.05rem;
      color: var(--cream);
      margin-bottom: 0.3rem;
    }
    .edu-inst { font-size: 0.85rem; color: var(--gold); margin-bottom: 0.2rem; }
    .edu-period { font-family: 'DM Mono', monospace; font-size: 0.7rem; color: var(--muted); margin-bottom: 0.6rem; }
    .edu-courses { font-size: 0.8rem; color: #6a7585; font-style: italic; }
    .about-achievements { display: flex; flex-direction: column; gap: 1rem; }
    .achieve-item {
      display: flex; gap: 1.2rem; align-items: flex-start;
      padding: 1.3rem 1.5rem;
      background: var(--card);
      border: 1px solid var(--border);
      transition: border-color 0.3s;
    }
    .achieve-item:hover { border-color: rgba(201,168,76,0.3); }
    .achieve-icon {
      font-size: 1.1rem; color: var(--gold);
      flex-shrink: 0; margin-top: 0.1rem;
    }
    .achieve-text { font-size: 0.88rem; color: #8a95a8; line-height: 1.6; }

    /* ---------- CONTACT ---------- */
    #contact { background: var(--navy2); }
    .contact-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: start; }
    .contact-intro { font-size: 1rem; color: #8a95a8; line-height: 1.8; margin-bottom: 2rem; }
    .contact-items { display: flex; flex-direction: column; gap: 1rem; }
    .contact-item {
      display: flex; align-items: center; gap: 1rem;
      padding: 1.1rem 1.4rem;
      background: var(--card);
      border: 1px solid var(--border);
      text-decoration: none;
      color: var(--cream);
      transition: border-color 0.25s, transform 0.2s;
    }
    .contact-item:hover { border-color: var(--gold); transform: translateX(4px); }
    .contact-icon { font-size: 1rem; color: var(--gold); width: 20px; text-align: center; }
    .contact-detail { display: flex; flex-direction: column; }
    .contact-label { font-family: 'DM Mono', monospace; font-size: 0.62rem; color: var(--muted); letter-spacing: 0.15em; text-transform: uppercase; }
    .contact-value { font-size: 0.88rem; color: var(--cream); }
    .contact-form { display: flex; flex-direction: column; gap: 1rem; }
    .form-group { display: flex; flex-direction: column; gap: 0.4rem; }
    .form-label { font-family: 'DM Mono', monospace; font-size: 0.65rem; letter-spacing: 0.15em; text-transform: uppercase; color: var(--muted); }
    .form-input, .form-textarea {
      background: var(--card);
      border: 1px solid var(--border);
      color: var(--cream);
      padding: 0.85rem 1rem;
      font-family: 'DM Sans', sans-serif;
      font-size: 0.9rem;
      outline: none;
      transition: border-color 0.25s;
    }
    .form-input:focus, .form-textarea:focus { border-color: var(--gold); }
    .form-textarea { resize: vertical; min-height: 130px; }

    /* ---------- FOOTER ---------- */
    footer {
      padding: 2rem 5vw;
      border-top: 1px solid var(--border);
      display: flex; justify-content: space-between; align-items: center;
      font-family: 'DM Mono', monospace;
      font-size: 0.68rem;
      color: var(--muted);
      letter-spacing: 0.1em;
    }
    footer span { color: var(--gold); }

    /* ---------- ANIMATIONS ---------- */
    .fade-in { opacity: 0; transform: translateY(24px); transition: opacity 0.6s ease, transform 0.6s ease; }
    .fade-in.visible { opacity: 1; transform: none; }

    /* ---------- RESPONSIVE ---------- */
    @media (max-width: 768px) {
      .hero-socials { display: none; }
      .about-grid { grid-template-columns: 1fr; gap: 3rem; }
      .contact-grid { grid-template-columns: 1fr; gap: 2.5rem; }
      .projects-grid { grid-template-columns: 1fr; }
      nav { padding: 1rem 4vw; }
      .nav-links { gap: 1.2rem; }
    }
  </style>
</head>
<body>

<!-- NAV -->
<nav>
  <div class="nav-logo"><?= strtoupper(explode(' ', $name)[0]) ?></div>
  <ul class="nav-links">
    <li><a href="#about">About</a></li>
    <li><a href="#skills">Skills</a></li>
    <li><a href="#projects">Projects</a></li>
    <li><a href="#contact">Contact</a></li>
    <li><a href="admin/login.php" style="color:var(--gold);border:1px solid var(--border);padding:0.3rem 0.8rem;">Admin</a></li>
  </ul>
</nav>

<!-- HERO -->
<section id="hero">
  <div class="hero-bg"></div>
  <div class="hero-grid"></div>
  <div class="hero-content">
    <div class="hero-eyebrow">Available for internships &amp; entry-level roles</div>
    <h1 class="hero-name">
      <?php $parts = explode(' ', $name); ?>
      <?= $parts[0] ?> <span><?= $parts[1] ?></span>
    </h1>
    <p class="hero-role"><?= $role ?> &nbsp;·&nbsp; <?= $tagline ?></p>
    <p class="hero-summary"><?= $summary ?></p>
    <div class="hero-actions">
      <a href="#projects" class="btn-primary">View My Work</a>
      <a href="#contact" class="btn-outline">Get In Touch</a>
    </div>
  </div>
  <div class="hero-socials">
    <a href="<?= $github ?>" target="_blank" rel="noopener">GitHub</a>
    <a href="<?= $linkedin ?>" target="_blank" rel="noopener">LinkedIn</a>
  </div>
  <div class="scroll-indicator">↓ Scroll</div>
</section>

<div class="section-divider"></div>

<!-- SKILLS -->
<section id="skills">
  <p class="section-label fade-in">02 — Capabilities</p>
  <h2 class="section-title fade-in">Technical Skills</h2>
  <div class="skills-grid">
    <?php foreach ($skills as $category => $tags): ?>
    <div class="skill-card fade-in">
      <div class="skill-category"><?= $category ?></div>
      <div class="skill-tags">
        <?php foreach ($tags as $tag): ?>
        <span class="skill-tag"><?= $tag ?></span>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<div class="section-divider"></div>

<!-- PROJECTS -->
<section id="projects">
  <p class="section-label fade-in">03 — Work</p>
  <h2 class="section-title fade-in">Featured Projects</h2>
  <div class="projects-grid">
    <?php foreach ($projects as $i => $project): ?>
    <div class="project-card fade-in">
      <div class="project-num"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></div>
      <div class="project-year"><?= $project['year'] ?></div>
      <h3 class="project-title"><?= $project['title'] ?></h3>
      <div class="project-stack">
        <?php foreach ($project['stack'] as $tech): ?>
        <span class="stack-tag"><?= $tech ?></span>
        <?php endforeach; ?>
      </div>
      <ul class="project-points">
        <?php foreach ($project['points'] as $point): ?>
        <li><?= $point ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<div class="section-divider"></div>

<!-- ABOUT / EDUCATION -->
<section id="about">
  <p class="section-label fade-in">01 — Background</p>
  <h2 class="section-title fade-in">Education &amp; Achievements</h2>
  <div class="about-grid">
    <div class="about-edu">
      <?php foreach ($education as $edu): ?>
      <div class="edu-card fade-in">
        <div class="edu-degree"><?= $edu['degree'] ?></div>
        <div class="edu-inst"><?= $edu['inst'] ?></div>
        <div class="edu-period"><?= $edu['period'] ?></div>
        <?php if ($edu['courses']): ?>
        <div class="edu-courses"><?= $edu['courses'] ?></div>
        <?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="about-achievements">
      <?php $icons = ['★', '◆', '▲', '●']; ?>
      <?php foreach ($achievements as $i => $ach): ?>
      <div class="achieve-item fade-in">
        <div class="achieve-icon"><?= $icons[$i % count($icons)] ?></div>
        <div class="achieve-text"><?= $ach ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<div class="section-divider"></div>

<!-- CONTACT -->
<section id="contact">
  <p class="section-label fade-in">04 — Reach Out</p>
  <h2 class="section-title fade-in">Get In Touch</h2>
  <div class="contact-grid">
    <div class="fade-in">
      <p class="contact-intro">
        I'm actively seeking internship and entry-level opportunities in full-stack web development.
        Feel free to reach out — I'd love to connect and discuss how I can contribute to your team.
      </p>
      <div class="contact-items">
        <a href="mailto:<?= $email ?>" class="contact-item">
          <div class="contact-icon">✉</div>
          <div class="contact-detail">
            <span class="contact-label">Email</span>
            <span class="contact-value"><?= $email ?></span>
          </div>
        </a>
        <a href="tel:<?= $phone ?>" class="contact-item">
          <div class="contact-icon">☎</div>
          <div class="contact-detail">
            <span class="contact-label">Phone</span>
            <span class="contact-value"><?= $phone ?></span>
          </div>
        </a>
        <a href="<?= $linkedin ?>" target="_blank" rel="noopener" class="contact-item">
          <div class="contact-icon">in</div>
          <div class="contact-detail">
            <span class="contact-label">LinkedIn</span>
            <span class="contact-value">ritik-vishwakarma-440940347</span>
          </div>
        </a>
        <a href="<?= $github ?>" target="_blank" rel="noopener" class="contact-item">
          <div class="contact-icon">&#10095;</div>
          <div class="contact-detail">
            <span class="contact-label">GitHub</span>
            <span class="contact-value">github.com/ritik45k</span>
          </div>
        </a>
        <div class="contact-item" style="pointer-events:none;">
          <div class="contact-icon">◉</div>
          <div class="contact-detail">
            <span class="contact-label">Location</span>
            <span class="contact-value"><?= $location ?></span>
          </div>
        </div>
      </div>
    </div>

    <?php
    $msg_sent = false;
    $msg_error = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_form'])) {
      $sender_name    = htmlspecialchars(trim($_POST['sender_name'] ?? ''));
      $sender_email   = htmlspecialchars(trim($_POST['sender_email'] ?? ''));
      $sender_message = htmlspecialchars(trim($_POST['sender_message'] ?? ''));
      if ($sender_name && $sender_email && $sender_message) {
        $to      = $email;
        $subject = "Portfolio Contact from $sender_name";
        $body    = "Name: $sender_name\nEmail: $sender_email\n\nMessage:\n$sender_message";
        $headers = "From: $sender_email";
        $msg_sent = mail($to, $subject, $body, $headers);
        if (!$msg_sent) $msg_error = "Failed to send. Please email directly.";
      } else {
        $msg_error = "Please fill in all fields.";
      }
    }
    ?>

    <div class="fade-in">
      <?php if ($msg_sent): ?>
        <div style="padding:2rem;background:rgba(201,168,76,0.08);border:1px solid var(--gold);color:var(--gold2);font-size:0.9rem;">
          ✓ Message sent! I'll get back to you soon.
        </div>
      <?php else: ?>
        <?php if ($msg_error): ?>
          <div style="padding:0.8rem 1rem;background:rgba(200,50,50,0.1);border:1px solid rgba(200,50,50,0.3);color:#e88;font-size:0.82rem;margin-bottom:1rem;"><?= $msg_error ?></div>
        <?php endif; ?>
        <form class="contact-form" method="POST">
          <input type="hidden" name="contact_form" value="1">
          <div class="form-group">
            <label class="form-label" for="sender_name">Your Name</label>
            <input class="form-input" type="text" id="sender_name" name="sender_name" placeholder="John Doe" required>
          </div>
          <div class="form-group">
            <label class="form-label" for="sender_email">Email Address</label>
            <input class="form-input" type="email" id="sender_email" name="sender_email" placeholder="john@example.com" required>
          </div>
          <div class="form-group">
            <label class="form-label" for="sender_message">Message</label>
            <textarea class="form-textarea" id="sender_message" name="sender_message" placeholder="Hi Ritik, I'd like to discuss..." required></textarea>
          </div>
          <button type="submit" class="btn-primary" style="align-self:flex-start;">Send Message →</button>
        </form>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <div>© <?= date('Y') ?> <span><?= $name ?></span>. All rights reserved.</div>
  <div>Built with <span>PHP</span> · <?= $location ?></div>
</footer>

<script>
  // Intersection Observer for fade-in animations
  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry, i) => {
      if (entry.isIntersecting) {
        setTimeout(() => entry.target.classList.add('visible'), i * 80);
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1 });
  document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));

  // Active nav link highlight
  const sections = document.querySelectorAll('section[id]');
  const navLinks = document.querySelectorAll('.nav-links a');
  window.addEventListener('scroll', () => {
    let current = '';
    sections.forEach(s => { if (window.scrollY >= s.offsetTop - 120) current = s.id; });
    navLinks.forEach(a => {
      a.style.color = a.getAttribute('href') === '#' + current ? 'var(--gold)' : '';
    });
  });
</script>
</body>
</html>
