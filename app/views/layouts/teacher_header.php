<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($title) ?></title>

    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="app-header">

    <div class="app-brand">
        Электронная зачётная книжка
    </div>

    <div class="header-user">
        <?= htmlspecialchars($user['login']) ?> · Преподаватель
    </div>

</header>

<div class="app-layout">

    <aside class="sidebar">

        <div class="sidebar-title">
            Личный кабинет
        </div>

        <?php

        $menu = [
            'dashboard' => [
                'teacher',
                'Главная'
            ],
            'workload' => [
                'teacher/workload',
                'Учебная нагрузка'
            ],
            'grades' => [
                'teacher/grades',
                'Успеваемость'
            ],
            'profile' => [
                'teacher/profile',
                'Профиль'
            ]
        ];

        ?>

        <nav class="sidebar-nav">

            <?php foreach ($menu as $key => $item): ?>

                <a
                    href="index.php?route=<?= htmlspecialchars($item[0]) ?>"
                    class="nav-link <?= $activePage === $key ? 'active' : '' ?>"
                >
                    <?= htmlspecialchars($item[1]) ?>
                </a>

            <?php endforeach; ?>

        </nav>

        <form
            method="post"
            action="index.php?route=logout"
            class="sidebar-logout"
        >

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($csrfToken) ?>"
            >

            <button type="submit" class="btn btn-block">
                Выйти
            </button>

        </form>

    </aside>

    <main class="app-content">