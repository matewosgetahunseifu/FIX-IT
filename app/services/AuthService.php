<?php
declare(strict_types=1);

final class AuthService
{
    /** Returns field errors. An existing email gives the same result as a new one. */
    public static function register(array $input): array
    {
        $v = new Validator($input);
        $data = [
            'first_name' => $v->text('first_name', 60),
            'last_name' => $v->text('last_name', 60),
            'email' => $v->email('email'),
            'phone' => $v->text('phone', 20, 0) ?: null,
            'category' => $v->oneOf('requester_category', ['student', 'lecturer', 'dormitory_proctor', 'other_staff']),
        ];
        $errors = $v->errors();
        $password = is_string($input['password'] ?? null) ? $input['password'] : '';
        // 72 bytes is the most that bcrypt reads.
        if (mb_strlen($password) < 12 || strlen($password) > 72) {
            $errors['password'] = 'Use 12 to 72 characters.';
        } elseif ($password !== ($input['password_confirmation'] ?? null)) {
            $errors['password_confirmation'] = 'The passwords do not match.';
        }
        if ($errors) {
            return $errors;
        }
        $data['hash'] = password_hash($password, PASSWORD_DEFAULT);
        try {
            User::createRequester($data);
        } catch (PDOException $e) {
            if (($e->errorInfo[1] ?? 0) !== 1062) {
                throw $e;
            }
        }
        return [];
    }

    public static function login(string $email, string $password): bool
    {
        $user = User::findByEmail($email);
        // Verify against a dummy hash too, so unknown emails take similar time.
        $ok = password_verify($password, $user['password_hash'] ?? '$2y$10$' . str_repeat('a', 53));
        if (!$ok || $user === null || $user['account_status'] !== 'active') {
            return false;
        }
        if ($user['role_name'] === 'requester' && $user['email_verified_at'] === null) {
            return false;
        }
        if ($user['role_name'] === 'technician' && !$user['has_tech_profile']) {
            return false;
        }
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['user_id'];
        $_SESSION['password_mark'] = hash('sha256', $user['password_hash']);
        unset($_SESSION['csrf']);
        User::touchLogin((int) $user['user_id']);
        return true;
    }
}