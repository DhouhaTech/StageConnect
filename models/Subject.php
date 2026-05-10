<?php
// models/Subject.php
// Modèle pour la table subjects – CRUD et recherche

require_once __DIR__ . '/../config/database.php';

class Subject {

    private PDO $pdo;

    public function __construct() {
        $this->pdo = getPDO();
    }

    /**
     * Retourne tous les sujets approuvés (pour les étudiants).
     * Inclut le nom du créateur.
     */
    public function getApproved(): array {
        $sql = 'SELECT s.*, u.first_name, u.last_name, u.company_name
                FROM subjects s
                JOIN users u ON u.id = s.creator_id
                WHERE s.status = "approved"
                ORDER BY s.created_at DESC';
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Retourne les sujets d un créateur spécifique (prof ou entreprise).
     */
    public function getByCreator(int $creatorId): array {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM subjects WHERE creator_id = ? ORDER BY created_at DESC'
        );
        $stmt->execute([$creatorId]);
        return $stmt->fetchAll();
    }

    /**
     * Cherche des sujets approuvés selon un mot-clé (titre, domaine, compétences).
     */
    public function search(string $keyword): array {
        $like = '%' . $keyword . '%';
        $sql = 'SELECT s.*, u.first_name, u.last_name, u.company_name
                FROM subjects s
                JOIN users u ON u.id = s.creator_id
                WHERE s.status = "approved"
                  AND (s.title LIKE :k OR s.domain LIKE :k OR s.required_skills LIKE :k)
                ORDER BY s.created_at DESC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':k' => $like]);
        return $stmt->fetchAll();
    }

    /**
     * Trouve un sujet par son id.
     */
    public function findById(int $id): array|false {
        $stmt = $this->pdo->prepare('SELECT * FROM subjects WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Crée un nouveau sujet. Retourne l'id inséré.
     */
    public function create(array $data): int {
        $sql = 'INSERT INTO subjects (title, description, domain, required_skills, deadline, creator_id, creator_type)
                VALUES (:title, :description, :domain, :required_skills, :deadline, :creator_id, :creator_type)';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':title'           => $data['title'],
            ':description'     => $data['description']    ?? null,
            ':domain'          => $data['domain']          ?? null,
            ':required_skills' => $data['required_skills'] ?? null,
            ':deadline'        => $data['deadline']        ?? null,
            ':creator_id'      => $data['creator_id'],
            ':creator_type'    => $data['creator_type'],
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    /**
     * Met à jour un sujet existant.
     */
    public function update(int $id, array $data): void {
        $sql = 'UPDATE subjects
                SET title = :title, description = :description, domain = :domain,
                    required_skills = :required_skills, deadline = :deadline
                WHERE id = :id';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':title'           => $data['title'],
            ':description'     => $data['description']    ?? null,
            ':domain'          => $data['domain']          ?? null,
            ':required_skills' => $data['required_skills'] ?? null,
            ':deadline'        => $data['deadline']        ?? null,
            ':id'              => $id,
        ]);
    }

    /**
     * Change le statut d un sujet (approved / rejected / pending).
     */
    public function updateStatus(int $id, string $status): void {
        $stmt = $this->pdo->prepare('UPDATE subjects SET status = ? WHERE id = ?');
        $stmt->execute([$status, $id]);
    }

    /**
     * Supprime un sujet (les candidatures associées seront supprimées en cascade).
     */
    public function delete(int $id): void {
        $stmt = $this->pdo->prepare('DELETE FROM subjects WHERE id = ?');
        $stmt->execute([$id]);
    }

    /**
     * Compte tous les sujets (pour les stats admin).
     */
    public function countAll(): int {
        return (int) $this->pdo->query('SELECT COUNT(*) FROM subjects')->fetchColumn();
    }

    /**
     * Retourne le top N des domaines les plus représentés.
     */
    public function getTopDomains(int $limit = 5): array {
        $stmt = $this->pdo->prepare(
            'SELECT domain, COUNT(*) as nb FROM subjects WHERE domain IS NOT NULL GROUP BY domain ORDER BY nb DESC LIMIT ?'
        );
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    /**
     * Retourne tous les sujets avec infos créateur (pour admin).
     */
    public function getAll(): array {
        $sql = 'SELECT s.*, u.first_name, u.last_name, u.company_name
                FROM subjects s
                JOIN users u ON u.id = s.creator_id
                ORDER BY s.created_at DESC';
        return $this->pdo->query($sql)->fetchAll();
    }

    /**
     * Calcule un score de correspondance (0-100) entre les compétences d un étudiant
     * et les compétences requises d un sujet.
     * Logique simple : nombre de compétences communes / total requis * 100.
     */
    public static function calculateMatchScore(?string $studentSkills, ?string $subjectSkills): int {
        if (empty($studentSkills) || empty($subjectSkills)) {
            return 0;
        }
        $studentArr = preg_split('/[\s,;]+/', strtolower(trim($studentSkills)));
        $subjectArr  = preg_split('/[\s,;]+/', strtolower(trim($subjectSkills)));
        $subjectArr  = array_filter($subjectArr); // retire les vides

        if (empty($subjectArr)) {
            return 0;
        }

        $common = array_intersect($studentArr, $subjectArr);
        return (int) round((count($common) / count($subjectArr)) * 100);
    }
}
