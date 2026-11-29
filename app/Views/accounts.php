<?php

$h = static fn($value): string =>
htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Учётные записи — HR Manager</title>

    <link rel="stylesheet" href="/css/style.css">
</head>

<body class="app-page">

<?php
$navRole = 'admin';
require __DIR__ . '/partials/sidebar.php';
?>

<main class="workspace">

    <h1>Управление учётными записями</h1>

    <p class="muted">
        Предоставление сотрудникам доступа к личному кабинету
    </p>

    <div class="form-container">

        <h2>Создание учётной записи</h2>

        <?php if ($error): ?>

            <p class="error"><?= $h($error) ?></p>

        <?php endif; ?>

        <?php if ($success): ?>

            <p class="success"><?= $h($success) ?></p>

        <?php endif; ?>

        <?php if ($availableEmployees): ?>

            <form method="post" action="/?page=accounts">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= $h($_SESSION['csrf_token']) ?>">

                <label for="employee_id">
                    Сотрудник
                </label>

                <select id="employee_id"
                        name="employee_id"
                        required>

                    <option value="">
                        Выберите сотрудника
                    </option>

                    <?php foreach ($availableEmployees as $employee): ?>

                        <option value="<?= $h($employee['id']) ?>"
                            <?= $employeeId === (int) $employee['id']
                                ? 'selected' : '' ?>>

                            <?= $h($employee['full_name']) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

                <div class="profile-grid">

                    <div>

                        <label for="username">
                            Логин
                        </label>

                        <input type="text"
                               id="username"
                               name="username"
                               minlength="3"
                               maxlength="50"
                               autocomplete="off"
                               value="<?= $h($username) ?>"
                               required>

                    </div>

                    <div>

                        <label for="password">
                            Первоначальный пароль
                        </label>

                        <input type="password"
                               id="password"
                               name="password"
                               minlength="12"
                               maxlength="72"
                               autocomplete="new-password"
                               required>

                    </div>

                </div>

                <p class="muted">
                    Пароль должен содержать не менее 12 символов.
                    После создания передайте данные сотруднику
                    безопасным способом.
                </p>

                <button type="submit">
                    Создать учётную запись
                </button>

            </form>

        <?php else: ?>

            <p class="muted">
                Все работающие сотрудники уже имеют
                учётные записи либо сотрудники отсутствуют.
            </p>

        <?php endif; ?>

    </div>

    <h2>Учётные записи сотрудников</h2>

    <p class="muted">

        Всего учётных записей:

        <strong>
            <?= count(array_filter(
                $accounts,
                static fn($item) => $item['username'] !== null
            )) ?>
        </strong>

    </p>

    <div class="table-scroll">

        <table>

            <thead>

            <tr>
                <th>ID сотрудника</th>
                <th>ФИО</th>
                <th>Подразделение</th>
                <th>Логин</th>
                <th>Доступ к системе</th>
                <th>Дата создания (UTC)</th>
            </tr>

            </thead>

            <tbody>

            <?php foreach ($accounts as $account): ?>

                <tr>

                    <td><?= $h($account['id']) ?></td>

                    <td>
                        <strong>
                            <?= $h($account['full_name']) ?>
                        </strong>
                    </td>

                    <td>
                        <?= $h($account['department_name']) ?>
                    </td>

                    <td>
                        <?= $h($account['username'] ?? '—') ?>
                    </td>

                    <td>

                        <?php if (!$account['is_active']): ?>

                            <span class="archived">
                                ● Заблокирован
                            </span>

                        <?php elseif ($account['username'] !== null): ?>

                            <span class="active">
                                ● Предоставлен
                            </span>

                        <?php else: ?>

                            <span class="muted">
                                Не предоставлен
                            </span>

                        <?php endif; ?>

                    </td>

                    <td>
                        <?= $h($account['created_at'] ?? '—') ?>
                    </td>

                </tr>

            <?php endforeach; ?>

            <?php if (!$accounts): ?>

                <tr>
                    <td colspan="6">
                        Сотрудники отсутствуют.
                    </td>
                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</main>

</body>
</html>