<?php
require_once __DIR__ . '/../../config.php';
if (!isLoggedIn()) redirect(SITE_URL . '/pages/auth/login.php');

$db = getDB();
$uid = $_SESSION['user_id'];

$user = $db->prepare("SELECT * FROM utilisateurs WHERE id = ?");
$user->execute([$uid]);
$user = $user->fetch();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom     = trim($_POST['nom'] ?? '');
    $prenom  = trim($_POST['prenom'] ?? '');
    $tel     = trim($_POST['telephone'] ?? '');
    $adresse = trim($_POST['adresse'] ?? '');
    $mdp     = $_POST['mot_de_passe'] ?? '';
    $mdp2    = $_POST['confirm_mdp'] ?? '';

    if (!$nom || !$prenom) {
        $error = 'Le nom et prénom sont obligatoires.';
    } elseif ($mdp && $mdp !== $mdp2) {
        $error = 'Les mots de passe ne correspondent pas.';
    } elseif ($mdp && strlen($mdp) < 6) {
        $error = 'Mot de passe trop court (min. 6 caractères).';
    } else {
        if ($mdp) {
            $hash = password_hash($mdp, PASSWORD_DEFAULT);
            $db->prepare("UPDATE utilisateurs SET nom=?,prenom=?,telephone=?,adresse=?,mot_de_passe=? WHERE id=?")
               ->execute([$nom, $prenom, $tel, $adresse, $hash, $uid]);
        } else {
            $db->prepare("UPDATE utilisateurs SET nom=?,prenom=?,telephone=?,adresse=? WHERE id=?")
               ->execute([$nom, $prenom, $tel, $adresse, $uid]);
        }
        $_SESSION['nom']    = $nom;
        $_SESSION['prenom'] = $prenom;
        $success = 'Profil mis à jour avec succès.';
        // Recharger
        $user = $db->prepare("SELECT * FROM utilisateurs WHERE id = ?");
        $user->execute([$uid]);
        $user = $user->fetch();
    }
}

$pageTitle = "Mon profil";
include __DIR__ . '/../../includes/header.php';
?>

<div class="dash-layout">
<div class="dash-sidebar">
    <div class="dash-sidebar-title">Navigation</div>
    <a href="<?= SITE_URL ?>/pages/citoyen/dashboard.php">🏠 Tableau de bord</a>
    <a href="<?= SITE_URL ?>/pages/citoyen/nouvelle_demande.php">➕ Nouvelle demande</a>
    <a href="<?= SITE_URL ?>/pages/citoyen/mes_demandes.php">📋 Mes demandes</a>
    <a href="<?= SITE_URL ?>/pages/notifications.php">🔔 Notifications</a>
    <div class="dash-sidebar-title" style="margin-top:1rem">Compte</div>
    <a href="<?= SITE_URL ?>/pages/citoyen/profil.php" class="active">👤 Mon profil</a>
    <a href="<?= SITE_URL ?>/logout.php">🚪 Déconnexion</a>
</div>

<div class="dash-main">
    <div class="dash-header">
        <h1>Mon profil</h1>
        <p>Modifiez vos informations personnelles</p>
    </div>

    <div class="card" style="max-width:600px">
        <?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>

        <form method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label>Nom</label>
                    <input type="text" name="nom" required value="<?= htmlspecialchars($user['nom']) ?>">
                </div>
                <div class="form-group">
                    <label>Prénom</label>
                    <input type="text" name="prenom" required value="<?= htmlspecialchars($user['prenom']) ?>">
                </div>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" value="<?= htmlspecialchars($user['email']) ?>" disabled style="opacity:.6;cursor:not-allowed">
                <small style="color:var(--gray-500);font-size:.75rem">L'email ne peut pas être modifié.</small>
            </div>
            <div class="form-group">
                <label>Téléphone</label>
                <input type="text" name="telephone" value="<?= htmlspecialchars($user['telephone'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Adresse</label>
                <input type="text" name="adresse" value="<?= htmlspecialchars($user['adresse'] ?? '') ?>">
            </div>
            <hr style="margin:1.5rem 0;border:none;border-top:1px solid var(--gray-100)">
            <p style="font-size:.85rem;font-weight:600;color:var(--navy);margin-bottom:1rem">Changer le mot de passe (laisser vide pour conserver l'actuel)</p>
            <div class="form-row">
                <div class="form-group">
                    <label>Nouveau mot de passe</label>
                    <input type="password" name="mot_de_passe" placeholder="Min. 6 caractères">
                </div>
                <div class="form-group">
                    <label>Confirmer</label>
                    <input type="password" name="confirm_mdp" placeholder="Répéter">
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
        </form>
    </div>
</div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
