<?php
require_once __DIR__ . '/../../config.php';
if (!isLoggedIn()) redirect(SITE_URL . '/pages/auth/login.php');

$db = getDB();
$id = (int)($_GET['id'] ?? 0);
$uid = $_SESSION['user_id'];

// Récupérer la demande (citoyen ne voit que les siennes)
$query = "SELECT d.*, t.nom as type_nom, t.pieces_requises, t.delai_traitement,
                 u.nom as agent_nom, u.prenom as agent_prenom
          FROM demandes d
          JOIN types_documents t ON d.type_document_id = t.id
          LEFT JOIN utilisateurs u ON d.agent_id = u.id
          WHERE d.id = ?";
$params = [$id];
if (!isAgent()) { $query .= " AND d.citoyen_id = ?"; $params[] = $uid; }

$stmt = $db->prepare($query);
$stmt->execute($params);
$demande = $stmt->fetch();

if (!$demande) redirect(SITE_URL . '/');

// Pièces jointes
$piecesStmt = $db->prepare("SELECT * FROM pieces_jointes WHERE demande_id = ?");
$piecesStmt->execute([$id]);
$pieces = $piecesStmt->fetchAll();

$statut = $demande['statut'];
$etapes = ['soumise', 'en_cours', 'approuvee', 'livree'];
$etapeLabels = ['Soumise', 'En cours', 'Approuvée', 'Livrée'];
$etapeIcons = ['📤', '⚙️', '✅', '📦'];

$currentStep = array_search($statut === 'rejetee' ? 'rejetee' : $statut, array_merge($etapes, ['rejetee']));
if ($statut === 'rejetee') $currentStep = 2; // Bloquée à approuvée

$pageTitle = "Demande " . $demande['reference'];
include __DIR__ . '/../../includes/header.php';
?>

<div class="dash-layout">
<div class="dash-sidebar">
    <div class="dash-sidebar-title">Navigation</div>
    <?php if (isAgent()): ?>
        <a href="<?= SITE_URL ?>/pages/agent/dashboard.php">🏠 Tableau de bord</a>
        <a href="<?= SITE_URL ?>/pages/agent/demandes.php">📋 Toutes les demandes</a>
    <?php else: ?>
        <a href="<?= SITE_URL ?>/pages/citoyen/dashboard.php">🏠 Tableau de bord</a>
        <a href="<?= SITE_URL ?>/pages/citoyen/nouvelle_demande.php">➕ Nouvelle demande</a>
        <a href="<?= SITE_URL ?>/pages/citoyen/mes_demandes.php">📋 Mes demandes</a>
    <?php endif; ?>
    <a href="<?= SITE_URL ?>/pages/notifications.php">🔔 Notifications</a>
    <div class="dash-sidebar-title" style="margin-top:1rem">Compte</div>
    <a href="<?= SITE_URL ?>/logout.php">🚪 Déconnexion</a>
</div>

