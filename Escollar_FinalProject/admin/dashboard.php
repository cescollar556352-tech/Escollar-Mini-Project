<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireLogin();

$pageTitle = 'Dashboard';

$stats = [
    'total'    => $conn->query("SELECT COUNT(*) c FROM properties")->fetch_assoc()['c'],
    'sale'     => $conn->query("SELECT COUNT(*) c FROM properties WHERE status='For Sale'")->fetch_assoc()['c'],
    'rent'     => $conn->query("SELECT COUNT(*) c FROM properties WHERE status='For Rent'")->fetch_assoc()['c'],
    'agents'   => $conn->query("SELECT COUNT(*) c FROM agents")->fetch_assoc()['c'],
    'inquiries'=> $conn->query("SELECT COUNT(*) c FROM inquiries")->fetch_assoc()['c'],
    'new_inq'  => $conn->query("SELECT COUNT(*) c FROM inquiries WHERE status='New'")->fetch_assoc()['c'],
    'skills'   => ($r = $conn->query("SELECT COUNT(*) c FROM skills"))   ? $r->fetch_assoc()['c'] : 0,
    'exps'     => ($r = $conn->query("SELECT COUNT(*) c FROM experiences")) ? $r->fetch_assoc()['c'] : 0,
];

$recent_props = $conn->query("SELECT p.*, pt.name as type_name FROM properties p LEFT JOIN property_types pt ON p.type_id=pt.id ORDER BY p.created_at DESC LIMIT 5");

$recent_inq = $conn->query("SELECT i.*, p.title as prop_title FROM inquiries i LEFT JOIN properties p ON i.property_id=p.id ORDER BY i.created_at DESC LIMIT 5");

require '_layout_head.php';
?>

<div class="stat-cards">
    <div class="stat-card blue">
        <div class="num"><?= $stats['total'] ?></div>
        <div class="lbl">Total Properties</div>
    </div>
    <div class="stat-card green">
        <div class="num"><?= $stats['sale'] ?></div>
        <div class="lbl">For Sale</div>
    </div>
    <div class="stat-card gold">
        <div class="num"><?= $stats['rent'] ?></div>
        <div class="lbl">For Rent</div>
    </div>
    <div class="stat-card red">
        <div class="num"><?= $stats['new_inq'] ?></div>
        <div class="lbl">New Inquiries</div>
    </div>
</div>
<div class="stat-cards" style="margin-top:-8px;">
    <div class="stat-card blue">
        <div class="num"><?= $stats['agents'] ?></div>
        <div class="lbl">Agents</div>
    </div>
    <div class="stat-card green">
        <div class="num"><?= $stats['skills'] ?></div>
        <div class="lbl">Skills Listed</div>
    </div>
    <div class="stat-card gold">
        <div class="num"><?= $stats['exps'] ?></div>
        <div class="lbl">Experiences</div>
    </div>
    <div class="stat-card red">
        <div class="num"><?= $stats['inquiries'] ?></div>
        <div class="lbl">Total Inquiries</div>
    </div>
</div>

<div class="table-card">
    <div class="tc-head">
        <h3>Recent Properties</h3>
        <a href="properties.php" class="btn btn-primary btn-sm">View All</a>
    </div>
    <table>
        <thead><tr><th>Title</th><th>Type</th><th>Status</th><th>Price</th><th>City</th><th>Actions</th></tr></thead>
        <tbody>
        <?php while ($row = $recent_props->fetch_assoc()): ?>
        <tr>
            <td><strong><?= htmlspecialchars($row['title']) ?></strong></td>
            <td><?= htmlspecialchars($row['type_name'] ?? '-') ?></td>
            <td><?= getStatusBadge($row['status']) ?></td>
            <td><?= formatPrice($row['price']) ?></td>
            <td><?= htmlspecialchars($row['city']) ?></td>
            <td class="action-btns">
                <a href="property_form.php?id=<?= $row['id'] ?>" class="btn btn-edit btn-sm">Edit</a>
            </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<div class="table-card">
    <div class="tc-head">
        <h3>Recent Inquiries</h3>
        <a href="inquiries.php" class="btn btn-primary btn-sm">View All</a>
    </div>
    <table>
        <thead><tr><th>From</th><th>Email</th><th>Property</th><th>Status</th><th>Date</th></tr></thead>
        <tbody>
        <?php while ($row = $recent_inq->fetch_assoc()): ?>
        <tr>
            <td><strong><?= htmlspecialchars($row['name']) ?></strong></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= $row['prop_title'] ? htmlspecialchars($row['prop_title']) : '<em style="color:#aaa;">General</em>' ?></td>
            <td>
                <?php
                $sc = ['New'=>'#e74c3c','Read'=>'#888','Replied'=>'#27ae60'];
                $c = $sc[$row['status']] ?? '#888';
                echo "<span style='background:{$c};color:#fff;padding:3px 10px;border-radius:12px;font-size:11px;font-weight:700;'>{$row['status']}</span>";
                ?>
            </td>
            <td style="color:#888;font-size:13px;"><?= date('M d, Y', strtotime($row['created_at'])) ?></td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php require '_layout_foot.php'; ?>
