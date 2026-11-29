<?php

require_once __DIR__ . '/../Core/Auth.php';
require_once __DIR__ . '/../Models/User.php';

class PasswordController
{
    public function index(): void
    {
        $user = Auth::requireLogin();

        $error = '';
        $success = $_SESSION['password_success'] ?? '';

        unset($_SESSION['password_success']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $token = $_POST['csrf_token'] ?? '';

            if (!is_string($token)
                || !isset($_SESSION['csrf_token'])
                || !hash_equals($_SESSION['csrf_token'], $token)) {

                http_response_code(403);
                exit('Недействительный запрос');
            }

            $currentPassword = $this->field(
                'current_password'
            );

            $newPassword = $this->field(
                'new_password'
            );

            $confirmPassword = $this->field(
                'confirm_password'
            );

            if (!password_verify(
                $currentPassword,
                $user['password_hash']
            )) {

                $error = 'Текущий пароль указан неверно.';

            } elseif (
                mb_strlen($newPassword, 'UTF-8') < 12
                || strlen($newPassword) > 72
                || str_contains($newPassword, "\0")
            ) {

                $error = 'Новый пароль должен содержать '
                    . 'не менее 12 символов и не более 72 байт.';

            } elseif ($newPassword !== $confirmPassword) {

                $error = 'Новые пароли не совпадают.';

            } elseif (password_verify(
                $newPassword,
                $user['password_hash']
            )) {

                $error = 'Новый пароль должен отличаться '
                    . 'от текущего.';

            } else {

                try {

                    $model = new User();

                    $changed = $model->changePassword(
                        (int) $user['id'],
                        $user['password_hash'],
                        $newPassword
                    );

                    if ($changed) {

                        session_regenerate_id(true);

                        $_SESSION['csrf_token'] =
                            bin2hex(random_bytes(32));

                        $_SESSION['password_success'] =
                            'Пароль успешно изменён.';

                        header('Location: /?page=password');
                        exit;
                    }

                    $error = 'Не удалось изменить пароль. '
                        . 'Повторите попытку.';

                } catch (PDOException $e) {

                    error_log($e->getMessage());

                    $error = 'Ошибка сохранения пароля.';
                }
            }
        }

        require __DIR__ . '/../Views/password.php';
    }

    private function field(string $name): string
    {
        $value = $_POST[$name] ?? '';

        return is_string($value) ? $value : '';
    }
}