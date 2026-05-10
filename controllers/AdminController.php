<?php
// controllers/AdminController.php
// Gère le tableau de bord admin : stats, utilisateurs, sujets

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Subject.php';
require_once __DIR__ . '/../models/Application.php';

class AdminController {

    private User        $userModel;
    private Subject     $subjectModel;
    private Application $appModel;

    public function __construct() {
        $this->userModel    = new User();
        $this->subjectModel = new Subject();
        $this->appModel     = new Application();
    }

    /**
     * Tableau de bord admin avec statistiques globales.
     */
    public function dashboard(): void {
        $this->requireAdmin();

        // Statistiques
        $stats = [
            'students'     => $this->userModel->countByRole('student'),
            'professors'   => $this->userModel->countByRole('professor'),
            'companies'    => $this->userModel->countByRole('company'),
            'subjects'     => $this->subjectModel->countAll(),
            'applications' => $this->appModel->countAll(),
        ];

        $topDomains = $this->subjectModel->getTopDomains(5);
        $users      = $this->userModel->getAll();
        $subjects   = $this->subjectModel->getAll();

        require __DIR__ . '/../views/dashboard/admin.php';
    }

    /**
     * Active ou désactive un compte utilisateur.
     */
    public function toggleUser(): void {
        $this->requireAdmin();

        $id = (int) ($_POST['user_id'] ?? 0);
        if ($id > 0) {
            $this->userModel->toggleActive($id);
            $_SESSION['flash_success'] = 'Statut de l\'utilisateur mis à jour.';
        }

        header('Location: index.php?action=admin_dashboard');
        exit;
    }

    /**
     * Approuve ou rejette un sujet.
     */
    public function updateSubjectStatus(): void {
        $this->requireAdmin();

        $id     = (int) ($_POST['subject_id'] ?? 0);
        $status = $_POST['status'] ?? '';

        if ($id > 0 && in_array($status, ['approved', 'rejected', 'pending'])) {
            $this->subjectModel->updateStatus($id, $status);
            $_SESSION['flash_success'] = 'Statut du sujet mis à jour.';
        }

        header('Location: index.php?action=admin_dashboard');
        exit;
    }

    /**
     * Vérifie que l utilisateur est admin.
     */
    private function requireAdmin(): void {
        if (empty($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
            header('Location: index.php');
            exit;
        }
    }
}
