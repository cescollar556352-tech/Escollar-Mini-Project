<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireLogin();

if (isset($_GET['delete'])) {
    $conn->query("DELETE FROM agents WHERE id=" . (int)$_GET['delete']);
    flash('Agent deleted.');
    header('Location: agents.php'); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id    = (int)($_POST['id'] ?? 0);
    $name  = sanitize($_POST['full_name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $bio   = sanitize($_POST['bio'] ?? '');
    $spec  = sanitize($_POST['specialization'] ?? '');

    if ($name && $email) {
        if ($id) {
            $conn->query("UPDATE agents SET full_name='$name', email='$email', phone='$phone', bio='$bio', specialization='$spec' WHERE id=$id");
            flash('Agent updated.');
        } else {
            $conn->query("INSERT INTO agents (full_name, email, phone, bio, specialization) VALUES ('$name','$email','$phone','$bio','$spec')");
            flash('Agent added.');
        }
    }
    header('Location: agents.php'); exit;
}

$edit = null;
if (isset($_GET['edit'])) {
    $edit = $conn->query("SELECT * FROM agents WHERE id=" . (int)$_GET['edit'])->fetch_assoc();
}

$pageTitle = 'Manage Agents';
$agents = $conn->query("SELECT * FROM agents ORDER BY full_name");
require '_layout_head.php';
?>

<?php showFlash(); ?>

<div style="display:grid;grid-template-columns:1fr 400px;gap:28px;align-items:start;">

    <div class="table-card">
        <div class="tc-head">
            <h3>All Agents</h3>
            <a href="agents.php" class="btn btn-primary btn-sm">+ Add New</a>
        </div>
        <table>
            <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Specialization</th><th>Actions</th></tr></thead>
            <tbody>
            <?php while ($a = $agents->fetch_assoc()): ?>
            <tr>
                <td><strong><?= htmlspecialchars($a['full_name']) ?></strong></td>
                <td><?= htmlspecialchars($a['email']) ?></td>
                <td><?= htmlspecialchars($a['phone']) ?></td>
                <td><?= htmlspecialchars($a['specialization']) ?></td>
                <td class="action-btns">
                    <a href="agents.php?edit=<?= $a['id'] ?>" class="btn btn-edit btn-sm">Edit</a>
                    <a href="agents.php?delete=<?= $a['id'] ?>" class="btn btn-delete btn-sm" onclick="return confirm('Delete this agent?')">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <div class="form-card">
        <h3 style="color:#1a3c5e;margin-bottom:20px;font-size:16px;"><?= $edit ? 'Edit Agent' : 'Add New Agent' ?></h3>
        <form method="POST">
            <?php if ($edit): ?><input type="hidden" name="id" value="<?= $edit['id'] ?>"><?php endif; ?>
            <div class="form-group">
                <label>Full Name *</label>
                <input type="text" name="full_name" required value="<?= htmlspecialchars($edit['full_name'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Email *</label>
                <input type="email" name="email" required value="<?= htmlspecialchars($edit['email'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone" value="<?= htmlspecialchars($edit['phone'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Specialization</label>
                <input type="text" name="specialization" value="<?= htmlspecialchars($edit['specialization'] ?? '') ?>" placeholder="e.g. Residential, Commercial">
            </div>
            <div class="form-group">
                <label>Bio</label>
                <textarea name="bio" rows="4"><?= htmlspecialchars($edit['bio'] ?? '') ?></textarea>
            </div>
            <div style="display:flex;gap:10px;">
                <button type="submit" class="btn btn-primary"><?= $edit ? 'Update Agent' : 'Save Agent' ?></button>
                <?php if ($edit): ?>
                <a href="agents.php" class="btn" style="background:#eee;color:#555;">Cancel</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<?php require '_layout_foot.php'; ?>
