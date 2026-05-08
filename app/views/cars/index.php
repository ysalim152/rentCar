<section class="car-list">
    <h2>Nos voitures disponibles</h2>
    <div class="grid">
        <?php foreach ($cars as $car): ?>
            <article class="car-card">
                <h3><?= htmlspecialchars($car['make'] . ' ' . $car['model']) ?></h3>
                <p><?= htmlspecialchars($car['year']) ?></p>
                <p><?= htmlspecialchars($car['description']) ?></p>
                <p class="price">€<?= number_format($car['price_per_day'], 2) ?> / jour</p>
                <a class="button" href="/car?id=<?= $car['id'] ?>">Voir les détails</a>
            </article>
        <?php endforeach; ?>
    </div>
</section>
