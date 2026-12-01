<?php
require __DIR__ . '/../layouts/admin_header.php';

$cards = [
    'Средний балл' => $performance['average_grade'] === null
        ? '—'
        : number_format((float) $performance['average_grade'], 2, ',', ' '),

    'Завершённые аттестации' =>
        (int) $performance['completed_count'],

    'Академические задолженности' =>
        (int) $performance['debts_count'],

    'Студенты с задолженностями' =>
        (int) $performance['students_with_debts']
];

$totalGrades = array_sum($gradeDistribution);
?>

<h1 class="page-title">Статистика успеваемости</h1>

<p class="page-description">
    Общие показатели образовательного процесса
</p>

<div class="stats-grid">

    <?php foreach ($cards as $label => $value): ?>

        <div class="stat-card">
            <div class="stat-value">
                <?= htmlspecialchars((string) $value) ?>
            </div>

            <div class="stat-label">
                <?= htmlspecialchars($label) ?>
            </div>
        </div>

    <?php endforeach; ?>

</div>

<section class="card section-card">

    <h2>Успеваемость по учебным группам</h2>

    <div class="table-wrapper">
        <table class="data-table">

            <thead>
                <tr>
                    <th>Учебная группа</th>
                    <th>Студентов</th>
                    <th>Средний балл</th>
                    <th>Задолженностей</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($groupStatistics as $group): ?>

                    <tr>
                        <td>
                            <?= htmlspecialchars($group['group_name']) ?>
                        </td>

                        <td>
                            <?= (int) $group['students_count'] ?>
                        </td>

                        <td>
                            <?= $group['average_grade'] === null
                                ? '—'
                                : number_format(
                                    (float) $group['average_grade'],
                                    2,
                                    ',',
                                    ' '
                                ) ?>
                        </td>

                        <td>
                            <?= (int) $group['debts_count'] ?>
                        </td>
                    </tr>

                <?php endforeach; ?>

            </tbody>
        </table>
    </div>

    <?php if (empty($groupStatistics)): ?>
        <p class="muted">Учебные группы отсутствуют.</p>
    <?php endif; ?>

</section>

<section class="card section-card">

    <h2>Распределение оценок</h2>

    <p class="muted">
        Общее количество числовых оценок:
        <?= $totalGrades ?>
    </p>

    <div class="grade-chart">

        <?php foreach ($gradeDistribution as $grade => $count): ?>

            <?php
            $percentage = $totalGrades > 0
                ? round($count / $totalGrades * 100, 1)
                : 0;
            ?>

            <div class="grade-chart-row">

                <div class="grade-chart-label">
                    <?= (int) $grade ?>
                </div>

                <div class="grade-chart-track">

                    <div class="grade-chart-fill
                                <?= $grade === 2 ? 'grade-chart-danger' : '' ?>"
                         style="width: <?= $percentage ?>%">
                    </div>

                </div>

                <div class="grade-chart-value">
                    <?= (int) $count ?>
                    (<?= number_format($percentage, 1, ',', ' ') ?>%)
                </div>

            </div>

        <?php endforeach; ?>

    </div>

    <?php if ($totalGrades === 0): ?>
        <p class="muted">Числовые оценки пока отсутствуют.</p>
    <?php endif; ?>

</section>

<section class="card section-card">

    <h2>Студенты с академическими задолженностями</h2>

    <?php if (empty($studentsWithDebts)): ?>

        <p class="muted">
            Студенты с академическими задолженностями отсутствуют.
        </p>

    <?php else: ?>

        <div class="table-wrapper">
            <table class="data-table">

                <thead>
                    <tr>
                        <th>ФИО студента</th>
                        <th>Учебная группа</th>
                        <th>№ зачётной книжки</th>
                        <th>Задолженностей</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($studentsWithDebts as $student): ?>

                        <tr>
                            <td>
                                <?= htmlspecialchars(trim(
                                    $student['last_name'] . ' ' .
                                    $student['first_name'] . ' ' .
                                    ($student['middle_name'] ?? '')
                                )) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($student['group_name']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $student['record_book_number']
                                ) ?>
                            </td>

                            <td>
                                <span class="status-blocked">
                                    <?= (int) $student['debts_count'] ?>
                                </span>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                </tbody>
            </table>
        </div>

    <?php endif; ?>

    <p class="muted">
        Всего студентов с задолженностями:
        <?= count($studentsWithDebts) ?>
    </p>

</section>

<?php require __DIR__ . '/../layouts/admin_footer.php'; ?>