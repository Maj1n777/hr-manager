<?php

$h = static fn($value): string =>
htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');

$form = $editing ?? [];
$isEditing = !empty($form['id']);

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Сотрудники — HR Manager</title>

    <link rel="stylesheet" href="/css/style.css">
</head>

<body class="app-page">

<?php
$navRole = 'admin';
require __DIR__ . '/partials/sidebar.php';
?>

<main class="workspace">

    <h1>Управление сотрудниками</h1>

    <p class="muted">
        Ведение кадровых записей сотрудников предприятия
    </p>

    <div class="form-container">

        <h2>
            <?= $isEditing
                    ? 'Редактирование сотрудника'
                    : 'Добавление сотрудника' ?>
        </h2>

        <?php if ($error): ?>

            <p class="error"><?= $h($error) ?></p>

        <?php endif; ?>

        <form method="post" action="<?= $h($listUrl) ?>">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= $h($_SESSION['csrf_token']) ?>">

            <input type="hidden"
                   name="action"
                   value="save">

            <input type="hidden"
                   name="id"
                   value="<?= $h($form['id'] ?? 0) ?>">

            <div class="profile-grid">

                <div>

                    <label for="full_name">ФИО</label>

                    <input id="full_name"
                           name="full_name"
                           value="<?= $h($form['full_name'] ?? '') ?>"
                           required>

                </div>

                <div>

                    <label for="email">
                        Электронная почта
                    </label>

                    <input type="email"
                           id="email"
                           name="email"
                           value="<?= $h($form['email'] ?? '') ?>"
                           required>

                </div>

                <div>

                    <label for="phone">Телефон</label>

                    <input type="tel"
                           id="phone"
                           name="phone"
                           value="<?= $h($form['phone'] ?? '') ?>">

                </div>

                <div>

                    <label for="hire_date">
                        Дата приёма на работу
                    </label>

                    <input type="date"
                           id="hire_date"
                           name="hire_date"
                           value="<?= $h($form['hire_date'] ?? '') ?>"
                           required>

                </div>

                <div>

                    <label for="department_id">
                        Подразделение
                    </label>

                    <select id="department_id"
                            name="department_id"
                            required>

                        <option value="">
                            Выберите подразделение
                        </option>

                        <?php foreach ($departments as $department): ?>

                            <option value="<?= $h($department['id']) ?>"
                                    <?= (int) ($form['department_id'] ?? 0)
                                    === (int) $department['id']
                                            ? 'selected' : '' ?>>

                                <?= $h($department['name']) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <div>

                    <label for="position_id">
                        Должность
                    </label>

                    <select id="position_id"
                            name="position_id"
                            required>

                        <option value="">
                            Выберите должность
                        </option>

                        <?php foreach ($positions as $position): ?>

                            <option value="<?= $h($position['id']) ?>"
                                    <?= (int) ($form['position_id'] ?? 0)
                                    === (int) $position['id']
                                            ? 'selected' : '' ?>>

                                <?= $h($position['name']) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

            </div>

            <p>

                <button type="submit">
                    <?= $isEditing
                            ? 'Сохранить'
                            : 'Добавить' ?>
                </button>

                <?php if ($isEditing): ?>

                    <a class="button secondary-button"
                       href="<?= $h($listUrl) ?>">
                        Отмена
                    </a>

                <?php endif; ?>

            </p>

        </form>

    </div>

    <h2>Список сотрудников</h2>

    <section class="panel">

        <h2>Поиск и фильтрация</h2>

        <form method="get" action="/">

            <input type="hidden"
                   name="page"
                   value="employees">

            <label for="search">
                Поиск сотрудника
            </label>

            <input type="search"
                   id="search"
                   name="search"
                   placeholder="Введите ФИО, почту или телефон"
                   value="<?= $h($filters['search']) ?>">

            <div class="profile-grid">

                <div>

                    <label for="filter_department">
                        Подразделение
                    </label>

                    <select id="filter_department"
                            name="filter_department">

                        <option value="0">
                            Все подразделения
                        </option>

                        <?php foreach ($departments as $department): ?>

                            <option value="<?= $h($department['id']) ?>"
                                    <?= $filters['department']
                                    === (int) $department['id']
                                            ? 'selected' : '' ?>>

                                <?= $h($department['name']) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <div>

                    <label for="filter_position">
                        Должность
                    </label>

                    <select id="filter_position"
                            name="filter_position">

                        <option value="0">
                            Все должности
                        </option>

                        <?php foreach ($positions as $position): ?>

                            <option value="<?= $h($position['id']) ?>"
                                    <?= $filters['position']
                                    === (int) $position['id']
                                            ? 'selected' : '' ?>>

                                <?= $h($position['name']) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <div>

                    <label for="filter_status">
                        Статус сотрудника
                    </label>

                    <select id="filter_status"
                            name="filter_status">

                        <option value="all"
                                <?= $filters['status'] === 'all'
                                        ? 'selected' : '' ?>>
                            Все сотрудники
                        </option>

                        <option value="active"
                                <?= $filters['status'] === 'active'
                                        ? 'selected' : '' ?>>
                            Работающие
                        </option>

                        <option value="archived"
                                <?= $filters['status'] === 'archived'
                                        ? 'selected' : '' ?>>
                            В архиве
                        </option>

                    </select>

                </div>

            </div>

            <p>

                <button type="submit">
                    Найти сотрудников
                </button>

                <a class="button secondary-button"
                   href="/?page=employees">
                    Сбросить
                </a>

            </p>

        </form>

    </section>

    <p class="muted">

        <?= $hasFilters
                ? 'Найдено сотрудников: '
                : 'Всего сотрудников: ' ?>

        <strong><?= count($employees) ?></strong>

    </p>

    <div class="table-scroll">

        <table>

            <thead>

            <tr>
                <th>ID</th>
                <th>ФИО</th>
                <th>Почта</th>
                <th>Телефон</th>
                <th>Подразделение</th>
                <th>Должность</th>
                <th>Дата приёма</th>
                <th>Статус</th>
                <th>Действия</th>
            </tr>

            </thead>

            <tbody>

            <?php foreach ($employees as $employee): ?>

                <tr>

                    <td><?= $h($employee['id']) ?></td>

                    <td>
                        <strong>
                            <?= $h($employee['full_name']) ?>
                        </strong>
                    </td>

                    <td>
                        <?= $h($employee['email']) ?>
                    </td>

                    <td>
                        <?= $h($employee['phone'] ?: '—') ?>
                    </td>

                    <td>
                        <?= $h($employee['department_name']) ?>
                    </td>

                    <td>
                        <?= $h($employee['position_name']) ?>
                    </td>

                    <td>
                        <?= $h($employee['hire_date']) ?>
                    </td>

                    <td class="<?= $employee['is_active']
                            ? 'active' : 'archived' ?>">

                        <?= $employee['is_active']
                                ? '● Работает'
                                : '● В архиве' ?>

                    </td>

                    <td>

                        <a href="<?= $h(
                                $listUrl . '&edit=' . (int) $employee['id']
                        ) ?>">
                            Изменить
                        </a>

                        <form class="inline"
                              method="post"
                              action="<?= $h($listUrl) ?>">

                            <input type="hidden"
                                   name="csrf_token"
                                   value="<?= $h($_SESSION['csrf_token']) ?>">

                            <input type="hidden"
                                   name="id"
                                   value="<?= $h($employee['id']) ?>">

                            <input type="hidden"
                                   name="action"
                                   value="<?= $employee['is_active']
                                           ? 'archive' : 'restore' ?>">

                            <button type="submit"
                                    class="<?= $employee['is_active']
                                            ? 'danger-button'
                                            : 'approve-button' ?>">

                                <?= $employee['is_active']
                                        ? 'Архивировать'
                                        : 'Восстановить' ?>

                            </button>

                        </form>

                    </td>

                </tr>

            <?php endforeach; ?>

            <?php if (!$employees): ?>

                <tr>

                    <td colspan="9"
                        class="muted"
                        style="text-align: center; padding: 25px;">

                        <?= $hasFilters
                                ? 'Сотрудники по заданным параметрам не найдены.'
                                : 'Сотрудники отсутствуют.' ?>

                    </td>

                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</main>

</body>
</html>