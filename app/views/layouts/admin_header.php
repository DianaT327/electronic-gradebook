<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <header class="app-header">
        <div class="app-brand">
            Электронная зачётная книжка
        </div>

        <div class="header-user">
            <?= htmlspecialchars($user['login']) ?>
            · Администратор
        </div>
    </header>

    <div class="app-layout">

        <aside class="sidebar">

            <div class="sidebar-title">
                Управление
            </div>

            <?php
            $menu = [
                'dashboard' => ['admin', 'Главная'],
                'departments' => ['admin/departments', 'Кафедры'],
                'groups' => ['admin/groups', 'Учебные группы'],
                'teachers' => ['admin/teachers', 'Преподаватели'],
                'students' => ['admin/students', 'Студенты'],
                'subjects' => ['admin/subjects', 'Дисциплины'],
                'curriculum' => ['admin/curriculum', 'Учебные планы'],
                'statistics' => ['admin/statistics', 'Статистика']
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
                action="index.php?route=logout"
                method="POST"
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