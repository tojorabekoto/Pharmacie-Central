<?php
$activeSection = $activeSection ?? match (basename($_SERVER['PHP_SELF'])) {
    'index.php' => 'medicaments',
    'client.php' => 'clients',
    'commande.php' => 'commandes',
    default => '',
};
?>
<header class="header">
    <div class="logo">
        <div class="logo-icon">+</div>
        <h2>Gestion</h2>
    </div>

    <nav class="navbar">
        <a href="medicaments"
           class="<?= $activeSection === 'medicaments' ? 'active' : '' ?>">
            Medicaments
        </a>

        <a href="clients"
           class="<?= $activeSection === 'clients' ? 'active' : '' ?>">
            Clients
        </a>

        <a href="commandes"
           class="<?= $activeSection === 'commandes' ? 'active' : '' ?>">
            Commandes
        </a>
    </nav>
</header>
