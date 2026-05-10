<?php
$isCompany = ($_SESSION['user_role']??'') === 'company';
$dashLink  = 'index.php?action=' . ($_SESSION['user_role']??'') . '_dashboard';
$roleClass = $isCompany ? 'company-dashboard' : 'prof-dashboard';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Modifier le sujet – StageConnect</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="<?= $roleClass ?>">
<nav class="navbar">
  <div class="nav-container">
    <a href="index.php" class="logo">StageConnect</a>
    <a href="<?= $dashLink ?>" class="btn btn-ghost btn-sm">← Retour</a>
  </div>
</nav>
<div class="dashboard-wrapper"><div class="dashboard-content">
  <div class="form-page" style="max-width:680px;margin:0 auto 3rem">
    <h2>✏️ Modifier le sujet</h2>
    <p class="subtitle">Les modifications seront immédiatement visibles (si le sujet est approuvé).</p>
    <?php if(!empty($error)): ?>
      <div class="flash flash-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST" action="index.php?action=subject_edit">
      <input type="hidden" name="id" value="<?= (int)$subject['id'] ?>">
      <div class="form-group">
        <label class="form-label">Titre <span style="color:red">*</span></label>
        <input type="text" name="title" class="form-input" required maxlength="300"
               value="<?= htmlspecialchars($_POST['title']??$subject['title']) ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-input" rows="6"><?= htmlspecialchars($_POST['description']??$subject['description']??'') ?></textarea>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
        <div class="form-group">
          <label class="form-label">Domaine</label>
          <input type="text" name="domain" class="form-input"
                 value="<?= htmlspecialchars($_POST['domain']??$subject['domain']??'') ?>">
        </div>
        <div class="form-group">
          <label class="form-label">Date limite</label>
          <input type="date" name="deadline" class="form-input"
                 value="<?= htmlspecialchars($_POST['deadline']??$subject['deadline']??'') ?>">
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Compétences requises</label>
        <input type="text" name="required_skills" class="form-input"
               value="<?= htmlspecialchars($_POST['required_skills']??$subject['required_skills']??'') ?>">
      </div>
      <div style="padding:.75rem 1rem;background:var(--g1);border-radius:var(--r);margin-bottom:1rem;font-size:.875rem;color:var(--g6)">
        Statut actuel :
        <strong><?php
          $lbl=['pending'=>'⏳ En attente de validation','approved'=>'✅ Approuvé','rejected'=>'❌ Rejeté'];
          echo $lbl[$subject['status']]??$subject['status'];
        ?></strong>
      </div>
      <div style="display:flex;gap:1rem;margin-top:.5rem">
        <button type="submit" class="btn btn-primary" style="flex:1;padding:.75rem">💾 Enregistrer</button>
        <a href="<?= $dashLink ?>" class="btn btn-outline" style="flex:1;text-align:center;padding:.75rem">Annuler</a>
      </div>
    </form>
  </div>
</div></div>
<script src="js/script.js"></script>
</body></html>
