<?php

return [
    'driver' => getenv('DB_DRIVER') ?: 'sqlite',
    'host' => getenv('DB_HOST') ?: '127.0.0.1',
    'name' => getenv('DB_DATABASE') ?: __DIR__ . '/../storage/database.sqlite',
    'user' => getenv('DB_USERNAME') ?: 'root',
    'pass' => getenv('DB_PASSWORD') ?: '',
];
