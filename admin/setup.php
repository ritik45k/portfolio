<?php
// Run this file once to set up the database: http://localhost/portfolio/admin/setup.php

$conn = new mysqli('localhost', 'root', '', '');
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$sql = "
CREATE DATABASE IF NOT EXISTS portfolio_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE portfolio_db;

CREATE TABLE IF NOT EXISTS admin_users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS projects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  year VARCHAR(10),
  stack TEXT,
  description TEXT,
  points TEXT,
  sort_order INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS skills (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category VARCHAR(100) NOT NULL,
  tags TEXT NOT NULL,
  sort_order INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
";

// Execute multi-query
if ($conn->multi_query($sql)) {
    do { $conn->store_result(); } while ($conn->next_result());
}

// Insert default admin (username: admin, password: admin123)
$conn2 = new mysqli('localhost', 'root', '', 'portfolio_db');
$hashed = password_hash('admin123', PASSWORD_DEFAULT);
$stmt = $conn2->prepare("INSERT IGNORE INTO admin_users (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $u, $hashed);
$u = 'admin';
$stmt->execute();

// Insert default skills
$skills = [
  ['Frontend',  'HTML5, CSS3, JavaScript (ES6+), Tailwind CSS, Responsive Design', 1],
  ['Backend',   'PHP, Laravel, Flask (Python), FastAPI (Python)', 2],
  ['Database',  'SQL, PostgreSQL, MongoDB, DB Design & Optimization', 3],
  ['Languages', 'C, C++, Java, Python', 4],
  ['Tools',     'Git, GitHub, REST APIs, MVC Architecture, OOP, VS Code', 5],
];
foreach ($skills as $s) {
    $st = $conn2->prepare("INSERT IGNORE INTO skills (category, tags, sort_order) VALUES (?,?,?)");
    $st->bind_param("ssi", $s[0], $s[1], $s[2]);
    $st->execute();
}

// Insert default projects
$projects = [
  [
    'Car Rental System', '2024',
    'PHP, Laravel, MySQL, HTML5, CSS3, JavaScript, Tailwind CSS',
    'Full-stack car rental web application with booking management.',
    "Designed and developed a full-stack car rental app with vehicle listing, booking management, and secure user authentication.\nRole-based access control with separate admin and customer dashboards.\nNormalized MySQL relational database schema to track vehicles, users, reservations, and transactions.\nDynamic search and filter by date range, vehicle type, and price.",
    1
  ],
  [
    'Quiz Website', '2024',
    'HTML5, CSS3, JavaScript, Python (Flask), PostgreSQL',
    'Interactive quiz platform with real-time scoring and leaderboard.',
    "Interactive quiz platform with dynamic question rendering, real-time scoring, countdown timer, and category-based selection.\nRESTful API backend using Python Flask with PostgreSQL storing questions, categories, and user scores.\nLeaderboard system and instant result feedback to maximize user engagement.",
    2
  ],
];
foreach ($projects as $p) {
    $st = $conn2->prepare("INSERT IGNORE INTO projects (title, year, stack, description, points, sort_order) VALUES (?,?,?,?,?,?)");
    $st->bind_param("sssssi", $p[0], $p[1], $p[2], $p[3], $p[4], $p[5]);
    $st->execute();
}

echo "<h2 style='font-family:sans-serif;color:green'>✓ Setup complete!</h2>
<p style='font-family:sans-serif'>Database <b>portfolio_db</b> created with tables: admin_users, projects, skills.</p>
<p style='font-family:sans-serif'><b>Default login:</b> username: <code>admin</code> | password: <code>admin123</code></p>
<p style='font-family:sans-serif'><a href='login.php'>→ Go to Admin Login</a></p>";
