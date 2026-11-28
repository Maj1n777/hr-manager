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

    <title>Вход — HR Manager</title>

    <link rel="stylesheet" href="/css/style.css">
</head>

<body class="login-page">

<div class="login-card">

    <div class="sidebar-logo"
         style="color: white; margin-bottom: 20px;">
        HR
    </div>

    <h1>HR Manager</h1>

    <p class="muted">
        Веб-сервис управления персоналом
    </p>

    <hr>

    <h2>Вход в систему</h2>

    <?php if ($error): ?>

        <div class="error">
            <?= $h($error) ?>
        </div>

    <?php endif; ?>

    <form method="post" action="/?page=login">

        <input type="hidden"
               name="csrf_token"
               value="<?= $h($_SESSION['csrf_token']) ?>">

        <label for="username">Логин</label>

        <input type="text"
               id="username"
               name="username"
               autocomplete="username"
               placeholder="Введите логин"
               required>

        <label for="password">Пароль</label>

        <input type="password"
               id="password"
               name="password"
               autocomplete="current-password"
               placeholder="Введите пароль"
               required>

        <button type="submit">
            Войти
        </button>

    </form>

    <hr>

    <p class="muted"
       style="font-size: 12px; text-align: center;">
        Информационная система управления персоналом
    </p>

</div>

</body>
</html>