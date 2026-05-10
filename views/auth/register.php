<?php // views/auth/register.php ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Inscription – StageConnect</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body style="background:linear-gradient(135deg,#ecfdf5,#f0fdfa);padding:2rem 1rem;min-height:100vh;">
<div style="max-width:600px;margin:0 auto;">
  <div style="text-align:center;margin-bottom:1.5rem;">
    <a href="index.php" style="font-weight:800;font-size:1.5rem;background:linear-gradient(135deg,#059669,#0d9488);-webkit-background-clip:text;background-clip:text;color:transparent;text-decoration:none">StageConnect</a>
  </div>
  <div class="form-page" style="max-width:100%;">
    <h2 style="font-size:1.5rem;font-weight:800;margin-bottom:.25rem">Créer un compte</h2>
    <p class="subtitle">Rejoignez la plateforme StageConnect</p>

    <?php if (!empty($error)): ?>
      <div class="flash flash-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="index.php?action=register">
      <div class="form-group">
        <label class="form-label" for="role">Je suis…</label>
        <select id="role" name="role" class="form-input" onchange="toggleRoleFields()" required>
          <option value="student"   <?= ($_POST['role']??'student')==='student'   ? 'selected':'' ?>>🎓 Étudiant</option>
          <option value="professor" <?= ($_POST['role']??'')==='professor' ? 'selected':'' ?>>👨‍🏫 Professeur / Encadrant</option>
          <option value="company"   <?= ($_POST['role']??'')==='company'   ? 'selected':'' ?>>🏢 Entreprise</option>
        </select>
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
        <div class="form-group">
          <label class="form-label" for="first_name">Prénom *</label>
          <input type="text" id="first_name" name="first_name" class="form-input" required
                 placeholder="Jean" value="<?= htmlspecialchars($_POST['first_name']??'') ?>">
        </div>
        <div class="form-group">
          <label class="form-label" for="last_name">Nom *</label>
          <input type="text" id="last_name" name="last_name" class="form-input" required
                 placeholder="Dupont" value="<?= htmlspecialchars($_POST['last_name']??'') ?>">
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="email">Adresse email *</label>
        <input type="email" id="email" name="email" class="form-input" required
               placeholder="votre@email.com" value="<?= htmlspecialchars($_POST['email']??'') ?>">
      </div>

      <div class="form-group">
        <label class="form-label" for="password">Mot de passe * <span style="color:var(--g5);font-weight:400">(min. 6 caractères)</span></label>
        <input type="password" id="password" name="password" class="form-input" required placeholder="••••••••" minlength="6">
      </div>

      <!-- Champs étudiant -->
      <div id="fields-student">
        <div class="form-group">
          <label class="form-label" for="skills">Compétences <span style="color:var(--g5);font-weight:400">(séparées par des virgules)</span></label>
          <input type="text" id="skills" name="skills" class="form-input"
                 placeholder="Python, SQL, Machine Learning, React…"
                 value="<?= htmlspecialchars($_POST['skills']??'') ?>">
        </div>
        <div class="form-group">
          <label class="form-label" for="university">Université / École</label>
          <input type="text" id="university" name="university" class="form-input"
                 placeholder="Université Paul Sabatier, INSA…"
                 value="<?= htmlspecialchars($_POST['university']??'') ?>">
        </div>
      </div>

      <!-- Champs professeur -->
      <div id="fields-professor" style="display:none;">
        <div class="form-group">
          <label class="form-label" for="department">Département / Laboratoire</label>
          <input type="text" id="department" name="department" class="form-input"
                 placeholder="Informatique, Génie Civil, LAAS-CNRS…"
                 value="<?= htmlspecialchars($_POST['department']??'') ?>">
        </div>
      </div>

      <!-- Champs entreprise -->
      <div id="fields-company" style="display:none;">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
          <div class="form-group">
            <label class="form-label" for="company_name">Nom de l'entreprise</label>
            <input type="text" id="company_name" name="company_name" class="form-input"
                   placeholder="TechCorp, InnovAI…"
                   value="<?= htmlspecialchars($_POST['company_name']??'') ?>">
          </div>
          <div class="form-group">
            <label class="form-label" for="company_sector">Secteur d'activité</label>
            <input type="text" id="company_sector" name="company_sector" class="form-input"
                   placeholder="Informatique, Finance, GreenTech…"
                   value="<?= htmlspecialchars($_POST['company_sector']??'') ?>">
          </div>
        </div>
      </div>

      <button type="submit" class="btn btn-primary" style="width:100%;margin-top:.5rem;padding:.75rem;font-size:1rem;">
        Créer mon compte
      </button>
    </form>

    <p style="text-align:center;margin-top:1.25rem;font-size:.875rem;color:#6b7280">
      Déjà inscrit ?
      <a href="index.php?action=login" style="color:#059669;font-weight:600">Se connecter</a>
    </p>
  </div>
</div>
<script>
function toggleRoleFields() {
  const role = document.getElementById('role').value;
  document.getElementById('fields-student').style.display   = role==='student'   ? 'block':'none';
  document.getElementById('fields-professor').style.display = role==='professor' ? 'block':'none';
  document.getElementById('fields-company').style.display   = role==='company'   ? 'block':'none';
}
toggleRoleFields();
</script>
</body>
</html>
