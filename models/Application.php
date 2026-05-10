<?php
// models/Application.php
// Modèle pour la table applications

require_once __DIR__ . '/../config/database.php';

class Application {

    private PDO $pdo;

    public function __construct() {
        $this->pdo = getPDO();
    }

    /**
     * Retourne toutes les candidatures d un étudiant avec les infos du sujet.
     */
    public function getByStudent(int $studentId): array {
        $sql = 'SELECT a.*, s.title AS subject_title, s.domain, s.required_skills
                FROM applications a
                JOIN subjects s ON s.id = a.subject_id
                WHERE a.student_id = ?
                ORDER BY a.applied_at DESC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$studentId]);
        return $stmt->fetchAll();
    }

    /**
     * Retourne toutes les candidatures reçues pour les sujets d un créateur.
     * Inclut les infos de l étudiant.
     */
    public function getBySubjectCreator(int $creatorId): array {
        $sql = 'SELECT a.*, s.title AS subject_title,
                       u.first_name, u.last_name, u.email, u.skills
                FROM applications a
                JOIN subjects s ON s.id = a.subject_id
                JOIN users u ON u.id = a.student_id
                WHERE s.creator_id = ?
                ORDER BY a.applied_at DESC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$creatorId]);
        return $stmt->fetchAll();
    }

    /**
     * Retourne les candidatures pour un sujet précis.
     */
    public function getBySubject(int $subjectId): array {
        $sql = 'SELECT a.*, u.first_name, u.last_name, u.email, u.skills
                FROM applications a
                JOIN users u ON u.id = a.student_id
                WHERE a.subject_id = ?
                ORDER BY a.applied_at DESC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$subjectId]);
        return $stmt->fetchAll();
    }

    /**
     * Vérifie si un étudiant a déjà postulé à un sujet.
     */
    public function alreadyApplied(int $studentId, int $subjectId): bool {
        $stmt = $this->pdo->prepare(
            'SELECT COUNT(*) FROM applications WHERE student_id = ? AND subject_id = ?'
        );
        $stmt->execute([$studentId, $subjectId]);
        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * Crée une candidature.
     * Note : le trigger check_subject_approved bloquera si le sujet n est pas approuvé.
     */
    public function create(int $studentId, int $subjectId, string $motivation): bool {
        try {
            $stmt = $this->pdo->prepare(
                'INSERT INTO applications (student_id, subject_id, motivation) VALUES (?, ?, ?)'
            );
            $stmt->execute([$studentId, $subjectId, $motivation]);
            return true;
        } catch (PDOException $e) {
            // Le trigger a levé une erreur (sujet non approuvé)
            return false;
        }
    }

    /**
     * Met à jour le statut d une candidature (accepted ou rejected).
     * Vérifie que la candidature appartient bien à un sujet du créateur connecté.
     */
    public function updateStatus(int $applicationId, string $status, int $creatorId): bool {
        $sql = 'UPDATE applications a
                JOIN subjects s ON s.id = a.subject_id
                SET a.status = ?
                WHERE a.id = ? AND s.creator_id = ?';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$status, $applicationId, $creatorId]);
        return $stmt->rowCount() > 0;
    }

    /**
     * Compte toutes les candidatures (pour les stats admin).
     */
    public function countAll(): int {
        return (int) $this->pdo->query('SELECT COUNT(*) FROM applications')->fetchColumn();
    }
}
