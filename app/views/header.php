<header class="header">
    <div class="logo">
        <div class="logo-icon">+</div>
        <h2>Gestion</h2>
    </div>

    <nav class="navbar">
        <a href="medicaments"
           class="<?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">
            Medicaments
        </a>

        <a href="clients"
           class="<?= basename($_SERVER['PHP_SELF']) == 'client.php' ? 'active' : '' ?>">
            Clients
        </a>

        <a href="commandes"
           class="<?= basename($_SERVER['PHP_SELF']) == 'commande.php' ? 'active' : '' ?>">
            Commandes
        </a>
    </nav>
</header>
