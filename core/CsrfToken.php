<?php

class CsrfToken
{
    private const TOKEN_NAME = '_csrf_token';
    private const TOKEN_FIELD = '_token';

    public static function generate(): string
    {
        if (!isset($_SESSION[self::TOKEN_NAME])) {
            $_SESSION[self::TOKEN_NAME] = bin2hex(random_bytes(32));
        }

        return $_SESSION[self::TOKEN_NAME];
    }

    public static function getFieldName(): string
    {
        return self::TOKEN_FIELD;
    }

    public static function verify(?string $token): bool
    {
        if ($token === null) {
            return false;
        }

        return hash_equals($_SESSION[self::TOKEN_NAME] ?? '', $token);
    }

    public static function renderInput(): string
    {
        $token = self::generate();
        return sprintf('<input type="hidden" name="%s" value="%s">', self::TOKEN_FIELD, htmlspecialchars($token, ENT_QUOTES, 'UTF-8'));
    }
}
