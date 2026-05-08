<?php

class Database
{
    private static ?Database $instance = null;
    private PDO $pdo;

    private function __construct()
    {
        $config = require __DIR__ . '/../config/database.php';

        if ($config['driver'] === 'sqlite') {
            $dsn = sprintf('sqlite:%s', $config['name']);
        } else {
            $dsn = sprintf('%s:host=%s;dbname=%s;charset=utf8mb4', $config['driver'], $config['host'], $config['name']);
        }

        $this->pdo = new PDO($dsn, $config['user'], $config['pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);

        $this->initializeSchema();
    }

    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function getConnection(): PDO
    {
        return $this->pdo;
    }

    private function initializeSchema(): void
    {
        $queries = [
            'CREATE TABLE IF NOT EXISTS users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                email TEXT NOT NULL UNIQUE,
                password TEXT NOT NULL,
                created_at TEXT NOT NULL
            )',
            'CREATE TABLE IF NOT EXISTS cars (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                make TEXT NOT NULL,
                model TEXT NOT NULL,
                year INTEGER NOT NULL,
                price_per_day REAL NOT NULL,
                description TEXT,
                image TEXT
            )',
            'CREATE TABLE IF NOT EXISTS reservations (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NOT NULL,
                car_id INTEGER NOT NULL,
                start_date TEXT NOT NULL,
                end_date TEXT NOT NULL,
                created_at TEXT NOT NULL,
                FOREIGN KEY(user_id) REFERENCES users(id),
                FOREIGN KEY(car_id) REFERENCES cars(id)
            )',
        ];

        foreach ($queries as $query) {
            $this->pdo->exec($query);
        }

        $count = $this->pdo->query('SELECT COUNT(*) FROM cars')->fetchColumn();
        if ($count === '0') {
            $seed = [
                ['make' => 'Toyota', 'model' => 'Corolla', 'year' => 2023, 'price_per_day' => 45.00, 'description' => 'Economical and reliable sedan.', 'image' => 'assets/toyota_corolla.jpg'],
                ['make' => 'Ford', 'model' => 'Mustang', 'year' => 2022, 'price_per_day' => 90.00, 'description' => 'Sporty coupe for a memorable ride.', 'image' => 'assets/ford_mustang.jpg'],
                ['make' => 'Renault', 'model' => 'Clio', 'year' => 2024, 'price_per_day' => 55.00, 'description' => 'Compact city car with a modern interior.', 'image' => 'assets/renault_clio.jpg'],
            ];

            $statement = $this->pdo->prepare('INSERT INTO cars (make, model, year, price_per_day, description, image) VALUES (:make, :model, :year, :price_per_day, :description, :image)');

            foreach ($seed as $car) {
                $statement->execute($car);
            }
        }
    }
}
