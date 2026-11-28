<?php

$h = static fn($value): string =>
htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');

$statuses = [
        'pending' => 'На рассмотрении',
        'approved' => 'Одобрена',
        'rejected' => 'Отклонена'
];

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Заявки на отпуск — HR Manager</title>

    <link rel="stylesheet" href="/css/style.css">
</head>

<body class="app-page">

<?php
$navRole = 'employee';
require __DIR__ . '/partials/sidebar.php';
?>

<main class="workspace">

    <h1>Заявки на отпуск</h1>

    <p class="muted">
        Подача заявок и отслеживание результатов рассмотрения
    </p>

    <div class="form-container">

        <h2>Новая заявка</h2>

        <?php if ($error): ?>

            <p class="error"><?= $h($error) ?></p>

        <?php endif; ?>

        <?php if (($_GET['success'] ?? '') === '1'): ?>

            <p class="success">
                Заявка успешно отправлена.
            </p>

        <?php endif; ?>

        <form method="post" action="/?page=leaves">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= $h($_SESSION['csrf_token']) ?>">

            <div class="profile-grid">

                <div>

                    <label for="start_date">
                        Дата начала отпуска
                    </label>

                    <input type="date"
                           id="start_date"
                           name="start_date"
                           min="<?= $h($minDate) ?>"
                           value="<?= $h($form['start_date']) ?>"
                           required>

                </div>

                <div>

                    <label for="end_date">
                        Дата окончания отпуска
                    </label>

                    <input type="date"
                           id="end_date"
                           name="end_date"
                           min="<?= $h($minDate) ?>"
                           value="<?= $h($form['end_date']) ?>"
                           required>

                </div>

            </div>

            <label for="reason">
                Комментарий (необязательно)
            </label>

            <textarea id="reason"
                      name="reason"
                      maxlength="1000"
                      rows="4"><?= $h($form['reason']) ?></textarea>

            <p>

                <button type="submit">
                    Отправить заявку
                </button>

            </p>

        </form>

    </div>

    <h2>Мои заявки</h2>

    <p class="muted">
        Всего заявок: <?= count($requests) ?>
    </p>

    <div class="table-scroll">

        <table>

            <thead>

            <tr>
                <th>ID</th>
                <th>Дата начала</th>
                <th>Дата окончания</th>
                <th>Комментарий</th>
                <th>Статус</th>
                <th>Дата подачи (UTC)</th>
            </tr>

            </thead>

            <tbody>

            <?php foreach ($requests as $request): ?>

                <tr>

                    <td><?= $h($request['id']) ?></td>

                    <td><?= $h($request['start_date']) ?></td>

                    <td><?= $h($request['end_date']) ?></td>

                    <td>
                        <?= $h($request['reason'] ?: '—') ?>
                    </td>

                    <td class="<?= $h($request['status']) ?>">

                        <?= $h(
                                $statuses[$request['status']]
                                ?? $request['status']
                        ) ?>

                    </td>

                    <td><?= $h($request['created_at']) ?></td>

                </tr>

            <?php endforeach; ?>

            <?php if (!$requests): ?>

                <tr>

                    <td colspan="6">
                        У вас пока нет заявок на отпуск.
                    </td>

                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</main>

</body>
</html>