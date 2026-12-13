<?php
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$notifCount = 0;
if (isLoggedIn()) {
    $db = getDB();
    $stmt = $db->prepare("SELECT COUNT(*) FROM notifications WHERE utilisateur_id = ? AND lu = 0");
    $stmt->execute([$_SESSION['user_id']]);
    $notifCount = $stmt->fetchColumn();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? "$pageTitle — DigiDocs" : "DigiDocs — Plateforme Administrative" ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= SITE_URL ?>/css/style.css">
</head>
<body>

<header class="header">
    <div class="header-inner">
        <a href="<?= SITE_URL ?>/index.php" class="logo">
            <span class="logo-icon">⬡</span>
            <span class="logo-text">Digi<strong>Docs</strong></span>
        </a>

        <nav class="nav">
            <?php if (isLoggedIn()): ?>
                <?php if (isAgent()): ?>
                    <a href="<?= SITE_URL ?>/pages/agent/dashboard.php" class="nav-link <?= strpos($currentPage, 'dashboard') !== false ? 'active' : '' ?>">Tableau de bord</a>
                    <a href="<?= SITE_URL ?>/pages/agent/demandes.php" class="nav-link">Demandes</a>
                <?php else: ?>
                    <a href="<?= SITE_URL ?>/pages/citoyen/dashboard.php" class="nav-link">Mon espace</a>
                    <a href="<?= SITE_URL ?>/pages/citoyen/nouvelle_demande.php" class="nav-link">Nouvelle demande</a>
                    <a href="<?= SITE_URL ?>/pages/citoyen/mes_demandes.php" class="nav-link">Mes demandes</a>
                <?php endif; ?>
                <a href="<?= SITE_URL ?>/pages/notifications.php" class="nav-link notif-link">
                    Notifications <?php if ($notifCount > 0): ?><span class="notif-badge"><?= $notifCount ?></span><?php endif; ?>
                </a>
                <div class="nav-user">
                    <span class="user-name"><?= htmlspecialchars($_SESSION['prenom']) ?></span>
                    <a href="<?= SITE_URL ?>/logout.php" class="btn-logout">Déconnexion</a>
                </div>
            <?php else: ?>
                <a href="<?= SITE_URL ?>/pages/auth/login.php" class="nav-link">Connexion</a>
                <a href="<?= SITE_URL ?>/pages/auth/register.php" class="btn-nav-cta">S'inscrire</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="main-content">
