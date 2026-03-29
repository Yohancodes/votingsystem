<?php include "config/db.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voting System - Secure Electronic Voting</title>
    <meta name="description" content="A secure, transparent electronic voting platform">
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <a href="index.php" class="logo">
        <div class="icon"><i class="fas fa-check-to-slot"></i></div>
        Voting<span>System</span>
    </a>
    <nav>
        <a href="auth/login.php">Voter Login</a>
        <a href="auth/register.php">Register</a>
        <a href="voter/results.php">Results</a>
        <a href="auth/admin_login.php" class="admin-link"><i class="fas fa-shield-halved"></i> Admin</a>
    </nav>
</div>

<!-- Hero -->
<div class="hero">
    <h1>Your Voice, <span class="gradient-text">Your Vote</span></h1>
    <p>A secure, transparent, and modern electronic voting platform. Cast your vote with confidence knowing every ballot is protected.</p>
    <div class="buttons">
        <a href="auth/login.php" class="btn btn-hero"><i class="fas fa-right-to-bracket"></i> Login to Vote</a>
        <a href="auth/register.php" class="btn btn-outline" style="padding:14px 32px;font-size:16px;border-radius:12px;">Register Now</a>
    </div>
</div>

<!-- Features -->
<div class="features">
    <div class="feature-card">
        <div class="icon-box secondary"><i class="fas fa-shield-halved"></i></div>
        <h3>Secure Voting</h3>
        <p>Your vote is encrypted and protected. One person, one vote — guaranteed by our verification system.</p>
    </div>
    <div class="feature-card">
        <div class="icon-box primary"><i class="fas fa-chart-bar"></i></div>
        <h3>Real-Time Results</h3>
        <p>Watch election results update in real-time with beautiful charts and detailed analytics.</p>
    </div>
    <div class="feature-card">
        <div class="icon-box accent"><i class="fas fa-users-gear"></i></div>
        <h3>Easy Administration</h3>
        <p>Powerful admin tools to manage candidates, positions, and monitor the entire election process.</p>
    </div>
</div>

<!-- Footer -->
<div class="footer">
    &copy; <?= date('Y') ?> Voting System. All rights reserved.
</div>

</body>
</html>
