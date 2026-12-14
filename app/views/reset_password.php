<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nouveau mot de passe</title>
    <link rel="stylesheet" href="/assets/css/auth.css">
</head>
<body>
<div class="auth-container">
    <div class="auth-card">
        <h1>Choisir un nouveau mot de passe</h1>

        <?php if (!empty($error)): ?>
            <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <?php if (!empty($token)): ?>
            <form action="/reset-password" method="POST">
                <input type="hidden" name="token"
                       value="<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>">

                <label for="password">Nouveau mot de passe</label>
                <input id="password" type="password" name="password"
                       minlength="4" required>

                <label for="confirm_password">Confirmer le mot de passe</label>
                <input id="confirm_password" type="password"
                       name="confirm_password" minlength="4" required>

                <button type="submit" class="auth-button">Modifier le mot de passe</button>
            </form>
        <?php endif; ?>
    </div>
</div>
</body>
</html>