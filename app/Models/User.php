<?php

require_once __DIR__ . '/../Core/Database.php';

class User
{
    public function findByUsername(string $username): ?array
    {
        $db = Database::getConnection();

        $stmt = $db->prepare(
            "SELECT u.* FROM users u
             LEFT JOIN employees e ON u.employee_id = e.id
             WHERE u.username = :username
             AND (u.role = 'admin' OR e.is_active = 1)"
        );

        $stmt->execute(['username' => $username]);

        return $stmt->fetch() ?: null;
    }

    public function findById(int $id): ?array
    {
        $db = Database::getConnection();

        $stmt = $db->prepare(
            "SELECT u.* FROM users u
             LEFT JOIN employees e ON u.employee_id = e.id
             WHERE u.id = :id
             AND (u.role = 'admin' OR e.is_active = 1)"
        );

        $stmt->execute(['id' => $id]);

        return $stmt->fetch() ?: null;
    }

    public function getEmployeeAccounts(): array
    {
        $db = Database::getConnection();

        return $db->query(
            "SELECT e.id,
                    e.full_name,
                    e.is_active,
                    d.name AS department_name,
                    u.username,
                    u.created_at
             FROM employees e
             JOIN departments d ON e.department_id = d.id
             LEFT JOIN users u ON u.employee_id = e.id
             ORDER BY e.full_name"
        )->fetchAll();
    }

    public function createEmployeeAccount(
        int $employeeId,
        string $username,
        string $password
    ): bool {
        $db = Database::getConnection();

        $stmt = $db->prepare(
            "INSERT INTO users
                (employee_id, username, password_hash, role)
             SELECT e.id, :username, :password_hash, 'employee'
             FROM employees e
             WHERE e.id = :employee_id
               AND e.is_active = 1
               AND NOT EXISTS (
                   SELECT 1 FROM users u
                   WHERE u.employee_id = e.id
               )"
        );

        $stmt->execute([
            'employee_id' => $employeeId,
            'username' => $username,
            'password_hash' => password_hash(
                $password,
                PASSWORD_DEFAULT
            )
        ]);

        return $stmt->rowCount() === 1;
    }

    public function changePassword(
        int $id,
        string $currentHash,
        string $newPassword
    ): bool {
        $db = Database::getConnection();

        $stmt = $db->prepare(
            "UPDATE users
             SET password_hash = :new_hash
             WHERE id = :id
             AND password_hash = :current_hash
             AND (
                 role = 'admin'
                 OR EXISTS (
                     SELECT 1 FROM employees e
                     WHERE e.id = users.employee_id
                     AND e.is_active = 1
                 )
             )"
        );

        $stmt->execute([
            'id' => $id,
            'current_hash' => $currentHash,
            'new_hash' => password_hash(
                $newPassword,
                PASSWORD_DEFAULT
            )
        ]);

        return $stmt->rowCount() === 1;
    }
}