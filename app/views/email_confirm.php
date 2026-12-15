<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Confirmation de l’adresse e-mail | Pharmacie Central</title>
    <link rel="stylesheet" href="/assets/css/auth.css">
</head>
<body>
<main class="auth-container">
    <div class="auth-card">
        <h1>Confirmation de l’adresse e-mail</h1>
        <?php if ($token !== ''): ?>
            <form action="/verifier-email" method="post">
                <input type="hidden" name="token" value="<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>">
                <button class="auth-button" type="submit">Confirmer mon adresse e-mail</button>
            </form>
        <?php elseif (!empty($confirmed)): ?>
            <p role="status">Votre adresse e-mail est confirmée.</p>
        <?php else: ?>
            <p role="status">Ce lien est invalide, expiré ou déjà utilisé, ou l’adresse est indisponible. Vous pouvez demander un nouveau lien depuis votre compte.</p>
        <?php endif; ?>
        <div class="auth-footer"><a href="/compte/email">Accéder à mon compte</a></div>
    </div>
</main>
</body>
</html>
