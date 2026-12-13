-- Base de données DigiDocs
CREATE DATABASE IF NOT EXISTS digidocs CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE digidocs;

-- Table des utilisateurs (citoyens)
CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    telephone VARCHAR(20),
    adresse TEXT,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('citoyen', 'agent', 'admin') DEFAULT 'citoyen',
    date_inscription DATETIME DEFAULT CURRENT_TIMESTAMP,
    actif TINYINT(1) DEFAULT 1
);

-- Table des types de documents
CREATE TABLE IF NOT EXISTS types_documents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    description TEXT,
    delai_traitement INT DEFAULT 5 COMMENT 'Délai en jours ouvrables',
    pieces_requises TEXT COMMENT 'Liste JSON des pièces à fournir',
    actif TINYINT(1) DEFAULT 1
);

-- Table des demandes
CREATE TABLE IF NOT EXISTS demandes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reference VARCHAR(20) UNIQUE NOT NULL,
    citoyen_id INT NOT NULL,
    type_document_id INT NOT NULL,
    statut ENUM('soumise','en_cours','approuvee','rejetee','livree') DEFAULT 'soumise',
    motif_rejet TEXT,
    agent_id INT DEFAULT NULL,
    date_soumission DATETIME DEFAULT CURRENT_TIMESTAMP,
    date_traitement DATETIME DEFAULT NULL,
    date_livraison DATETIME DEFAULT NULL,
    commentaire TEXT,
    FOREIGN KEY (citoyen_id) REFERENCES utilisateurs(id),
    FOREIGN KEY (type_document_id) REFERENCES types_documents(id),
    FOREIGN KEY (agent_id) REFERENCES utilisateurs(id)
);

-- Table des pièces jointes
CREATE TABLE IF NOT EXISTS pieces_jointes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    demande_id INT NOT NULL,
    nom_fichier VARCHAR(255),
    nom_original VARCHAR(255),
    type_mime VARCHAR(100),
    taille INT,
    date_upload DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (demande_id) REFERENCES demandes(id) ON DELETE CASCADE
);

-- Table des notifications
CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    demande_id INT,
    message TEXT NOT NULL,
    lu TINYINT(1) DEFAULT 0,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id)
);

-- Données initiales : types de documents
INSERT INTO types_documents (nom, description, delai_traitement, pieces_requises) VALUES
('Acte de naissance', 'Copie intégrale ou extrait d\'acte de naissance', 3, '["Pièce d\'identité","Formulaire de demande"]'),
('Certificat de résidence', 'Attestation officielle de résidence', 2, '["Pièce d\'identité","Justificatif de domicile"]'),
('Casier judiciaire', 'Bulletin n°3 du casier judiciaire', 5, '["Pièce d\'identité","Photo d\'identité"]'),
('Certificat de mariage', 'Extrait d\'acte de mariage', 4, '["Pièce d\'identité des deux époux","Livret de famille"]'),
('Passeport', 'Délivrance ou renouvellement de passeport', 15, '["Pièce d\'identité","Photos d\'identité","Justificatif de domicile","Timbre fiscal"]'),
('Carte nationale d\'identité', 'Délivrance ou renouvellement de CNI', 10, '["Extrait de naissance","Photos d\'identité","Justificatif de domicile"]');

-- Compte administrateur par défaut (mot de passe: admin123)
INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role) VALUES
('Admin', 'Système', 'admin@digidocs.gn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Diallo', 'Fatoumata', 'agent@digidocs.gn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'agent');
