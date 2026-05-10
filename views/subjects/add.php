<?php
$isCompany = ($_SESSION['user_role']??'') === 'company';
$dashLink  = 'index.php?action=' . ($_SESSION['user_role']??'') . '_dashboard';
$roleClass = $isCompany ? 'company-dashboard' : 'prof-dashboard';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= $isCompany?'Nouvelle offre':'Nouveau sujet' ?> – StageConnect</title>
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
    <h2><?= $isCompany?'📋 Nouvelle offre de stage PFE':'📚 Nouveau sujet PFE' ?></h2>
    <p class="subtitle">Votre <?= $isCompany?'offre':'sujet' ?> sera soumis à validation admin avant d'être visible par les étudiants.</p>
    <?php if(!empty($error)): ?>
      <div class="flash flash-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST" action="index.php?action=subject_add">
      <div class="form-group">
        <label class="form-label">Titre <span style="color:red">*</span></label>
        <input type="text" name="title" class="form-input" required maxlength="300"
               placeholder="Ex : Application IA pour le diagnostic médical"
               value="<?= htmlspecialchars($_POST['title']??'') ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Description détaillée</label>
        <textarea name="description" class="form-input" rows="6"
                  placeholder="Contexte du projet, objectifs, livrables attendus, environnement de travail…"><?= htmlspecialchars($_POST['description']??'') ?></textarea>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
        <div class="form-group">
          <label class="form-label">Domaine</label>
          <input type="text" name="domain" class="form-input"
                 placeholder="Ex : IA & Santé, GreenTech, IoT…"
                 value="<?= htmlspecialchars($_POST['domain']??'') ?>">
        </div>
        <div class="form-group">
          <label class="form-label">Date limite</label>
          <input type="date" name="deadline" class="form-input"
                 value="<?= htmlspecialchars($_POST['deadline']??'') ?>">
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Compétences requises <span style="color:var(--g5);font-weight:400">(séparées par des virgules)</span></label>
        <input type="text" name="required_skills" class="form-input"
               placeholder="Ex : Python, TensorFlow, SQL, React…"
               value="<?= htmlspecialchars($_POST['required_skills']??'') ?>">
      </div>
      <div style="display:flex;gap:1rem;margin-top:.5rem">
        <button type="submit" class="btn btn-primary" style="flex:1;padding:.75rem">
          🚀 Publier <?= $isCompany?"l'offre":"le sujet" ?>
        </button>
        <a href="<?= $dashLink ?>" class="btn btn-outline" style="flex:1;text-align:center;padding:.75rem">Annuler</a>
      </div>
    </form>
  </div>
</div></div>
<script src="js/script.js"></script>
</body></html>
