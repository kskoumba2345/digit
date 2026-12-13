<?php
require_once __DIR__ . '/../config.php';
if (!isLoggedIn()) redirect(SITE_URL . '/pages/auth/login.php');

$db = getDB();
$uid = $_SESSION['user_id'];

// Marquer toutes comme lues
$db->prepare("UPDATE notifications SET lu = 1 WHERE utilisateur_id = ?")->execute([$uid]);

// Récupérer les notifications
$notifs = $db->prepare("
    SELECT n.*, d.reference
    FROM notifications n
    LEFT JOIN demandes d ON n.demande_id = d.id
    WHERE n.utilisateur_id = ?
    ORDER BY n.date_creation DESC
    LIMIT 50
");
$notifs->execute([$uid]);
$notifs = $notifs->fetchAll();

$pageTitle = "Notifications";
include __DIR__ . '/../includes/header.php';
?>

<div class="dash-layout">
<div class="dash-sidebar">
    <div class="dash-sidebar-title">Navigation</div>
    <?php if (isAgent()): ?>
        <a href="<?= SITE_URL ?>/pages/agent/dashboard.php">🏠 Tableau de bord</a>
        <a href="<?= SITE_URL ?>/pages/agent/demandes.php">📋 Demandes</a>
    <?php else: ?>
        <a href="<?= SITE_URL ?>/pages/citoyen/dashboard.php">🏠 Tableau de bord</a>
        <a href="<?= SITE_URL ?>/pages/citoyen/nouvelle_demande.php">➕ Nouvelle demande</a>
        <a href="<?= SITE_URL ?>/pages/citoyen/mes_demandes.php">📋 Mes demandes</a>
    <?php endif; ?>
    <a href="<?= SITE_URL ?>/pages/notifications.php" class="active">🔔 Notifications</a>
    <div class="dash-sidebar-title" style="margin-top:1rem">Compte</div>
    <a href="<?= SITE_URL ?>/logout.php">🚪 Déconnexion</a>
</div>

<div class="dash-main">
    <div class="dash-header">
        <h1>Notifications</h1>
        <p><?= count($notifs) ?> notification(s)</p>
    </div>

    <div class="card">
        <?php if (empty($notifs)): ?>
            <p style="text-align:center;padding:3rem;color:var(--gray-500)">🔔 Aucune notification pour le moment.</p>
        <?php else: ?>
            <?php foreach ($notifs as $n): ?>
            <div style="display:flex;align-items:flex-start;gap:1rem;padding:1rem 0;border-bottom:1px solid var(--gray-100)">
                <div style="background:rgba(201,168,76,.12);border-radius:50%;width:40px;height:40px;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:1.1rem">🔔</div>
                <div style="flex:1">
                    <p style="font-size:.9rem;color:var(--text);line-height:1.55"><?= htmlspecialchars($n['message']) ?></p>
                    <div style="display:flex;justify-content:space-between;margin-top:.4rem">
                        <span style="font-size:.75rem;color:var(--gray-500)"><?= date('d/m/Y à H:i', strtotime($n['date_creation'])) ?></span>
                        <?php if ($n['demande_id']): ?>
                        <a href="<?= SITE_URL ?>/pages/citoyen/detail_demande.php?id=<?= $n['demande_id'] ?>" style="font-size:.78rem;color:var(--accent);text-decoration:none;font-weight:600">
                            Voir la demande <?= htmlspecialchars($n['reference']) ?> →
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
