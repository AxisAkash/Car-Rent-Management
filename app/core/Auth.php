<?php
class Auth
{
    public static function check(): bool
    {
        return Session::has('user_id');
    }

    public static function id(): ?int
    {
        return Session::get('user_id');
    }

    public static function name(): ?string
    {
        return Session::get('name');
    }

    public static function role(): ?string
    {
        return Session::get('role');
    }

    public static function isAdmin(): bool
    {
        return self::role() === 'admin';
    }

    public static function isMember(): bool
    {
        return self::role() === 'member';
    }

    public static function login(array $user, bool $remember = false): void
    {
        session_regenerate_id(true);
        Session::set('user_id', (int)$user['id']);
        Session::set('name', $user['name']);
        Session::set('role', $user['role']);

        if ($remember) {
            $plainToken = bin2hex(random_bytes(32));
            (new User())->storeRememberToken((int)$user['id'], hash('sha256', $plainToken));
            setcookie('remember_token', $plainToken, [
                'expires' => time() + (86400 * 30),
                'path' => '/',
                'httponly' => true,
                'samesite' => 'Lax',
                'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
            ]);
        }
    }

    public static function attemptRememberLogin(): void
    {
        if (self::check() || empty($_COOKIE['remember_token'])) {
            return;
        }
        $hash = hash('sha256', $_COOKIE['remember_token']);
        $user = (new User())->findByRememberHash($hash);
        if ($user) {
            self::login($user, false);
        }
    }

    public static function logout(): void
    {
        if (!empty($_COOKIE['remember_token'])) {
            (new User())->deleteRememberToken(hash('sha256', $_COOKIE['remember_token']));
            setcookie('remember_token', '', [
                'expires' => time() - 3600,
                'path' => '/',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }
        Session::destroy();
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            Session::flash('error', 'Please login first.');
            redirect('/login');
        }
    }

    public static function requireRole(string $role): void
    {
        self::requireLogin();
        if (self::role() !== $role) {
            Session::flash('error', 'You are not allowed to access that page.');
            redirect('/');
        }
    }
}
