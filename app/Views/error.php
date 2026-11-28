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

    <title>
        Ошибка <?= $h($errorCode) ?> — HR Manager
    </title>

    <link rel="stylesheet" href="/css/style.css">
</head>

<body class="error-page">

<div class="error-card">

    <div class="sidebar-logo"
         style="color: white; margin: 0 auto 20px;">
        HR
    </div>

    <div class="error-code">
        <?= $h($errorCode) ?>
    </div>

    <h1><?= $h($errorTitle) ?></h1>

    <p class="muted">
        <?= $h($errorMessage) ?>
    </p>

    <a class="button" href="/">
        На главную
    </a>

    <hr>

    <p class="muted" style="font-size: 12px;">
        HR Manager
    </p>

</div>

</body>
</html>