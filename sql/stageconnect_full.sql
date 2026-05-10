-- ============================================================
-- StageConnect – Script SQL complet v2
-- Base de données, tables, trigger, procédures, données de test
-- Mot de passe pour tous les comptes : password123
-- ============================================================

CREATE DATABASE IF NOT EXISTS stageconnect_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS 'stage_user'@'localhost' IDENTIFIED BY 'StrongPwd123';
GRANT ALL PRIVILEGES ON stageconnect_db.* TO 'stage_user'@'localhost';
FLUSH PRIVILEGES;

USE stageconnect_db;

-- Suppression dans l ordre inverse des FK
DROP TABLE IF EXISTS messages;
DROP TABLE IF EXISTS meetings;
DROP TABLE IF EXISTS applications;
DROP TABLE IF EXISTS subjects;
DROP TABLE IF EXISTS users;

-- ============================================================
-- TABLE : users
-- ============================================================
CREATE TABLE users (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    first_name     VARCHAR(100) NOT NULL,
    last_name      VARCHAR(100) NOT NULL,
    email          VARCHAR(255) NOT NULL UNIQUE,
    password       VARCHAR(255) NOT NULL,
    role           ENUM('student','professor','company','admin') NOT NULL DEFAULT 'student',
    skills         TEXT         COMMENT 'Compétences de l étudiant',
    university     VARCHAR(200) COMMENT 'Université de l étudiant',
    department     VARCHAR(200) COMMENT 'Département du professeur',
    company_name   VARCHAR(200) COMMENT 'Nom de l entreprise',
    company_sector VARCHAR(200) COMMENT 'Secteur de l entreprise',
    is_active      TINYINT(1) NOT NULL DEFAULT 1,
    created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- TABLE : subjects
-- ============================================================
CREATE TABLE subjects (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    title           VARCHAR(300) NOT NULL,
    description     TEXT,
    domain          VARCHAR(150),
    required_skills TEXT,
    deadline        DATE,
    status          ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
    creator_id      INT NOT NULL,
    creator_type    ENUM('professor','company') NOT NULL,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (creator_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- TABLE : applications
-- ============================================================
CREATE TABLE applications (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    student_id  INT NOT NULL,
    subject_id  INT NOT NULL,
    motivation  TEXT COMMENT 'Lettre de motivation',
    status      ENUM('pending','accepted','rejected') NOT NULL DEFAULT 'pending',
    applied_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_student_subject (student_id, subject_id),
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- TABLE : meetings
-- ============================================================
CREATE TABLE meetings (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    student_id    INT NOT NULL,
    supervisor_id INT NOT NULL,
    subject_id    INT,
    meeting_date  DATETIME NOT NULL,
    location      VARCHAR(300),
    notes         TEXT,
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id)    REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (supervisor_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id)    REFERENCES subjects(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- TABLE : messages
-- ============================================================
CREATE TABLE messages (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    sender_id   INT NOT NULL,
    receiver_id INT NOT NULL,
    subject     VARCHAR(300),
    body        TEXT NOT NULL,
    is_read     TINYINT(1) NOT NULL DEFAULT 0,
    sent_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id)   REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- TRIGGER : check_subject_approved
-- Empêche de postuler sur un sujet non approuvé
-- ============================================================
DELIMITER $$
CREATE TRIGGER check_subject_approved
BEFORE INSERT ON applications
FOR EACH ROW
BEGIN
    DECLARE v_status VARCHAR(20);
    SELECT status INTO v_status FROM subjects WHERE id = NEW.subject_id;
    IF v_status != 'approved' THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Impossible de postuler : ce sujet n est pas encore approuvé.';
    END IF;
END$$
DELIMITER ;

-- ============================================================
-- PROCÉDURE : auto_approve_subjects
-- ============================================================
DELIMITER $$
CREATE PROCEDURE auto_approve_subjects()
BEGIN
    UPDATE subjects
    SET status = 'approved', updated_at = NOW()
    WHERE status = 'pending' AND created_at <= DATE_SUB(NOW(), INTERVAL 7 DAY);
    SELECT ROW_COUNT() AS sujets_approuves;
END$$
DELIMITER ;

-- ============================================================
-- FONCTION : count_accepted_apps
-- ============================================================
DELIMITER $$
CREATE FUNCTION count_accepted_apps(p_student_id INT)
RETURNS INT
READS SQL DATA
DETERMINISTIC
BEGIN
    DECLARE v_count INT;
    SELECT COUNT(*) INTO v_count
    FROM applications
    WHERE student_id = p_student_id AND status = 'accepted';
    RETURN v_count;
END$$
DELIMITER ;

-- ============================================================
-- PROCÉDURE avec CURSEUR : list_students_applications
-- ============================================================
DELIMITER $$
CREATE PROCEDURE list_students_applications()
BEGIN
    DECLARE v_done    INT DEFAULT 0;
    DECLARE v_id      INT;
    DECLARE v_name    VARCHAR(200);
    DECLARE v_count   INT;

    DECLARE cur_students CURSOR FOR
        SELECT id, CONCAT(first_name, ' ', last_name)
        FROM users WHERE role = 'student' AND is_active = 1;

    DECLARE CONTINUE HANDLER FOR NOT FOUND SET v_done = 1;

    DROP TEMPORARY TABLE IF EXISTS tmp_student_stats;
    CREATE TEMPORARY TABLE tmp_student_stats (
        etudiant_id      INT,
        etudiant_nom     VARCHAR(200),
        nb_candidatures  INT
    );

    OPEN cur_students;
    boucle: LOOP
        FETCH cur_students INTO v_id, v_name;
        IF v_done = 1 THEN LEAVE boucle; END IF;
        SELECT COUNT(*) INTO v_count FROM applications WHERE student_id = v_id;
        INSERT INTO tmp_student_stats VALUES (v_id, v_name, v_count);
    END LOOP;
    CLOSE cur_students;

    SELECT * FROM tmp_student_stats ORDER BY nb_candidatures DESC;
    DROP TEMPORARY TABLE IF EXISTS tmp_student_stats;
END$$
DELIMITER ;

-- ============================================================
-- DONNÉES DE TEST
-- Hash bcrypt de 'password123'
-- ============================================================
INSERT INTO users (first_name, last_name, email, password, role, skills, university, department, company_name, company_sector)
VALUES
-- Étudiants
('Alice',   'Durand',   'etudiant@stageconnect.com',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'student', 'Python, TensorFlow, SQL, Machine Learning', 'Université Paul Sabatier', NULL, NULL, NULL),

('Bob',     'Bernard',  'etudiant2@stageconnect.com',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'student', 'PHP, Laravel, MySQL, Vue.js', 'INSA Toulouse', NULL, NULL, NULL),

('Claire',  'Dupont',   'etudiant3@stageconnect.com',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'student', 'React, Node.js, MongoDB', 'Université Lyon 1', NULL, NULL, NULL),

-- Professeurs
('Jean',    'Martin',   'professeur@stageconnect.com',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'professor', NULL, NULL, 'Informatique', NULL, NULL),

('Sophie',  'Leclerc',  'professeur2@stageconnect.com',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'professor', NULL, NULL, 'Réseaux & Télécoms', NULL, NULL),

-- Entreprises
('RH',      'TechCorp', 'entreprise@stageconnect.com',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'company', NULL, NULL, NULL, 'TechCorp Solutions', 'Informatique & IA'),

('Recrutement', 'GreenStart', 'entreprise2@stageconnect.com',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'company', NULL, NULL, NULL, 'GreenStart', 'GreenTech & Environnement'),

-- Admin
('Admin',   'Global',   'admin@stageconnect.com',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'admin', NULL, NULL, NULL, NULL, NULL);

-- Sujets (professeur id=4, entreprise id=6)
INSERT INTO subjects (title, description, domain, required_skills, deadline, status, creator_id, creator_type)
VALUES
('Application IA pour diagnostic médical',
 'Développement d une application mobile utilisant le machine learning pour aider au diagnostic précoce de maladies. Travail en collaboration avec le CHU de Toulouse.',
 'IA & Santé', 'Python, TensorFlow, SQL, Machine Learning', '2026-06-30', 'approved', 4, 'professor'),

('Blockchain pour la traçabilité alimentaire',
 'Mise en place d une solution blockchain pour tracer l origine des produits alimentaires de la ferme à l assiette. Utilisation de Hyperledger Fabric.',
 'Blockchain', 'Solidity, Node.js, React, Hyperledger', '2026-08-01', 'pending', 4, 'professor'),

('Plateforme e-commerce responsable',
 'Création d une marketplace pour des produits éco-responsables avec système de notation carbone et traçabilité des fournisseurs.',
 'GreenTech', 'PHP, Laravel, MySQL, Vue.js', '2026-07-15', 'approved', 6, 'company'),

('Dashboard IoT maintenance industrielle',
 'Tableau de bord temps réel pour la surveillance et maintenance prédictive d équipements industriels connectés. API REST et WebSockets.',
 'IoT', 'Python, MQTT, React, InfluxDB', '2026-07-30', 'approved', 6, 'company'),

('Système de recommandation personnalisé',
 'Développement d un moteur de recommandation basé sur la filtration collaborative et le machine learning pour une plateforme de streaming.',
 'IA & Data Science', 'Python, Scikit-learn, PostgreSQL, FastAPI', '2026-09-01', 'approved', 4, 'professor'),

('Application mobile de gestion de déchets',
 'Application mobile cross-platform (Flutter) permettant aux citoyens de gérer et suivre la collecte de leurs déchets avec gamification.',
 'GreenTech', 'Flutter, Dart, Firebase, Google Maps API', '2026-08-15', 'approved', 6, 'company'),

('Cybersécurité – Détection d intrusions',
 'Mise en place d un système de détection d intrusions (IDS) basé sur le machine learning pour analyser les logs réseau en temps réel.',
 'Cybersécurité', 'Python, Snort, ELK Stack, TensorFlow', '2026-09-15', 'pending', 5, 'professor'),

('Chatbot intelligent pour service client',
 'Développement d un chatbot NLP pour automatiser le support client d une entreprise e-commerce, intégration avec CRM.',
 'IA & NLP', 'Python, Rasa, spaCy, REST API', '2026-07-31', 'approved', 5, 'professor');

-- Candidatures (étudiant 1 = id 1, étudiant 2 = id 2, étudiant 3 = id 3)
INSERT INTO applications (student_id, subject_id, motivation, status)
VALUES
(1, 1, 'Je suis passionné par l IA médicale et souhaite contribuer à des projets à fort impact social. Mes compétences en Python et TensorFlow correspondent parfaitement.', 'accepted'),
(1, 3, 'L e-commerce responsable est un secteur qui me tient à cœur. Je souhaite mettre mes compétences full-stack au service de cette cause.', 'pending'),
(2, 3, 'Fort de mon expérience avec Laravel et Vue.js, je suis convaincu d apporter une vraie valeur à ce projet de marketplace responsable.', 'pending'),
(2, 4, 'L IoT est un domaine qui me fascine. Ce projet de maintenance prédictive correspond exactement à mes compétences.', 'accepted'),
(3, 4, 'Je suis développeur React confirmé et j ai déjà travaillé sur des projets IoT lors de mon stage de L3.', 'rejected'),
(3, 6, 'Développer une application mobile avec Flutter pour un impact environnemental positif est exactement ce que je recherche.', 'pending');

-- Réunions de suivi
INSERT INTO meetings (student_id, supervisor_id, subject_id, meeting_date, location, notes)
VALUES
(1, 4, 1, '2026-05-20 10:00:00', 'Salle B204, Bât. Informatique', 'Première réunion de cadrage – définition des livrables et du planning'),
(1, 4, 1, '2026-06-03 14:00:00', 'Teams (en ligne)', 'Revue du prototype IA – retours sur la précision du modèle'),
(2, 6, 4, '2026-05-25 09:30:00', 'Locaux TechCorp – 3ème étage', 'Présentation de l architecture IoT et choix des capteurs');

-- Messages
INSERT INTO messages (sender_id, receiver_id, subject, body)
VALUES
(4, 1, 'Bienvenue dans l équipe !',
 'Bonjour Alice, votre candidature pour le sujet IA médicale a été retenue. Nous nous retrouverons le 20 mai pour la réunion de cadrage. Au plaisir de travailler avec vous !'),
(1, 4, 'Question sur les données médicales',
 'Bonjour Professeur Martin, j avais une question sur l accès aux données d entraînement du modèle. Devons-nous utiliser des datasets publics ou aurons-nous accès aux données anonymisées du CHU ?'),
(6, 2, 'Candidature IoT acceptée',
 'Bonjour Bob, votre profil correspond parfaitement à nos attentes pour le projet IoT. Rendez-vous dans nos locaux le 25 mai. Pensez à apporter votre CV et votre portfolio.');
