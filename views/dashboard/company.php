<?php // views/dashboard/company.php ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Dashboard Entreprise – StageConnect</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
  <style>
    body{background:#faf5ff}
    .hero-dash{background:linear-gradient(135deg,#7c3aed,#c084fc);border-radius:1.5rem;padding:2rem 2.5rem;margin-bottom:2rem;color:#fff;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem}
    .hero-dash h1{font-size:1.75rem;font-weight:800;margin-bottom:.25rem}
    .hero-dash p{color:#e9d5ff;font-size:.95rem}
    .stat-card h2{color:#7c3aed}
    .company-dashboard .section-title{border-color:#7c3aed}
  </style>
</head>
<body class="company-dashboard">
<nav class="navbar">
  <div class="nav-container">
    <a href="index.php" class="logo">StageConnect</a>
    <div style="display:flex;align-items:center;gap:.75rem">
      <span style="color:var(--g5);font-size:.875rem">🏢 <?= htmlspecialchars($_SESSION['user_name']) ?></span>
      <a href="index.php?action=applications_list" class="btn btn-outline btn-sm">📋 Candidatures reçues</a>
      <a href="index.php?action=subject_add" class="btn btn-primary btn-sm">+ Nouvelle offre</a>
      <a href="index.php?action=logout" class="btn btn-ghost btn-sm">Déconnexion</a>
    </div>
  </div>
</nav>
<div class="dashboard-wrapper"><div class="dashboard-content company-dashboard">
  <?php if(!empty($_SESSION['flash_success'])): ?>
    <div class="flash flash-success"><?= htmlspecialchars($_SESSION['flash_success']) ?><span class="flash-close">✕</span></div>
    <?php unset($_SESSION['flash_success']); ?>
  <?php endif; ?>
  <?php if(!empty($_SESSION['flash_error'])): ?>
    <div class="flash flash-error"><?= htmlspecialchars($_SESSION['flash_error']) ?><span class="flash-close">✕</span></div>
    <?php unset($_SESSION['flash_error']); ?>
  <?php endif; ?>

  <div class="hero-dash">
    <div>
      <h1>Bienvenue, <?= htmlspecialchars($_SESSION['user_name']) ?> 🏢</h1>
      <p>Publiez vos offres de stage PFE et recrutez les talents de demain.</p>
    </div>
    <div style="font-size:4rem;opacity:.8">💼</div>
  </div>

  <div class="stats-grid" style="padding:0;margin-bottom:2rem">
    <div class="stat-card" style="text-align:center">
      <div style="font-size:1.75rem;margin-bottom:.5rem">📋</div>
      <h2><?= count($subjects) ?></h2>
      <p style="color:var(--g5)">Mes offres</p>
    </div>
    <div class="stat-card" style="text-align:center">
      <div style="font-size:1.75rem;margin-bottom:.5rem">✅</div>
      <h2><?= count(array_filter($subjects,fn($s)=>$s['status']==='approved')) ?></h2>
      <p style="color:var(--g5)">Publiées</p>
    </div>
    <div class="stat-card" style="text-align:center">
      <div style="font-size:1.75rem;margin-bottom:.5rem">⏳</div>
      <h2><?= count(array_filter($subjects,fn($s)=>$s['status']==='pending')) ?></h2>
      <p style="color:var(--g5)">En validation</p>
    </div>
    <div class="stat-card" style="text-align:center">
      <div style="font-size:1.75rem;margin-bottom:.5rem">❌</div>
      <h2><?= count(array_filter($subjects,fn($s)=>$s['status']==='rejected')) ?></h2>
      <p style="color:var(--g5)">Rejetées</p>
    </div>
  </div>

  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;flex-wrap:wrap;gap:.5rem">
    <h2 class="section-title" style="margin-bottom:0">Mes offres de stage PFE</h2>
    <a href="index.php?action=subject_add" class="btn btn-primary btn-sm">+ Publier une offre</a>
  </div>

  <?php if (empty($subjects)): ?>
    <div class="job-card" style="text-align:center;padding:3rem;color:var(--g5)">
      <div style="font-size:3rem;margin-bottom:1rem">📭</div>
      <p>Vous n'avez pas encore publié d'offre de stage.</p>
      <a href="index.php?action=subject_add" style="color:#7c3aed;font-weight:600;display:inline-block;margin-top:.75rem">Publier ma première offre →</a>
    </div>
  <?php else: ?>
    <?php foreach ($subjects as $s): ?>
      <div class="job-card">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:.5rem">
          <h3><?= htmlspecialchars($s['title']) ?></h3>
          <?php
            $lbl=['pending'=>'⏳ En validation','approved'=>'✅ Publiée','rejected'=>'❌ Rejetée'];
            $cls=['pending'=>'badge-pending','approved'=>'badge-approved','rejected'=>'badge-rejected'];
          ?>
          <span class="badge <?= $cls[$s['status']] ?>"><?= $lbl[$s['status']] ?? $s['status'] ?></span>
        </div>
        <p class="meta">
          📂 <?= htmlspecialchars($s['domain']??'N/A') ?>
          &nbsp;·&nbsp; 🔧 <?= htmlspecialchars($s['required_skills']??'Non spécifié') ?>
          &nbsp;·&nbsp; 📅 <?= $s['deadline'] ? date('d/m/Y',strtotime($s['deadline'])) : 'Pas de deadline' ?>
        </p>
        <?php if(!empty($s['description'])): ?>
          <p style="font-size:.875rem;color:var(--g6);margin-bottom:1rem;line-height:1.6"><?= nl2br(htmlspecialchars(mb_substr($s['description'],0,180))) ?>…</p>
        <?php endif; ?>
        <div class="actions">
          <a href="index.php?action=subject_edit&id=<?= $s['id'] ?>" class="btn btn-outline btn-sm">✏️ Modifier</a>
          <form method="POST" action="index.php?action=subject_delete" style="display:inline">
            <input type="hidden" name="id" value="<?= $s['id'] ?>">
            <button type="submit" class="btn btn-danger btn-sm" data-confirm="Supprimer cette offre ? Action irréversible.">🗑️ Supprimer</button>
          </form>
          <a href="index.php?action=applications_list" class="btn btn-primary btn-sm">👥 Voir candidatures</a>
        </div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div></div>
<script src="js/script.js"></script>
</body></html>
