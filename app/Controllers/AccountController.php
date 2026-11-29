<?php

require_once __DIR__ . '/../Core/Auth.php';
require_once __DIR__ . '/../Models/User.php';

class AccountController
{
    public function index(): void
    {
        Auth::requireRole('admin');

        $model = new User();

        $error = '';
        $success = $_SESSION['account_success'] ?? '';

        unset($_SESSION['account_success']);

        $employeeId = 0;
        $username = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $token = $_POST['csrf_token'] ?? '';

            if (!is_string($token) ||
                !hash_equals($_SESSION['csrf_token'], $token)) {

                http_response_code(403);
                exit('Недействительный запрос');
            }

            $employeeId = (int) filter_var(
                $_POST['employee_id'] ?? 0,
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 1]]
            );

            $username = is_string($_POST['username'] ?? null)
                ? trim($_POST['username'])
                : '';

            $password = is_string($_POST['password'] ?? null)
                ? $_POST['password']
                : '';

            if ($employeeId <= 0) {

                $error = 'Выберите сотрудника.';

            } elseif (!preg_match(
                '/^[a-zA-Z0-9_.-]{3,50}$/D',
                $username
            )) {

                $error = 'Логин должен содержать от 3 до 50 '
                    . 'латинских букв, цифр или символов _ . -';

            } elseif (
                mb_strlen($password, 'UTF-8') < 12
                || strlen($password) > 72
                || str_contains($password, "\0")
            ) {

                $error = 'Пароль должен содержать не менее '
                    . '12 символов и не более 72 байт.';

            } else {

                try {
                    $created = $model->createEmployeeAccount(
                        $employeeId,
                        $username,
                        $password
                    );

                    if ($created) {

                        $_SESSION['account_success'] =
                            'Учётная запись успешно создана.';

                        header('Location: /?page=accounts');
                        exit;
                    }

                    $error = 'Сотрудник не найден, находится '
                        . 'в архиве или уже имеет учётную запись.';

                } catch (PDOException $e) {

                    if ((string) $e->getCode() === '23000') {

                        $error = 'Такой логин уже используется '
                            . 'или сотрудник уже имеет учётную запись.';

                    } else {

                        error_log($e->getMessage());
                        $error = 'Ошибка создания учётной записи.';
                    }
                }
            }
        }

        $accounts = $model->getEmployeeAccounts();

        $availableEmployees = array_filter(
            $accounts,
            static fn(array $employee): bool =>
                (bool) $employee['is_active']
                && $employee['username'] === null
        );

        require __DIR__ . '/../Views/accounts.php';
    }
}