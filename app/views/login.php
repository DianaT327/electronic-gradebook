<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="auth-page">

    <header class="auth-header">
        <h1>Электронная зачётная книжка</h1>
        <div class="muted">
            Информационная система учёта успеваемости
        </div>
    </header>

    <main class="auth-card">

        <h2>Вход в систему</h2>

        <p class="muted">
            Введите данные своей учётной записи
        </p>

        <?php if ($error !== null): ?>
            <div class="alert-error" role="alert">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form action="index.php?route=login" method="POST">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($csrfToken) ?>"
            >

            <div class="form-group">
                <label for="login">Логин</label>

                <input
                    type="text"
                    id="login"
                    name="login"
                    value="<?= htmlspecialchars($login) ?>"
                    placeholder="Введите логин"
                    maxlength="50"
                    autocomplete="username"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Пароль</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Введите пароль"
                    autocomplete="current-password"
                    required
                >
            </div>

            <button type="submit" class="btn btn-block">
                Войти
            </button>

        </form>

        <div class="auth-note muted">
            Учётные данные выдаются администратором
        </div>

    </main>

    <footer class="auth-footer muted">
        Электронная зачётная книжка · <?= date('Y') ?>
    </footer>

</body>
</html>