<?php // views/auth/landing.php ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>StageConnect – Plateforme PFE</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <script src="https://unpkg.com/lucide@latest"></script>
  <link rel="stylesheet" href="css/style.css">
  <style>
    .hero-badge {
      display:inline-flex;align-items:center;gap:.375rem;
      background:rgba(255,255,255,.15);color:#fff;border:1px solid rgba(255,255,255,.3);
      padding:.375rem 1rem;border-radius:9999px;font-size:.875rem;font-weight:500;
      margin-bottom:1.5rem;backdrop-filter:blur(4px);
    }
    .hero h1 span { color:#a7f3d0; }
    .hero-cta { display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;margin-top:2rem; }
    .btn-hero-white { background:#fff;color:#047857;font-weight:700;border-radius:40px;padding:.875rem 2rem;font-size:1rem;box-shadow:0 10px 15px -3px rgba(0,0,0,.2); }
    .btn-hero-white:hover { background:#d1fae5;transform:translateY(-2px); }
    .btn-hero-outline { background:transparent;color:#fff;border:2px solid rgba(255,255,255,.5);border-radius:40px;padding:.875rem 2rem;font-size:1rem; }
    .btn-hero-outline:hover { background:rgba(255,255,255,.1);border-color:rgba(255,255,255,.8); }
    .odd-grid { display:grid;grid-template-columns:repeat(4,1fr);gap:1.5rem;max-width:1280px;margin:0 auto;padding:2rem 1.5rem; }
    .odd-card { background:#fff;border-radius:1rem;overflow:hidden;border:1px solid var(--g2);transition:.2s; }
    .odd-card:hover { box-shadow:var(--lg); }
    .odd-stripe { height:6px; }
    .s1{background:linear-gradient(90deg,#ef4444,#f87171)}
    .s2{background:linear-gradient(90deg,#f43f5e,#fb7185)}
    .s3{background:linear-gradient(90deg,#fb923c,#fbbf24)}
    .s4{background:linear-gradient(90deg,#14b8a6,#6ee7b7)}
    .odd-body { padding:1.25rem 1.5rem; }
    .odd-num { display:inline-block;padding:.125rem .5rem;border:1px solid var(--g3);border-radius:999px;font-size:.72rem;font-weight:700;color:var(--g7); }
    section.section-pad { padding:4rem 1.5rem; }
    section.section-pad h2 { font-size:2rem;font-weight:800;text-align:center;margin-bottom:.75rem; }
    section.section-pad .subtitle { text-align:center;color:var(--g5);margin-bottom:2.5rem;font-size:1.05rem; }
    .section-badge-green { display:inline-block;padding:.25rem .875rem;border:1px solid var(--e3);border-radius:9999px;font-size:.8rem;font-weight:600;color:var(--e7);margin-bottom:.75rem; }
    .footer { border-top:1px solid var(--g2);padding:2rem 1.5rem;background:var(--g0); }
    .footer-inner { max-width:1280px;margin:0 auto;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem; }
    @media(max-width:900px){.odd-grid{grid-template-columns:repeat(2,1fr)}}
    @media(max-width:600px){.odd-grid{grid-template-columns:1fr}}
  </style>
</head>
<body>

<nav class="navbar">
  <div class="nav-container">
    <a href="index.php" class="logo">StageConnect</a>
    <div style="display:flex;gap:.5rem;">
      <a href="index.php?action=login" class="btn btn-ghost">Se connecter</a>
      <a href="index.php?action=register" class="btn btn-primary">Créer un compte</a>
    </div>
  </div>
</nav>

<!-- HERO -->
<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-content">
    <div class="hero-badge">✨ Plateforme N°1 de gestion PFE</div>
    <h1>Votre stage de fin d'études,<br><span>simplifié.</span></h1>
    <p>StageConnect connecte étudiants, professeurs et entreprises pour une expérience PFE fluide, efficace et alignée avec vos ambitions.</p>
    <div class="hero-cta">
      <a href="index.php?action=register" class="btn-hero-white btn">👤 Créer un compte gratuit</a>
      <a href="index.php?action=login" class="btn-hero-outline btn">Se connecter →</a>
    </div>
  </div>
</section>

<!-- STATS -->
<div class="stats-grid">
  <div class="stat-card" style="text-align:center">
    <div style="font-size:2.5rem;margin-bottom:.5rem;">🎓</div>
    <h2>500+</h2><p style="color:var(--g5)">Étudiants inscrits</p>
  </div>
  <div class="stat-card" style="text-align:center">
    <div style="font-size:2.5rem;margin-bottom:.5rem;">👨‍🏫</div>
    <h2>50+</h2><p style="color:var(--g5)">Professeurs encadrants</p>
  </div>
  <div class="stat-card" style="text-align:center">
    <div style="font-size:2.5rem;margin-bottom:.5rem;">🏢</div>
    <h2>120+</h2><p style="color:var(--g5)">Entreprises partenaires</p>
  </div>
  <div class="stat-card" style="text-align:center">
    <div style="font-size:2.5rem;margin-bottom:.5rem;">🎯</div>
    <h2>75+</h2><p style="color:var(--g5)">Sujets disponibles</p>
  </div>
</div>

<!-- FONCTIONNALITÉS -->
<section class="section-pad">
  <div style="text-align:center;margin-bottom:2.5rem;">
    <div class="section-badge-green">Fonctionnalités</div>
    <h2>Tout ce dont vous avez besoin</h2>
    <p class="subtitle" style="max-width:600px;margin:0 auto">Une plateforme complète pour chaque étape de votre PFE.</p>
  </div>
  <div class="features-grid">
    <div class="feature-card">
      <div style="font-size:2rem;margin-bottom:.75rem;">🔍</div>
      <h3 style="font-weight:700;margin-bottom:.5rem;">Recherche intelligente</h3>
      <p style="color:var(--g5);font-size:.9rem;">Filtrez les sujets par titre, domaine ou compétences requises. Trouvez votre PFE idéal en quelques clics.</p>
    </div>
    <div class="feature-card">
      <div style="font-size:2rem;margin-bottom:.75rem;">🤖</div>
      <h3 style="font-weight:700;margin-bottom:.5rem;">Score IA de matching</h3>
      <p style="color:var(--g5);font-size:.9rem;">Notre algorithme compare vos compétences avec les exigences de chaque sujet et calcule un score de compatibilité.</p>
    </div>
    <div class="feature-card">
      <div style="font-size:2rem;margin-bottom:.75rem;">📈</div>
      <h3 style="font-weight:700;margin-bottom:.5rem;">Suivi des candidatures</h3>
      <p style="color:var(--g5);font-size:.9rem;">Suivez le statut de toutes vos candidatures en temps réel depuis votre tableau de bord personnalisé.</p>
    </div>
    <div class="feature-card">
      <div style="font-size:2rem;margin-bottom:.75rem;">🏢</div>
      <h3 style="font-weight:700;margin-bottom:.5rem;">Partenariats entreprises</h3>
      <p style="color:var(--g5);font-size:.9rem;">Publiez vos offres de stage et accédez à un vivier de talents motivés et qualifiés.</p>
    </div>
    <div class="feature-card">
      <div style="font-size:2rem;margin-bottom:.75rem;">🛡️</div>
      <h3 style="font-weight:700;margin-bottom:.5rem;">Administration centralisée</h3>
      <p style="color:var(--g5);font-size:.9rem;">Les administrateurs valident les sujets et supervisent toute la plateforme pour garantir la qualité.</p>
    </div>
    <div class="feature-card">
      <div style="font-size:2rem;margin-bottom:.75rem;">💬</div>
      <h3 style="font-weight:700;margin-bottom:.5rem;">Communication intégrée</h3>
      <p style="color:var(--g5);font-size:.9rem;">Messagerie interne, réunions planifiées et assistant IA pour vous accompagner à chaque étape.</p>
    </div>
  </div>
</section>

<!-- ODD -->
<section class="section-pad" style="background:var(--g0)">
  <div style="text-align:center;margin-bottom:2rem;">
    <div class="section-badge-green" style="border-color:var(--t5);color:var(--t6)">Objectifs de Développement Durable</div>
    <h2>Alignés sur les ODD</h2>
    <p style="color:var(--g5);max-width:600px;margin:.5rem auto 0">Notre plateforme contribue aux Objectifs de Développement Durable des Nations Unies.</p>
  </div>
  <div class="odd-grid">
    <div class="odd-card"><div class="odd-stripe s1"></div><div class="odd-body"><span class="odd-num">ODD 4</span><h3 style="font-weight:700;margin:.5rem 0 .25rem">Éducation de qualité</h3><p style="font-size:.85rem;color:var(--g5)">Faciliter l'accès à des opportunités de formation de qualité pour tous.</p></div></div>
    <div class="odd-card"><div class="odd-stripe s2"></div><div class="odd-body"><span class="odd-num">ODD 8</span><h3 style="font-weight:700;margin:.5rem 0 .25rem">Travail décent</h3><p style="font-size:.85rem;color:var(--g5)">Promouvoir une croissance inclusive et un emploi décent pour les jeunes diplômés.</p></div></div>
    <div class="odd-card"><div class="odd-stripe s3"></div><div class="odd-body"><span class="odd-num">ODD 9</span><h3 style="font-weight:700;margin:.5rem 0 .25rem">Innovation</h3><p style="font-size:.85rem;color:var(--g5)">Bâtir une infrastructure résiliente et encourager l'innovation via les projets PFE.</p></div></div>
    <div class="odd-card"><div class="odd-stripe s4"></div><div class="odd-body"><span class="odd-num">ODD 17</span><h3 style="font-weight:700;margin:.5rem 0 .25rem">Partenariats</h3><p style="font-size:.85rem;color:var(--g5)">Renforcer le partenariat mondial entre universités et entreprises.</p></div></div>
  </div>
</section>

<!-- COMMENT ÇA MARCHE -->
<section class="section-pad">
  <div style="text-align:center;margin-bottom:2rem;">
    <div class="section-badge-green">Processus</div>
    <h2>Comment ça marche ?</h2>
    <p style="color:var(--g5);max-width:600px;margin:.5rem auto 0">3 étapes simples pour trouver et décrocher votre stage idéal.</p>
  </div>
  <div class="steps-grid" style="max-width:900px;margin:0 auto">
    <div class="step-card">
      <div class="step-number">1</div>
      <h3 style="font-weight:700;margin-bottom:.5rem">Créez votre profil</h3>
      <p style="color:var(--g5);font-size:.9rem">Inscrivez-vous en tant qu'étudiant, professeur ou entreprise et renseignez vos compétences ou offres.</p>
    </div>
    <div class="step-card">
      <div class="step-number">2</div>
      <h3 style="font-weight:700;margin-bottom:.5rem">Explorez & postulez</h3>
      <p style="color:var(--g5);font-size:.9rem">Parcourez les sujets approuvés avec leur score IA et postulez avec votre lettre de motivation.</p>
    </div>
    <div class="step-card">
      <div class="step-number">3</div>
      <h3 style="font-weight:700;margin-bottom:.5rem">Suivez votre progression</h3>
      <p style="color:var(--g5);font-size:.9rem">Consultez votre tableau de bord pour suivre vos candidatures et recevoir les réponses de vos encadrants.</p>
    </div>
  </div>
</section>

<!-- CTA FINAL -->
<section class="section-pad" style="background:linear-gradient(135deg,var(--e6),var(--t6));text-align:center">
  <h2 style="color:#fff;margin-bottom:1rem">Prêt à commencer votre PFE ?</h2>
  <p style="color:var(--e1);margin-bottom:2rem;max-width:600px;margin-left:auto;margin-right:auto">Rejoignez des milliers d'étudiants, professeurs et entreprises sur StageConnect.</p>
  <a href="index.php?action=register" class="btn-hero-white btn" style="font-size:1.05rem;padding:1rem 2.5rem">⚡ Commencer maintenant</a>
</section>

<footer class="footer">
  <div class="footer-inner">
    <span style="font-weight:700;font-size:1.1rem;background:linear-gradient(135deg,var(--e6),var(--t6));-webkit-background-clip:text;background-clip:text;color:transparent">StageConnect</span>
    <p style="font-size:.875rem;color:var(--g4)">© 2026 StageConnect – Tous droits réservés</p>
  </div>
</footer>

<script>lucide.createIcons();</script>
</body>
</html>
