<?php

class CarService
{
    private const ITEMS_PER_PAGE = 6;

    public function getAllCars(int $page = 1): array
    {
        $offset = ($page - 1) * self::ITEMS_PER_PAGE;
        $db = Database::getInstance()->getConnection();

        $stmt = $db->prepare('SELECT * FROM cars LIMIT :limit OFFSET :offset');
        $stmt->bindValue(':limit', self::ITEMS_PER_PAGE, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function getCarById(int $id): ?array
    {
        $car = Car::findById($id);
        return $car ?: null;
    }

    public function searchCars(array $filters, int $page = 1): array
    {
        $db = Database::getInstance()->getConnection();
        $query = 'SELECT * FROM cars WHERE 1=1';
        $params = [];

        if (!empty($filters['make'])) {
            $query .= ' AND make LIKE :make';
            $params['make'] = '%' . Validator::sanitize($filters['make']) . '%';
        }

        if (!empty($filters['model'])) {
            $query .= ' AND model LIKE :model';
            $params['model'] = '%' . Validator::sanitize($filters['model']) . '%';
        }

        if (!empty($filters['year_min'])) {
            $query .= ' AND year >= :year_min';
            $params['year_min'] = (int)$filters['year_min'];
        }

        if (!empty($filters['year_max'])) {
            $query .= ' AND year <= :year_max';
            $params['year_max'] = (int)$filters['year_max'];
        }

        if (!empty($filters['price_max'])) {
            $query .= ' AND price_per_day <= :price_max';
            $params['price_max'] = (float)$filters['price_max'];
        }

        $offset = ($page - 1) * self::ITEMS_PER_PAGE;
        $query .= ' LIMIT :limit OFFSET :offset';
        $params['limit'] = self::ITEMS_PER_PAGE;
        $params['offset'] = $offset;

        $stmt = $db->prepare($query);

        foreach ($params as $key => $value) {
            if ($key === 'limit' || $key === 'offset') {
                $stmt->bindValue(":$key", $value, PDO::PARAM_INT);
            } else {
                $stmt->bindValue(":$key", $value);
            }
        }

        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getTotalCars(array $filters = []): int
    {
        $db = Database::getInstance()->getConnection();
        $query = 'SELECT COUNT(*) FROM cars WHERE 1=1';
        $params = [];

        if (!empty($filters['make'])) {
            $query .= ' AND make LIKE :make';
            $params['make'] = '%' . Validator::sanitize($filters['make']) . '%';
        }

        if (!empty($filters['model'])) {
            $query .= ' AND model LIKE :model';
            $params['model'] = '%' . Validator::sanitize($filters['model']) . '%';
        }

        $stmt = $db->prepare($query);
        $stmt->execute($params);

        return (int)$stmt->fetchColumn();
    }

    public function getPaginationInfo(int $page = 1, array $filters = []): array
    {
        $total = $this->getTotalCars($filters);
        $totalPages = ceil($total / self::ITEMS_PER_PAGE);

        return [
            'current_page' => $page,
            'total_pages' => $totalPages,
            'total_items' => $total,
            'items_per_page' => self::ITEMS_PER_PAGE,
            'has_previous' => $page > 1,
            'has_next' => $page < $totalPages,
        ];
    }
}
