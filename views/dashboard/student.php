<?php
// views/dashboard/student.php
require_once __DIR__ . '/../../models/Application.php';
$appModel = new Application();
$myApps   = $appModel->getByStudent($_SESSION['user_id']);
$accepted = array_filter($myApps, fn($a) => $a['status']==='accepted');
$pending  = array_filter($myApps, fn($a) => $a['status']==='pending');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Dashboard Étudiant – StageConnect</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://unpkg.com/lucide@latest"></script>
  <link rel="stylesheet" href="css/style.css">
  <style>
    body { background:#f0fdf9; }
    .stat-card h2 { color:#059669; }
    .hero-dash { background:linear-gradient(135deg,#059669,#0d9488);border-radius:1.5rem;padding:2rem 2.5rem;margin-bottom:2rem;color:#fff;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem; }
    .hero-dash h1 { font-size:1.75rem;font-weight:800;margin-bottom:.25rem; }
    .hero-dash p  { color:#a7f3d0;font-size:.95rem; }
    .score-high { background:#d1fae5;color:#065f46; }
    .score-mid  { background:#fef3c7;color:#92400e; }
    .score-low  { background:#fee2e2;color:#991b1b; }
  </style>
</head>
<body>

<nav class="navbar">
  <div class="nav-container">
    <a href="index.php" class="logo">StageConnect</a>
    <div style="display:flex;align-items:center;gap:1rem;">
      <span style="color:var(--g5);font-size:.875rem;">🎓 <?= htmlspecialchars($_SESSION['user_name']) ?></span>
      <a href="index.php?action=logout" class="btn btn-ghost btn-sm">Déconnexion</a>
    </div>
  </div>
</nav>

<div class="dashboard-wrapper">
<div class="dashboard-content">

  <?php if (!empty($_SESSION['flash_success'])): ?>
    <div class="flash flash-success"><?= htmlspecialchars($_SESSION['flash_success']) ?><span class="flash-close">✕</span></div>
    <?php unset($_SESSION['flash_success']); ?>
  <?php endif; ?>
  <?php if (!empty($_SESSION['flash_error'])): ?>
    <div class="flash flash-error"><?= htmlspecialchars($_SESSION['flash_error']) ?><span class="flash-close">✕</span></div>
    <?php unset($_SESSION['flash_error']); ?>
  <?php endif; ?>

  <!-- HERO -->
  <div class="hero-dash">
    <div>
      <h1>Bonjour, <?= htmlspecialchars($_SESSION['user_name']) ?> 👋</h1>
      <p>Explorez les sujets disponibles et postulez à ceux qui correspondent à votre profil.</p>
    </div>
    <div style="font-size:4rem;opacity:.8">🎓</div>
  </div>

  <!-- STATS -->
  <div class="stats-grid" style="padding:0;margin-bottom:2rem;">
    <div class="stat-card" style="text-align:center">
      <div style="font-size:1.75rem;margin-bottom:.5rem">📋</div>
      <h2><?= count($subjects) ?></h2>
      <p style="color:var(--g5)">Sujets disponibles</p>
    </div>
    <div class="stat-card" style="text-align:center">
      <div style="font-size:1.75rem;margin-bottom:.5rem">📝</div>
      <h2><?= count($myApps) ?></h2>
      <p style="color:var(--g5)">Mes candidatures</p>
    </div>
    <div class="stat-card" style="text-align:center">
      <div style="font-size:1.75rem;margin-bottom:.5rem">✅</div>
      <h2 style="color:#16a34a"><?= count($accepted) ?></h2>
      <p style="color:var(--g5)">Acceptées</p>
    </div>
    <div class="stat-card" style="text-align:center">
      <div style="font-size:1.75rem;margin-bottom:.5rem">⏳</div>
      <h2 style="color:#d97706"><?= count($pending) ?></h2>
      <p style="color:var(--g5)">En attente</p>
    </div>
  </div>

  <!-- RECHERCHE -->
  <form method="GET" action="index.php">
    <input type="hidden" name="action" value="student_dashboard">
    <div class="filter-bar">
      <input type="text" name="search" class="form-input" style="border-radius:2rem;flex:1;min-width:200px"
             placeholder="🔍 Rechercher par titre, domaine, compétences…"
             value="<?= htmlspecialchars($_GET['search']??'') ?>">
      <select name="sort" class="form-input" style="border-radius:2rem;width:auto" onchange="this.form.submit()">
        <option value="match" <?= ($_GET['sort']??'match')==='match'?'selected':'' ?>>🤖 Meilleur match IA</option>
        <option value="title" <?= ($_GET['sort']??'')==='title'?'selected':'' ?>>🔤 Titre A-Z</option>
      </select>
      <button type="submit" class="btn btn-primary btn-sm">Rechercher</button>
      <?php if(!empty($_GET['search'])): ?>
        <a href="index.php?action=student_dashboard" class="btn btn-outline btn-sm">✕ Effacer</a>
      <?php endif; ?>
    </div>
  </form>

  <!-- SUJETS -->
  <h2 class="section-title">Sujets disponibles (<?= count($subjects) ?>)</h2>

  <?php if (empty($subjects)): ?>
    <div class="job-card" style="text-align:center;padding:3rem;color:var(--g5)">
      <div style="font-size:3rem;margin-bottom:1rem">🔍</div>
      <p>Aucun sujet ne correspond à votre recherche. Essayez d'autres mots-clés.</p>
    </div>
  <?php else: ?>
    <?php foreach ($subjects as $s):
      $alreadyApplied = array_filter($myApps, fn($a) => $a['subject_id'] === $s['id']);
      $score = $s['match_score'];
      $scoreClass = $score >= 70 ? 'score-high' : ($score >= 40 ? 'score-mid' : 'score-low');
      $scoreIcon  = $score >= 70 ? '🟢' : ($score >= 40 ? '🟡' : '🔴');
    ?>
      <div class="job-card">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:.5rem;margin-bottom:.75rem">
          <div style="display:flex;align-items:center;gap:.5rem;flex-wrap:wrap">
            <?php if (!empty($s['domain'])): ?>
              <span style="background:var(--e1);color:var(--e7);padding:.2rem .75rem;border-radius:999px;font-size:.78rem;font-weight:600"><?= htmlspecialchars($s['domain']) ?></span>
            <?php endif; ?>
            <?php if ($alreadyApplied): ?>
              <span style="background:#dbeafe;color:#1d4ed8;padding:.2rem .75rem;border-radius:999px;font-size:.78rem;font-weight:600">📩 Postulé</span>
            <?php endif; ?>
          </div>
          <span class="match-score <?= $scoreClass ?>"><?= $scoreIcon ?> <?= $score ?>% match</span>
        </div>
        <h3><?= htmlspecialchars($s['title']) ?></h3>
        <p class="meta">
          👤 <?= htmlspecialchars($s['creator_display']) ?>
          &nbsp;·&nbsp; 📅 <?= $s['deadline'] ? date('d/m/Y', strtotime($s['deadline'])) : 'Non définie' ?>
        </p>
        <?php if (!empty($s['required_skills'])): ?>
          <p style="font-size:.8rem;color:var(--g5);margin-bottom:.75rem">🔧 <?= htmlspecialchars($s['required_skills']) ?></p>
        <?php endif; ?>
        <?php if (!empty($s['description'])): ?>
          <p style="font-size:.875rem;color:var(--g6);margin-bottom:1rem;line-height:1.6">
            <?= nl2br(htmlspecialchars(mb_substr($s['description'],0,200))) ?>…
          </p>
        <?php endif; ?>
        <div class="actions">
          <?php if ($alreadyApplied): ?>
            <span class="btn btn-outline btn-sm" style="cursor:default;opacity:.6">✓ Candidature envoyée</span>
          <?php else: ?>
            <button class="btn btn-primary btn-sm apply-btn"
                    data-subject-id="<?= $s['id'] ?>"
                    data-subject-title="<?= htmlspecialchars($s['title'],ENT_QUOTES) ?>">
              📩 Postuler
            </button>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>

  <!-- MES CANDIDATURES -->
  <h2 class="section-title" style="margin-top:3rem">Mes candidatures (<?= count($myApps) ?>)</h2>
  <?php if (empty($myApps)): ?>
    <div class="job-card" style="text-align:center;color:var(--g5);padding:2rem">
      <p>Vous n'avez pas encore postulé à un sujet. Explorez les sujets ci-dessus !</p>
    </div>
  <?php else: ?>
    <?php foreach ($myApps as $app): ?>
      <div class="job-card">
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:.5rem">
          <h3 style="font-size:1rem"><?= htmlspecialchars($app['subject_title']) ?></h3>
          <?php
            $labels = ['pending'=>'⏳ En attente','accepted'=>'✅ Acceptée','rejected'=>'❌ Refusée'];
            $cls    = ['pending'=>'badge-pending','accepted'=>'badge-accepted','rejected'=>'badge-rejected'];
          ?>
          <span class="badge <?= $cls[$app['status']] ?>"><?= $labels[$app['status']] ?? $app['status'] ?></span>
        </div>
        <p class="meta">
          📂 <?= htmlspecialchars($app['domain']??'N/A') ?>
          &nbsp;·&nbsp; Postulé le <?= date('d/m/Y', strtotime($app['applied_at'])) ?>
          <?php if (!empty($app['required_skills'])): ?>
            &nbsp;·&nbsp; 🔧 <?= htmlspecialchars(mb_substr($app['required_skills'],0,50)) ?>
          <?php endif; ?>
        </p>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>

  <!-- ASSISTANT IA -->
  <div class="ai-chat" style="margin-top:3rem;margin-bottom:3rem">
    <div class="ai-chat-header">🤖 Assistant StageConnect – IA</div>
    <div class="ai-chat-body" id="aiChatBody">
      <div class="ai-message bot">Bonjour <?= htmlspecialchars(explode(' ',$_SESSION['user_name'])[0]) ?> ! Je suis votre assistant IA. Posez-moi vos questions sur les candidatures, les sujets ou votre profil.</div>
      <div class="ai-message bot">💡 <em>Conseil : votre score IA est calculé en comparant vos compétences avec celles requises par chaque sujet. Plus il est élevé, meilleure est la correspondance !</em></div>
    </div>
    <div class="ai-chat-input">
      <input type="text" id="aiChatInput" class="form-input" placeholder="Posez votre question…" style="border-radius:2rem">
      <button id="aiChatSend" class="btn btn-primary btn-sm">Envoyer</button>
    </div>
  </div>

</div>
</div>

<!-- MODALE CANDIDATURE -->
<div id="applyModal" class="modal">
  <div class="modal-content">
    <button class="modal-close" data-modal-close>×</button>
    <h3 style="font-size:1.2rem;font-weight:800;margin-bottom:.5rem">📩 Postuler au sujet</h3>
    <p style="color:var(--g5);margin-bottom:1.25rem;font-size:.9rem" id="apply_subject_title"></p>
    <form method="POST" action="index.php?action=apply">
      <input type="hidden" name="subject_id" id="apply_subject_id">
      <div class="form-group">
        <label class="form-label">Lettre de motivation *</label>
        <textarea name="motivation" class="form-input" rows="7" required
                  placeholder="Expliquez pourquoi ce sujet vous intéresse, vos compétences pertinentes et ce que vous apporteriez à ce projet…"></textarea>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%">Envoyer ma candidature</button>
    </form>
  </div>
</div>

<script src="js/script.js"></script>
</body>
</html>
