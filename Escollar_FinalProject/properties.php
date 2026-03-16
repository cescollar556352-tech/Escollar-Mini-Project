<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';

$where = [];
$status = isset($_GET['status']) ? trim($_GET['status']) : '';
$type   = isset($_GET['type'])   ? (int)$_GET['type']   : 0;
$city   = isset($_GET['city'])   ? trim($_GET['city'])   : '';
$min    = (isset($_GET['min']) && $_GET['min'] !== '') ? (float)$_GET['min'] : null;
$max    = (isset($_GET['max']) && $_GET['max'] !== '') ? (float)$_GET['max'] : null;
$has_filter = $status || $type || $city || $min !== null || $max !== null;

if ($status)       $where[] = "p.status = '" . $conn->real_escape_string($status) . "'";
if ($type)         $where[] = "p.type_id = $type";
if ($city)         $where[] = "p.city LIKE '%" . $conn->real_escape_string($city) . "%'";
if ($min !== null) $where[] = "p.price >= $min";
if ($max !== null) $where[] = "p.price <= $max";

$sql = "SELECT p.*, pt.name as type_name FROM properties p LEFT JOIN property_types pt ON p.type_id = pt.id";
if ($where) $sql .= " WHERE " . implode(' AND ', $where);
$sql .= " ORDER BY p.featured DESC, p.created_at DESC";
$result = $conn->query($sql);

$types = $conn->query("SELECT * FROM property_types ORDER BY name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Properties – Real Estate Management</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="navbar">
    <div class="logo">Real Estate Management</div>
    <nav>
        <a href="index.php">Home</a>
        <a href="properties.php" class="active">Properties</a>
        <a href="agents.php">Agents</a>
        <a href="about.php">Skills &amp; Experience</a>
        <a href="contact.php">Contact</a>
        <a href="admin/login.php" style="color:var(--accent);">Admin</a>
    </nav>
</header>

<div class="section">
    <div class="section-title">
        <h2>Property Listings</h2>
        <p>Find the right property for your needs</p>
    </div>

    <form method="GET" class="filter-bar">
        <div class="fg">
            <label>Status</label>
            <select name="status">
                <option value="">All Status</option>
                <?php foreach (['For Sale','For Rent','Sold','Rented'] as $s): ?>
                <option value="<?= $s ?>" <?= $status === $s ? 'selected' : '' ?>><?= $s ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="fg">
            <label>Type</label>
            <select name="type">
                <option value="">All Types</option>
                <?php $types->data_seek(0); while ($t = $types->fetch_assoc()): ?>
                <option value="<?= $t['id'] ?>" <?= $type == $t['id'] ? 'selected' : '' ?>><?= $t['name'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="fg">
            <label>City</label>
            <input type="text" name="city" placeholder="e.g. Davao City" value="<?= htmlspecialchars($city) ?>">
        </div>
        <div class="fg">
            <label>Min Price (₱)</label>
            <input type="number" name="min" placeholder="0" value="<?= $min !== null ? $min : '' ?>">
        </div>
        <div class="fg">
            <label>Max Price (₱)</label>
            <input type="number" name="max" placeholder="Any" value="<?= $max !== null ? $max : '' ?>">
        </div>
        <div class="fg">
            <button type="submit" class="btn btn-primary">Search</button>
        </div>
        <?php if ($has_filter): ?>
        <div class="fg">
            <a href="properties.php" class="btn" style="background:#eee;color:#555;">Clear</a>
        </div>
        <?php endif; ?>
    </form>

    <p style="color:#888;font-size:14px;margin-bottom:24px;">
        <?= $result->num_rows ?> propert<?= $result->num_rows == 1 ? 'y' : 'ies' ?> found
    </p>

    <?php if ($result->num_rows === 0): ?>
        <div style="text-align:center;padding:60px;color:#aaa;">
            <div style="font-size:50px;"></div>
            <p style="margin-top:14px;font-size:16px;">No properties match your search.</p>
            <a href="properties.php" class="btn btn-primary" style="margin-top:18px;">View All Listings</a>
        </div>
    <?php else: ?>
    <div class="property-grid">
        <?php while ($p = $result->fetch_assoc()): ?>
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
                <div class="card-type"><?= htmlspecialchars($p['type_name'] ?? '') ?></div>
                <h3><?= htmlspecialchars($p['title']) ?></h3>
                <div class="location"><?= htmlspecialchars($p['address'] . ', ' . $p['city']) ?></div>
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
    <?php endif; ?>
</div>

<footer class="footer">
    <p>&copy; <?= date('Y') ?> <strong>Real Estate Management</strong>. All rights reserved.</p>
</footer>
</body>
</html>
