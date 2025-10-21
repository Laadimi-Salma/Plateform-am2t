-- =============================================================
-- TABLE: formateurs
-- =============================================================
CREATE TABLE formateurs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    motDePasse VARCHAR(255) NOT NULL,
    CIN VARCHAR(20) UNIQUE NOT NULL,
    telephone VARCHAR(20) NULL,
    specialite VARCHAR(100) NOT NULL,
    experience INT DEFAULT 0,
    dateEmbauche DATE NOT NULL,
    salaire DECIMAL(10,2) DEFAULT 0,
    statut ENUM('actif', 'inactif') DEFAULT 'actif',
    email_verified_at TIMESTAMP NULL,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- =============================================================
-- TABLE: students
-- =============================================================
CREATE TABLE students (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    motDePasse VARCHAR(255) NOT NULL,
    CIN VARCHAR(20) UNIQUE NOT NULL,
    telephone VARCHAR(20) NULL,
    telephone_parent VARCHAR(20) NULL,
    dateNaissance DATE NOT NULL,
    age INT NULL,
    ville VARCHAR(100) NULL,
    statut ENUM('en_attente', 'validé', 'suspendu') DEFAULT 'en_attente',
    dateInscription DATETIME NULL,
    group_id BIGINT UNSIGNED NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (group_id) REFERENCES groups(id) ON DELETE CASCADE
);

-- =============================================================
-- TABLE: courses
-- (Ici "courses" représente des modules/units — relié à modules et formations)
-- =============================================================
CREATE TABLE courses (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(200) NOT NULL,
    description TEXT NULL,
    formateur_id BIGINT UNSIGNED NOT NULL,
    module_id BIGINT UNSIGNED NULL,     -- référence la table modules
    formation_id BIGINT UNSIGNED NULL,  -- référence la table formations
    support VARCHAR(255) NULL, -- chemin vers fichier (pdf, etc.)
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (formateur_id) REFERENCES formateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (module_id) REFERENCES modules(id) ON DELETE SET NULL,
    FOREIGN KEY (formation_id) REFERENCES formations(id) ON DELETE SET NULL
);

-- =============================================================
-- TABLE: exams
-- (Un exam est attaché à un module (modules) et à un formateur)
-- =============================================================
CREATE TABLE exams (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(200) NOT NULL,
    description TEXT NULL,
    type ENUM('écrit', 'oral', 'pratique', 'en_ligne') NOT NULL,
    module_id BIGINT UNSIGNED NOT NULL,
    formateur_id BIGINT UNSIGNED NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (module_id) REFERENCES modules(id) ON DELETE CASCADE,
    FOREIGN KEY (formateur_id) REFERENCES formateurs(id) ON DELETE CASCADE
);

-- =============================================================
-- TABLE: exercises
-- (Exercices liés à un module ; peuvent aussi rester indépendants)
-- =============================================================
CREATE TABLE exercises (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(200) NOT NULL,
    description TEXT NULL,
    type ENUM('QCM', 'question_ouverte', 'exercice_pratique', 'projet') NOT NULL,
    tempsLimite INT NULL,
    module_id BIGINT UNSIGNED NULL,
    formateur_id BIGINT UNSIGNED NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (module_id) REFERENCES modules(id) ON DELETE SET NULL,
    FOREIGN KEY (formateur_id) REFERENCES formateurs(id) ON DELETE CASCADE
);

-- =============================================================
-- TABLE: grades
-- =============================================================
CREATE TABLE grades (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    note DECIMAL(5,2) NOT NULL,
    dateEvaluation DATETIME NOT NULL,
    student_id BIGINT UNSIGNED NOT NULL,
    exam_id BIGINT UNSIGNED NULL,
    formation_id BIGINT UNSIGNED NULL,
    module_id BIGINT UNSIGNED NULL,
    formateur_id BIGINT UNSIGNED NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (exam_id) REFERENCES exams(id) ON DELETE SET NULL,
    FOREIGN KEY (formation_id) REFERENCES formations(id) ON DELETE SET NULL,
    FOREIGN KEY (module_id) REFERENCES modules(id) ON DELETE SET NULL,
    FOREIGN KEY (formateur_id) REFERENCES formateurs(id) ON DELETE CASCADE
);

-- =============================================================
-- TABLE: resource_models
-- =============================================================
CREATE TABLE resource_models (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(200) NOT NULL,
    description TEXT NULL,
    type ENUM('document') NOT NULL,
    fichier VARCHAR(255) NOT NULL,
    user_id BIGINT UNSIGNED NOT NULL,
    dateUpload DATETIME NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES formateurs(id) ON DELETE CASCADE
);


-- =============================================================
-- TABLE: course_sessions
-- =============================================================
CREATE TABLE course_sessions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(200) NOT NULL,
    duree INT NOT NULL,
    module_id BIGINT UNSIGNED NOT NULL,
    formateur_id BIGINT UNSIGNED NOT NULL,
    salle VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (module_id) REFERENCES modules(id) ON DELETE CASCADE,
    FOREIGN KEY (formateur_id) REFERENCES formateurs(id) ON DELETE CASCADE
);

-- =============================================================
-- TABLE: absences
-- =============================================================
CREATE TABLE absences (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    date DATE NOT NULL,
    justifiee BOOLEAN DEFAULT FALSE,
    justif_fichier VARCHAR(255) NULL,
    student_id BIGINT UNSIGNED NOT NULL,
    session_id BIGINT UNSIGNED NULL,
    formateur_id BIGINT UNSIGNED NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (session_id) REFERENCES course_sessions(id) ON DELETE SET NULL,
    FOREIGN KEY (formateur_id) REFERENCES formateurs(id) ON DELETE CASCADE
);