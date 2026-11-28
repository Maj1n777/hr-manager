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

    <title>Должности — HR Manager</title>

    <link rel="stylesheet" href="/css/style.css">
</head>

<body class="app-page">

<?php
$navRole = 'admin';
require __DIR__ . '/partials/sidebar.php';
?>

<main class="workspace">

    <h1>Управление должностями</h1>

    <p class="muted">
        Ведение справочника должностей сотрудников предприятия
    </p>

    <div class="form-container">

        <h2>

            <?= $isEditing
                    ? 'Редактирование должности'
                    : 'Добавление должности' ?>

        </h2>

        <?php if ($error): ?>

            <p class="error"><?= $h($error) ?></p>

        <?php endif; ?>

        <form method="post" action="/?page=positions">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= $h($_SESSION['csrf_token']) ?>">

            <input type="hidden"
                   name="action"
                   value="save">

            <input type="hidden"
                   name="id"
                   value="<?= $h($form['id'] ?? 0) ?>">

            <label for="name">
                Название должности
            </label>

            <input id="name"
                   name="name"
                   maxlength="100"
                   value="<?= $h($form['name'] ?? '') ?>"
                   required>

            <label for="description">
                Описание
            </label>

            <textarea id="description"
                      name="description"
                      maxlength="1000"
                      rows="4"><?= $h($form['description'] ?? '') ?></textarea>

            <p>

                <button type="submit">

                    <?= $isEditing
                            ? 'Сохранить'
                            : 'Добавить' ?>

                </button>

                <?php if ($isEditing): ?>

                    <a class="button secondary-button"
                       href="/?page=positions">

                        Отмена

                    </a>

                <?php endif; ?>

            </p>

        </form>

    </div>

    <h2>Список должностей</h2>

    <p class="muted">
        Всего должностей: <?= count($positions) ?>
    </p>

    <div class="table-scroll">

        <table>

            <thead>
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Описание</th>
                <th>Количество сотрудников</th>
                <th>Действия</th>
            </tr>
            </thead>

            <tbody>

            <?php foreach ($positions as $position): ?>

                <tr>

                    <td><?= $h($position['id']) ?></td>

                    <td>
                        <strong>
                            <?= $h($position['name']) ?>
                        </strong>
                    </td>

                    <td>
                        <?= $h($position['description'] ?: '—') ?>
                    </td>

                    <td>
                        <?= $h($position['employee_count']) ?>
                    </td>

                    <td>

                        <a href="/?page=positions&edit=<?= $h($position['id']) ?>">
                            Изменить
                        </a>

                        <form class="inline"
                              method="post"
                              action="/?page=positions"
                              onsubmit="return confirm('Удалить должность?')">

                            <input type="hidden"
                                   name="csrf_token"
                                   value="<?= $h($_SESSION['csrf_token']) ?>">

                            <input type="hidden"
                                   name="action"
                                   value="delete">

                            <input type="hidden"
                                   name="id"
                                   value="<?= $h($position['id']) ?>">

                            <button class="danger-button"
                                    type="submit">

                                Удалить

                            </button>

                        </form>

                    </td>

                </tr>

            <?php endforeach; ?>

            <?php if (!$positions): ?>

                <tr>
                    <td colspan="5">
                        Должности отсутствуют.
                    </td>
                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</main>

</body>
</html>