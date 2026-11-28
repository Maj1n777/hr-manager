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

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        header {
            background: white;
            padding: 20px 30px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .brand {
            font-size: 22px;
            font-weight: bold;
        }

        .container {
            max-width: 1300px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .muted {
            color: #64748b;
        }

        .stats-grid {
            display: grid;
            grid-template-columns:
                repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }

        .stat-card, .panel, .link-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 22px;
        }

        .stat-label {
            font-size: 14px;
            color: #64748b;
        }

        .stat-number {
            font-size: 34px;
            font-weight: bold;
            margin-top: 10px;
        }

        .blue {
            color: #2563eb;
        }

        .green {
            color: #15803d;
        }

        .orange {
            color: #b45309;
        }

        .red {
            color: #b91c1c;
        }

        .gray {
            color: #64748b;
        }

        .panel {
            margin-bottom: 25px;
        }

        .panel h2 {
            margin-top: 0;
        }

        .bar {
            display: flex;
            height: 14px;
            background: #e2e8f0;
            border-radius: 8px;
            overflow: hidden;
            margin-top: 10px;
        }

        .bar-item {
            height: 100%;
        }

        .bar-blue {
            background: #2563eb;
        }

        .bar-green {
            background: #15803d;
        }

        .bar-orange {
            background: #d97706;
        }

        .bar-red {
            background: #b91c1c;
        }

        .department-row {
            margin: 20px 0;
        }

        .department-label {
            display: flex;
            justify-content: space-between;
            gap: 15px;
        }

        .links-grid {
            display: grid;
            grid-template-columns:
                repeat(auto-fit, minmax(240px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }

        .link-card {
            text-decoration: none;
            color: #1e293b;
            transition: border-color 0.2s,
            background 0.2s;
        }

        .link-card:hover {
            border-color: #2563eb;
            background: #eff6ff;
        }

        .link-card h3 {
            margin: 0 0 10px;
            color: #2563eb;
        }

        .link-card p {
            font-size: 14px;
            color: #64748b;
            line-height: 1.5;
            margin: 0;
        }

        .logout {
            padding: 9px 14px;
            background: white;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            cursor: pointer;
        }

        @media (max-width: 700px) {
            header {
                flex-wrap: wrap;
            }

            .stats-grid {
                grid-template-columns:
                    repeat(2, minmax(0, 1fr));
            }

            .stat-card {
                padding: 15px;
            }
        }
    </style>
</head>
<body>

<header>

    <div class="brand">HR Manager</div>

    <span class="muted">
        <?= $h($user['username']) ?> — Администратор
    </span>

    <form method="post" action="/?page=logout">

        <input type="hidden"
               name="csrf_token"
               value="<?= $h($_SESSION['csrf_token']) ?>">

        <button class="logout" type="submit">
            Выйти
        </button>

    </form>

</header>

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