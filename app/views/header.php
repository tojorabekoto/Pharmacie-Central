<?php
$activeSection = $activeSection ?? match (basename($_SERVER['PHP_SELF'])) {
    'index.php' => 'medicaments',
    'client.php' => 'clients',
    'commande.php' => 'commandes',
    default => '',
};
?>

<?php if (isset($_SESSION['user'])): ?>

    <div class="user-info">
        <span>Connecté en tant que</span>
        <strong>
            <?= htmlspecialchars(
                $_SESSION['user']['nom'] . ' ' .
                $_SESSION['user']['prenom'] . ' (' .
                $_SESSION['user']['email'] . ')',
                ENT_QUOTES,
                'UTF-8'
            ) ?>
        </strong>
        <a href="/compte/email">Mon adresse e-mail</a>
        <a href="/logout" class="logout-link">Déconnexion</a>
    </div>

<?php else: ?>

    <a href="/login">
    <div class="user-info guest">
        Vous n'êtes pas connecté.
    </div>
    </a>

<?php endif; ?>

<header class="header">
    <div class="logo">
        <div class="logo-icon">+</div>
        <h2>Gestion</h2>
    </div>

    <nav class="navbar">
        <a href="/medicaments"
           class="<?= $activeSection === 'medicaments' ? 'active' : '' ?>">
            Medicaments
        </a>

        <a href="/clients"
           class="<?= $activeSection === 'clients' ? 'active' : '' ?>">
            Clients
        </a>

        <a href="/commandes"
           class="<?= $activeSection === 'commandes' ? 'active' : '' ?>">
            Commandes
        </a>
    </nav>
</header>
