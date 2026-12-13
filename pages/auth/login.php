<?php
require_once __DIR__ . '/../../config.php';

if (isLoggedIn()) {
    redirect(SITE_URL . (isAgent() ? '/pages/agent/dashboard.php' : '/pages/citoyen/dashboard.php'));
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $mdp   = $_POST['mot_de_passe'] ?? '';

    if ($email && $mdp) {
        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM utilisateurs WHERE email = ? AND actif = 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($mdp, $user['mot_de_passe'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nom']     = $user['nom'];
            $_SESSION['prenom']  = $user['prenom'];
            $_SESSION['email']   = $user['email'];
            $_SESSION['role']    = $user['role'];
            redirect(SITE_URL . (isAgent() ? '/pages/agent/dashboard.php' : '/pages/citoyen/dashboard.php'));
        } else {
            $error = 'Email ou mot de passe incorrect.';
        }
    } else {
        $error = 'Veuillez remplir tous les champs.';
    }
}

$pageTitle = "Connexion";
include __DIR__ . '/../../includes/header.php';
?>

<div class="page-container">
<div class="form-container">
    <div class="form-title">Connexion</div>
    <div class="form-subtitle">Accédez à votre espace DigiDocs</div>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Adresse email</label>
            <input type="email" name="email" placeholder="votre@email.com" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label>Mot de passe</label>
            <input type="password" name="mot_de_passe" placeholder="••••••••" required>
        </div>
        <button type="submit" class="btn btn-primary btn-full">Se connecter →</button>
    </form>
    <div class="form-link">Pas encore de compte ? <a href="<?= SITE_URL ?>/pages/auth/register.php">S'inscrire</a></div>

    <hr style="margin:1.5rem 0;border:none;border-top:1px solid var(--gray-100)">
    <p style="font-size:.78rem;color:var(--gray-500);text-align:center">
        <strong>Démo :</strong> admin@digidocs.gn / password &nbsp;|&nbsp; agent@digidocs.gn / password
    </p>
</div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
