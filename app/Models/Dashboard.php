<?php

require_once __DIR__ . '/../Core/Database.php';

class Dashboard
{
    public function getSummary(): array
    {
        $db = Database::getConnection();

        return $db->query(
            "SELECT
                (SELECT COUNT(*) FROM employees)
                    AS total_employees,

                (SELECT COUNT(*) FROM employees
                 WHERE is_active = 1)
                    AS active_employees,

                (SELECT COUNT(*) FROM employees
                 WHERE is_active = 0)
                    AS archived_employees,

                (SELECT COUNT(*) FROM departments)
                    AS total_departments,

                (SELECT COUNT(*) FROM positions)
                    AS total_positions,

                (SELECT COUNT(*) FROM leave_requests)
                    AS total_leaves,

                (SELECT COUNT(*) FROM leave_requests
                 WHERE status = 'pending')
                    AS pending_leaves,

                (SELECT COUNT(*) FROM leave_requests
                 WHERE status = 'approved')
                    AS approved_leaves,

                (SELECT COUNT(*) FROM leave_requests
                 WHERE status = 'rejected')
                    AS rejected_leaves"
        )->fetch();
    }

    public function getDepartmentStats(): array
    {
        $db = Database::getConnection();

        return $db->query(
            "SELECT
                d.id,
                d.name,
                COUNT(e.id) AS employee_count
             FROM departments d
             LEFT JOIN employees e
                 ON d.id = e.department_id
                 AND e.is_active = 1
             GROUP BY d.id, d.name
             ORDER BY employee_count DESC, d.name"
        )->fetchAll();
    }
}