<?php

$current = basename($_SERVER['PHP_SELF']);

$new_inquiries = $conn->query("SELECT COUNT(*) c FROM inquiries WHERE status='New'")->fetch_assoc()['c'];
$total_props   = $conn->query("SELECT COUNT(*) c FROM properties")->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Admin' ?> – Real Estate Management</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f0f2f5; display: flex; min-height: 100vh; }

        .sidebar { width: 240px; background: #1a3c5e; min-height: 100vh; position: fixed; left: 0; top: 0; z-index: 10; display: flex; flex-direction: column; }
        .sidebar .brand { padding: 24px 20px; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar .brand h2 { color: #fff; font-size: 18px; font-weight: 800; }
        .sidebar .brand h2 span { color: #c9a84c; }
        .sidebar .brand small { color: rgba(255,255,255,0.5); font-size: 11px; display: block; margin-top: 2px; }
        .sidebar nav { padding: 16px 0; flex: 1; }
        .sidebar nav a { display: flex; align-items: center; gap: 12px; padding: 11px 22px; color: rgba(255,255,255,0.7); font-size: 14px; font-weight: 500; transition: all 0.2s; text-decoration: none; }
        .sidebar nav a:hover { background: rgba(255,255,255,0.08); color: #fff; }
        .sidebar nav a.active { background: rgba(201,168,76,0.2); color: #c9a84c; border-left: 3px solid #c9a84c; }
        .badge-count { background: #e74c3c; color: #fff; font-size: 10px; padding: 2px 6px; border-radius: 10px; font-weight: 700; margin-left: auto; }
        .sidebar .logout-wrap { padding: 16px; border-top: 1px solid rgba(255,255,255,0.1); }
        .sidebar .logout-wrap a { display: flex; align-items: center; gap: 10px; color: rgba(255,255,255,0.6); font-size: 13px; text-decoration: none; padding: 8px 12px; border-radius: 6px; }
        .sidebar .logout-wrap a:hover { background: rgba(231,76,60,0.2); color: #e74c3c; }

        .main { margin-left: 240px; flex: 1; }
        .topbar { background: #fff; padding: 16px 32px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 1px 4px rgba(0,0,0,0.06); }
        .topbar h1 { font-size: 20px; color: #1a3c5e; font-weight: 700; }
        .topbar .user { font-size: 13px; color: #888; }
        .topbar .user strong { color: #333; }
        .content { padding: 28px 32px; }

        .stat-cards { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 28px; }
        .stat-card { background: #fff; border-radius: 10px; padding: 22px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); border-left: 4px solid transparent; }
        .stat-card.blue  { border-color: #2980b9; }
        .stat-card.green { border-color: #27ae60; }
        .stat-card.gold  { border-color: #c9a84c; }
        .stat-card.red   { border-color: #e74c3c; }
        .stat-card .num  { font-size: 32px; font-weight: 800; color: #1a3c5e; }
        .stat-card .lbl  { font-size: 13px; color: #888; margin-top: 4px; }

        .table-card { background: #fff; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); overflow: hidden; margin-bottom: 28px; }
        .table-card .tc-head { padding: 18px 24px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eee; }
        .table-card .tc-head h3 { font-size: 15px; color: #1a3c5e; font-weight: 700; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8f9fa; padding: 12px 16px; text-align: left; font-size: 12px; font-weight: 700; color: #666; text-transform: uppercase; letter-spacing: 0.5px; }
        td { padding: 13px 16px; font-size: 14px; color: #444; border-bottom: 1px solid #f0f0f0; vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #fafbfc; }
        .action-btns { display: flex; gap: 8px; }
        .btn { display: inline-block; padding: 7px 16px; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; border: none; text-decoration: none; transition: all 0.15s; }
        .btn-primary { background: #c9a84c; color: #fff; }
        .btn-primary:hover { background: #b8913e; }
        .btn-edit { background: #eaf2fb; color: #2980b9; }
        .btn-edit:hover { background: #2980b9; color: #fff; }
        .btn-delete { background: #fdecea; color: #e74c3c; }
        .btn-delete:hover { background: #e74c3c; color: #fff; }
        .btn-sm { padding: 5px 12px; font-size: 12px; }

        .form-card { background: #fff; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); padding: 30px; max-width: 800px; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; color: #333; margin-bottom: 6px; }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%; padding: 10px 14px; border: 1.5px solid #dde2ea; border-radius: 7px;
            font-size: 14px; color: #333; font-family: inherit; transition: border 0.2s;
        }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus { outline: none; border-color: #1a3c5e; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .form-row3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; }
        .flash-success { background: #d4edda; color: #155724; padding: 12px 18px; border-radius: 7px; margin-bottom: 18px; font-size: 14px; font-weight: 500; }
        .flash-error   { background: #f8d7da; color: #721c24; padding: 12px 18px; border-radius: 7px; margin-bottom: 18px; font-size: 14px; font-weight: 500; }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="brand">
        <h2>Real Estate Management</h2>
        <small>Admin Panel</small>
    </div>
    <nav>
        <a href="dashboard.php" class="<?= $current === 'dashboard.php' ? 'active' : '' ?>">
            Dashboard
        </a>
        <a href="properties.php" class="<?= in_array($current, ['properties.php','property_form.php']) ? 'active' : '' ?>">
            Properties
            <span style="margin-left:auto;background:rgba(255,255,255,0.15);color:#fff;font-size:10px;padding:2px 7px;border-radius:10px;"><?= $total_props ?></span>
        </a>
        <a href="agents.php" class="<?= in_array($current, ['agents.php','agent_form.php']) ? 'active' : '' ?>">
            Agents
        </a>
        <a href="skills.php" class="<?= in_array($current, ['skills.php']) ? 'active' : '' ?>">
            Skills &amp; Experience
        </a>
        <a href="inquiries.php" class="<?= $current === 'inquiries.php' ? 'active' : '' ?>">
            Inquiries
            <?php if ($new_inquiries > 0): ?>
                <span class="badge-count"><?= $new_inquiries ?></span>
            <?php endif; ?>
        </a>
        <a href="../index.php" target="_blank">
            View Website
        </a>
    </nav>
    <div class="logout-wrap">
        <a href="logout.php">Logout (<?= htmlspecialchars($_SESSION['admin_name']) ?>)</a>
    </div>
</aside>

<div class="main">
    <div class="topbar">
        <h1><?= $pageTitle ?? 'Dashboard' ?></h1>
        <div class="user">Logged in as <strong><?= htmlspecialchars($_SESSION['admin_name']) ?></strong></div>
    </div>
    <div class="content">
