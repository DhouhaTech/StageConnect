<?php
// controllers/SubjectController.php
// Gère la liste, recherche, ajout, modification et suppression des sujets

require_once __DIR__ . '/../models/Subject.php';
require_once __DIR__ . '/../models/User.php';

class SubjectController {

    private Subject $subjectModel;
    private User    $userModel;

    public function __construct() {
        $this->subjectModel = new Subject();
        $this->userModel    = new User();
    }

    /**
     * Dashboard étudiant : liste des sujets approuvés avec score IA.
     */
    public function studentDashboard(): void {
        $this->requireRole('student');

        $keyword = trim($_GET['search'] ?? '');
        $sort    = $_GET['sort'] ?? 'match';

        // Récupère les sujets selon la recherche
        if ($keyword !== '') {
            $subjects = $this->subjectModel->search($keyword);
        } else {
            $subjects = $this->subjectModel->getApproved();
        }

        // Calcule le score IA pour chaque sujet
        $studentSkills = $_SESSION['user_skills'] ?? '';
        foreach ($subjects as &$s) {
            $s['match_score'] = Subject::calculateMatchScore($studentSkills, $s['required_skills']);
            // Nom affiché du créateur
            $s['creator_display'] = !empty($s['company_name'])
                ? $s['company_name']
                : ($s['first_name'] . ' ' . $s['last_name']);
        }
        unset($s);

        // Tri
        if ($sort === 'match') {
            usort($subjects, fn($a, $b) => $b['match_score'] - $a['match_score']);
        } else {
            usort($subjects, fn($a, $b) => strcmp($a['title'], $b['title']));
        }

        require __DIR__ . '/../views/dashboard/student.php';
    }

    /**
     * Dashboard professeur : ses propres sujets.
     */
    public function professorDashboard(): void {
        $this->requireRole('professor');
        $userId   = $_SESSION['user_id'];
        $subjects = $this->subjectModel->getByCreator($userId);
        require __DIR__ . '/../views/dashboard/professor.php';
    }

    /**
     * Dashboard entreprise : ses propres offres.
     */
    public function companyDashboard(): void {
        $this->requireRole('company');
        $userId   = $_SESSION['user_id'];
        $subjects = $this->subjectModel->getByCreator($userId);
        require __DIR__ . '/../views/dashboard/company.php';
    }

    /**
     * Formulaire d ajout d un sujet (professeur ou entreprise).
     */
    public function showAdd(): void {
        $this->requireRole(['professor', 'company']);
        require __DIR__ . '/../views/subjects/add.php';
    }

    /**
     * Traitement du formulaire d ajout.
     */
    public function add(): void {
        $this->requireRole(['professor', 'company']);

        $error = null;
        $title = trim($_POST['title'] ?? '');

        if (empty($title)) {
            $error = 'Le titre est obligatoire.';
        } else {
            $this->subjectModel->create([
                'title'           => $title,
                'description'     => trim($_POST['description']     ?? ''),
                'domain'          => trim($_POST['domain']          ?? ''),
                'required_skills' => trim($_POST['required_skills'] ?? ''),
                'deadline'        => $_POST['deadline']             ?? null,
                'creator_id'      => $_SESSION['user_id'],
                'creator_type'    => $_SESSION['user_role'],
            ]);

            $_SESSION['flash_success'] = 'Sujet ajouté avec succès. En attente de validation.';
            header('Location: index.php?action=' . $_SESSION['user_role'] . '_dashboard');
            exit;
        }

        require __DIR__ . '/../views/subjects/add.php';
    }

    /**
     * Formulaire de modification d un sujet.
     */
    public function showEdit(): void {
        $this->requireRole(['professor', 'company']);

        $id      = (int) ($_GET['id'] ?? 0);
        $subject = $this->subjectModel->findById($id);

        // Vérifie que le sujet appartient au créateur connecté
        if (!$subject || (int) $subject['creator_id'] !== $_SESSION['user_id']) {
            $_SESSION['flash_error'] = 'Sujet introuvable ou accès refusé.';
            header('Location: index.php?action=' . $_SESSION['user_role'] . '_dashboard');
            exit;
        }

        require __DIR__ . '/../views/subjects/edit.php';
    }

    /**
     * Traitement du formulaire de modification.
     */
    public function edit(): void {
        $this->requireRole(['professor', 'company']);

        $id      = (int) ($_POST['id'] ?? 0);
        $subject = $this->subjectModel->findById($id);
        $error   = null;

        if (!$subject || (int) $subject['creator_id'] !== $_SESSION['user_id']) {
            $_SESSION['flash_error'] = 'Accès refusé.';
            header('Location: index.php?action=' . $_SESSION['user_role'] . '_dashboard');
            exit;
        }

        $title = trim($_POST['title'] ?? '');
        if (empty($title)) {
            $error = 'Le titre est obligatoire.';
        } else {
            $this->subjectModel->update($id, [
                'title'           => $title,
                'description'     => trim($_POST['description']     ?? ''),
                'domain'          => trim($_POST['domain']          ?? ''),
                'required_skills' => trim($_POST['required_skills'] ?? ''),
                'deadline'        => $_POST['deadline']             ?? null,
            ]);

            $_SESSION['flash_success'] = 'Sujet mis à jour avec succès.';
            header('Location: index.php?action=' . $_SESSION['user_role'] . '_dashboard');
            exit;
        }

        require __DIR__ . '/../views/subjects/edit.php';
    }

    /**
     * Suppression d un sujet.
     */
    public function delete(): void {
        $this->requireRole(['professor', 'company']);

        $id      = (int) ($_POST['id'] ?? 0);
        $subject = $this->subjectModel->findById($id);

        if ($subject && (int) $subject['creator_id'] === $_SESSION['user_id']) {
            $this->subjectModel->delete($id);
            $_SESSION['flash_success'] = 'Sujet supprimé.';
        } else {
            $_SESSION['flash_error'] = 'Accès refusé.';
        }

        header('Location: index.php?action=' . $_SESSION['user_role'] . '_dashboard');
        exit;
    }

    /**
     * Vérifie que l utilisateur est connecté et a le bon rôle.
     * $roles peut être un string ou un tableau.
     */
    private function requireRole(string|array $roles): void {
        if (empty($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit;
        }
        $roles = (array) $roles;
        if (!in_array($_SESSION['user_role'], $roles)) {
            header('Location: index.php');
            exit;
        }
    }
}
