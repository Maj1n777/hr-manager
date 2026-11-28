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

    <title>Личный кабинет — HR Manager</title>

    <link rel="stylesheet" href="/css/style.css">
</head>
<body class="app-page">

<?php
$navRole = 'employee';
require __DIR__ . '/partials/sidebar.php';
?>

<main class="container">

    <h1>Личный кабинет сотрудника</h1>

    <div class="card">

        <h2 class="profile-name">
            <?= $h($employee['full_name']) ?>
        </h2>

        <p class="muted">
            <?= $h($employee['position_name']) ?>
        </p>

        <p class="active">● Работает</p>

        <hr>

        <div class="profile-grid">

            <div>
                <div class="label">Подразделение</div>
                <?= $h($employee['department_name']) ?>
            </div>

            <div>
                <div class="label">Дата трудоустройства</div>
                <?= $h(
                    date(
                        'd.m.Y',
                        strtotime($employee['hire_date'])
                    )
                ) ?>
            </div>

            <div>
                <div class="label">Электронная почта</div>
                <?= $h($employee['email']) ?>
            </div>

            <div>
                <div class="label">Телефон</div>
                <?= $h($employee['phone'] ?: 'Не указан') ?>
            </div>

        </div>

    </div>

    <h2>Мои заявки на отпуск</h2>

    <div class="stats-grid">

        <div class="stat-card">
            <div class="label">Всего заявок</div>
            <div class="stat-number total">
                <?= $stats['total'] ?>
            </div>
        </div>

        <div class="stat-card">
            <div class="label">На рассмотрении</div>
            <div class="stat-number pending">
                <?= $stats['pending'] ?>
            </div>
        </div>

        <div class="stat-card">
            <div class="label">Одобрено</div>
            <div class="stat-number approved">
                <?= $stats['approved'] ?>
            </div>
        </div>

        <div class="stat-card">
            <div class="label">Отклонено</div>
            <div class="stat-number rejected">
                <?= $stats['rejected'] ?>
            </div>
        </div>

    </div>

    <a class="button" href="/?page=leaves">
        Перейти к заявкам на отпуск
    </a>

</main>

</body>
</html>