<?php
require_once __DIR__ . '/../../config.php';
if (!isLoggedIn() || !isAgent()) redirect(SITE_URL . '/pages/auth/login.php');

$db = getDB();

$filtreStatut = $_GET['statut'] ?? '';
$search       = trim($_GET['q'] ?? '');

$where = "WHERE 1=1";
$params = [];

if ($filtreStatut) { $where .= " AND d.statut = ?"; $params[] = $filtreStatut; }
if ($search)       { $where .= " AND (d.reference LIKE ? OR u.nom LIKE ? OR u.prenom LIKE ?)"; $params[] = "%$search%"; $params[] = "%$search%"; $params[] = "%$search%"; }

$stmt = $db->prepare("
    SELECT d.*, t.nom as type_nom, u.nom as citoyen_nom, u.prenom as citoyen_prenom, u.email as citoyen_email
    FROM demandes d
    JOIN types_documents t ON d.type_document_id = t.id
    JOIN utilisateurs u ON d.citoyen_id = u.id
    $where
    ORDER BY d.date_soumission DESC
");
$stmt->execute($params);
$demandes = $stmt->fetchAll();

$pageTitle = "Toutes les demandes";
include __DIR__ . '/../../includes/header.php';
?>

<div class="dash-layout">
<div class="dash-sidebar">
    <div class="dash-sidebar-title">Agent</div>
    <a href="<?= SITE_URL ?>/pages/agent/dashboard.php">🏠 Tableau de bord</a>
    <a href="<?= SITE_URL ?>/pages/agent/demandes.php" class="active">📋 Toutes les demandes</a>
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
        <h1>Toutes les demandes</h1>
        <p>Gérez et traitez les demandes des citoyens</p>
    </div>

    <!-- Barre de recherche + filtres -->
    <form method="GET" style="display:flex;gap:1rem;margin-bottom:1.5rem;flex-wrap:wrap;align-items:center">
        <input type="text" name="q" placeholder="Recherche par référence ou citoyen..." value="<?= htmlspecialchars($search) ?>"
               style="padding:.6rem 1rem;border:1.5px solid var(--gray-300);border-radius:var(--radius);font-family:'Sora',sans-serif;font-size:.88rem;flex:1;min-width:200px;outline:none">
        <select name="statut" style="padding:.6rem 1rem;border:1.5px solid var(--gray-300);border-radius:var(--radius);font-family:'Sora',sans-serif;font-size:.88rem;background:white">
            <option value="">Tous les statuts</option>
            <?php foreach (['soumise'=>'Soumises','en_cours'=>'En cours','approuvee'=>'Approuvées','rejetee'=>'Rejetées','livree'=>'Livrées'] as $v => $l): ?>
            <option value="<?= $v ?>" <?= $filtreStatut===$v?'selected':'' ?>><?= $l ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-primary btn-sm">Filtrer</button>
        <?php if ($filtreStatut || $search): ?>
        <a href="?" class="btn btn-outline btn-sm">Réinitialiser</a>
        <?php endif; ?>
    </form>

    <div class="card">
        <div style="margin-bottom:1rem;color:var(--gray-500);font-size:.85rem"><?= count($demandes) ?> demande(s) trouvée(s)</div>
        <?php if (empty($demandes)): ?>
            <p style="text-align:center;padding:3rem;color:var(--gray-500)">Aucune demande trouvée.</p>
        <?php else: ?>
        <div class="table-wrap">
        <table>
            <thead><tr>
                <th>Référence</th><th>Citoyen</th><th>Document</th><th>Date soumission</th><th>Statut</th><th>Actions</th>
            </tr></thead>
            <tbody>
            <?php foreach ($demandes as $d):
                $s = getStatutLabel($d['statut']); ?>
            <tr>
                <td><span style="font-family:'IBM Plex Mono';font-size:.8rem;font-weight:600;color:var(--navy)"><?= $d['reference'] ?></span></td>
                <td>
                    <div style="font-size:.88rem;font-weight:600"><?= htmlspecialchars($d['citoyen_prenom'] . ' ' . $d['citoyen_nom']) ?></div>
                    <div style="font-size:.75rem;color:var(--gray-500)"><?= htmlspecialchars($d['citoyen_email']) ?></div>
                </td>
                <td><?= htmlspecialchars($d['type_nom']) ?></td>
                <td><?= date('d/m/Y H:i', strtotime($d['date_soumission'])) ?></td>
                <td><span class="badge <?= $s['class'] ?>"><?= $s['label'] ?></span></td>
                <td>
                    <a href="<?= SITE_URL ?>/pages/citoyen/detail_demande.php?id=<?= $d['id'] ?>" class="btn btn-sm btn-primary">Traiter</a>
                </td>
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
