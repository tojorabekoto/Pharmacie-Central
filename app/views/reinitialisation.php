
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reinitialisation du mot de passe | Pharmcie Central</title>
    <link rel="stylesheet" href="/assets/css/auth.css">
</head>
<body>

<div class="auth-container">
    <div class="auth-card">

        <div class="logo">
            <span class="logo-icon">✚</span>
            <h2>Pharmcie Central</h2>
        </div>

        <div class="auth-header">
            <h1>Reinitialisation du mot de passe</h1>
            <p>Entrez votre adresse email pour recevoir un code de réinitialisation.</p>
        </div>

        <form action="/reinitialisation" method="POST">
            <div class="form-group">
                <label for="email">Adresse email</label>
                <input type="email" id="email" name="email" required>
            </div>

            <button type="submit" class="auth-button">
                Envoyer le lien de réinitialisation
            </button>
        </form>

        <div class="auth-footer">
            Vous n'avez pas de compte ?
            <a href="/register">Créer un compte</a>
        </div>

        <?php if (!empty($link)): ?>
            <a href="<?= htmlspecialchars($link, ENT_QUOTES, 'UTF-8') ?>">
                Lien de réinitialisation
            </a>
        <?php endif; ?>

    </div>

    <p class="copyright">© 2026 Pharmacie Central. Tous droits réservés.</p>
</div>

</body>
</html>
