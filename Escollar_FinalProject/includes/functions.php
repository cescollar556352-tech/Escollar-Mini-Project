<?php

function isLoggedIn() {
    return isset($_SESSION['admin_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . SITE_URL . '/admin/login.php');
        exit;
    }
}

function sanitize($data) {
    global $conn;
    return htmlspecialchars(strip_tags(trim($conn->real_escape_string($data))));
}

function formatPrice($price) {
    return '₱' . number_format($price, 2);
}

function getStatusBadge($status) {
    $colors = [
        'For Sale'  => '#27ae60',
        'For Rent'  => '#2980b9',
        'Sold'      => '#e74c3c',
        'Rented'    => '#e67e22',
    ];
    $color = $colors[$status] ?? '#888';
    return "<span style='background:{$color};color:#fff;padding:3px 10px;border-radius:12px;font-size:12px;font-weight:600;'>{$status}</span>";
}

function uploadImage($file, $oldFile = '') {
    if (!isset($file) || $file['error'] !== 0) return $oldFile;
    $allowed = ['jpg','jpeg','png','webp'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) return $oldFile;
    if ($file['size'] > 5 * 1024 * 1024) return $oldFile;

    $newName = uniqid('prop_') . '.' . $ext;
    $dest = UPLOAD_DIR . $newName;
    if (move_uploaded_file($file['tmp_name'], $dest)) {
        if ($oldFile && file_exists(UPLOAD_DIR . $oldFile)) {
            unlink(UPLOAD_DIR . $oldFile);
        }
        return $newName;
    }
    return $oldFile;
}

function flash($msg, $type = 'success') {
    $_SESSION['flash'] = ['msg' => $msg, 'type' => $type];
}

function showFlash() {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        $bg = $f['type'] === 'success' ? '#d4edda' : '#f8d7da';
        $color = $f['type'] === 'success' ? '#155724' : '#721c24';
        echo "<div style='background:{$bg};color:{$color};padding:12px 20px;border-radius:6px;margin-bottom:20px;font-weight:500;'>{$f['msg']}</div>";
        unset($_SESSION['flash']);
    }
}
?>
