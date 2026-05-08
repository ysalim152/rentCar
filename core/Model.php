<?php

abstract class Model
{
    protected static string $table;
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public static function findAll(): array
    {
        $instance = new static();
        $statement = $instance->db->query('SELECT * FROM ' . static::$table);
        return $statement->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $instance = new static();
        $statement = $instance->db->prepare('SELECT * FROM ' . static::$table . ' WHERE id = :id');
        $statement->execute(['id' => $id]);
        $result = $statement->fetch();

        return $result ?: null;
    }

    public static function findOne(array $criteria): ?array
    {
        $instance = new static();
        $keys = array_keys($criteria);
        $where = implode(' AND ', array_map(function ($key) {
            return "$key = :$key";
        }, $keys));
        $statement = $instance->db->prepare('SELECT * FROM ' . static::$table . ' WHERE ' . $where . ' LIMIT 1');
        $statement->execute($criteria);
        $result = $statement->fetch();

        return $result ?: null;
    }

    public function create(array $attributes): bool
    {
        $columns = array_keys($attributes);
        $placeholders = array_map(function ($column) {
            return ":$column";
        }, $columns);
        $statement = $this->db->prepare('INSERT INTO ' . static::$table . ' (' . implode(', ', $columns) . ') VALUES (' . implode(', ', $placeholders) . ')');
        return $statement->execute($attributes);
    }
}