<div class="dash-main">
    <?php if (isset($_GET['new'])): ?>
        <div class="alert alert-success" style="margin-bottom:1.5rem">
            ✅ Votre demande a été soumise avec succès ! Référence : <strong><?= $demande['reference'] ?></strong>
        </div>
    <?php endif; ?>

    <div class="dash-header">
        <h1>Demande <?= $demande['reference'] ?></h1>
        <p><?= htmlspecialchars($demande['type_nom']) ?></p>
    </div>

    <!-- Suivi -->
    <div class="card" style="margin-bottom:1.5rem">
        <h3 style="color:var(--navy);margin-bottom:1.5rem;font-size:1.05rem">Suivi de votre demande</h3>
        <?php if ($statut === 'rejetee'): ?>
            <div class="alert alert-error">
                ❌ Demande rejetée<?php if ($demande['motif_rejet']): ?> — Motif : <?= htmlspecialchars($demande['motif_rejet']) ?><?php endif; ?>
            </div>
        <?php else: ?>
        <div class="tracking-steps">
            <?php foreach ($etapes as $i => $e):
                $stepStatutIndex = array_search($statut, $etapes);
                $isDone   = $stepStatutIndex !== false && $i < $stepStatutIndex;
                $isActive = $statut === $e;
                $class = $isDone ? 'done' : ($isActive ? 'active' : '');
            ?>
            <div class="step <?= $class ?>">
                <div class="step-dot"><?= $isDone ? '✓' : $etapeIcons[$i] ?></div>
                <div class="step-label"><?= $etapeLabels[$i] ?></div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- Infos -->
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;margin-bottom:1.5rem">
        <div class="card">
            <h3 style="color:var(--navy);font-size:.95rem;margin-bottom:1rem">Informations</h3>
            <table style="width:100%">
                <tr><td style="color:var(--gray-500);font-size:.82rem;padding:.4rem 0">Référence</td><td style="font-family:'IBM Plex Mono';font-size:.82rem;font-weight:600"><?= $demande['reference'] ?></td></tr>
                <tr><td style="color:var(--gray-500);font-size:.82rem;padding:.4rem 0">Document</td><td style="font-size:.88rem"><?= htmlspecialchars($demande['type_nom']) ?></td></tr>
                <tr><td style="color:var(--gray-500);font-size:.82rem;padding:.4rem 0">Date soumission</td><td style="font-size:.88rem"><?= date('d/m/Y H:i', strtotime($demande['date_soumission'])) ?></td></tr>
                <tr><td style="color:var(--gray-500);font-size:.82rem;padding:.4rem 0">Délai estimé</td><td style="font-size:.88rem"><?= $demande['delai_traitement'] ?> jours ouvrables</td></tr>
                <?php if ($demande['agent_nom']): ?>
                <tr><td style="color:var(--gray-500);font-size:.82rem;padding:.4rem 0">Agent traitant</td><td style="font-size:.88rem"><?= htmlspecialchars($demande['agent_prenom'] . ' ' . $demande['agent_nom']) ?></td></tr>
                <?php endif; ?>
            </table>
        </div>
        <div class="card">
            <h3 style="color:var(--navy);font-size:.95rem;margin-bottom:1rem">Commentaire</h3>
            <p style="font-size:.88rem;color:var(--gray-500);line-height:1.65">
                <?= $demande['commentaire'] ? htmlspecialchars($demande['commentaire']) : 'Aucun commentaire.' ?>
            </p>
        </div>
    </div>

    <!-- Pièces jointes -->
    <div class="card" style="margin-bottom:1.5rem">
        <h3 style="color:var(--navy);font-size:.95rem;margin-bottom:1rem">Pièces jointes (<?= count($pieces) ?>)</h3>
        <?php if (empty($pieces)): ?>
            <p style="color:var(--gray-500);font-size:.88rem">Aucune pièce jointe.</p>
        <?php else: ?>
            <div style="display:flex;flex-wrap:wrap;gap:.8rem">
            <?php foreach ($pieces as $p): ?>
                <div style="background:var(--gray-100);border-radius:var(--radius);padding:.75rem 1rem;font-size:.82rem;display:flex;align-items:center;gap:.5rem">
                    📎 <?= htmlspecialchars($p['nom_original']) ?>
                    <span style="color:var(--gray-500)">(<?= round($p['taille']/1024) ?>KB)</span>
                </div>
            <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Actions agent -->
    <?php if (isAgent() && in_array($statut, ['soumise', 'en_cours'])): ?>
    <div class="card">
        <h3 style="color:var(--navy);font-size:.95rem;margin-bottom:1.2rem">Actions (Agent)</h3>
        <form method="POST" action="<?= SITE_URL ?>/pages/agent/traiter_demande.php" style="display:flex;flex-direction:column;gap:1rem">
            <input type="hidden" name="demande_id" value="<?= $id ?>">
            <div class="form-group">
                <label>Commentaire / Motif de rejet</label>
                <textarea name="commentaire" rows="2" placeholder="Commentaire ou motif en cas de rejet..."></textarea>
            </div>
            <div style="display:flex;gap:.8rem;flex-wrap:wrap">
                <?php if ($statut === 'soumise'): ?>
                <button type="submit" name="action" value="en_cours" class="btn btn-primary">⚙️ Prendre en charge</button>
                <?php endif; ?>
                <?php if ($statut === 'en_cours'): ?>
                <button type="submit" name="action" value="approuvee" class="btn btn-success">✅ Approuver</button>
                <?php endif; ?>
                <button type="submit" name="action" value="rejetee" class="btn btn-danger"
                    data-confirm="Confirmer le rejet de cette demande ?">❌ Rejeter</button>
            </div>
        </form>
    </div>
    <?php elseif (isAgent() && $statut === 'approuvee'): ?>
    <div class="card">
        <form method="POST" action="<?= SITE_URL ?>/pages/agent/traiter_demande.php">
            <input type="hidden" name="demande_id" value="<?= $id ?>">
            <input type="hidden" name="action" value="livree">
            <button type="submit" class="btn btn-primary">📦 Marquer comme livré</button>
        </form>
    </div>
    <?php endif; ?>

    <div style="margin-top:1.5rem">
        <?php if (isAgent()): ?>
            <a href="<?= SITE_URL ?>/pages/agent/demandes.php" class="btn btn-outline">← Retour aux demandes</a>
        <?php else: ?>
            <a href="<?= SITE_URL ?>/pages/citoyen/mes_demandes.php" class="btn btn-outline">← Mes demandes</a>
        <?php endif; ?>
    </div>
</div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
