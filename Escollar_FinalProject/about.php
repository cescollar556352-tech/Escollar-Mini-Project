<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';

$skills  = $conn->query("SELECT * FROM skills ORDER BY sort_order, name");
$exps    = $conn->query("SELECT * FROM experiences ORDER BY is_current DESC, start_date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skills & Experience – Real Estate Management</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .skill-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px,1fr)); gap: 16px; }
        .skill-card { background: #fff; border-radius: 10px; padding: 18px 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); display: flex; flex-direction: column; gap: 10px; }
        .skill-card .skill-name { font-size: 15px; font-weight: 700; color: var(--dark); }
        .skill-card .skill-meta { display: flex; justify-content: space-between; align-items: center; }
        .skill-card .cat-tag { font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 12px; background: #eef2ff; color: #3b5bdb; }
        .skill-bar-wrap { background: #f0f2f5; border-radius: 20px; height: 8px; overflow: hidden; }
        .skill-bar { height: 100%; border-radius: 20px; background: var(--accent); transition: width 0.5s; }
        .timeline { position: relative; padding-left: 30px; }
        .timeline::before { content: ''; position: absolute; left: 9px; top: 0; bottom: 0; width: 2px; background: var(--border); }
        .timeline-item { position: relative; margin-bottom: 32px; }
        .timeline-item::before { content: ''; position: absolute; left: -25px; top: 5px; width: 14px; height: 14px; border-radius: 50%; background: var(--accent); border: 2px solid #fff; box-shadow: 0 0 0 2px var(--accent); }
        .timeline-item.current::before { background: #27ae60; box-shadow: 0 0 0 2px #27ae60; }
        .timeline-item h3 { font-size: 17px; color: var(--dark); font-weight: 700; }
        .timeline-item .company { font-size: 14px; color: var(--accent); font-weight: 600; margin: 3px 0; }
        .timeline-item .period { font-size: 13px; color: #888; margin-bottom: 8px; }
        .timeline-item p { font-size: 14px; color: #555; line-height: 1.6; }
    </style>
</head>
<body>

<header class="navbar">
    <div class="logo">Real Estate Management</div>
    <nav>
        <a href="index.php">Home</a>
        <a href="properties.php">Properties</a>
        <a href="agents.php">Agents</a>
        <a href="about.php" class="active">Skills & Experience</a>
        <a href="contact.php">Contact</a>
        <a href="admin/login.php" style="color:var(--accent);">Admin</a>
    </nav>
</header>

<div class="section">
    <div class="section-title">
        <h2>Our Skills</h2>
        <p>Core competencies that drive our real estate excellence</p>
    </div>

    <?php
    
    $by_cat = [];
    while ($s = $skills->fetch_assoc()) {
        $by_cat[$s['category']][] = $s;
    }
    $prof_pct = ['Beginner'=>25, 'Intermediate'=>50, 'Advanced'=>75, 'Expert'=>100];
    $prof_colors = ['Beginner'=>'#95a5a6','Intermediate'=>'#2980b9','Advanced'=>'#27ae60','Expert'=>'#c9a84c'];
    ?>

    <?php foreach ($by_cat as $cat => $cat_skills): ?>
    <h3 style="color:var(--primary);font-size:16px;margin-bottom:16px;margin-top:28px;border-left:4px solid var(--accent);padding-left:12px;"><?= $cat ?></h3>
    <div class="skill-grid" style="margin-bottom:8px;">
        <?php foreach ($cat_skills as $s):
            $pct   = $prof_pct[$s['proficiency']] ?? 50;
            $color = $prof_colors[$s['proficiency']] ?? '#888';
        ?>
        <div class="skill-card">
            <div class="skill-meta">
                <span class="skill-name"><?= htmlspecialchars($s['name']) ?></span>
                <span class="cat-tag"><?= htmlspecialchars($s['category']) ?></span>
            </div>
            <div class="skill-bar-wrap">
                <div class="skill-bar" style="width:<?= $pct ?>%;background:<?= $color ?>;"></div>
            </div>
            <div style="font-size:12px;font-weight:700;color:<?= $color ?>;"><?= $s['proficiency'] ?></div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endforeach; ?>
</div>

<div style="background:#fff;padding:60px 0;">
<div class="section" style="padding-top:0;padding-bottom:0;">
    <div class="section-title">
        <h2>Work Experience</h2>
        <p>Our team's professional journey in real estate</p>
    </div>

    <div style="max-width:780px;margin:0 auto;">
        <div class="timeline">
            <?php while ($e = $exps->fetch_assoc()): ?>
            <div class="timeline-item <?= $e['is_current'] ? 'current' : '' ?>">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:8px;">
                    <div>
                        <h3><?= htmlspecialchars($e['title']) ?></h3>
                        <div class="company"><?= htmlspecialchars($e['company']) ?><?= $e['location'] ? ' · ' . htmlspecialchars($e['location']) : '' ?></div>
                        <div class="period">
                            <?= $e['start_date'] ? date('M Y', strtotime($e['start_date'])) : '' ?>
                            –
                            <?= $e['is_current'] ? '<span style="color:#27ae60;font-weight:700;">Present</span>' : ($e['end_date'] ? date('M Y', strtotime($e['end_date'])) : '') ?>
                        </div>
                    </div>
                    <?php if ($e['is_current']): ?>
                    <span style="background:#d4edda;color:#155724;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:700;white-space:nowrap;">Current</span>
                    <?php endif; ?>
                </div>
                <?php if ($e['description']): ?>
                <p><?= htmlspecialchars($e['description']) ?></p>
                <?php endif; ?>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>
</div>

<footer class="footer">
    <p>&copy; <?= date('Y') ?> <strong>Real Estate Management</strong>. All rights reserved.</p>
</footer>
</body>
</html>
