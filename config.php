<?php
// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'digidocs');

// Configuration générale
define('SITE_NAME', 'DigiDocs');
define('SITE_URL', 'http://localhost/digidocs');
define('UPLOAD_DIR', __DIR__ . '/uploads/documents/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB

// Connexion PDO
function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        } catch (PDOException $e) {
            die("Erreur de connexion: " . $e->getMessage());
        }
    }
    return $pdo;
}

// Démarrer session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Fonctions utilitaires
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function isAgent() {
    return isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin', 'agent']);
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function generateReference() {
    return 'DD-' . date('Y') . '-' . strtoupper(substr(uniqid(), -6));
}

function getStatutLabel($statut) {
    $labels = [
        'soumise'   => ['label' => 'Soumise', 'class' => 'badge-soumise'],
        'en_cours'  => ['label' => 'En cours', 'class' => 'badge-cours'],
        'approuvee' => ['label' => 'Approuvée', 'class' => 'badge-approuvee'],
        'rejetee'   => ['label' => 'Rejetée', 'class' => 'badge-rejetee'],
        'livree'    => ['label' => 'Livrée', 'class' => 'badge-livree'],
    ];
    return $labels[$statut] ?? ['label' => $statut, 'class' => ''];
}

function addNotification($userId, $message, $demandeId = null) {
    $db = getDB();
    $stmt = $db->prepare("INSERT INTO notifications (utilisateur_id, demande_id, message) VALUES (?, ?, ?)");
    $stmt->execute([$userId, $demandeId, $message]);
}
