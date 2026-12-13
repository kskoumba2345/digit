<?php
require_once __DIR__ . '/../../config.php';
if (isLoggedIn()) redirect(SITE_URL . '/pages/citoyen/dashboard.php');

$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom      = trim($_POST['nom'] ?? '');
    $prenom   = trim($_POST['prenom'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $tel      = trim($_POST['telephone'] ?? '');
    $adresse  = trim($_POST['adresse'] ?? '');
    $mdp      = $_POST['mot_de_passe'] ?? '';
    $mdp2     = $_POST['confirm_mdp'] ?? '';

    if (!$nom || !$prenom || !$email || !$mdp) {
        $error = 'Veuillez remplir tous les champs obligatoires.';
    } elseif ($mdp !== $mdp2) {
        $error = 'Les mots de passe ne correspondent pas.';
    } elseif (strlen($mdp) < 6) {
        $error = 'Le mot de passe doit contenir au moins 6 caractères.';
    } else {
        $db = getDB();
        $check = $db->prepare("SELECT id FROM utilisateurs WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) {
            $error = 'Cet email est déjà utilisé.';
        } else {
            $hash = password_hash($mdp, PASSWORD_DEFAULT);
            $stmt = $db->prepare("INSERT INTO utilisateurs (nom, prenom, email, telephone, adresse, mot_de_passe) VALUES (?,?,?,?,?,?)");
            $stmt->execute([$nom, $prenom, $email, $tel, $adresse, $hash]);
            $success = 'Compte créé avec succès ! Vous pouvez maintenant vous connecter.';
        }
    }
}

$pageTitle = "Inscription";
include __DIR__ . '/../../includes/header.php';
?>

<div class="page-container">
<div class="form-container wide">
    <div class="form-title">Créer un compte</div>
    <div class="form-subtitle">Rejoignez DigiDocs et simplifiez vos démarches administratives</div>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?> <a href="<?= SITE_URL ?>/pages/auth/login.php">Se connecter</a></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-row">
            <div class="form-group">
                <label>Nom <span style="color:red">*</span></label>
                <input type="text" name="nom" placeholder="Diallo" required value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Prénom <span style="color:red">*</span></label>
                <input type="text" name="prenom" placeholder="Fatoumata" required value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>">
            </div>
        </div>
        <div class="form-group">
            <label>Adresse email <span style="color:red">*</span></label>
            <input type="email" name="email" placeholder="votre@email.com" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label>Numéro de téléphone</label>
            <input type="text" name="telephone" placeholder="+224 6XX XXX XXX" value="<?= htmlspecialchars($_POST['telephone'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label>Adresse de résidence</label>
            <input type="text" name="adresse" placeholder="Quartier, Commune, Préfecture" value="<?= htmlspecialchars($_POST['adresse'] ?? '') ?>">
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Mot de passe <span style="color:red">*</span></label>
                <input type="password" name="mot_de_passe" placeholder="Min. 6 caractères" required>
            </div>
            <div class="form-group">
                <label>Confirmer le mot de passe <span style="color:red">*</span></label>
                <input type="password" name="confirm_mdp" placeholder="Répéter le mot de passe" required>
            </div>
        </div>
        <button type="submit" class="btn btn-primary btn-full">Créer mon compte →</button>
    </form>
    <div class="form-link">Déjà inscrit ? <a href="<?= SITE_URL ?>/pages/auth/login.php">Se connecter</a></div>
</div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
