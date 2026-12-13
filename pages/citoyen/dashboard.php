<?php
require_once __DIR__ . '/../../config.php';
if (!isLoggedIn() || isAgent()) redirect(SITE_URL . '/pages/auth/login.php');

$db = getDB();
$uid = $_SESSION['user_id'];

$stats = $db->prepare("
    SELECT
        COUNT(*) as total,
        SUM(statut='soumise') as soumises,
        SUM(statut='en_cours') as en_cours,
        SUM(statut='livree') as livrees
    FROM demandes WHERE citoyen_id = ?
");
$stats->execute([$uid]);
$stats = $stats->fetch();

$dernieres = $db->prepare("
    SELECT d.*, t.nom as type_nom
    FROM demandes d
    JOIN types_documents t ON d.type_document_id = t.id
    WHERE d.citoyen_id = ?
    ORDER BY d.date_soumission DESC LIMIT 5
");
$dernieres->execute([$uid]);
$dernieres = $dernieres->fetchAll();

$pageTitle = "Mon espace";
include __DIR__ . '/../../includes/header.php';
?>

<div class="dash-layout">
<!-- Sidebar -->
<div class="dash-sidebar">
    <div class="dash-sidebar-title">Navigation</div>
    <a href="<?= SITE_URL ?>/pages/citoyen/dashboard.php" class="active">🏠 Tableau de bord</a>
    <a href="<?= SITE_URL ?>/pages/citoyen/nouvelle_demande.php">➕ Nouvelle demande</a>
    <a href="<?= SITE_URL ?>/pages/citoyen/mes_demandes.php">📋 Mes demandes</a>
    <a href="<?= SITE_URL ?>/pages/notifications.php">🔔 Notifications</a>
    <div class="dash-sidebar-title" style="margin-top:1rem">Compte</div>
    <a href="<?= SITE_URL ?>/pages/citoyen/profil.php">👤 Mon profil</a>
    <a href="<?= SITE_URL ?>/logout.php">🚪 Déconnexion</a>
</div>

<!-- Main -->
<div class="dash-main">
    <div class="dash-header">
        <h1>Bonjour, <?= htmlspecialchars($_SESSION['prenom']) ?> 👋</h1>
        <p>Voici un aperçu de vos démarches administratives</p>
    </div>

    <!-- Stats -->
    <div class="stats-grid" style="margin-bottom:2rem">
        <div class="stat-card">
            <div class="stat-number"><?= $stats['total'] ?></div>
            <div class="stat-label">Total demandes</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= $stats['soumises'] ?></div>
            <div class="stat-label">En attente</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= $stats['en_cours'] ?></div>
            <div class="stat-label">En traitement</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= $stats['livrees'] ?></div>
            <div class="stat-label">Documents livrés</div>
        </div>
    </div>

    <!-- Dernières demandes -->
    <div class="card" style="margin-bottom:1.5rem">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem">
            <h3 style="color:var(--navy);font-size:1.05rem">Dernières demandes</h3>
            <a href="<?= SITE_URL ?>/pages/citoyen/mes_demandes.php" class="btn btn-sm btn-outline">Voir tout</a>
        </div>
        <?php if (empty($dernieres)): ?>
            <p style="color:var(--gray-500);text-align:center;padding:2rem">Aucune demande pour le moment.</p>
        <?php else: ?>
        <div class="table-wrap">
        <table>
            <thead><tr>
                <th>Référence</th><th>Document</th><th>Date</th><th>Statut</th><th>Action</th>
            </tr></thead>
            <tbody>
            <?php foreach ($dernieres as $d):
                $s = getStatutLabel($d['statut']); ?>
            <tr>
                <td><span style="font-family:'IBM Plex Mono';font-size:.8rem;color:var(--navy)"><?= $d['reference'] ?></span></td>
                <td><?= htmlspecialchars($d['type_nom']) ?></td>
                <td><?= date('d/m/Y', strtotime($d['date_soumission'])) ?></td>
                <td><span class="badge <?= $s['class'] ?>"><?= $s['label'] ?></span></td>
                <td><a href="<?= SITE_URL ?>/pages/citoyen/detail_demande.php?id=<?= $d['id'] ?>" class="btn btn-sm btn-outline">Détails</a></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        <?php endif; ?>
    </div>

    <!-- Quick action -->
    <div class="card" style="background:linear-gradient(135deg,var(--navy),var(--blue));border:none;text-align:center;padding:2.5rem">
        <p style="color:var(--gray-300);margin-bottom:1.2rem;font-size:1rem">Besoin d'un document officiel ?</p>
        <a href="<?= SITE_URL ?>/pages/citoyen/nouvelle_demande.php" class="btn btn-primary">➕ Faire une nouvelle demande</a>
    </div>
</div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
