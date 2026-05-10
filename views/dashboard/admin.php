<?php // views/dashboard/admin.php ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Dashboard Admin – StageConnect</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
  <style>
    body{background:#fff7ed}
    .hero-dash{background:linear-gradient(135deg,#ea580c,#475569);border-radius:1.5rem;padding:2rem 2.5rem;margin-bottom:2rem;color:#fff;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem}
    .hero-dash h1{font-size:1.75rem;font-weight:800;margin-bottom:.25rem}
    .hero-dash p{color:#fed7aa;font-size:.95rem}
    .stat-card h2{color:#ea580c}
    .admin-dashboard .section-title{border-color:#ea580c}
    .panel{background:#fff;border-radius:1.25rem;padding:1.5rem;border:1px solid var(--g2);margin-bottom:1.5rem}
    .admin-table{width:100%;border-collapse:collapse;font-size:.875rem}
    .admin-table th{background:var(--g1);padding:.875rem 1rem;text-align:left;font-weight:700;color:var(--g7);border-bottom:2px solid var(--g2)}
    .admin-table td{padding:.875rem 1rem;border-bottom:1px solid var(--g2);vertical-align:middle}
    .admin-table tr:last-child td{border-bottom:none}
    .admin-table tr:hover td{background:var(--g0)}
    .tab-nav{display:flex;gap:.5rem;margin-bottom:1.5rem;flex-wrap:wrap}
    .tab-btn{padding:.5rem 1.25rem;border-radius:2rem;font-weight:600;font-size:.875rem;border:1px solid var(--g3);cursor:pointer;background:#fff;transition:.2s;color:var(--g7)}
    .tab-btn.active,.tab-btn:hover{background:#ea580c;color:#fff;border-color:#ea580c}
  </style>
</head>
<body class="admin-dashboard">
<nav class="navbar">
  <div class="nav-container">
    <a href="index.php" class="logo">StageConnect Admin</a>
    <div style="display:flex;align-items:center;gap:.75rem">
      <span style="color:var(--g5);font-size:.875rem">🛡️ Admin</span>
      <a href="index.php?action=logout" class="btn btn-ghost btn-sm">Déconnexion</a>
    </div>
  </div>
</nav>
<div class="dashboard-wrapper"><div class="dashboard-content admin-dashboard">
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
      <h1>Tableau de bord Admin 🛡️</h1>
      <p>Supervisez l'ensemble de la plateforme StageConnect.</p>
    </div>
    <div style="font-size:4rem;opacity:.8">⚙️</div>
  </div>

  <!-- STATS GLOBALES -->
  <div class="stats-grid" style="padding:0;margin-bottom:2rem;grid-template-columns:repeat(5,1fr)">
    <div class="stat-card" style="text-align:center">
      <div style="font-size:1.75rem;margin-bottom:.5rem">👨‍🎓</div>
      <h2><?= $stats['students'] ?></h2><p style="color:var(--g5)">Étudiants</p>
    </div>
    <div class="stat-card" style="text-align:center">
      <div style="font-size:1.75rem;margin-bottom:.5rem">👨‍🏫</div>
      <h2><?= $stats['professors'] ?></h2><p style="color:var(--g5)">Professeurs</p>
    </div>
    <div class="stat-card" style="text-align:center">
      <div style="font-size:1.75rem;margin-bottom:.5rem">🏢</div>
      <h2><?= $stats['companies'] ?></h2><p style="color:var(--g5)">Entreprises</p>
    </div>
    <div class="stat-card" style="text-align:center">
      <div style="font-size:1.75rem;margin-bottom:.5rem">📚</div>
      <h2><?= $stats['subjects'] ?></h2><p style="color:var(--g5)">Sujets</p>
    </div>
    <div class="stat-card" style="text-align:center">
      <div style="font-size:1.75rem;margin-bottom:.5rem">📝</div>
      <h2><?= $stats['applications'] ?></h2><p style="color:var(--g5)">Candidatures</p>
    </div>
  </div>

  <!-- TOP DOMAINES -->
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;margin-bottom:1.5rem">
    <div class="panel">
      <h2 class="section-title">🏆 Top domaines</h2>
      <?php if(empty($topDomains)): ?>
        <p style="color:var(--g5)">Aucune donnée disponible.</p>
      <?php else: ?>
        <?php foreach($topDomains as $d): ?>
          <div style="display:flex;justify-content:space-between;align-items:center;padding:.625rem 0;border-bottom:1px solid var(--g1)">
            <span style="font-weight:600"><?= htmlspecialchars($d['domain']) ?></span>
            <span style="background:#ffedd5;color:#c2410c;padding:.2rem .75rem;border-radius:999px;font-size:.82rem;font-weight:600"><?= $d['nb'] ?> sujet<?= $d['nb']>1?'s':'' ?></span>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
    <div class="panel">
      <h2 class="section-title">📊 Résumé</h2>
      <?php
        $approvedSubjects = array_filter($subjects, fn($s)=>$s['status']==='approved');
        $pendingSubjects  = array_filter($subjects, fn($s)=>$s['status']==='pending');
      ?>
      <div style="display:flex;flex-direction:column;gap:.75rem">
        <div style="display:flex;justify-content:space-between"><span style="color:var(--g5)">Sujets approuvés</span><strong><?= count($approvedSubjects) ?></strong></div>
        <div style="display:flex;justify-content:space-between"><span style="color:var(--g5)">Sujets en attente</span><strong style="color:#d97706"><?= count($pendingSubjects) ?></strong></div>
        <div style="display:flex;justify-content:space-between"><span style="color:var(--g5)">Total utilisateurs</span><strong><?= $stats['students']+$stats['professors']+$stats['companies'] ?></strong></div>
        <div style="display:flex;justify-content:space-between"><span style="color:var(--g5)">Candidatures totales</span><strong><?= $stats['applications'] ?></strong></div>
      </div>
    </div>
  </div>

  <!-- SUJETS EN ATTENTE -->
  <?php if(!empty($pendingSubjects)): ?>
    <div class="panel" style="border:2px solid #fed7aa">
      <h2 class="section-title">⏳ Sujets en attente d'approbation (<?= count($pendingSubjects) ?>)</h2>
      <div style="overflow-x:auto">
        <table class="admin-table">
          <thead><tr><th>Titre</th><th>Créateur</th><th>Domaine</th><th>Créé le</th><th>Actions</th></tr></thead>
          <tbody>
            <?php foreach($pendingSubjects as $s): ?>
              <tr>
                <td style="font-weight:600"><?= htmlspecialchars($s['title']) ?></td>
                <td><?= htmlspecialchars(!empty($s['company_name'])?$s['company_name']:$s['first_name'].' '.$s['last_name']) ?></td>
                <td><?= htmlspecialchars($s['domain']??'N/A') ?></td>
                <td><?= date('d/m/Y',strtotime($s['created_at'])) ?></td>
                <td>
                  <div style="display:flex;gap:.5rem">
                    <form method="POST" action="index.php?action=admin_subject_status">
                      <input type="hidden" name="subject_id" value="<?= $s['id'] ?>">
                      <input type="hidden" name="status" value="approved">
                      <button type="submit" class="btn btn-success btn-sm">✅ Approuver</button>
                    </form>
                    <form method="POST" action="index.php?action=admin_subject_status">
                      <input type="hidden" name="subject_id" value="<?= $s['id'] ?>">
                      <input type="hidden" name="status" value="rejected">
                      <button type="submit" class="btn btn-danger btn-sm">❌ Rejeter</button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  <?php endif; ?>

  <!-- GESTION UTILISATEURS -->
  <div class="panel">
    <h2 class="section-title">👥 Gestion des utilisateurs</h2>
    <div style="overflow-x:auto">
      <table class="admin-table">
        <thead><tr><th>Nom</th><th>Email</th><th>Rôle</th><th>Inscription</th><th>Statut</th><th>Action</th></tr></thead>
        <tbody>
          <?php foreach($users as $u): ?>
            <?php if($u['role']==='admin') continue; ?>
            <tr>
              <td style="font-weight:600"><?= htmlspecialchars($u['first_name'].' '.$u['last_name']) ?></td>
              <td style="color:var(--g5);font-size:.85rem"><?= htmlspecialchars($u['email']) ?></td>
              <td><?php
                $rl=['student'=>'🎓 Étudiant','professor'=>'👨‍🏫 Professeur','company'=>'🏢 Entreprise'];
                echo $rl[$u['role']]??$u['role'];
              ?></td>
              <td style="color:var(--g5)"><?= date('d/m/Y',strtotime($u['created_at'])) ?></td>
              <td><span class="badge <?= $u['is_active']?'badge-approved':'badge-rejected' ?>"><?= $u['is_active']?'✅ Actif':'🚫 Désactivé' ?></span></td>
              <td>
                <form method="POST" action="index.php?action=admin_toggle_user">
                  <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                  <button type="submit" class="btn btn-outline btn-sm" data-confirm="<?= $u['is_active']?'Désactiver ce compte ?':'Réactiver ce compte ?' ?>">
                    <?= $u['is_active']?'🔒 Désactiver':'🔓 Activer' ?>
                  </button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- GESTION SUJETS -->
  <div class="panel">
    <h2 class="section-title">📚 Gestion des sujets</h2>
    <div style="overflow-x:auto">
      <table class="admin-table">
        <thead><tr><th>Titre</th><th>Domaine</th><th>Créateur</th><th>Statut</th><th>Modifier le statut</th></tr></thead>
        <tbody>
          <?php foreach($subjects as $s): ?>
            <tr>
              <td style="font-weight:600;max-width:250px"><?= htmlspecialchars($s['title']) ?></td>
              <td style="color:var(--g5)"><?= htmlspecialchars($s['domain']??'N/A') ?></td>
              <td style="color:var(--g5)"><?= htmlspecialchars(!empty($s['company_name'])?$s['company_name']:$s['first_name'].' '.$s['last_name']) ?></td>
              <td><?php
                $lbl=['pending'=>'⏳ En attente','approved'=>'✅ Approuvé','rejected'=>'❌ Rejeté'];
                $cls=['pending'=>'badge-pending','approved'=>'badge-approved','rejected'=>'badge-rejected'];
                echo '<span class="badge '.$cls[$s['status']].'">'.$lbl[$s['status']].'</span>';
              ?></td>
              <td>
                <form method="POST" action="index.php?action=admin_subject_status" style="display:flex;gap:.5rem;align-items:center">
                  <input type="hidden" name="subject_id" value="<?= $s['id'] ?>">
                  <select name="status" class="form-input" style="border-radius:.5rem;padding:.3rem .6rem;font-size:.8rem;width:auto">
                    <option value="pending"  <?= $s['status']==='pending'  ?'selected':'' ?>>En attente</option>
                    <option value="approved" <?= $s['status']==='approved' ?'selected':'' ?>>Approuver</option>
                    <option value="rejected" <?= $s['status']==='rejected' ?'selected':'' ?>>Rejeter</option>
                  </select>
                  <button type="submit" class="btn btn-primary btn-sm">OK</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

</div></div>
<script src="js/script.js"></script>
</body></html>
