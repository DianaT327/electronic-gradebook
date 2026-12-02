<?php require __DIR__ . '/../layouts/student_header.php'; ?>

<h1 class="page-title">
    Академические задолженности
</h1>

<p class="page-description">
    Просмотр неудовлетворительных результатов аттестации.
</p>

<div class="stats-grid">

    <div class="stat-card">

        <div class="stat-value">
            <?= count($debts) ?>
        </div>

        <div class="stat-label">
            Академические задолженности
        </div>

    </div>

</div>

<section class="card section-card">

    <h2>Список задолженностей</h2>

    <?php if (empty($debts)): ?>

        <p class="alert-success">
            Академические задолженности отсутствуют.
        </p>

    <?php else: ?>

        <p class="alert-error">
            У вас имеются неудовлетворительные результаты
            аттестации.
        </p>

        <div class="table-wrapper">

            <table class="data-table">

                <thead>
                    <tr>
                        <th>Дисциплина</th>
                        <th>Семестр</th>
                        <th>Преподаватель</th>
                        <th>Форма контроля</th>
                        <th>Сумма баллов</th>
                        <th>Результат</th>
                        <th>Дата аттестации</th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach ($debts as $debt): ?>

                    <?php

                    $teacherName = implode(' ', array_filter([
                        $debt['teacher_last_name'],
                        $debt['teacher_first_name'],
                        $debt['teacher_middle_name']
                    ]));

                    $resultText = $debt['grade'] !== null
                        ? (string) $debt['grade']
                        : 'Не зачтено';

                    $totalPoints = $debt['semester_points'] !== null
                        ? (int) $debt['semester_points']
                            + (int) ($debt['assessment_points'] ?? 0)
                        : '—';

                    ?>

                    <tr>

                        <td>
                            <strong>
                                <?= htmlspecialchars($debt['subject_name']) ?>
                            </strong>

                            <div class="muted">
                                <?= htmlspecialchars($debt['department_name']) ?>
                            </div>
                        </td>

                        <td>
                            <?= (int) $debt['semester'] ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($teacherName) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $controlTypes[$debt['control_type']]
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars((string) $totalPoints) ?>
                        </td>

                        <td>
                            <span class="status-blocked">
                                <?= htmlspecialchars($resultText) ?>
                            </span>
                        </td>

                        <td>
                            <?= $debt['assessment_date'] !== null
                                ? date(
                                    'd.m.Y',
                                    strtotime($debt['assessment_date'])
                                )
                                : '—' ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

    <p class="muted">
        После внесения преподавателем положительного
        результата аттестации задолженность автоматически
        исключается из списка.
    </p>

</section>

<?php require __DIR__ . '/../layouts/student_footer.php'; ?>