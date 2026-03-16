<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';

$featured = $conn->query("
    SELECT p.*, pt.name as type_name
    FROM properties p
    LEFT JOIN property_types pt ON p.type_id = pt.id
    WHERE p.featured = 1
    ORDER BY p.created_at DESC
    LIMIT 6
");

$total_props  = $conn->query("SELECT COUNT(*) c FROM properties")->fetch_assoc()['c'];
$for_sale     = $conn->query("SELECT COUNT(*) c FROM properties WHERE status='For Sale'")->fetch_assoc()['c'];
$for_rent     = $conn->query("SELECT COUNT(*) c FROM properties WHERE status='For Rent'")->fetch_assoc()['c'];
$total_agents = $conn->query("SELECT COUNT(*) c FROM agents")->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Real Estate Management – Find Your Dream Property</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="navbar">
    <div class="logo">Real Estate Management</div>
    <nav>
        <a href="index.php" class="active">Home</a>
        <a href="properties.php">Properties</a>
        <a href="agents.php">Agents</a>
        <a href="about.php">Skills &amp; Experience</a>
        <a href="contact.php">Contact</a>
        <a href="admin/login.php" style="color:var(--accent);">Admin</a>
    </nav>
</header>

<section class="hero">
    <h1>Find Your <span>Dream Property</span><br>In Davao City</h1>
    <p>Browse hundreds of residential, commercial, and investment properties. Your next home is just a click away.</p>
    <div>
        <a href="properties.php?status=For+Sale" class="btn btn-primary" style="margin-right:12px;">Browse For Sale</a>
        <a href="properties.php?status=For+Rent" class="btn btn-outline">Browse For Rent</a>
    </div>
    <div class="hero-stats">
        <div class="stat"><div class="num"><?= $total_props ?>+</div><div class="lbl">Total Listings</div></div>
        <div class="stat"><div class="num"><?= $for_sale ?></div><div class="lbl">For Sale</div></div>
        <div class="stat"><div class="num"><?= $for_rent ?></div><div class="lbl">For Rent</div></div>
        <div class="stat"><div class="num"><?= $total_agents ?></div><div class="lbl">Agents</div></div>
    </div>
</section>

<div class="section">
    <div class="section-title">
        <h2>Featured Properties</h2>
        <p>Hand-picked listings from our top agents</p>
    </div>

    <div class="property-grid">
        <?php while ($p = $featured->fetch_assoc()): ?>
        <?php
            $badgeClass = 'badge-sale';
            if ($p['status'] === 'For Rent') $badgeClass = 'badge-rent';
            elseif ($p['status'] === 'Sold')  $badgeClass = 'badge-sold';
            elseif ($p['status'] === 'Rented') $badgeClass = 'badge-rented';
        ?>
        <a href="property.php?id=<?= $p['id'] ?>" class="property-card">
            <div class="img-wrap">
                <?php if ($p['image']): ?>
                    <img src="uploads/properties/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['title']) ?>">
                <?php else: ?>
                    <div class="no-image"></div>
                <?php endif; ?>
                <span class="badge <?= $badgeClass ?>"><?= $p['status'] ?></span>
            </div>
            <div class="card-body">
                <div class="card-type"><?= htmlspecialchars($p['type_name'] ?? 'Property') ?></div>
                <h3><?= htmlspecialchars($p['title']) ?></h3>
                <div class="location"><?= htmlspecialchars($p['city']) ?></div>
                <div class="price"><?= formatPrice($p['price']) ?></div>
                <div class="meta">
                    <?php if ($p['bedrooms'] > 0): ?><span><?= $p['bedrooms'] ?> Bed</span><?php endif; ?>
                    <?php if ($p['bathrooms'] > 0): ?><span><?= $p['bathrooms'] ?> Bath</span><?php endif; ?>
                    <?php if ($p['area_sqft'] > 0): ?><span><?= number_format($p['area_sqft']) ?> sqm</span><?php endif; ?>
                </div>
            </div>
        </a>
        <?php endwhile; ?>
    </div>

    <div style="text-align:center;margin-top:36px;">
        <a href="properties.php" class="btn btn-primary">View All Properties →</a>
    </div>
</div>

<footer class="footer">
    <p>&copy; <?= date('Y') ?> <strong>Real Estate Management</strong>. All rights reserved. | IT9a/L Mini Project</p>
</footer>

</body>
</html>
