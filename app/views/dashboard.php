<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <main class="container">

        <h1>Электронная зачётная книжка</h1>

        <section class="card">

            <h2><?= htmlspecialchars($title) ?></h2>

            <p>
                Логин: <strong><?= htmlspecialchars($user['login']) ?></strong>
            </p>

            <p>
                Роль:
                <strong>
                    <?= match ($user['role']) {
                        'ADMIN' => 'Администратор',
                        'TEACHER' => 'Преподаватель',
                        'STUDENT' => 'Студент',
                        default => 'Неизвестная роль'
                    } ?>
                </strong>
            </p>

            <p class="muted">
                Вы успешно вошли в систему!
            </p>

            <form action="index.php?route=logout" method="POST">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars($csrfToken) ?>"
                >

                <button type="submit" class="btn">
                    Выйти
                </button>

            </form>

        </section>

    </main>

</body>
</html>