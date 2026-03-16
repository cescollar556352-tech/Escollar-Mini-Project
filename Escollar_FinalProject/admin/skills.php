<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireLogin();

if (isset($_GET['delete_skill'])) {
    $conn->query("DELETE FROM skills WHERE id=" . (int)$_GET['delete_skill']);
    flash('Skill deleted.');
    header('Location: skills.php'); exit;
}

if (isset($_POST['save_skill'])) {
    $id   = (int)($_POST['skill_id'] ?? 0);
    $name = sanitize($_POST['skill_name'] ?? '');
    $cat  = sanitize($_POST['category'] ?? 'Technical');
    $prof = sanitize($_POST['proficiency'] ?? 'Intermediate');
    $ord  = (int)($_POST['sort_order'] ?? 0);
    if ($name) {
        if ($id)
            $conn->query("UPDATE skills SET name='$name', category='$cat', proficiency='$prof', sort_order=$ord WHERE id=$id");
        else
            $conn->query("INSERT INTO skills (name, category, proficiency, sort_order) VALUES ('$name','$cat','$prof',$ord)");
        flash($id ? 'Skill updated.' : 'Skill added.');
    }
    header('Location: skills.php'); exit;
}

if (isset($_GET['delete_exp'])) {
    $conn->query("DELETE FROM experiences WHERE id=" . (int)$_GET['delete_exp']);
    flash('Experience deleted.');
    header('Location: skills.php'); exit;
}

if (isset($_POST['save_exp'])) {
    $id         = (int)($_POST['exp_id'] ?? 0);
    $title      = sanitize($_POST['exp_title'] ?? '');
    $company    = sanitize($_POST['company'] ?? '');
    $location   = sanitize($_POST['location'] ?? '');
    $start      = sanitize($_POST['start_date'] ?? '');
    $end        = sanitize($_POST['end_date'] ?? '');
    $is_current = isset($_POST['is_current']) ? 1 : 0;
    $desc       = sanitize($_POST['description'] ?? '');
    $end_val    = ($is_current || !$end)   ? 'NULL' : "'$end'";
    $start_val  = $start ? "'$start'" : 'NULL';

    if ($title) {
        if ($id)
            $conn->query("UPDATE experiences SET title='$title', company='$company', location='$location', start_date=$start_val, end_date=$end_val, is_current=$is_current, description='$desc' WHERE id=$id");
        else
            $conn->query("INSERT INTO experiences (title, company, location, start_date, end_date, is_current, description) VALUES ('$title','$company','$location',$start_val,$end_val,$is_current,'$desc')");
        flash($id ? 'Experience updated.' : 'Experience added.');
    }
    header('Location: skills.php'); exit;
}

$edit_skill = isset($_GET['edit_skill']) ? $conn->query("SELECT * FROM skills WHERE id=" . (int)$_GET['edit_skill'])->fetch_assoc() : null;
$edit_exp   = isset($_GET['edit_exp'])   ? $conn->query("SELECT * FROM experiences WHERE id=" . (int)$_GET['edit_exp'])->fetch_assoc()   : null;

$skills  = $conn->query("SELECT * FROM skills ORDER BY sort_order, name");
$exps    = $conn->query("SELECT * FROM experiences ORDER BY is_current DESC, start_date DESC");
$pageTitle = 'Skills & Experiences';
require '_layout_head.php';
?>

