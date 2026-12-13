<?php
require_once __DIR__ . '/../../config.php';
if (!isLoggedIn() || isAgent()) redirect(SITE_URL . '/pages/auth/login.php');

$db = getDB();
$uid = $_SESSION['user_id'];

// Filtres
$filtreStatut = $_GET['statut'] ?? '';
$where = "WHERE d.citoyen_id = ?";
$params = [$uid];
if ($filtreStatut) { $where .= " AND d.statut = ?"; $params[] = $filtreStatut; }

$stmt = $db->prepare("
    SELECT d.*, t.nom as type_nom
    FROM demandes d
    JOIN types_documents t ON d.type_document_id = t.id
    $where
    ORDER BY d.date_soumission DESC
");
$stmt->execute($params);
$demandes = $stmt->fetchAll();

$pageTitle = "Mes demandes";
include __DIR__ . '/../../includes/header.php';
?>

<div class="dash-layout">
<div class="dash-sidebar">
    <div class="dash-sidebar-title">Navigation</div>
    <a href="<?= SITE_URL ?>/pages/citoyen/dashboard.php">🏠 Tableau de bord</a>
    <a href="<?= SITE_URL ?>/pages/citoyen/nouvelle_demande.php">➕ Nouvelle demande</a>
    <a href="<?= SITE_URL ?>/pages/citoyen/mes_demandes.php" class="active">📋 Mes demandes</a>
    <a href="<?= SITE_URL ?>/pages/notifications.php">🔔 Notifications</a>
    <div class="dash-sidebar-title" style="margin-top:1rem">Compte</div>
    <a href="<?= SITE_URL ?>/logout.php">🚪 Déconnexion</a>
</div>

<div class="dash-main">
    <div class="dash-header">
        <h1>Mes demandes</h1>
        <p>Suivez l'état de toutes vos demandes en cours</p>
    </div>

    <!-- Filtres -->
    <div style="display:flex;gap:.8rem;margin-bottom:1.5rem;flex-wrap:wrap">
        <?php
        $statuts = ['' => 'Toutes', 'soumise' => 'Soumises', 'en_cours' => 'En cours', 'approuvee' => 'Approuvées', 'rejetee' => 'Rejetées', 'livree' => 'Livrées'];
        foreach ($statuts as $val => $lab): ?>
            <a href="?statut=<?= $val ?>" class="btn btn-sm <?= $filtreStatut === $val ? 'btn-primary' : 'btn-outline' ?>"><?= $lab ?></a>
        <?php endforeach; ?>
    </div>

    <div class="card">
        <?php if (empty($demandes)): ?>
            <p style="text-align:center;padding:3rem;color:var(--gray-500)">Aucune demande trouvée.</p>
        <?php else: ?>
        <div class="table-wrap">
        <table>
            <thead><tr>
                <th>Référence</th><th>Document</th><th>Date soumission</th><th>Statut</th><th>Action</th>
            </tr></thead>
            <tbody>
            <?php foreach ($demandes as $d):
                $s = getStatutLabel($d['statut']); ?>
            <tr>
                <td><span style="font-family:'IBM Plex Mono';font-size:.8rem;color:var(--navy);font-weight:600"><?= $d['reference'] ?></span></td>
                <td><?= htmlspecialchars($d['type_nom']) ?></td>
                <td><?= date('d/m/Y H:i', strtotime($d['date_soumission'])) ?></td>
                <td><span class="badge <?= $s['class'] ?>"><?= $s['label'] ?></span></td>
                <td>
                    <a href="<?= SITE_URL ?>/pages/citoyen/detail_demande.php?id=<?= $d['id'] ?>" class="btn btn-sm btn-outline">Voir</a>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        <?php endif; ?>
    </div>

    <div style="margin-top:1.5rem">
        <a href="<?= SITE_URL ?>/pages/citoyen/nouvelle_demande.php" class="btn btn-primary">➕ Nouvelle demande</a>
    </div>
</div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
