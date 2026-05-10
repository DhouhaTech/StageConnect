<?php
// controllers/AuthController.php
// Gère l affichage de la landing page, l inscription et la connexion

require_once __DIR__ . '/../models/User.php';

class AuthController {

    private User $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    /**
     * Affiche la page d accueil publique.
     */
    public function landing(): void {
        require __DIR__ . '/../views/auth/landing.php';
    }

    /**
     * Affiche le formulaire de connexion.
     */
    public function showLogin(): void {
        require __DIR__ . '/../views/auth/login.php';
    }

    /**
     * Traite le formulaire de connexion.
     */
    public function login(): void {
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $error    = null;

        if (empty($email) || empty($password)) {
            $error = 'Veuillez remplir tous les champs.';
        } else {
            $user = $this->userModel->findByEmail($email);

            if (!$user || !password_verify($password, $user['password'])) {
                $error = 'Email ou mot de passe incorrect.';
            } elseif (!$user['is_active']) {
                $error = 'Votre compte a été désactivé. Contactez un administrateur.';
            } else {
                // On stocke les infos essentielles en session
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
                $_SESSION['user_skills'] = $user['skills'];

                // Redirection selon le rôle
                $this->redirectByRole($user['role']);
                return;
            }
        }

        // En cas d erreur, on ré-affiche le formulaire avec le message
        require __DIR__ . '/../views/auth/login.php';
    }

    /**
     * Affiche le formulaire d inscription.
     */
    public function showRegister(): void {
        require __DIR__ . '/../views/auth/register.php';
    }

    /**
     * Traite le formulaire d inscription.
     */
    public function register(): void {
        $error = null;

        $firstName = trim($_POST['first_name'] ?? '');
        $lastName  = trim($_POST['last_name']  ?? '');
        $email     = trim($_POST['email']      ?? '');
        $password  = $_POST['password']         ?? '';
        $role      = $_POST['role']             ?? 'student';

        // Validation basique
        if (empty($firstName) || empty($lastName) || empty($email) || empty($password)) {
            $error = 'Tous les champs sont obligatoires.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Adresse email invalide.';
        } elseif (strlen($password) < 6) {
            $error = 'Le mot de passe doit contenir au moins 6 caractères.';
        } elseif ($this->userModel->findByEmail($email)) {
            $error = 'Un compte existe déjà avec cet email.';
        } else {
            // Champs spécifiques au rôle
            $data = [
                'first_name'     => $firstName,
                'last_name'      => $lastName,
                'email'          => $email,
                'password'       => $password,
                'role'           => $role,
                'skills'         => $_POST['skills']         ?? null,
                'university'     => $_POST['university']     ?? null,
                'department'     => $_POST['department']     ?? null,
                'company_name'   => $_POST['company_name']   ?? null,
                'company_sector' => $_POST['company_sector'] ?? null,
            ];

            $this->userModel->create($data);

            // Message de succès et redirection vers la connexion
            $_SESSION['flash_success'] = 'Inscription réussie ! Vous pouvez maintenant vous connecter.';
            header('Location: index.php?action=login');
            exit;
        }

        require __DIR__ . '/../views/auth/register.php';
    }

    /**
     * Déconnexion : détruit la session et redirige vers la landing.
     */
    public function logout(): void {
        session_destroy();
        header('Location: index.php');
        exit;
    }

    /**
     * Redirige vers le bon dashboard selon le rôle.
     */
    private function redirectByRole(string $role): void {
        $routes = [
            'student'   => 'index.php?action=student_dashboard',
            'professor' => 'index.php?action=professor_dashboard',
            'company'   => 'index.php?action=company_dashboard',
            'admin'     => 'index.php?action=admin_dashboard',
        ];
        $url = $routes[$role] ?? 'index.php';
        header('Location: ' . $url);
        exit;
    }
}
