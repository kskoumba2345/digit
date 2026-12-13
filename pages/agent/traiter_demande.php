<?php
require_once __DIR__ . '/../../config.php';
if (!isLoggedIn() || !isAgent()) redirect(SITE_URL . '/pages/auth/login.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect(SITE_URL . '/pages/agent/demandes.php');

$db = getDB();
$demandeId  = (int)($_POST['demande_id'] ?? 0);
$action     = $_POST['action'] ?? '';
$commentaire = trim($_POST['commentaire'] ?? '');

$validActions = ['en_cours', 'approuvee', 'rejetee', 'livree'];
if (!$demandeId || !in_array($action, $validActions)) redirect(SITE_URL . '/pages/agent/demandes.php');

// Récupérer la demande
$stmt = $db->prepare("SELECT * FROM demandes WHERE id = ?");
$stmt->execute([$demandeId]);
$demande = $stmt->fetch();

if (!$demande) redirect(SITE_URL . '/pages/agent/demandes.php');

// Mettre à jour le statut
$now = date('Y-m-d H:i:s');
$updates = "statut = ?, agent_id = ?";
$params  = [$action, $_SESSION['user_id']];

if ($action === 'rejetee' && $commentaire) {
    $updates .= ", motif_rejet = ?";
    $params[] = $commentaire;
}
if (in_array($action, ['approuvee', 'rejetee'])) {
    $updates .= ", date_traitement = ?";
    $params[] = $now;
}
if ($action === 'livree') {
    $updates .= ", date_livraison = ?";
    $params[] = $now;
}
if ($commentaire && $action !== 'rejetee') {
    $updates .= ", commentaire = ?";
    $params[] = $commentaire;
}

$params[] = $demandeId;
$db->prepare("UPDATE demandes SET $updates WHERE id = ?")->execute($params);

// Notification au citoyen
$messages = [
    'en_cours'  => "Votre demande {$demande['reference']} est maintenant prise en charge par un agent.",
    'approuvee' => "Bonne nouvelle ! Votre demande {$demande['reference']} a été approuvée.",
    'rejetee'   => "Votre demande {$demande['reference']} a été rejetée." . ($commentaire ? " Motif : $commentaire" : ''),
    'livree'    => "🎉 Votre document pour la demande {$demande['reference']} est prêt. Vous pouvez le récupérer.",
];
addNotification($demande['citoyen_id'], $messages[$action], $demandeId);

redirect(SITE_URL . "/pages/citoyen/detail_demande.php?id=$demandeId");
