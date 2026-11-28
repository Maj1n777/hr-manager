<?php

require_once __DIR__ . '/../Models/AppInfo.php';
require_once __DIR__ . '/../Models/Employee.php';
require_once __DIR__ . '/../Models/LeaveRequest.php';
require_once __DIR__ . '/../Models/Dashboard.php';
require_once __DIR__ . '/../Core/Auth.php';

class HomeController
{
    public function index(): void
    {
        $user = Auth::requireLogin();

        if ($user['role'] === 'admin') {
            header('Location: /?page=admin');
            exit;
        }

        if ($user['role'] === 'employee') {
            header('Location: /?page=employee');
            exit;
        }

        http_response_code(403);
        exit('Неизвестная роль пользователя');
    }

    public function admin(): void
    {
        $user = Auth::requireRole('admin');

        $model = new Dashboard();

        $summary = $model->getSummary();
        $departments = $model->getDepartmentStats();

        require __DIR__ . '/../Views/admin_dashboard.php';
    }

    public function employee(): void
    {
        $user = Auth::requireRole('employee');

        $employeeId = (int) $user['employee_id'];

        $employeeModel = new Employee();
        $employee = $employeeModel->getProfile($employeeId);

        if (!$employee) {
            http_response_code(404);
            exit('Информация о сотруднике не найдена');
        }

        $leaveModel = new LeaveRequest();
        $requests = $leaveModel->getByEmployee($employeeId);

        $stats = [
            'total' => count($requests),
            'pending' => 0,
            'approved' => 0,
            'rejected' => 0
        ];

        foreach ($requests as $request) {
            $status = $request['status'];

            if (isset($stats[$status])) {
                $stats[$status]++;
            }
        }

        require __DIR__ . '/../Views/employee_profile.php';
    }
}