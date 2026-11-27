<?php

class Csrf
{
    public static function token(): string
    {
        if (!Session::has('csrf_token')) {
            $token = bin2hex(random_bytes(32));

            Session::set('csrf_token', $token);
        }

        return Session::get('csrf_token');
    }

    public static function validate(mixed $token): bool
    {
        $storedToken = Session::get('csrf_token');

        return is_string($token)
            && is_string($storedToken)
            && hash_equals($storedToken, $token);
    }

    public static function verify(mixed $token): void
    {
        if (!self::validate($token)) {
            http_response_code(403);

            exit('Недействительный CSRF-токен');
        }
    }
}