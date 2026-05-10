# StageConnect – Guide d'installation v2

## Comptes de test (mot de passe : `password123`)

| Rôle | Email | Mot de passe |
|------|-------|-------------|
| 👨‍🎓 Étudiant (Alice – Python/TensorFlow) | `etudiant@stageconnect.com` | `password123` |
| 👨‍🎓 Étudiant 2 (Bob – PHP/Laravel) | `etudiant2@stageconnect.com` | `password123` |
| 👨‍🎓 Étudiant 3 (Claire – React/Node) | `etudiant3@stageconnect.com` | `password123` |
| 👨‍🏫 Professeur (Jean Martin) | `professeur@stageconnect.com` | `password123` |
| 👨‍🏫 Professeur 2 (Sophie Leclerc) | `professeur2@stageconnect.com` | `password123` |
| 🏢 Entreprise (TechCorp) | `entreprise@stageconnect.com` | `password123` |
| 🏢 Entreprise 2 (GreenStart) | `entreprise2@stageconnect.com` | `password123` |
| 🛡️ Administrateur | `admin@stageconnect.com` | `password123` |

---

## Installation sous Laragon

### 1. Placer le projet
```
C:\laragon\www\stageconnect\
```
Point d'entrée : `public/index.php`

### 2. Base de données
Ouvrir HeidiSQL ou phpMyAdmin et exécuter :
```sql
source C:/laragon/www/stageconnect/sql/stageconnect_full.sql;
```

### 3. Vérifier la configuration
Fichier : `config/database.php`
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'stageconnect_db');
define('DB_USER', 'stage_user');
define('DB_PASS', 'StrongPwd123');
```

### 4. Accès
```
http://localhost/stageconnect/public/
```
ou avec virtual host Laragon :
```
http://stageconnect.test/
```

### 5. Vérifier que mod_rewrite est activé (si nécessaire)
Dans Laragon > Menu > Apache > mod_rewrite ✓

---

## Structure des fichiers

```
stageconnect/
├── config/
│   └── database.php              # Connexion PDO (singleton)
├── controllers/
│   ├── AuthController.php        # Connexion, inscription, déconnexion
│   ├── SubjectController.php     # CRUD sujets + dashboards
│   ├── ApplicationController.php # Candidatures
│   └── AdminController.php       # Administration
├── models/
│   ├── User.php                  # Modèle utilisateurs
│   ├── Subject.php               # Modèle sujets + score IA
│   └── Application.php           # Modèle candidatures
├── views/
│   ├── auth/
│   │   ├── landing.php           # Page d'accueil publique
│   │   ├── login.php             # Connexion
│   │   └── register.php         # Inscription (champs dynamiques par rôle)
│   ├── dashboard/
│   │   ├── student.php           # Dashboard étudiant (vert)
│   │   ├── professor.php         # Dashboard professeur (bleu)
│   │   ├── company.php           # Dashboard entreprise (violet)
│   │   └── admin.php             # Dashboard admin (orange)
│   ├── subjects/
│   │   ├── add.php               # Formulaire ajout sujet
│   │   └── edit.php              # Formulaire modification sujet
│   └── applications/
│       └── list_for_creator.php  # Candidatures reçues (prof/entreprise)
├── public/
│   ├── index.php                 # Routeur frontal (?action=...)
│   ├── .htaccess                 # Config Apache
│   ├── css/style.css             # Feuille de style complète
│   └── js/script.js              # Interactions + assistant IA
└── sql/
    └── stageconnect_full.sql     # Script SQL complet + données de test
```

---

## Fonctionnalités

- ✅ **Landing page** complète avec hero, stats, features, ODD, steps
- ✅ **Authentification** : inscription avec champs dynamiques par rôle, connexion, sessions, déconnexion
- ✅ **4 dashboards** distincts : étudiant (vert), professeur (bleu), entreprise (violet), admin (orange)
- ✅ **Score IA** calculé par comparaison de compétences (Subject::calculateMatchScore)
- ✅ **CRUD sujets** pour professeurs et entreprises (ajout, modification, suppression)
- ✅ **Candidatures** : postuler depuis le dashboard étudiant, accepter/refuser pour prof/entreprise
- ✅ **Recherche multicritères** par titre, domaine, compétences + tri par score IA
- ✅ **Administration** : statistiques globales, top domaines, gestion utilisateurs, approbation sujets
- ✅ **Trigger SQL** : bloque les candidatures sur sujets non approuvés
- ✅ **Flash messages** pour toutes les actions
- ✅ **Assistant IA** simulé dans le dashboard étudiant
- ✅ **Responsive** : adapté mobile
- ✅ **8 comptes de test** avec données variées

---

## Tester les objets SQL avancés

```sql
USE stageconnect_db;

-- Approbation automatique (sujets pending > 7 jours)
CALL auto_approve_subjects();

-- Nombre de candidatures acceptées pour l'étudiant id=1
SELECT count_accepted_apps(1);

-- Rapport de toutes les candidatures par étudiant
CALL list_students_applications();
```
