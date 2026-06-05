-- Création de la base de données
CREATE DATABASE IF NOT EXISTS budget_manager;
USE budget_manager;

-- Table utilisateurs
CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    statut ENUM('actif', 'en_attente', 'bloque') DEFAULT 'en_attente',
    date_inscription DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Table comptes (validation email)
CREATE TABLE IF NOT EXISTS comptes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    utilisateur_id INT UNIQUE,
    statut_validation ENUM('en_attente', 'valide', 'refuse') DEFAULT 'en_attente',
    email_token VARCHAR(255),
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
);

-- Table budgets
CREATE TABLE IF NOT EXISTS budgets (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    plafond_global DECIMAL(10,2) NOT NULL,
    periode VARCHAR(50),
    date_debut DATE,
    date_fin DATE,
    solde DECIMAL(10,2) DEFAULT 0,
    type ENUM('individuel', 'partage') NOT NULL,
    proprietaire_id INT,
    FOREIGN KEY (proprietaire_id) REFERENCES utilisateurs(id)
);

-- Table budgets_partages
CREATE TABLE IF NOT EXISTS budgets_partages (
    budget_id INT PRIMARY KEY,
    code_invitation VARCHAR(100),
    FOREIGN KEY (budget_id) REFERENCES budgets(id) ON DELETE CASCADE
);

-- Table membres
CREATE TABLE IF NOT EXISTS membres (
    id INT PRIMARY KEY AUTO_INCREMENT,
    utilisateur_id INT,
    budget_id INT,
    role VARCHAR(50) DEFAULT 'membre',
    date_adhesion DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id),
    FOREIGN KEY (budget_id) REFERENCES budgets(id)
);

-- Table categories
CREATE TABLE IF NOT EXISTS categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    type VARCHAR(50),
    proprietaire_id INT,
    plafond DECIMAL(10,2),
    FOREIGN KEY (proprietaire_id) REFERENCES utilisateurs(id)
);

-- Table plafonds_categories
CREATE TABLE IF NOT EXISTS plafonds_categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    categorie_id INT,
    budget_id INT,
    plafond DECIMAL(10,2),
    FOREIGN KEY (categorie_id) REFERENCES categories(id),
    FOREIGN KEY (budget_id) REFERENCES budgets(id)
);

-- Table transactions
CREATE TABLE IF NOT EXISTS transactions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    montant DECIMAL(10,2) NOT NULL,
    date DATE,
    description TEXT,
    type ENUM('revenu', 'depense') NOT NULL,
    commentaire TEXT,
    categorie_id INT,
    budget_id INT,
    utilisateur_id INT,
    FOREIGN KEY (categorie_id) REFERENCES categories(id),
    FOREIGN KEY (budget_id) REFERENCES budgets(id),
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id)
);

-- Table notifications
CREATE TABLE IF NOT EXISTS notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    destinataire_id INT,
    contenu TEXT,
    lue BOOLEAN DEFAULT FALSE,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (destinataire_id) REFERENCES utilisateurs(id)
);

-- Table alertes
CREATE TABLE IF NOT EXISTS alertes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    type VARCHAR(50),
    message TEXT,
    date_heure DATETIME DEFAULT CURRENT_TIMESTAMP,
    budget_id INT,
    utilisateur_id INT,
    FOREIGN KEY (budget_id) REFERENCES budgets(id),
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id)
);

-- Insertion admin par défaut
INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role, statut) VALUES 
('Admin', 'System', 'admin@budget.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'actif');
-- Mot de passe: "password"