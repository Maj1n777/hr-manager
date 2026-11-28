<?php

$h = static fn($value): string =>
htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');

$employeeCards = [
    ['Всего сотрудников', 'total_employees', 'blue'],
    ['Работают', 'active_employees', 'green'],
    ['В архиве', 'archived_employees', 'gray'],
    ['Подразделения', 'total_departments', 'blue'],
    ['Должности', 'total_positions', 'blue']
];

$leaveCards = [
    ['Всего заявок', 'total_leaves', 'blue'],
    ['На рассмотрении', 'pending_leaves', 'orange'],
    ['Одобрено', 'approved_leaves', 'green'],
    ['Отклонено', 'rejected_leaves', 'red']
];

$links = [
    [
        'employees',
        'Сотрудники',
        'Добавление и редактирование кадровых записей'
    ],
    [
        'departments',
        'Подразделения',
        'Управление организационной структурой'
    ],
    [
        'positions',
        'Должности',
        'Управление справочником должностей'
    ],
    [
        'leave_review',
        'Заявки на отпуск',
        'Рассмотрение заявок сотрудников'
    ]
];

$activeEmployees = (int) $summary['active_employees'];
$totalLeaves = (int) $summary['total_leaves'];

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Панель управления — HR Manager</title>

    <link rel="stylesheet" href="/css/style.css">
</head>
<body class="app-page">

<?php
$navRole = 'admin';
require __DIR__ . '/partials/sidebar.php';
?>

<main class="container">

    <h1>Панель управления</h1>

    <p class="muted">
        Обзор кадровой информации предприятия
    </p>

    <h2>Персонал предприятия</h2>

    <div class="stats-grid">

        <?php foreach ($employeeCards as $card): ?>

            <div class="stat-card">

                <div class="stat-label">
                    <?= $h($card[0]) ?>
                </div>

                <div class="stat-number <?= $h($card[2]) ?>">
                    <?= (int) $summary[$card[1]] ?>
                </div>

            </div>

        <?php endforeach; ?>

    </div>

    <h2>Заявки на отпуск</h2>

    <div class="stats-grid">

        <?php foreach ($leaveCards as $card): ?>

            <div class="stat-card">

                <div class="stat-label">
                    <?= $h($card[0]) ?>
                </div>

                <div class="stat-number <?= $h($card[2]) ?>">
                    <?= (int) $summary[$card[1]] ?>
                </div>

            </div>

        <?php endforeach; ?>

    </div>

    <section class="panel">

        <h2>Распределение заявок по статусам</h2>

        <?php if ($totalLeaves > 0): ?>

            <div class="bar">

                <?php foreach ([
                                   'approved_leaves' => 'green',
                                   'pending_leaves' => 'orange',
                                   'rejected_leaves' => 'red'
                               ] as $key => $color): ?>

                    <?php
                    $percent = (int) $summary[$key]
                        / $totalLeaves * 100;
                    ?>

                    <div class="bar-item bar-<?= $h($color) ?>"
                         style="width: <?= $h($percent) ?>%">
                    </div>

                <?php endforeach; ?>

            </div>

            <p>
                <span class="green">● Одобрено</span>
                &nbsp;
                <span class="orange">● На рассмотрении</span>
                &nbsp;
                <span class="red">● Отклонено</span>
            </p>

        <?php else: ?>

            <p class="muted">Заявки отсутствуют.</p>

        <?php endif; ?>

    </section>

    <section class="panel">

        <h2>Работающие сотрудники по подразделениям</h2>

        <?php foreach ($departments as $department): ?>

            <?php

            $count = (int) $department['employee_count'];

            $percent = $activeEmployees > 0
                ? $count / $activeEmployees * 100
                : 0;

            ?>

            <div class="department-row">

                <div class="department-label">

                    <span>
                        <?= $h($department['name']) ?>
                    </span>

                    <strong><?= $count ?></strong>

                </div>

                <div class="bar">

                    <div class="bar-item bar-blue"
                         style="width: <?= $h($percent) ?>%">
                    </div>

                </div>

            </div>

        <?php endforeach; ?>

        <?php if (!$departments): ?>

            <p class="muted">
                Подразделения отсутствуют.
            </p>

        <?php endif; ?>

    </section>

    <h2>Быстрый доступ</h2>

    <div class="links-grid">

        <?php foreach ($links as $link): ?>

            <a class="link-card"
               href="/?page=<?= $h($link[0]) ?>">

                <h3><?= $h($link[1]) ?></h3>

                <p><?= $h($link[2]) ?></p>

            </a>

        <?php endforeach; ?>

    </div>

</main>

</body>
</html>