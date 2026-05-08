<?php

class User extends Model
{
    protected static string $table = 'users';

    public static function findByEmail(string $email): ?array
    {
        return self::findOne(['email' => $email]);
    }
}