<?php showFlash(); ?>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:28px;margin-bottom:28px;">

    <div class="form-card">
        <h3 style="color:#1a3c5e;margin-bottom:18px;font-size:16px;"><?= $edit_skill ? 'Edit Skill' : 'Add Skill' ?></h3>
        <form method="POST">
            <input type="hidden" name="skill_id" value="<?= $edit_skill['id'] ?? 0 ?>">
            <div class="form-group">
                <label>Skill Name *</label>
                <input type="text" name="skill_name" required value="<?= htmlspecialchars($edit_skill['name'] ?? '') ?>" placeholder="e.g. Property Valuation">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Category</label>
                    <select name="category">
                        <?php foreach (['Technical','Soft Skill','Tool','Other'] as $c): ?>
                        <option value="<?= $c ?>" <?= ($edit_skill['category'] ?? 'Technical') === $c ? 'selected' : '' ?>><?= $c ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Proficiency</label>
                    <select name="proficiency">
                        <?php foreach (['Beginner','Intermediate','Advanced','Expert'] as $p): ?>
                        <option value="<?= $p ?>" <?= ($edit_skill['proficiency'] ?? 'Intermediate') === $p ? 'selected' : '' ?>><?= $p ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Sort Order</label>
                <input type="number" name="sort_order" value="<?= $edit_skill['sort_order'] ?? 0 ?>" min="0">
            </div>
            <div style="display:flex;gap:10px;">
                <button type="submit" name="save_skill" class="btn btn-primary"><?= $edit_skill ? 'Update Skill' : 'Add Skill' ?></button>
                <?php if ($edit_skill): ?><a href="skills.php" class="btn" style="background:#eee;color:#555;">Cancel</a><?php endif; ?>
            </div>
        </form>
    </div>

    <div class="form-card">
        <h3 style="color:#1a3c5e;margin-bottom:18px;font-size:16px;"><?= $edit_exp ? 'Edit Experience' : 'Add Experience' ?></h3>
        <form method="POST">
            <input type="hidden" name="exp_id" value="<?= $edit_exp['id'] ?? 0 ?>">
            <div class="form-group">
                <label>Job Title *</label>
                <input type="text" name="exp_title" required value="<?= htmlspecialchars($edit_exp['title'] ?? '') ?>" placeholder="e.g. Senior Broker">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Company</label>
                    <input type="text" name="company" value="<?= htmlspecialchars($edit_exp['company'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Location</label>
                    <input type="text" name="location" value="<?= htmlspecialchars($edit_exp['location'] ?? '') ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Start Date</label>
                    <input type="date" name="start_date" value="<?= $edit_exp['start_date'] ?? '' ?>">
                </div>
                <div class="form-group">
                    <label>End Date</label>
                    <input type="date" name="end_date" value="<?= $edit_exp['end_date'] ?? '' ?>">
                </div>
            </div>
            <div class="form-group">
                <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                    <input type="checkbox" name="is_current" <?= !empty($edit_exp['is_current']) ? 'checked' : '' ?> style="width:15px;height:15px;">
                    Currently working here
                </label>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="3"><?= htmlspecialchars($edit_exp['description'] ?? '') ?></textarea>
            </div>
            <div style="display:flex;gap:10px;">
                <button type="submit" name="save_exp" class="btn btn-primary"><?= $edit_exp ? 'Update' : 'Add Experience' ?></button>
                <?php if ($edit_exp): ?><a href="skills.php" class="btn" style="background:#eee;color:#555;">Cancel</a><?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="table-card" style="margin-bottom:28px;">
    <div class="tc-head"><h3>Skills (<?= $skills->num_rows ?>)</h3></div>
    <table>
        <thead><tr><th>#</th><th>Skill Name</th><th>Category</th><th>Proficiency</th><th>Actions</th></tr></thead>
        <tbody>
        <?php
        $prof_colors = ['Beginner'=>'#95a5a6','Intermediate'=>'#2980b9','Advanced'=>'#27ae60','Expert'=>'#c9a84c'];
        while ($s = $skills->fetch_assoc()):
            $pc = $prof_colors[$s['proficiency']] ?? '#888';
        ?>
        <tr>
            <td style="color:#aaa;"><?= $s['sort_order'] ?></td>
            <td><strong><?= htmlspecialchars($s['name']) ?></strong></td>
            <td><span style="background:#eef2ff;color:#3b5bdb;padding:3px 10px;border-radius:12px;font-size:12px;font-weight:600;"><?= $s['category'] ?></span></td>
            <td><span style="background:<?= $pc ?>;color:#fff;padding:3px 10px;border-radius:12px;font-size:12px;font-weight:600;"><?= $s['proficiency'] ?></span></td>
            <td class="action-btns">
                <a href="skills.php?edit_skill=<?= $s['id'] ?>" class="btn btn-edit btn-sm">Edit</a>
                <a href="skills.php?delete_skill=<?= $s['id'] ?>" class="btn btn-delete btn-sm" onclick="return confirm('Delete this skill?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<div class="table-card">
    <div class="tc-head"><h3>Work Experiences (<?= $exps->num_rows ?>)</h3></div>
    <table>
        <thead><tr><th>Title</th><th>Company</th><th>Location</th><th>Period</th><th>Actions</th></tr></thead>
        <tbody>
        <?php while ($e = $exps->fetch_assoc()): ?>
        <tr>
            <td><strong><?= htmlspecialchars($e['title']) ?></strong></td>
            <td><?= htmlspecialchars($e['company']) ?></td>
            <td><?= htmlspecialchars($e['location']) ?></td>
            <td style="font-size:13px;color:#666;">
                <?= $e['start_date'] ? date('M Y', strtotime($e['start_date'])) : '—' ?>
                –
                <?= $e['is_current'] ? '<span style="color:#27ae60;font-weight:700;">Present</span>' : ($e['end_date'] ? date('M Y', strtotime($e['end_date'])) : '—') ?>
            </td>
            <td class="action-btns">
                <a href="skills.php?edit_exp=<?= $e['id'] ?>" class="btn btn-edit btn-sm">Edit</a>
                <a href="skills.php?delete_exp=<?= $e['id'] ?>" class="btn btn-delete btn-sm" onclick="return confirm('Delete this experience?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php require '_layout_foot.php'; ?>
