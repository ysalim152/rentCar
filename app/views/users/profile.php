<section class="profile-section">
    <h2>Mon profil</h2>
    <?php if (isset($user) && $user): ?>
        <p><strong>Nom :</strong> <?= htmlspecialchars($user['name'] ?? '') ?></p>
        <p><strong>E-mail :</strong> <?= htmlspecialchars($user['email'] ?? '') ?></p>
        <p><strong>Compte créé le :</strong> <?= htmlspecialchars($user['created_at'] ?? '') ?></p>
    <?php else: ?>
        <p>Utilisateur introuvable.</p>
    <?php endif; ?>
</section>
