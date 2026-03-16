<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireLogin();

if (isset($_GET['delete'])) {
    $del_id = (int)$_GET['delete'];
    $row = $conn->query("SELECT image FROM properties WHERE id=$del_id")->fetch_assoc();
    if ($row && $row['image'] && file_exists(UPLOAD_DIR . $row['image'])) {
        unlink(UPLOAD_DIR . $row['image']);
    }
    $conn->query("DELETE FROM properties WHERE id=$del_id");
    flash('Property deleted successfully.');
    header('Location: properties.php'); exit;
}

$pageTitle = 'Manage Properties';
$properties = $conn->query("SELECT p.*, pt.name as type_name FROM properties p LEFT JOIN property_types pt ON p.type_id=pt.id ORDER BY p.created_at DESC");
require '_layout_head.php';
?>

<?php showFlash(); ?>

<div class="table-card">
    <div class="tc-head">
        <h3>All Properties (<?= $properties->num_rows ?>)</h3>
        <a href="property_form.php" class="btn btn-primary">+ Add Property</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>Photo</th>
                <th>Title</th>
                <th>Type</th>
                <th>Status</th>
                <th>Price</th>
                <th>City</th>
                <th>Featured</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($p = $properties->fetch_assoc()): ?>
        <tr>
            <td>
                <?php if ($p['image']): ?>
                    <img src="../uploads/properties/<?= htmlspecialchars($p['image']) ?>" style="width:60px;height:44px;object-fit:cover;border-radius:6px;">
                <?php else: ?>
                    <div style="width:60px;height:44px;background:#dde;border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:20px;"></div>
                <?php endif; ?>
            </td>
            <td><strong><?= htmlspecialchars($p['title']) ?></strong></td>
            <td><?= htmlspecialchars($p['type_name'] ?? '-') ?></td>
            <td><?= getStatusBadge($p['status']) ?></td>
            <td><?= formatPrice($p['price']) ?></td>
            <td><?= htmlspecialchars($p['city']) ?></td>
            <td><?= $p['featured'] ? '<span style="color:#c9a84c;font-weight:700;">Yes</span>' : '<span style="color:#ccc;">—</span>' ?></td>
            <td class="action-btns">
                <a href="property_form.php?id=<?= $p['id'] ?>" class="btn btn-edit btn-sm">Edit</a>
                <a href="properties.php?delete=<?= $p['id'] ?>" class="btn btn-delete btn-sm" onclick="return confirm('Delete this property?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php require '_layout_foot.php'; ?>
