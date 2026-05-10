<?php
// config/database.php
// Connexion PDO à la base de données stageconnect_db

define('DB_HOST', 'localhost');
define('DB_NAME', 'stageconnect_full');
define('DB_USER', 'stage_user');
define('DB_PASS', 'StrongPwd123');
define('DB_CHARSET', 'utf8mb4');

/**
 * Retourne une connexion PDO singleton.
 * On la stocke dans une variable statique pour éviter de recréer
 * la connexion à chaque appel.
 */
function getPDO(): PDO {
    static $pdo = null;

    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // En production, ne pas afficher le message d erreur directement
            die('Erreur de connexion à la base de données. Vérifiez votre configuration.');
        }
    }

    return $pdo;
}
