<?php
// views/subjects/list.php
// Liste publique des sujets (non utilisée directement dans le routeur principal,
// mais disponible si besoin d une vue dédiée séparée du dashboard étudiant)
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sujets disponibles – StageConnect</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar">
  <div class="nav-container">
    <span class="logo">StageConnect</span>
    <a href="index.php?action=student_dashboard" class="btn btn-ghost btn-sm">← Dashboard</a>
  </div>
</nav>

<div class="dashboard-wrapper">
<div class="dashboard-content">

  <h1 class="section-title">Tous les sujets disponibles</h1>

  <!-- Filtres -->
  <form method="GET" action="index.php">
    <input type="hidden" name="action" value="student_dashboard">
    <div class="filter-bar">
      <input type="text" name="search" class="form-input"
             placeholder="Rechercher…"
             value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
      <select name="sort" class="form-input" style="max-width:200px;">
        <option value="match" <?= ($_GET['sort'] ?? 'match') === 'match' ? 'selected' : '' ?>>Trier par match</option>
        <option value="title" <?= ($_GET['sort'] ?? '') === 'title' ? 'selected' : '' ?>>Titre A-Z</option>
      </select>
      <button type="submit" class="btn btn-primary btn-sm">Filtrer</button>
    </div>
  </form>

  <?php if (empty($subjects)): ?>
    <div class="job-card" style="text-align:center; color:var(--g5);">Aucun sujet trouvé.</div>
  <?php else: ?>
    <?php foreach ($subjects as $s): ?>
      <div class="job-card">
        <h3><?= htmlspecialchars($s['title']) ?></h3>
        <p class="meta">
          📂 <?= htmlspecialchars($s['domain'] ?? 'N/A') ?> &nbsp;·&nbsp;
          🔧 <?= htmlspecialchars($s['required_skills'] ?? '') ?>
        </p>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>

</div>
</div>

<script src="js/script.js"></script>
</body>
</html>
