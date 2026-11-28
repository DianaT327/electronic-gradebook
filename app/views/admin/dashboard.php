<?php require __DIR__ . '/../layouts/admin_header.php'; ?>

<h1 class="page-title">
    Панель администратора
</h1>

<p class="page-description">
    Обзор информационной системы
</p>

<?php
$cards = [
    'Студенты' => $stats['students_count'],
    'Преподаватели' => $stats['teachers_count'],
    'Учебные группы' => $stats['groups_count'],
    'Кафедры' => $stats['departments_count'],
    'Дисциплины' => $stats['subjects_count'],
    'Записи учебного плана' => $stats['curriculum_count']
];
?>

<div class="stats-grid">

    <?php foreach ($cards as $label => $value): ?>

        <div class="stat-card">

            <div class="stat-value">
                <?= (int) $value ?>
            </div>

            <div class="stat-label">
                <?= htmlspecialchars($label) ?>
            </div>

        </div>

    <?php endforeach; ?>

</div>

<section class="card">
    <h2>Управление системой</h2>

    <p class="muted">
        Выберите необходимый раздел в боковом меню
        для управления данными электронной
        зачётной книжки.
    </p>
</section>

<?php require __DIR__ . '/../layouts/admin_footer.php'; ?>