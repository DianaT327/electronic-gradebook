<?php

require __DIR__ . '/../layouts/teacher_header.php';

$fullName = implode(' ', array_filter([
    $teacher['last_name'],
    $teacher['first_name'],
    $teacher['middle_name']
]));

$controlTypes = [
    'EXAM' => 'Экзамен',
    'CREDIT' => 'Зачёт',
    'DIFF_CREDIT' => 'Дифференцированный зачёт',
    'COURSEWORK' => 'Курсовая работа'
];

?>

<h1 class="page-title">
    Личный кабинет преподавателя
</h1>

<p class="page-description">
    Здравствуйте, <?= htmlspecialchars($fullName) ?>!
</p>

<?php

$cards = [
    'Учебные группы' => $stats['groups_count'],
    'Дисциплины' => $stats['subjects_count'],
    'Студенты' => $stats['students_count'],
    'Записи учебного плана' => $stats['workload_count']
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

<section class="card section-card">

    <h2>Моя учебная нагрузка</h2>

    <p class="muted">
        Дисциплины и учебные группы,
        назначенные вам администратором.
    </p>

    <?php if (empty($workload)): ?>

        <p class="muted">
            Учебная нагрузка пока не назначена.
        </p>

    <?php else: ?>

        <div class="table-wrapper">

            <table class="data-table">

                <thead>
                    <tr>
                        <th>Дисциплина</th>
                        <th>Группа</th>
                        <th>Семестр</th>
                        <th>Форма контроля</th>
                        <th>Часы</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($workload as $entry): ?>

                        <tr>

                            <td>
                                <?= htmlspecialchars(
                                    $entry['subject_name']
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $entry['group_name']
                                ) ?>
                            </td>

                            <td>
                                <?= (int) $entry['semester'] ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $controlTypes[$entry['control_type']]
                                ) ?>
                            </td>

                            <td>
                                <?= (int) $entry['hours'] ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

</section>

<section class="card">

    <h2>Работа с успеваемостью</h2>

    <p class="muted">
        Для просмотра списков студентов,
        внесения семестровых баллов и выставления
        итоговых результатов используйте раздел
        «Успеваемость».
    </p>

</section>

<?php

require __DIR__ . '/../layouts/teacher_footer.php';

?>