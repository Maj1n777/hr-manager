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

    <title>Смена пароля — HR Manager</title>

    <link rel="stylesheet" href="/css/style.css">
</head>

<body class="app-page">

<?php
$navRole = $user['role'];
require __DIR__ . '/partials/sidebar.php';
?>

<main class="workspace">

    <h1>Смена пароля</h1>

    <p class="muted">
        Управление безопасностью вашей учётной записи
    </p>

    <div class="form-container">

        <h2>Изменение пароля</h2>

        <p class="muted">
            Учётная запись:
            <strong><?= $h($user['username']) ?></strong>
        </p>

        <?php if ($error): ?>

            <p class="error"><?= $h($error) ?></p>

        <?php endif; ?>

        <?php if ($success): ?>

            <p class="success"><?= $h($success) ?></p>

        <?php endif; ?>

        <form method="post" action="/?page=password">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= $h($_SESSION['csrf_token']) ?>">

            <label for="current_password">
                Текущий пароль
            </label>

            <input type="password"
                   id="current_password"
                   name="current_password"
                   autocomplete="current-password"
                   required>

            <label for="new_password">
                Новый пароль
            </label>

            <input type="password"
                   id="new_password"
                   name="new_password"
                   minlength="12"
                   maxlength="72"
                   autocomplete="new-password"
                   required>

            <label for="confirm_password">
                Подтверждение нового пароля
            </label>

            <input type="password"
                   id="confirm_password"
                   name="confirm_password"
                   minlength="12"
                   maxlength="72"
                   autocomplete="new-password"
                   required>

            <p class="muted">
                Новый пароль должен содержать не менее
                12 символов и отличаться от текущего.
            </p>

            <button type="submit">
                Изменить пароль
            </button>

        </form>

    </div>

</main>

</body>
</html>