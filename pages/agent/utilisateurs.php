<?php
require_once __DIR__ . '/../../config.php';
if (!isLoggedIn() || !isAdmin()) redirect(SITE_URL . '/pages/auth/login.php');

$db = getDB();

// Changer le rôle
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'], $_POST['role'])) {
    $uid  = (int)$_POST['user_id'];
    $role = in_array($_POST['role'], ['citoyen','agent','admin']) ? $_POST['role'] : 'citoyen';
    if ($uid !== $_SESSION['user_id']) { // Ne pas modifier son propre compte
        $db->prepare("UPDATE utilisateurs SET role = ? WHERE id = ?")->execute([$role, $uid]);
    }
    redirect(SITE_URL . '/pages/agent/utilisateurs.php?ok=1');
}

$users = $db->query("SELECT u.*, COUNT(d.id) as nb_demandes FROM utilisateurs u LEFT JOIN demandes d ON u.id = d.citoyen_id GROUP BY u.id ORDER BY u.date_inscription DESC")->fetchAll();

$pageTitle = "Gestion des utilisateurs";
include __DIR__ . '/../../includes/header.php';
?>

<div class="dash-layout">
<div class="dash-sidebar">
    <div class="dash-sidebar-title">Agent</div>
    <a href="<?= SITE_URL ?>/pages/agent/dashboard.php">🏠 Tableau de bord</a>
    <a href="<?= SITE_URL ?>/pages/agent/demandes.php">📋 Toutes les demandes</a>
    <div class="dash-sidebar-title" style="margin-top:1rem">Administration</div>
    <a href="<?= SITE_URL ?>/pages/agent/utilisateurs.php" class="active">👥 Utilisateurs</a>
    <div class="dash-sidebar-title" style="margin-top:1rem">Compte</div>
    <a href="<?= SITE_URL ?>/logout.php">🚪 Déconnexion</a>
</div>

<div class="dash-main">
    <div class="dash-header">
        <h1>Gestion des utilisateurs</h1>
        <p><?= count($users) ?> utilisateurs inscrits sur la plateforme</p>
    </div>

    <?php if (isset($_GET['ok'])): ?>
    <div class="alert alert-success">Rôle mis à jour avec succès.</div>
    <?php endif; ?>

    <div class="card">
        <div class="table-wrap">
        <table>
            <thead><tr>
                <th>Utilisateur</th><th>Email</th><th>Téléphone</th><th>Rôle</th><th>Demandes</th><th>Inscription</th><th>Action</th>
            </tr></thead>
            <tbody>
            <?php foreach ($users as $u): ?>
            <tr>
                <td>
                    <div style="font-weight:600;font-size:.9rem"><?= htmlspecialchars($u['prenom'] . ' ' . $u['nom']) ?></div>
                </td>
                <td style="font-size:.82rem"><?= htmlspecialchars($u['email']) ?></td>
                <td style="font-size:.82rem"><?= htmlspecialchars($u['telephone'] ?: '—') ?></td>
                <td>
                    <span class="badge <?= $u['role']==='admin'?'badge-approuvee':($u['role']==='agent'?'badge-cours':'badge-soumise') ?>">
                        <?= ucfirst($u['role']) ?>
                    </span>
                </td>
                <td style="text-align:center"><?= $u['nb_demandes'] ?></td>
                <td style="font-size:.78rem;color:var(--gray-500)"><?= date('d/m/Y', strtotime($u['date_inscription'])) ?></td>
                <td>
                    <?php if ($u['id'] !== (int)$_SESSION['user_id']): ?>
                    <form method="POST" style="display:flex;gap:.5rem;align-items:center">
                        <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                        <select name="role" style="padding:.3rem .6rem;border:1px solid var(--gray-300);border-radius:6px;font-size:.78rem;font-family:'Sora',sans-serif">
                            <option value="citoyen" <?= $u['role']==='citoyen'?'selected':'' ?>>Citoyen</option>
                            <option value="agent"   <?= $u['role']==='agent'?'selected':'' ?>>Agent</option>
                            <option value="admin"   <?= $u['role']==='admin'?'selected':'' ?>>Admin</option>
                        </select>
                        <button type="submit" class="btn btn-sm btn-primary">OK</button>
                    </form>
                    <?php else: ?>
                    <span style="color:var(--gray-500);font-size:.78rem">Vous</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    </div>
</div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
