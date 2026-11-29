<?php

$user = Auth::requireLogin();

$navPage = $_GET['page'] ?? 'home';

$navItems = $navRole === 'admin'
    ? [
        ['admin', 'Панель управления', '▦'],
        ['employees', 'Сотрудники', '♙'],
        ['departments', 'Подразделения', '▤'],
        ['positions', 'Должности', '▣'],
        ['leave_review', 'Заявки на отпуск', '▧']
    ]
    : [
        ['employee', 'Личный кабинет', '♙'],
        ['leaves', 'Заявки на отпуск', '▧']
    ];

if ($navRole === 'admin') {
    $navItems[] = ['accounts', 'Учётные записи', '⚿'];
}

$navItems[] = ['password', 'Смена пароля', '⚙'];

$navRoleLabel = $navRole === 'admin'
    ? 'Администратор'
    : 'Сотрудник';

$navHome = $navRole === 'admin'
    ? 'admin'
    : 'employee';

?>

<aside class="sidebar">

    <div class="sidebar-brand">

        <div class="sidebar-logo">HR</div>

        <div>
            <div class="sidebar-title">HR Manager</div>
            <div class="sidebar-subtitle">
                Управление персоналом
            </div>
        </div>

    </div>

    <div class="nav-heading">
        РАБОЧЕЕ ПРОСТРАНСТВО
    </div>

    <nav class="sidebar-nav">

        <?php foreach ($navItems as $navItem): ?>

            <a href="/?page=<?= $navItem[0] ?>"
               class="nav-link <?= $navPage === $navItem[0]
                   ? 'selected' : '' ?>"
                <?= $navPage === $navItem[0]
                    ? 'aria-current="page"' : '' ?>>

                <span class="nav-icon" aria-hidden="true">
                    <?= $navItem[2] ?>
                </span>

                <?= $navItem[1] ?>

            </a>

        <?php endforeach; ?>

    </nav>

    <div class="sidebar-footer">

        <div class="sidebar-user">
            <strong>
                <?= htmlspecialchars(
                    $user['username'] ?? $navRoleLabel,
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
            </strong>

            <div class="sidebar-role">
                <?= $navRoleLabel ?>
            </div>
        </div>

        <form method="post" action="/?page=logout">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= htmlspecialchars(
                       $_SESSION['csrf_token'],
                       ENT_QUOTES,
                       'UTF-8'
                   ) ?>">

            <button class="logout" type="submit">
                Выйти из системы
            </button>

        </form>

    </div>

</aside>