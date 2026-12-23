<?php require __DIR__ . '/../layouts/teacher_header.php'; ?>

<h1 class="page-title">Успеваемость</h1>

<p class="page-description">
    Просмотр и редактирование результатов аттестации студентов.
</p>

<?php if (!empty($success)): ?>
    <div class="alert-success">
        <?= htmlspecialchars($success) ?>
    </div>
<?php endif; ?>

<section class="card section-card">
    <h2>Выбор ведомости</h2>

    <form method="get" action="index.php">

        <input type="hidden" name="route"
               value="teacher/grades">

        <div class="form-group">
            <label for="curriculum_id">
                Дисциплина и учебная группа
            </label>

            <select name="curriculum_id"
                    id="curriculum_id" required>

                <option value="">Выберите ведомость</option>

                <?php foreach ($workload as $entry): ?>

                    <option value="<?= (int) $entry['id'] ?>"
                        <?= $curriculumId === (int) $entry['id']
                            ? 'selected' : '' ?>>

                        <?= htmlspecialchars(
                            $entry['subject_name']
                            . ' — ' . $entry['group_name']
                            . ' — ' . $entry['semester'] . ' семестр'
                            . ' — ' . $controlTypes[$entry['control_type']]
                        ) ?>

                    </option>

                <?php endforeach; ?>
            </select>
        </div>

        <button class="btn" type="submit">
            Открыть ведомость
        </button>
    </form>
</section>

<?php if ($curriculum !== null): ?>

    <?php
    $usesPoints = in_array(
        $curriculum['control_type'],
        ['EXAM', 'CREDIT'],
        true
    );
    ?>

    <section class="card">

        <h2><?= htmlspecialchars($curriculum['subject_name']) ?></h2>

        <p class="muted">
            <?= htmlspecialchars($curriculum['group_name']) ?>
            · <?= (int) $curriculum['semester'] ?> семестр
            · <?= htmlspecialchars(
                $controlTypes[$curriculum['control_type']]
            ) ?>
        </p>

        <p>Количество студентов: <?= count($students) ?></p>

        <?php if (empty($students)): ?>

            <p class="muted">В учебной группе нет студентов.</p>

        <?php else: ?>

            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Студент</th>
                            <th>№ зачётной книжки</th>

                            <?php if ($usesPoints): ?>
                                <th>Семестр</th>
                                <th>Аттестация</th>
                                <th>Сумма</th>
                            <?php endif; ?>

                            <th>Результат</th>
                            <th>Дата</th>
                            <th>Действия</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php foreach ($students as $student): ?>

                        <?php
                        $fullName = implode(' ', array_filter([
                            $student['last_name'],
                            $student['first_name'],
                            $student['middle_name']
                        ]));

                        $absent = $student['unexcused_absence_date'] !== null;
                        
                        $completed =
                            $student['grade'] !== null ||
                            $student['credit_result'] !== null ||
                            $absent;
                        
                        $debt =
                        ($student['grade'] !== null &&
                         (int) $student['grade'] === 2) ||
                        ($student['credit_result'] !== null &&
                         (int) $student['credit_result'] === 0) ||
                         $absent;
                                
                        if ($absent) {
                            $result = 'Неявка';
                        } elseif ($student['grade'] !== null) {
                            $result = (string) $student['grade'];
                        } elseif ($student['credit_result'] !== null) {
                            $result = (int) $student['credit_result'] === 1
                                ? 'Зачтено' : 'Не зачтено';
                        } else {
                            $result = 'Не выставлен';
                        }

                        $total = $student['semester_points'] !== null
                            ? (int) $student['semester_points']
                                + (int) ($student['assessment_points'] ?? 0)
                            : null;
                        ?>

                        <tr>
                            <td><?= htmlspecialchars($fullName) ?></td>

                            <td>
                                <?= htmlspecialchars(
                                    $student['record_book_number']
                                ) ?>
                            </td>

                            <?php if ($usesPoints): ?>

                                <td>
                                    <?= $student['semester_points'] ?? '—' ?>
                                </td>

                                <td>
                                    <?= $student['assessment_points'] ?? '—' ?>
                                </td>

                                <td><?= $total ?? '—' ?></td>

                            <?php endif; ?>

                            <td>
                                <span class="<?= !$completed
                                    ? 'result-pending'
                                    : ($debt
                                        ? 'status-blocked'
                                        : 'status-active') ?>">

                                    <?= htmlspecialchars($result) ?>
                                </span>

                                <?php if ((int) $student['is_automatic'] === 1): ?>
                                    <div class="muted result-note">
                                        Автомат
                                    </div>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $student['assessment_date']
                                    ?? $student['unexcused_absence_date']
                                    ?? '—'
                                ) ?>
                            </td>

                            <td>
                                <a class="btn btn-small"
                                   href="index.php?route=teacher/grades/edit&amp;curriculum_id=<?= (int) $curriculum['id'] ?>&amp;student_id=<?= (int) $student['student_id'] ?>">

                                    <?= $student['grade_id'] === null
                                        ? 'Выставить'
                                        : 'Редактировать' ?>

                                </a>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                    </tbody>
                </table>
            </div>

        <?php endif; ?>

    </section>

<?php endif; ?>

<?php require __DIR__ . '/../layouts/teacher_footer.php'; ?>