<?php
// controllers/ApplicationController.php
// Gère les candidatures : postuler, voir, accepter/refuser

require_once __DIR__ . '/../models/Application.php';
require_once __DIR__ . '/../models/Subject.php';

class ApplicationController {

    private Application $appModel;
    private Subject     $subjectModel;

    public function __construct() {
        $this->appModel     = new Application();
        $this->subjectModel = new Subject();
    }

    /**
     * Traite la soumission d une candidature (étudiant).
     */
    public function apply(): void {
        $this->requireRole('student');

        $subjectId  = (int) ($_POST['subject_id'] ?? 0);
        $motivation = trim($_POST['motivation'] ?? '');

        if (empty($motivation)) {
            $_SESSION['flash_error'] = 'La lettre de motivation est obligatoire.';
            header('Location: index.php?action=student_dashboard');
            exit;
        }

        $studentId = $_SESSION['user_id'];

        // Vérifie si déjà postulé
        if ($this->appModel->alreadyApplied($studentId, $subjectId)) {
            $_SESSION['flash_error'] = 'Vous avez déjà postulé à ce sujet.';
            header('Location: index.php?action=student_dashboard');
            exit;
        }

        // Tente l insertion (le trigger bloquera si le sujet n est pas approuvé)
        $success = $this->appModel->create($studentId, $subjectId, $motivation);

        if ($success) {
            $_SESSION['flash_success'] = 'Candidature envoyée avec succès !';
        } else {
            $_SESSION['flash_error'] = 'Impossible de postuler : ce sujet n\'est pas encore approuvé.';
        }

        header('Location: index.php?action=student_dashboard');
        exit;
    }

    /**
     * Affiche les candidatures reçues pour les sujets d un créateur.
     */
    public function listForCreator(): void {
        $this->requireRole(['professor', 'company']);

        $creatorId   = $_SESSION['user_id'];
        $applications = $this->appModel->getBySubjectCreator($creatorId);

        require __DIR__ . '/../views/applications/list_for_creator.php';
    }

    /**
     * Met à jour le statut d une candidature (accepter ou refuser).
     */
    public function updateStatus(): void {
        $this->requireRole(['professor', 'company']);

        $appId     = (int) ($_POST['application_id'] ?? 0);
        $status    = $_POST['status'] ?? '';
        $creatorId = $_SESSION['user_id'];

        if (!in_array($status, ['accepted', 'rejected'])) {
            $_SESSION['flash_error'] = 'Statut invalide.';
            header('Location: index.php?action=applications_list');
            exit;
        }

        $success = $this->appModel->updateStatus($appId, $status, $creatorId);

        if ($success) {
            $_SESSION['flash_success'] = 'Statut mis à jour.';
        } else {
            $_SESSION['flash_error'] = 'Action impossible.';
        }

        header('Location: index.php?action=applications_list');
        exit;
    }

    /**
     * Vérifie le rôle de l utilisateur connecté.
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
