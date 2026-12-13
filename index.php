<?php
require_once __DIR__ . '/config.php';

// Quelques statistiques
$db = getDB();
$totalDemandes = $db->query("SELECT COUNT(*) FROM demandes")->fetchColumn();
$demandeLivrees = $db->query("SELECT COUNT(*) FROM demandes WHERE statut='livree'")->fetchColumn();
$totalUsers = $db->query("SELECT COUNT(*) FROM utilisateurs WHERE role='citoyen'")->fetchColumn();
$typesDoc = $db->query("SELECT * FROM types_documents WHERE actif=1")->fetchAll();

$pageTitle = "Accueil";
include __DIR__ . '/includes/header.php';
?>

<!-- HERO -->
<section class="hero">
    <div class="hero-tag">🇬🇳 République de Guinée &nbsp;·&nbsp; Conakry</div>
    <h1>Vos démarches administratives,<br><span>simplifiées et en ligne</span></h1>
    <p>DigiDocs vous permet de soumettre, suivre et recevoir vos documents officiels sans vous déplacer — 24h/24, 7j/7.</p>
    <div class="hero-cta">
        <a href="<?= SITE_URL ?>/pages/auth/register.php" class="btn btn-primary">Créer mon compte →</a>
        <a href="<?= SITE_URL ?>/pages/auth/login.php" class="btn btn-outline">Se connecter</a>
    </div>
</section>

<!-- STATS -->
<section class="section section-alt">
    <div class="section-inner">
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?= number_format($totalDemandes) ?></div>
                <div class="stat-label">Demandes soumises</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= number_format($demandeLivrees) ?></div>
                <div class="stat-label">Documents délivrés</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= number_format($totalUsers) ?></div>
                <div class="stat-label">Citoyens inscrits</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= count($typesDoc) ?></div>
                <div class="stat-label">Types de documents</div>
            </div>
        </div>
    </div>
</section>

<!-- COMMENT ÇA MARCHE -->
<section class="section">
    <div class="section-inner">
        <h2 class="section-title">Comment ça marche ?</h2>
        <p class="section-subtitle">En 3 étapes simples, obtenez vos documents officiels.</p>
        <div class="cards-grid">
            <div class="card">
                <div class="card-icon">📝</div>
                <h3>1. Créez votre compte</h3>
                <p>Inscrivez-vous en quelques minutes et accédez à votre espace citoyen personnel et sécurisé.</p>
            </div>
            <div class="card">
                <div class="card-icon">📤</div>
                <h3>2. Soumettez votre demande</h3>
                <p>Choisissez votre document, remplissez le formulaire et téléversez les pièces justificatives requises.</p>
            </div>
            <div class="card">
                <div class="card-icon">📦</div>
                <h3>3. Suivez et recevez</h3>
                <p>Suivez l'avancement de votre dossier en temps réel et téléchargez votre document une fois prêt.</p>
            </div>
        </div>
    </div>
</section>

<!-- DOCUMENTS DISPONIBLES -->
<section class="section section-alt">
    <div class="section-inner">
        <h2 class="section-title">Documents disponibles</h2>
        <p class="section-subtitle">Tous vos documents administratifs essentiels, disponibles en ligne.</p>
        <div class="doc-grid">
            <?php
            $icons = ['📄','🏠','⚖️','💒','🛂','🪪'];
            foreach ($typesDoc as $i => $doc): ?>
            <div class="card" style="text-align:center;">
                <div class="doc-card-icon"><?= $icons[$i % count($icons)] ?></div>
                <h4 style="margin-bottom:.4rem;color:var(--navy);font-size:1rem"><?= htmlspecialchars($doc['nom']) ?></h4>
                <p style="font-size:.82rem;color:var(--gray-500)"><?= htmlspecialchars($doc['description']) ?></p>
                <div class="doc-delay">⏱ ~<?= $doc['delai_traitement'] ?> jours ouvrables</div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA FINAL -->
<section class="section" style="background: var(--navy); color: white; text-align: center;">
    <div class="section-inner">
        <h2 style="font-size:2rem;margin-bottom:1rem;color:var(--white)">Prêt à commencer ?</h2>
        <p style="color:var(--gray-300);margin-bottom:2rem;max-width:500px;margin-left:auto;margin-right:auto">Rejoignez les milliers de citoyens qui font déjà leurs démarches administratives en ligne.</p>
        <a href="<?= SITE_URL ?>/pages/auth/register.php" class="btn btn-primary">Créer mon compte gratuitement</a>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
