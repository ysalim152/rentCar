<section class="car-details">
    <div class="detail-container">
        <div class="detail-info">
            <h2><?= htmlspecialchars($car['make'] . ' ' . $car['model']) ?></h2>
            <p><strong>Année :</strong> <?= htmlspecialchars($car['year']) ?></p>
            <p><strong>Prix :</strong> <span class="price-highlight">€<?= number_format($car['price_per_day'] ?? 0, 2) ?></span> par jour</p>
            <p><strong>Description :</strong></p>
            <p><?= nl2br(htmlspecialchars($car['description'] ?? '')) ?></p>
        </div>

        <div class="detail-booking">
            <?php if (isset($_SESSION['user_id'])): ?>
                <form method="post" action="/reservations/create" class="booking-form">
                    <?= CsrfToken::renderInput() ?>
                    <input type="hidden" name="car_id" value="<?= (int)$car['id'] ?>">

                    <h3>Réserver cette voiture</h3>

                    <label for="start_date">Date de début *</label>
                    <input type="date" id="start_date" name="start_date" required min="<?= date('Y-m-d') ?>">

                    <label for="end_date">Date de fin *</label>
                    <input type="date" id="end_date" name="end_date" required min="<?= date('Y-m-d', strtotime('+1 day')) ?>">

                    <button type="submit" class="btn-reserve">Réserver maintenant</button>
                </form>
            <?php else: ?>
                <div class="booking-message">
                    <p>Veuillez vous <a href="/login">connecter</a> pour réserver cette voiture.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <p><a class="button" href="/">← Retour à la liste</a></p>
</section>
