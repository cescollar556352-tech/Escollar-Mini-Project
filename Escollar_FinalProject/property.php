<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { header('Location: properties.php'); exit; }

$stmt = $conn->prepare("SELECT p.*, pt.name as type_name FROM properties p LEFT JOIN property_types pt ON p.type_id = pt.id WHERE p.id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();
if (!$p) { header('Location: properties.php'); exit; }

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = sanitize($_POST['name'] ?? '');
    $email   = sanitize($_POST['email'] ?? '');
    $phone   = sanitize($_POST['phone'] ?? '');
    $message = sanitize($_POST['message'] ?? '');
    if ($name && $email && $message) {
        $st = $conn->prepare("INSERT INTO inquiries (property_id, name, email, phone, message) VALUES (?,?,?,?,?)");
        $st->bind_param('issss', $id, $name, $email, $phone, $message);
        $st->execute();
        $msg = 'success';
    } else {
        $msg = 'error';
    }
}

$related = $conn->query("SELECT p.*, pt.name as type_name FROM properties p LEFT JOIN property_types pt ON p.type_id = pt.id WHERE p.id != $id AND p.type_id = {$p['type_id']} LIMIT 3");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($p['title']) ?> – Real Estate Management</title>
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

<div style="max-width:1200px;margin:0 auto;padding:20px 40px 0;">
    <a href="properties.php" style="color:var(--primary);font-size:14px;">← Back to Listings</a>
</div>

<div class="detail-grid">
    
    <div class="detail-main">
        <?php if ($p['image']): ?>
            <img src="uploads/properties/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['title']) ?>">
        <?php else: ?>
            <div style="height:420px;border-radius:12px;background:linear-gradient(135deg,#1a3c5e,#2d6a9f);display:flex;align-items:center;justify-content:center;font-size:80px;"></div>
        <?php endif; ?>

        <div class="detail-info">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:10px;">
                <div>
                    <div class="card-type"><?= htmlspecialchars($p['type_name'] ?? '') ?></div>
                    <h2><?= htmlspecialchars($p['title']) ?></h2>
                    <div class="location" style="margin-top:6px;"><?= htmlspecialchars($p['address'] . ', ' . $p['city']) ?></div>
                </div>
                <?= getStatusBadge($p['status']) ?>
            </div>
            <div class="price" style="margin-top:14px;"><?= formatPrice($p['price']) ?></div>

            <div class="detail-specs">
                <?php if ($p['bedrooms'] > 0): ?>
                <div class="spec-item"><div class="val"><?= $p['bedrooms'] ?></div><div class="key">Bedrooms</div></div>
                <?php endif; ?>
                <?php if ($p['bathrooms'] > 0): ?>
                <div class="spec-item"><div class="val"><?= $p['bathrooms'] ?></div><div class="key">Bathrooms</div></div>
                <?php endif; ?>
                <?php if ($p['area_sqft'] > 0): ?>
                <div class="spec-item"><div class="val"><?= number_format($p['area_sqft']) ?></div><div class="key">sqm Area</div></div>
                <?php endif; ?>
            </div>

            <?php if ($p['description']): ?>
            <h3 style="margin-bottom:10px;font-size:16px;color:var(--primary);">Description</h3>
            <p style="line-height:1.7;color:#555;"><?= nl2br(htmlspecialchars($p['description'])) ?></p>
            <?php endif; ?>
        </div>
    </div>

    <div>
        <div class="sidebar-card">
            <h3>Send an Inquiry</h3>

            <?php if ($msg === 'success'): ?>
                <div class="alert alert-success"> Thank you! Your inquiry has been sent. We'll contact you shortly.</div>
            <?php elseif ($msg === 'error'): ?>
                <div class="alert alert-error"> Please fill in all required fields.</div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Your Name *</label>
                    <input type="text" name="name" required placeholder="Juan dela Cruz">
                </div>
                <div class="form-group">
                    <label>Email Address *</label>
                    <input type="email" name="email" required placeholder="you@email.com">
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="text" name="phone" placeholder="09XXXXXXXXX">
                </div>
                <div class="form-group">
                    <label>Message *</label>
                    <textarea name="message" rows="5" required placeholder="I'm interested in this property. Please contact me..."></textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;">Send Inquiry</button>
            </form>
        </div>
    </div>
</div>

<?php if ($related->num_rows > 0): ?>
<div class="section">
    <div class="section-title"><h2>Similar Properties</h2></div>
    <div class="property-grid">
        <?php while ($r = $related->fetch_assoc()): ?>
        <a href="property.php?id=<?= $r['id'] ?>" class="property-card">
            <div class="img-wrap">
                <?php if ($r['image']): ?>
                    <img src="uploads/properties/<?= htmlspecialchars($r['image']) ?>" alt="">
                <?php else: ?>
                    <div class="no-image"></div>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <div class="card-type"><?= htmlspecialchars($r['type_name'] ?? '') ?></div>
                <h3><?= htmlspecialchars($r['title']) ?></h3>
                <div class="price"><?= formatPrice($r['price']) ?></div>
            </div>
        </a>
        <?php endwhile; ?>
    </div>
</div>
<?php endif; ?>

<footer class="footer">
    <p>&copy; <?= date('Y') ?> <strong>Real Estate Management</strong>. All rights reserved.</p>
</footer>
</body>
</html>
