<?php // views/auth/login.php ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Connexion – StageConnect</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body style="display:flex;align-items:center;justify-content:center;min-height:100vh;background:linear-gradient(135deg,#ecfdf5,#f0fdfa);">
<div style="width:100%;max-width:460px;padding:1.5rem;">
  <div style="text-align:center;margin-bottom:2rem;">
    <a href="index.php" style="display:inline-block;font-weight:800;font-size:1.6rem;background:linear-gradient(135deg,#059669,#0d9488);-webkit-background-clip:text;background-clip:text;color:transparent;text-decoration:none;margin-bottom:.5rem">StageConnect</a>
    <p style="color:#6b7280;font-size:.9rem">Plateforme de gestion PFE</p>
  </div>

  <div class="form-page">
    <h2 style="font-size:1.5rem;font-weight:800;margin-bottom:.25rem">Connexion</h2>
    <p class="subtitle">Accédez à votre espace personnel</p>

    <?php if (!empty($error)): ?>
      <div class="flash flash-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if (!empty($_SESSION['flash_success'])): ?>
      <div class="flash flash-success"><?= htmlspecialchars($_SESSION['flash_success']) ?></div>
      <?php unset($_SESSION['flash_success']); ?>
    <?php endif; ?>

    <form method="POST" action="index.php?action=login">
      <div class="form-group">
        <label class="form-label" for="email">Adresse email</label>
        <input type="email" id="email" name="email" class="form-input" required
               placeholder="votre@email.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label class="form-label" for="password">Mot de passe</label>
        <input type="password" id="password" name="password" class="form-input" required placeholder="••••••••">
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;margin-top:.5rem;padding:.75rem;font-size:1rem;">
        Se connecter
      </button>
    </form>

    <p style="text-align:center;margin-top:1.25rem;font-size:.875rem;color:#6b7280">
      Pas encore de compte ?
      <a href="index.php?action=register" style="color:#059669;font-weight:600">Créer un compte</a>
    </p>

    <div style="margin-top:1.5rem;padding:1rem 1.25rem;background:#f0fdf4;border-radius:1rem;border:1px solid #a7f3d0;font-size:.82rem;">
      <strong style="display:block;margin-bottom:.5rem;color:#065f46">🔑 Comptes de test (mot de passe : <code>password</code>)</strong>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:.25rem .75rem;color:#374151">
        <span>👨‍🎓 Étudiant</span><span style="color:#6b7280">etudiant@stageconnect.com</span>
        <span>👨‍🎓 Étudiant 2</span><span style="color:#6b7280">etudiant2@stageconnect.com</span>
        <span>👨‍🏫 Professeur</span><span style="color:#6b7280">professeur@stageconnect.com</span>
        <span>🏢 Entreprise</span><span style="color:#6b7280">entreprise@stageconnect.com</span>
        <span>🛡️ Admin</span><span style="color:#6b7280">admin@stageconnect.com</span>
      </div>
    </div>
  </div>
</div>
</body>
</html>
