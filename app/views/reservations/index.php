<section class="reservations-section">
    <h2>Mes réservations</h2>

    <?php if (empty($reservations ?? [])): ?>
        <p class="no-reservations">Vous n'avez aucune réservation pour le moment.</p>
        <p><a href="/" class="button">Consulter nos voitures</a></p>
    <?php else: ?>
        <div class="reservations-table">
            <table>
                <thead>
                    <tr>
                        <th>Voiture</th>
                        <th>Date début</th>
                        <th>Date fin</th>
                        <th>Prix/jour</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reservations as $reservation): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars(($reservation['make'] ?? '') . ' ' . ($reservation['model'] ?? '')) ?></strong>
                                <span class="year">(<?= htmlspecialchars($reservation['year'] ?? '') ?>)</span>
                            </td>
                            <td><?= htmlspecialchars(date('d/m/Y', strtotime($reservation['start_date'] ?? 'now'))) ?></td>
                            <td><?= htmlspecialchars(date('d/m/Y', strtotime($reservation['end_date'] ?? 'now'))) ?></td>
                            <td>€<?= number_format($reservation['price_per_day'] ?? 0, 2) ?></td>
                            <td>
                                <?php 
                                    $startDate = DateTime::createFromFormat('Y-m-d', $reservation['start_date'] ?? '');
                                    $today = new DateTime('today');
                                    $canCancel = $startDate && $startDate > $today;
                                ?>
                                <?php if ($canCancel): ?>
                                    <form method="post" action="/reservations/cancel" style="display: inline;">
                                        <?= CsrfToken::renderInput() ?>
                                        <input type="hidden" name="reservation_id" value="<?= (int)$reservation['id'] ?>">
                                        <button type="submit" class="btn-cancel" onclick="return confirm('Êtes-vous sûr ?')">Annuler</button>
                                    </form>
                                <?php else: ?>
                                    <span class="past">Réservation terminée</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
