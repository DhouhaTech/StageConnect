<?php
// models/User.php
// Modèle pour la table users – CRUD et authentification

require_once __DIR__ . '/../config/database.php';

class User {

    private PDO $pdo;

    public function __construct() {
        $this->pdo = getPDO();
    }

    /**
     * Trouve un utilisateur par son email (pour la connexion).
     */
    public function findByEmail(string $email): array|false {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    /**
     * Trouve un utilisateur par son id.
     */
    public function findById(int $id): array|false {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Crée un nouvel utilisateur.
     * Retourne l'id inséré.
     */
    public function create(array $data): int {
        $sql = 'INSERT INTO users
                    (first_name, last_name, email, password, role, skills, university, department, company_name, company_sector)
                VALUES
                    (:first_name, :last_name, :email, :password, :role, :skills, :university, :department, :company_name, :company_sector)';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':first_name'      => $data['first_name'],
            ':last_name'       => $data['last_name'],
            ':email'           => $data['email'],
            ':password'        => password_hash($data['password'], PASSWORD_BCRYPT),
            ':role'            => $data['role'],
            ':skills'          => $data['skills']        ?? null,
            ':university'      => $data['university']    ?? null,
            ':department'      => $data['department']    ?? null,
            ':company_name'    => $data['company_name']  ?? null,
            ':company_sector'  => $data['company_sector'] ?? null,
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    /**
     * Active ou désactive un compte utilisateur.
     */
    public function toggleActive(int $id): void {
        $stmt = $this->pdo->prepare('UPDATE users SET is_active = NOT is_active WHERE id = ?');
        $stmt->execute([$id]);
    }

    /**
     * Retourne tous les utilisateurs (pour l admin).
     */
    public function getAll(): array {
        $stmt = $this->pdo->query('SELECT id, first_name, last_name, email, role, is_active, created_at FROM users ORDER BY role, last_name');
        return $stmt->fetchAll();
    }

    /**
     * Compte les utilisateurs par rôle.
     */
    public function countByRole(string $role): int {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM users WHERE role = ?');
        $stmt->execute([$role]);
        return (int) $stmt->fetchColumn();
    }
}
