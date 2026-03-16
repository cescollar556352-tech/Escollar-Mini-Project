<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireLogin();

if (isset($_GET['delete'])) {
    $conn->query("DELETE FROM inquiries WHERE id=" . (int)$_GET['delete']);
    flash('Inquiry deleted.');
    header('Location: inquiries.php'); exit;
}

if (isset($_GET['status']) && isset($_GET['id'])) {
    $new_status = in_array($_GET['status'], ['New','Read','Replied']) ? $_GET['status'] : 'New';
    $conn->query("UPDATE inquiries SET status='$new_status' WHERE id=" . (int)$_GET['id']);
    header('Location: inquiries.php'); exit;
}

$pageTitle = 'Inquiries';
$inquiries = $conn->query("SELECT i.*, p.title as prop_title FROM inquiries i LEFT JOIN properties p ON i.property_id=p.id ORDER BY i.created_at DESC");
require '_layout_head.php';
?>

<?php showFlash(); ?>

<div class="table-card">
    <div class="tc-head">
        <h3>All Inquiries (<?= $inquiries->num_rows ?>)</h3>
    </div>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>From</th>
                <th>Contact</th>
                <th>Property</th>
                <th>Message</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($inq = $inquiries->fetch_assoc()): ?>
        <tr>
            <td style="color:#888;font-size:12px;white-space:nowrap;"><?= date('M d, Y<br>h:i A', strtotime($inq['created_at'])) ?></td>
            <td>
                <strong><?= htmlspecialchars($inq['name']) ?></strong>
            </td>
            <td style="font-size:13px;">
                 <?= htmlspecialchars($inq['email']) ?>
                <?php if ($inq['phone']): ?><br> <?= htmlspecialchars($inq['phone']) ?><?php endif; ?>
            </td>
            <td style="font-size:13px;">
                <?= $inq['prop_title'] ? '<a href="../property.php?id=' . $inq['property_id'] . '" target="_blank" style="color:#1a3c5e;">' . htmlspecialchars($inq['prop_title']) . '</a>' : '<em style="color:#aaa;">General</em>' ?>
            </td>
            <td style="font-size:13px;max-width:260px;">
                <div style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:240px;" title="<?= htmlspecialchars($inq['message']) ?>">
                    <?= htmlspecialchars($inq['message']) ?>
                </div>
            </td>
            <td>
                <?php
                $sc = ['New'=>'#e74c3c','Read'=>'#888','Replied'=>'#27ae60'];
                $c = $sc[$inq['status']] ?? '#888';
                echo "<span style='background:{$c};color:#fff;padding:3px 10px;border-radius:12px;font-size:11px;font-weight:700;'>{$inq['status']}</span>";
                ?>
            </td>
            <td class="action-btns" style="white-space:nowrap;">
                <?php if ($inq['status'] === 'New'): ?>
                <a href="inquiries.php?id=<?= $inq['id'] ?>&status=Read" class="btn btn-edit btn-sm">Mark Read</a>
                <?php elseif ($inq['status'] === 'Read'): ?>
                <a href="inquiries.php?id=<?= $inq['id'] ?>&status=Replied" class="btn btn-edit btn-sm">Mark Replied</a>
                <?php endif; ?>
                <a href="inquiries.php?delete=<?= $inq['id'] ?>" class="btn btn-delete btn-sm" onclick="return confirm('Delete this inquiry?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php require '_layout_foot.php'; ?>
