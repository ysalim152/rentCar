<section class="car-details">
    <h2><?= htmlspecialchars($car['make'] . ' ' . $car['model']) ?></h2>
    <p><strong>Année :</strong> <?= htmlspecialchars($car['year']) ?></p>
    <p><strong>Prix :</strong> €<?= number_format($car['price_per_day'], 2) ?> par jour</p>
    <p><?= nl2br(htmlspecialchars($car['description'])) ?></p>
    <p><a class="button" href="/">Retour à la liste</a></p>
</section>
