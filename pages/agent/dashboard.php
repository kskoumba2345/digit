<?php
require_once __DIR__ . '/../../config.php';
if (!isLoggedIn() || !isAgent()) redirect(SITE_URL . '/pages/auth/login.php');

$db = getDB();

$stats = $db->query("
    SELECT
        COUNT(*) as total,
        SUM(statut='soumise') as soumises,
        SUM(statut='en_cours') as en_cours,
        SUM(statut='approuvee') as approuvees,
        SUM(statut='livree') as livrees,
        SUM(statut='rejetee') as rejetees
    FROM demandes
")->fetch();

// Demandes récentes non traitées
$pendingStmt = $db->query("
    SELECT d.*, t.nom as type_nom, u.nom as citoyen_nom, u.prenom as citoyen_prenom
    FROM demandes d
    JOIN types_documents t ON d.type_document_id = t.id
    JOIN utilisateurs u ON d.citoyen_id = u.id
    WHERE d.statut IN ('soumise','en_cours')
    ORDER BY d.date_soumission ASC
    LIMIT 10
");
$pending = $pendingStmt->fetchAll();

$pageTitle = "Tableau de bord Agent";
include __DIR__ . '/../../includes/header.php';
?>

<div class="dash-layout">
<div class="dash-sidebar">
    <div class="dash-sidebar-title">Agent</div>
    <a href="<?= SITE_URL ?>/pages/agent/dashboard.php" class="active">🏠 Tableau de bord</a>
    <a href="<?= SITE_URL ?>/pages/agent/demandes.php">📋 Toutes les demandes</a>
    <a href="<?= SITE_URL ?>/pages/notifications.php">🔔 Notifications</a>
    <?php if (isAdmin()): ?>
    <div class="dash-sidebar-title" style="margin-top:1rem">Administration</div>
    <a href="<?= SITE_URL ?>/pages/agent/utilisateurs.php">👥 Utilisateurs</a>
    <?php endif; ?>
    <div class="dash-sidebar-title" style="margin-top:1rem">Compte</div>
    <a href="<?= SITE_URL ?>/logout.php">🚪 Déconnexion</a>
</div>

<div class="dash-main">
    <div class="dash-header">
        <h1>Tableau de bord</h1>
        <p>Bonjour, <?= htmlspecialchars($_SESSION['prenom']) ?> — Vue d'ensemble des demandes</p>
    </div>

    <!-- Stats -->
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1.2rem;margin-bottom:2rem">
        <div class="stat-card">
            <div class="stat-number"><?= $stats['total'] ?></div>
            <div class="stat-label">Total demandes</div>
        </div>
        <div class="stat-card" style="background:var(--warning)">
            <div class="stat-number" style="color:#fff"><?= $stats['soumises'] + $stats['en_cours'] ?></div>
            <div class="stat-label">À traiter</div>
        </div>
        <div class="stat-card" style="background:var(--success)">
            <div class="stat-number" style="color:#fff"><?= $stats['livrees'] ?></div>
            <div class="stat-label">Livrées</div>
        </div>
    </div>

    <!-- Demandes urgentes -->
    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem">
            <h3 style="color:var(--navy);font-size:1.05rem">Demandes en attente</h3>
            <a href="<?= SITE_URL ?>/pages/agent/demandes.php" class="btn btn-sm btn-outline">Tout voir</a>
        </div>
        <?php if (empty($pending)): ?>
            <p style="text-align:center;padding:2rem;color:var(--gray-500)">✅ Toutes les demandes ont été traitées !</p>
        <?php else: ?>
        <div class="table-wrap">
        <table>
            <thead><tr>
                <th>Référence</th><th>Citoyen</th><th>Document</th><th>Date</th><th>Statut</th><th>Action</th>
            </tr></thead>
            <tbody>
            <?php foreach ($pending as $d):
                $s = getStatutLabel($d['statut']); ?>
            <tr>
                <td style="font-family:'IBM Plex Mono';font-size:.8rem"><?= $d['reference'] ?></td>
                <td><?= htmlspecialchars($d['citoyen_prenom'] . ' ' . $d['citoyen_nom']) ?></td>
                <td><?= htmlspecialchars($d['type_nom']) ?></td>
                <td><?= date('d/m/Y', strtotime($d['date_soumission'])) ?></td>
                <td><span class="badge <?= $s['class'] ?>"><?= $s['label'] ?></span></td>
                <td><a href="<?= SITE_URL ?>/pages/citoyen/detail_demande.php?id=<?= $d['id'] ?>" class="btn btn-sm btn-primary">Traiter</a></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        <?php endif; ?>
    </div>
</div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
