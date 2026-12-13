<?php
require_once __DIR__ . '/../../config.php';
if (!isLoggedIn() || isAgent()) redirect(SITE_URL . '/pages/auth/login.php');

$db = getDB();
$types = $db->query("SELECT * FROM types_documents WHERE actif = 1")->fetchAll();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $typeId = (int)($_POST['type_document_id'] ?? 0);
    $commentaire = trim($_POST['commentaire'] ?? '');

    if (!$typeId) {
        $error = 'Veuillez sélectionner un type de document.';
    } else {
        $ref = generateReference();
        $stmt = $db->prepare("INSERT INTO demandes (reference, citoyen_id, type_document_id, commentaire) VALUES (?,?,?,?)");
        $stmt->execute([$ref, $_SESSION['user_id'], $typeId, $commentaire]);
        $demandeId = $db->lastInsertId();

        // Upload des fichiers
        if (!empty($_FILES['pieces']['name'][0])) {
            foreach ($_FILES['pieces']['tmp_name'] as $i => $tmp) {
                if ($_FILES['pieces']['error'][$i] === UPLOAD_ERR_OK) {
                    $origName = $_FILES['pieces']['name'][$i];
                    $ext = pathinfo($origName, PATHINFO_EXTENSION);
                    $newName = uniqid('doc_') . '.' . $ext;
                    $dest = UPLOAD_DIR . $newName;
                    if (move_uploaded_file($tmp, $dest)) {
                        $stmt2 = $db->prepare("INSERT INTO pieces_jointes (demande_id, nom_fichier, nom_original, type_mime, taille) VALUES (?,?,?,?,?)");
                        $stmt2->execute([$demandeId, $newName, $origName, $_FILES['pieces']['type'][$i], $_FILES['pieces']['size'][$i]]);
                    }
                }
            }
        }

        // Notification
        addNotification($_SESSION['user_id'], "Votre demande $ref a été soumise avec succès. Nous la traitons dès que possible.", $demandeId);

        redirect(SITE_URL . "/pages/citoyen/detail_demande.php?id=$demandeId&new=1");
    }
}

$pageTitle = "Nouvelle demande";
include __DIR__ . '/../../includes/header.php';

$icons = ['📄','🏠','⚖️','💒','🛂','🪪'];
?>

<div class="dash-layout">
<div class="dash-sidebar">
    <div class="dash-sidebar-title">Navigation</div>
    <a href="<?= SITE_URL ?>/pages/citoyen/dashboard.php">🏠 Tableau de bord</a>
    <a href="<?= SITE_URL ?>/pages/citoyen/nouvelle_demande.php" class="active">➕ Nouvelle demande</a>
    <a href="<?= SITE_URL ?>/pages/citoyen/mes_demandes.php">📋 Mes demandes</a>
    <a href="<?= SITE_URL ?>/pages/notifications.php">🔔 Notifications</a>
    <div class="dash-sidebar-title" style="margin-top:1rem">Compte</div>
    <a href="<?= SITE_URL ?>/logout.php">🚪 Déconnexion</a>
</div>

<div class="dash-main">
    <div class="dash-header">
        <h1>Nouvelle demande</h1>
        <p>Choisissez le type de document et soumettez votre dossier</p>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="type_document_id" id="type_document_id" value="">

        <!-- Step 1: choisir le document -->
        <div class="card" style="margin-bottom:1.5rem">
            <h3 style="color:var(--navy);margin-bottom:1.2rem;font-size:1.05rem">1. Sélectionnez le type de document</h3>
            <div class="doc-grid">
                <?php foreach ($types as $i => $t): ?>
                <div class="doc-card" data-id="<?= $t['id'] ?>" data-pieces='<?= htmlspecialchars($t['pieces_requises']) ?>'>
                    <div class="doc-card-icon"><?= $icons[$i % count($icons)] ?></div>
                    <h4><?= htmlspecialchars($t['nom']) ?></h4>
                    <p><?= htmlspecialchars($t['description']) ?></p>
                    <div class="doc-delay">⏱ ~<?= $t['delai_traitement'] ?> jours ouvrables</div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Pièces requises -->
        <div id="pieces-requises" class="alert alert-info" style="display:none;margin-bottom:1.5rem"></div>

        <!-- Step 2: upload -->
        <div class="card" style="margin-bottom:1.5rem">
            <h3 style="color:var(--navy);margin-bottom:1.2rem;font-size:1.05rem">2. Téléversez vos pièces justificatives</h3>
            <div class="form-group">
                <label>Pièces jointes (PDF, JPG, PNG — max 5MB par fichier)</label>
                <input type="file" name="pieces[]" multiple accept=".pdf,.jpg,.jpeg,.png">
            </div>
            <div class="form-group">
                <label>Commentaire ou informations complémentaires</label>
                <textarea name="commentaire" rows="3" placeholder="Informations supplémentaires pour l'agent traitant..."><?= htmlspecialchars($_POST['commentaire'] ?? '') ?></textarea>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Soumettre ma demande →</button>
        <a href="<?= SITE_URL ?>/pages/citoyen/dashboard.php" class="btn btn-outline" style="margin-left:.8rem">Annuler</a>
    </form>
</div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
