<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireLogin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$property = ['title'=>'','description'=>'','type_id'=>'','status'=>'For Sale','price'=>'','bedrooms'=>0,'bathrooms'=>0,'area_sqft'=>'','address'=>'','city'=>'','image'=>'','featured'=>0];

if ($id) {
    $row = $conn->query("SELECT * FROM properties WHERE id=$id")->fetch_assoc();
    if ($row) $property = $row;
    else { header('Location: properties.php'); exit; }
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $property['title']       = sanitize($_POST['title'] ?? '');
    $property['description'] = sanitize($_POST['description'] ?? '');
    $property['type_id']     = (int)($_POST['type_id'] ?? 0);
    $property['status']      = sanitize($_POST['status'] ?? 'For Sale');
    $property['price']       = (float)str_replace(',', '', $_POST['price'] ?? 0);
    $property['bedrooms']    = (int)($_POST['bedrooms'] ?? 0);
    $property['bathrooms']   = (int)($_POST['bathrooms'] ?? 0);
    $property['area_sqft']   = (float)($_POST['area_sqft'] ?? 0);
    $property['address']     = sanitize($_POST['address'] ?? '');
    $property['city']        = sanitize($_POST['city'] ?? '');
    $property['featured']    = isset($_POST['featured']) ? 1 : 0;

    if (!$property['title']) $errors[] = 'Title is required.';
    if (!$property['price']) $errors[] = 'Price is required.';

    if (!$errors) {
        $property['image'] = uploadImage($_FILES['image'] ?? [], $property['image']);
        $img = $conn->real_escape_string($property['image']);

        if ($id) {
            $sql = "UPDATE properties SET title='{$property['title']}', description='{$property['description']}', type_id=" . ($property['type_id'] ?: 'NULL') . ", status='{$property['status']}', price={$property['price']}, bedrooms={$property['bedrooms']}, bathrooms={$property['bathrooms']}, area_sqft={$property['area_sqft']}, address='{$property['address']}', city='{$property['city']}', image='$img', featured={$property['featured']} WHERE id=$id";
        } else {
            $sql = "INSERT INTO properties (title, description, type_id, status, price, bedrooms, bathrooms, area_sqft, address, city, image, featured) VALUES ('{$property['title']}', '{$property['description']}', " . ($property['type_id'] ?: 'NULL') . ", '{$property['status']}', {$property['price']}, {$property['bedrooms']}, {$property['bathrooms']}, {$property['area_sqft']}, '{$property['address']}', '{$property['city']}', '$img', {$property['featured']})";
        }
        $conn->query($sql);
        flash($id ? 'Property updated successfully.' : 'Property added successfully.');
        header('Location: properties.php'); exit;
    }
}

$types = $conn->query("SELECT * FROM property_types ORDER BY name");
$pageTitle = $id ? 'Edit Property' : 'Add Property';
require '_layout_head.php';
?>

<div style="margin-bottom:18px;">
    <a href="properties.php" style="color:#1a3c5e;font-size:14px;">← Back to Properties</a>
</div>

<div class="form-card">
    <?php if ($errors): ?>
        <div class="flash-error"> <?= implode('<br>', $errors) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>Property Title *</label>
            <input type="text" name="title" required value="<?= htmlspecialchars($property['title']) ?>" placeholder="e.g. Modern House in Buhangin">
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Property Type</label>
                <select name="type_id">
                    <option value="">Select Type</option>
                    <?php while ($t = $types->fetch_assoc()): ?>
                    <option value="<?= $t['id'] ?>" <?= $property['type_id'] == $t['id'] ? 'selected' : '' ?>><?= $t['name'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Status *</label>
                <select name="status">
                    <?php foreach (['For Sale','For Rent','Sold','Rented'] as $s): ?>
                    <option value="<?= $s ?>" <?= $property['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Price (₱) *</label>
                <input type="number" name="price" required step="0.01" value="<?= $property['price'] ?>" placeholder="e.g. 5500000">
            </div>
            <div class="form-group">
                <label>Area (sqm)</label>
                <input type="number" name="area_sqft" step="0.01" value="<?= $property['area_sqft'] ?>" placeholder="e.g. 220">
            </div>
        </div>

        <div class="form-row3">
            <div class="form-group">
                <label>Bedrooms</label>
                <input type="number" name="bedrooms" min="0" value="<?= $property['bedrooms'] ?>">
            </div>
            <div class="form-group">
                <label>Bathrooms</label>
                <input type="number" name="bathrooms" min="0" value="<?= $property['bathrooms'] ?>">
            </div>
            <div class="form-group" style="display:flex;align-items:flex-end;padding-bottom:4px;">
                <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-weight:600;">
                    <input type="checkbox" name="featured" <?= $property['featured'] ? 'checked' : '' ?> style="width:16px;height:16px;">
                    Featured Listing
                </label>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Address</label>
                <input type="text" name="address" value="<?= htmlspecialchars($property['address']) ?>" placeholder="Street address">
            </div>
            <div class="form-group">
                <label>City</label>
                <input type="text" name="city" value="<?= htmlspecialchars($property['city']) ?>" placeholder="e.g. Davao City">
            </div>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="5" placeholder="Describe the property..."><?= htmlspecialchars($property['description']) ?></textarea>
        </div>

        <div class="form-group">
            <label>Property Image (JPG/PNG, max 5MB)</label>
            <?php if ($property['image']): ?>
                <div style="margin-bottom:10px;">
                    <img src="../uploads/properties/<?= htmlspecialchars($property['image']) ?>" style="height:100px;border-radius:8px;">
                    <div style="font-size:12px;color:#888;margin-top:4px;">Current image — upload new to replace</div>
                </div>
            <?php endif; ?>
            <input type="file" name="image" accept="image/*" style="padding:6px;">
        </div>

        <div style="display:flex;gap:12px;margin-top:8px;">
            <button type="submit" class="btn btn-primary"><?= $id ? 'Update Property' : 'Add Property' ?></button>
            <a href="properties.php" class="btn" style="background:#eee;color:#555;">Cancel</a>
        </div>
    </form>
</div>

<?php require '_layout_foot.php'; ?>
