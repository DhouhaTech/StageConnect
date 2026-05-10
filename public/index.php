<?php
// public/index.php
// Point d entrée unique – routeur basé sur $_GET['action']

session_start();

// Inclut les contrôleurs
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/SubjectController.php';
require_once __DIR__ . '/../controllers/ApplicationController.php';
require_once __DIR__ . '/../controllers/AdminController.php';

$action = $_GET['action'] ?? '';

// Instanciation des contrôleurs
$auth    = new AuthController();
$subject = new SubjectController();
$app     = new ApplicationController();
$admin   = new AdminController();

// Routage simple avec switch
switch ($action) {

    // ---- Pages publiques ----
    case '':
    case 'landing':
        $auth->landing();
        break;

    case 'login':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $auth->login();
        } else {
            $auth->showLogin();
        }
        break;

    case 'register':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $auth->register();
        } else {
            $auth->showRegister();
        }
        break;

    case 'logout':
        $auth->logout();
        break;

    // ---- Dashboards ----
    case 'student_dashboard':
        $subject->studentDashboard();
        break;

    case 'professor_dashboard':
        $subject->professorDashboard();
        break;

    case 'company_dashboard':
        $subject->companyDashboard();
        break;

    case 'admin_dashboard':
        $admin->dashboard();
        break;

    // ---- Sujets ----
    case 'subject_add':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $subject->add();
        } else {
            $subject->showAdd();
        }
        break;

    case 'subject_edit':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $subject->edit();
        } else {
            $subject->showEdit();
        }
        break;

    case 'subject_delete':
        $subject->delete();
        break;

    // ---- Candidatures ----
    case 'apply':
        $app->apply();
        break;

    case 'applications_list':
        $app->listForCreator();
        break;

    case 'application_status':
        $app->updateStatus();
        break;

    // ---- Admin actions ----
    case 'admin_toggle_user':
        $admin->toggleUser();
        break;

    case 'admin_subject_status':
        $admin->updateSubjectStatus();
        break;

    default:
        // Action inconnue → landing
        $auth->landing();
        break;
}
