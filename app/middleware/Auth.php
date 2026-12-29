<?php
declare(strict_types=1);

final class Auth
{
    /** Reloads the user from the database, so a suspension takes effect at once. */
    public static function user(): ?array
    {
        $id = $_SESSION['user_id'] ?? null;
        if (!is_int($id)) {
            return null;
        }
        $stmt = Database::connection()->prepare(
            'SELECT u.user_id, u.first_name, u.last_name, u.account_status, u.email_verified_at, u.password_hash, r.role_name
               FROM users u JOIN roles r ON r.role_id = u.role_id
              WHERE u.user_id = ?'
        );
        $stmt->execute([$id]);
        $user = $stmt->fetch();
        // A changed password ends every session that was opened with the old one.
        if (!$user || ($_SESSION['password_mark'] ?? '') !== hash('sha256', $user['password_hash'])) {
            return null;
        }
        unset($user['password_hash']);
        return $user;
    }

    /** 200 = allowed, 401 = must log in, 403 = not permitted. */
    public static function check(?array $user, array $roles): int
    {
        if ($user === null || $user['account_status'] !== 'active') {
            return 401;
        }
        // Requesters must also have a verified email.
        if ($user['role_name'] === 'requester' && $user['email_verified_at'] === null) {
            return 403;
        }
        return in_array($user['role_name'], $roles, true) ? 200 : 403;
    }

    /** Route middleware: Auth::role('administrator') */
    public static function role(string ...$roles): Closure
    {
        return function () use ($roles): bool {
            $status = self::check(self::user(), $roles);
            if ($status === 401) {
                unset($_SESSION['user_id']);
                $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
                header('Location: ' . $base . '/login.php', true, 303);
                return false;
            }
            if ($status === 403) {
                abort(403, 'You do not have permission to view this page.');
                return false;
            }
            header('Cache-Control: no-store');
            return true;
        };
    }
}