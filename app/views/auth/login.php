<section class="auth-form">
    <h2>Connexion</h2>
    <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="post" action="/login">
        <?= CsrfToken::renderInput() ?>

        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        <?php if (isset($errors['email']) && !empty($errors['email'])): ?>
            <span class="error-text"><?= htmlspecialchars($errors['email'][0]) ?></span>
        <?php endif; ?>

        <label for="password">Mot de passe</label>
        <input type="password" id="password" name="password" required>
        <?php if (isset($errors['password']) && !empty($errors['password'])): ?>
            <span class="error-text"><?= htmlspecialchars($errors['password'][0]) ?></span>
        <?php endif; ?>

        <button type="submit">Se connecter</button>
    </form>
    <p>Pas encore inscrit ? <a href="/register">Créer un compte</a></p>
</section>
