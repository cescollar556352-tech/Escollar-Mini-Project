<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';

$agents = $conn->query("SELECT * FROM agents ORDER BY full_name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Agents – Real Estate Management</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="navbar">
    <div class="logo">Real Estate Management</div>
    <nav>
        <a href="index.php">Home</a>
        <a href="properties.php">Properties</a>
        <a href="agents.php" class="active">Agents</a>
        <a href="about.php">Skills &amp; Experience</a>
        <a href="contact.php">Contact</a>
        <a href="admin/login.php" style="color:var(--accent);">Admin</a>
    </nav>
</header>

<div class="section">
    <div class="section-title">
        <h2>Meet Our Agents</h2>
        <p>Experienced professionals ready to help you find the perfect property</p>
    </div>

    <div class="agent-grid">
        <?php while ($a = $agents->fetch_assoc()): ?>
        <div class="agent-card">
            <div class="avatar">
                <?php if ($a['photo']): ?>
                    <img src="uploads/properties/<?= htmlspecialchars($a['photo']) ?>" alt="">
                <?php else: ?>
                    <?= strtoupper(substr($a['full_name'], 0, 1)) ?>
                <?php endif; ?>
            </div>
            <h3><?= htmlspecialchars($a['full_name']) ?></h3>
            <div class="spec"><?= htmlspecialchars($a['specialization']) ?></div>
            <p><?= htmlspecialchars($a['bio']) ?></p>
            <div class="contact"><div><?= htmlspecialchars($a['email']) ?></div>
                <?php if ($a['phone']): ?><div style="margin-top:5px;"><?= htmlspecialchars($a['phone']) ?></div><?php endif; ?>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<footer class="footer">
    <p>&copy; <?= date('Y') ?> <strong>Real Estate Management</strong>. All rights reserved.</p>
</footer>
</body>
</html>
