<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = sanitize($_POST['name'] ?? '');
    $email   = sanitize($_POST['email'] ?? '');
    $phone   = sanitize($_POST['phone'] ?? '');
    $message = sanitize($_POST['message'] ?? '');
    if ($name && $email && $message) {
        $st = $conn->prepare("INSERT INTO inquiries (name, email, phone, message) VALUES (?,?,?,?)");
        $st->bind_param('ssss', $name, $email, $phone, $message);
        $st->execute();
        $msg = 'success';
    } else {
        $msg = 'error';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us – Real Estate Management</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="navbar">
    <div class="logo">Real Estate Management</div>
    <nav>
        <a href="index.php">Home</a>
        <a href="properties.php">Properties</a>
        <a href="agents.php">Agents</a>
        <a href="about.php">Skills &amp; Experience</a>
        <a href="contact.php" class="active">Contact</a>
        <a href="admin/login.php" style="color:var(--accent);">Admin</a>
    </nav>
</header>

<div class="section">
    <div class="section-title">
        <h2>Contact Us</h2>
        <p>Have questions? We'd love to hear from you.</p>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:40px;max-width:900px;margin:0 auto;">
        
        <div>
            <h3 style="color:var(--primary);font-size:20px;margin-bottom:22px;">Get In Touch</h3>
            <div style="display:flex;flex-direction:column;gap:18px;">
                <div style="display:flex;gap:14px;align-items:flex-start;">
                    
                    <div>
                        <strong style="color:var(--dark);">Office Address</strong>
                        <p style="color:#666;font-size:14px;margin-top:4px;">123 Ilustre Ave., Poblacion District<br>Davao City, 8000</p>
                    </div>
                </div>
                <div style="display:flex;gap:14px;align-items:flex-start;">
                    
                    <div>
                        <strong style="color:var(--dark);">Phone</strong>
                        <p style="color:#666;font-size:14px;margin-top:4px;">(082) 123-4567<br>09171234567</p>
                    </div>
                </div>
                <div style="display:flex;gap:14px;align-items:flex-start;">
                    
                    <div>
                        <strong style="color:var(--dark);">Email</strong>
                        <p style="color:#666;font-size:14px;margin-top:4px;">info@realestate.com</p>
                    </div>
                </div>
                <div style="display:flex;gap:14px;align-items:flex-start;">
                    
                    <div>
                        <strong style="color:var(--dark);">Business Hours</strong>
                        <p style="color:#666;font-size:14px;margin-top:4px;">Mon–Fri: 8:00 AM – 5:00 PM<br>Sat: 9:00 AM – 12:00 PM</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="contact-form" style="padding:30px;">
            <?php if ($msg === 'success'): ?>
                <div class="alert alert-success"> Message sent! We'll get back to you within 24 hours.</div>
            <?php elseif ($msg === 'error'): ?>
                <div class="alert alert-error"> Please fill in all required fields.</div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" name="name" required placeholder="Your full name">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" required placeholder="your@email.com">
                    </div>
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="text" name="phone" placeholder="09XXXXXXXXX">
                    </div>
                </div>
                <div class="form-group">
                    <label>Message *</label>
                    <textarea name="message" rows="5" required placeholder="How can we help you?"></textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;">Send Message</button>
            </form>
        </div>
    </div>
</div>

<footer class="footer">
    <p>&copy; <?= date('Y') ?> <strong>Real Estate Management</strong>. All rights reserved.</p>
</footer>
</body>
</html>
