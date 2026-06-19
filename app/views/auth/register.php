<section class="auth-form">
    <h2>Inscription</h2>
    <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="post" action="/register">
        <?= CsrfToken::renderInput() ?>

        <label for="name">Nom</label>
        <input type="text" id="name" name="name" required value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
        <?php if (isset($errors['name']) && !empty($errors['name'])): ?>
            <span class="error-text"><?= htmlspecialchars($errors['name'][0]) ?></span>
        <?php endif; ?>

        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        <?php if (isset($errors['email']) && !empty($errors['email'])): ?>
            <span class="error-text"><?= htmlspecialchars($errors['email'][0]) ?></span>
        <?php endif; ?>

        <label for="password">Mot de passe (minimum 8 caractères)</label>
        <input type="password" id="password" name="password" required minlength="8">
        <?php if (isset($errors['password']) && !empty($errors['password'])): ?>
            <span class="error-text"><?= htmlspecialchars($errors['password'][0]) ?></span>
        <?php endif; ?>

        <label for="confirm_password">Confirmer le mot de passe</label>
        <input type="password" id="confirm_password" name="confirm_password" required minlength="8">
        <?php if (isset($errors['confirm_password']) && !empty($errors['confirm_password'])): ?>
            <span class="error-text"><?= htmlspecialchars($errors['confirm_password'][0]) ?></span>
        <?php endif; ?>

        <button type="submit">S'inscrire</button>
    </form>
    <p>Déjà un compte ? <a href="/login">Se connecter</a></p>
</section>
