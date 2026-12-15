<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mon adresse e-mail | Pharmacie Central</title>
    <link rel="stylesheet" href="/assets/css/auth.css">
</head>
<body>
<main class="auth-container">
    <div class="auth-card">
        <h1>Mon adresse e-mail</h1>
        <p>Adresse actuelle&nbsp;: <strong><?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></strong></p>
        <?php if ($user['email_verified_at'] === null): ?>
            <p>Confirmez votre adresse pour accéder aux commandes, aux fiches clients et aux fonctions de gestion autorisées par votre rôle.</p>
        <?php else: ?>
            <p>Votre adresse actuelle est vérifiée.</p>
        <?php endif; ?>
        <?php if ($user['pending_email'] !== null): ?>
            <p>Adresse en attente de confirmation&nbsp;: <strong><?= htmlspecialchars($user['pending_email'], ENT_QUOTES, 'UTF-8') ?></strong></p>
        <?php endif; ?>
        <?php if ($notice !== ''): ?>
            <p role="status"><?= htmlspecialchars($notice, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <?php if ($user['email_verified_at'] === null || $user['pending_email'] !== null): ?>
            <form action="/compte/email/renvoyer" method="post">
                <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">
                <button class="auth-button" type="submit">Renvoyer le lien de confirmation</button>
            </form>
        <?php endif; ?>

        <h2>Changer d’adresse</h2>
        <p>Votre adresse actuelle reste active jusqu’à la confirmation de la nouvelle.</p>
        <form action="/compte/email/changer" method="post">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">
            <div class="form-group">
                <label for="email">Nouvelle adresse e-mail</label>
                <input type="email" id="email" name="email" autocomplete="email" required>
            </div>
            <div class="form-group">
                <label for="password">Mot de passe actuel</label>
                <input type="password" id="password" name="password" autocomplete="current-password" required>
            </div>
            <button class="auth-button" type="submit">Envoyer un lien à la nouvelle adresse</button>
        </form>

        <div class="auth-footer"><a href="/">Catalogue</a> · <a href="/logout">Déconnexion</a></div>
    </div>
</main>
</body>
</html>
