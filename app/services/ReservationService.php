<?php

class ReservationService
{
    public function createReservation(array $data): array
    {
        $validator = new Validator();

        $rules = [
            'car_id' => [
                'required' => true,
                'integer' => true,
            ],
            'start_date' => [
                'required' => true,
            ],
            'end_date' => [
                'required' => true,
            ],
        ];

        if (!$validator->validate($data, $rules)) {
            return ['success' => false, 'errors' => $validator->getErrors()];
        }

        $carId = (int)$data['car_id'];
        $car = Car::findById($carId);

        if (!$car) {
            return ['success' => false, 'errors' => ['car_id' => ['Voiture introuvable.']]];
        }

        $startDate = DateTime::createFromFormat('Y-m-d', $data['start_date']);
        $endDate = DateTime::createFromFormat('Y-m-d', $data['end_date']);

        if (!$startDate || !$endDate) {
            return ['success' => false, 'errors' => ['date' => ['Format de date invalide.']]];
        }

        if ($startDate >= $endDate) {
            return ['success' => false, 'errors' => ['end_date' => ['La date de fin doit être après la date de début.']]];
        }

        if ($startDate < new DateTime('today')) {
            return ['success' => false, 'errors' => ['start_date' => ['La date de début doit être dans le futur.']]];
        }

        if ($this->hasConflict($carId, $data['start_date'], $data['end_date'])) {
            return ['success' => false, 'errors' => ['general' => ['Cette voiture est déjà réservée pour ces dates.']]];
        }

        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) {
            return ['success' => false, 'errors' => ['general' => ['Vous devez être connecté pour réserver.']]];
        }

        $reservation = new Reservation();
        $success = $reservation->create([
            'user_id' => $userId,
            'car_id' => $carId,
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        if (!$success) {
            return ['success' => false, 'errors' => ['general' => ['Erreur lors de la création de la réservation.']]];
        }

        return ['success' => true, 'message' => 'Réservation créée avec succès.'];
    }

    public function hasConflict(int $carId, string $startDate, string $endDate): bool
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare('
            SELECT COUNT(*) FROM reservations
            WHERE car_id = :car_id
            AND (
                (start_date <= :start_date AND end_date > :start_date)
                OR (start_date < :end_date AND end_date >= :end_date)
                OR (start_date >= :start_date AND end_date <= :end_date)
            )
        ');

        $stmt->execute([
            ':car_id' => $carId,
            ':start_date' => $startDate,
            ':end_date' => $endDate,
        ]);

        return (int)$stmt->fetchColumn() > 0;
    }

    public function calculatePrice(int $carId, string $startDate, string $endDate): float
    {
        $car = Car::findById($carId);
        if (!$car) {
            return 0;
        }

        $start = new DateTime($startDate);
        $end = new DateTime($endDate);
        $days = $start->diff($end)->days;

        return $car['price_per_day'] * max($days, 1);
    }

    public function getUserReservations(int $userId): array
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare('
            SELECT r.*, c.make, c.model, c.year, c.price_per_day
            FROM reservations r
            JOIN cars c ON r.car_id = c.id
            WHERE r.user_id = :user_id
            ORDER BY r.start_date DESC
        ');

        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }

    public function cancelReservation(int $reservationId, int $userId): array
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare('SELECT * FROM reservations WHERE id = :id AND user_id = :user_id');
        $stmt->execute([':id' => $reservationId, ':user_id' => $userId]);
        $reservation = $stmt->fetch();

        if (!$reservation) {
            return ['success' => false, 'error' => 'Réservation introuvable.'];
        }

        $startDate = new DateTime($reservation['start_date']);
        if ($startDate <= new DateTime('today')) {
            return ['success' => false, 'error' => 'Vous ne pouvez pas annuler une réservation qui a commencé.'];
        }

        $stmt = $db->prepare('DELETE FROM reservations WHERE id = :id');
        $success = $stmt->execute([':id' => $reservationId]);

        if (!$success) {
            return ['success' => false, 'error' => 'Erreur lors de l\'annulation.'];
        }

        return ['success' => true, 'message' => 'Réservation annulée.'];
    }
}
