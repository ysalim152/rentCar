<section class="car-list">
    <h2>Nos voitures disponibles</h2>

    <div class="search-filters">
        <form method="get" class="filter-form">
            <input type="text" name="make" placeholder="Marque" value="<?= htmlspecialchars($filters['make'] ?? '') ?>">
            <input type="text" name="model" placeholder="Modèle" value="<?= htmlspecialchars($filters['model'] ?? '') ?>">
            <input type="number" name="year_min" placeholder="Année min" value="<?= htmlspecialchars($filters['year_min'] ?? '') ?>">
            <input type="number" name="year_max" placeholder="Année max" value="<?= htmlspecialchars($filters['year_max'] ?? '') ?>">
            <input type="number" name="price_max" placeholder="Prix max/jour" value="<?= htmlspecialchars($filters['price_max'] ?? '') ?>" step="0.01">
            <button type="submit">Rechercher</button>
            <a href="/" class="button-link">Réinitialiser</a>
        </form>
    </div>

    <p class="results-count">Résultats : <?= $pagination['total_items'] ?> voiture(s)</p>

    <div class="grid">
        <?php foreach ($cars as $car): ?>
            <article class="car-card">
                <h3><?= htmlspecialchars($car['make'] . ' ' . $car['model']) ?></h3>
                <p class="year"><?= htmlspecialchars($car['year']) ?></p>
                <p class="description"><?= htmlspecialchars($car['description']) ?></p>
                <p class="price">€<?= number_format($car['price_per_day'], 2) ?> / jour</p>
                <a class="button" href="/car?id=<?= $car['id'] ?>">Voir les détails</a>
            </article>
        <?php endforeach; ?>
    </div>

    <?php if ($pagination['total_pages'] > 1): ?>
        <div class="pagination">
            <?php if ($pagination['has_previous']): ?>
                <a href="?page=<?= $pagination['current_page'] - 1 ?>" class="btn">← Précédent</a>
            <?php endif; ?>

            <span class="page-info">Page <?= $pagination['current_page'] ?> / <?= $pagination['total_pages'] ?></span>

            <?php if ($pagination['has_next']): ?>
                <a href="?page=<?= $pagination['current_page'] + 1 ?>" class="btn">Suivant →</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</section>
