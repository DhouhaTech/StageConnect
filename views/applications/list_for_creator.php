<?php
// views/applications/list_for_creator.php
$isCompany = ($_SESSION['user_role']??'') === 'company';
$dashLink  = 'index.php?action=' . ($_SESSION['user_role']??'') . '_dashboard';
$roleClass = $isCompany ? 'company-dashboard' : 'prof-dashboard';
$accentColor = $isCompany ? '#7c3aed' : '#2563eb';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Candidatures reçues – StageConnect</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="<?= $roleClass ?>">
<nav class="navbar">
  <div class="nav-container">
    <a href="index.php" class="logo">StageConnect</a>
    <div style="display:flex;align-items:center;gap:.75rem">
      <span style="color:var(--g5);font-size:.875rem"><?= $isCompany?'🏢':'👨‍🏫' ?> <?= htmlspecialchars($_SESSION['user_name']) ?></span>
      <a href="<?= $dashLink ?>" class="btn btn-ghost btn-sm">← Mes sujets</a>
    </div>
  </div>
</nav>
<div class="dashboard-wrapper"><div class="dashboard-content">
  <?php if(!empty($_SESSION['flash_success'])): ?>
    <div class="flash flash-success"><?= htmlspecialchars($_SESSION['flash_success']) ?><span class="flash-close">✕</span></div>
    <?php unset($_SESSION['flash_success']); ?>
  <?php endif; ?>
  <?php if(!empty($_SESSION['flash_error'])): ?>
    <div class="flash flash-error"><?= htmlspecialchars($_SESSION['flash_error']) ?><span class="flash-close">✕</span></div>
    <?php unset($_SESSION['flash_error']); ?>
  <?php endif; ?>

  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:2rem;flex-wrap:wrap;gap:1rem">
    <h1 style="font-size:1.75rem;font-weight:800">📋 Candidatures reçues <span style="color:var(--g5);font-size:1.2rem;font-weight:500">(<?= count($applications) ?>)</span></h1>
    <a href="<?= $dashLink ?>" class="btn btn-outline btn-sm">← Retour à mes sujets</a>
  </div>

  <?php if(empty($applications)): ?>
    <div class="job-card" style="text-align:center;padding:4rem;color:var(--g5)">
      <div style="font-size:4rem;margin-bottom:1rem">📭</div>
      <h3 style="font-size:1.2rem;margin-bottom:.5rem">Aucune candidature reçue</h3>
      <p>Vos sujets n'ont pas encore reçu de candidatures. Assurez-vous qu'ils sont approuvés par l'admin.</p>
      <a href="<?= $dashLink ?>" style="color:<?= $accentColor ?>;font-weight:600;display:inline-block;margin-top:1rem">Retour à mes sujets →</a>
    </div>

  <?php else:
    // Groupe par sujet
    $bySubject = [];
    foreach($applications as $app) {
      $bySubject[$app['subject_title']][] = $app;
    }
  ?>
    <?php foreach($bySubject as $subjectTitle => $apps): ?>
      <div style="background:#fff;border-radius:1.25rem;padding:1.5rem;border:1px solid var(--g2);margin-bottom:1.5rem">
        <h3 style="font-size:1.1rem;font-weight:700;margin-bottom:1.25rem;padding-bottom:.75rem;border-bottom:1px solid var(--g2)">
          📚 <?= htmlspecialchars($subjectTitle) ?>
          <span style="font-size:.85rem;font-weight:400;color:var(--g5);margin-left:.5rem">(<?= count($apps) ?> candidature<?= count($apps)>1?'s':'' ?>)</span>
        </h3>

        <?php foreach($apps as $app): ?>
          <div style="background:var(--g0);border-radius:.875rem;padding:1.25rem;margin-bottom:1rem;border:1px solid var(--g2)">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:.75rem;margin-bottom:.875rem">
              <div>
                <strong style="font-size:1rem"><?= htmlspecialchars($app['first_name'].' '.$app['last_name']) ?></strong>
                <span style="color:var(--g5);font-size:.875rem"> — <?= htmlspecialchars($app['email']) ?></span>
              </div>
              <?php
                $lbl=['pending'=>'⏳ En attente','accepted'=>'✅ Acceptée','rejected'=>'❌ Refusée'];
                $cls=['pending'=>'badge-pending','accepted'=>'badge-accepted','rejected'=>'badge-rejected'];
              ?>
              <span class="badge <?= $cls[$app['status']] ?>"><?= $lbl[$app['status']]??$app['status'] ?></span>
            </div>

            <?php if(!empty($app['skills'])): ?>
              <p style="font-size:.82rem;color:var(--g5);margin-bottom:.75rem">🔧 Compétences : <strong><?= htmlspecialchars($app['skills']) ?></strong></p>
            <?php endif; ?>

            <div style="background:#fff;border-radius:.5rem;padding:1rem;border:1px solid var(--g3);margin-bottom:.875rem;font-size:.875rem;color:var(--g7);line-height:1.7">
              <strong style="display:block;margin-bottom:.4rem;color:var(--g6)">📝 Lettre de motivation :</strong>
              <?= nl2br(htmlspecialchars($app['motivation'])) ?>
            </div>

            <p style="font-size:.8rem;color:var(--g4);margin-bottom:.875rem">
              Postulé le <?= date('d/m/Y à H:i',strtotime($app['applied_at'])) ?>
            </p>

            <?php if($app['status']==='pending'): ?>
              <div style="display:flex;gap:.5rem">
                <form method="POST" action="index.php?action=application_status">
                  <input type="hidden" name="application_id" value="<?= $app['id'] ?>">
                  <input type="hidden" name="status" value="accepted">
                  <button type="submit" class="btn btn-success btn-sm"
                          data-confirm="Accepter la candidature de <?= htmlspecialchars($app['first_name']) ?> ?">
                    ✅ Accepter
                  </button>
                </form>
                <form method="POST" action="index.php?action=application_status">
                  <input type="hidden" name="application_id" value="<?= $app['id'] ?>">
                  <input type="hidden" name="status" value="rejected">
                  <button type="submit" class="btn btn-danger btn-sm"
                          data-confirm="Refuser la candidature de <?= htmlspecialchars($app['first_name']) ?> ?">
                    ❌ Refuser
                  </button>
                </form>
              </div>
            <?php else: ?>
              <p style="font-size:.85rem;color:var(--g5);font-style:italic">Décision prise – aucune modification possible.</p>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div></div>
<script src="js/script.js"></script>
</body></html>
