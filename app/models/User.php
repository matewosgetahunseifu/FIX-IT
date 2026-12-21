<?php
declare(strict_types=1);

final class User
{
    public static function findByEmail(string $email): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT u.user_id, u.password_hash, u.account_status, u.email_verified_at, r.role_name,
                    EXISTS (SELECT 1 FROM technician_profiles t WHERE t.user_id = u.user_id) AS has_tech_profile
               FROM users u JOIN roles r ON r.role_id = u.role_id
              WHERE u.email = ?'
        );
        $stmt->execute([$email]);
        return $stmt->fetch() ?: null;
    }

    public static function createRequester(array $d): void
    {
        $db = Database::connection();
        $db->beginTransaction();
        try {
            $db->prepare(
                "INSERT INTO users (role_id, first_name, last_name, email, password_hash, phone)
                 SELECT role_id, ?, ?, ?, ?, ? FROM roles WHERE role_name = 'requester'"
            )->execute([$d['first_name'], $d['last_name'], $d['email'], $d['hash'], $d['phone']]);
            $db->prepare('INSERT INTO user_profiles (user_id, requester_category) VALUES (?, ?)')
               ->execute([$db->lastInsertId(), $d['category']]);
            $db->commit();
        } catch (Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }

    public static function touchLogin(int $id): void
    {
        Database::connection()->prepare('UPDATE users SET last_login_at = UTC_TIMESTAMP() WHERE user_id = ?')->execute([$id]);
    }
}