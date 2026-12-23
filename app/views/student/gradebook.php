<?php require __DIR__ . '/../layouts/student_header.php'; ?>

<h1 class="page-title">
    Электронная зачётная книжка
</h1>

<p class="page-description">
    Просмотр результатов обучения по семестрам.
</p>

<?php if (empty($semesters)): ?>

    <section class="card">
        <p class="muted">
            Учебный план пока не сформирован.
        </p>
    </section>

<?php else: ?>

    <section class="card section-card">

        <form method="get" action="index.php">

            <input type="hidden"
                   name="route"
                   value="student/gradebook">

            <div class="form-row">

                <div class="form-group">

                    <label for="semester">
                        Учебный семестр
                    </label>

                    <select id="semester" name="semester">

                        <?php foreach ($semesters as $semester): ?>

                            <option value="<?= (int) $semester ?>"
                                <?= $selectedSemester === $semester
                                    ? 'selected' : '' ?>>

                                <?= (int) $semester ?> семестр

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

            </div>

            <button type="submit" class="btn">
                Показать результаты
            </button>

        </form>

    </section>

    <section class="card section-card">

        <h2>
            Результаты за <?= (int) $selectedSemester ?> семестр
        </h2>

        <p class="muted">
            Записей учебного плана: <?= count($results) ?>
        </p>

        <?php if (empty($results)): ?>

            <p class="muted">
                Данные за выбранный семестр отсутствуют.
            </p>

        <?php else: ?>

            <div class="table-wrapper">

                <table class="data-table">

                    <thead>
                        <tr>
                            <th>Дисциплина</th>
                            <th>Преподаватель</th>
                            <th>Форма контроля</th>
                            <th>Часы</th>
                            <th>Баллы за семестр</th>
                            <th>Баллы за аттестацию</th>
                            <th>Сумма баллов</th>
                            <th>Результат</th>
                            <th>Дата</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php foreach ($results as $result): ?>

                        <?php

                        $teacherName = implode(' ', array_filter([
                            $result['teacher_last_name'],
                            $result['teacher_first_name'],
                            $result['teacher_middle_name']
                        ]));

                        $resultText = 'Не выставлен';
                        $resultClass = 'result-pending';

                        if ($result['unexcused_absence_date'] !== null) {
                            $resultText = 'Неявка';
                            $resultClass = 'status-blocked';
                            
                        } elseif ($result['grade'] !== null) {

                            $resultText = (string) $result['grade'];

                            $resultClass = (int) $result['grade'] >= 3
                                ? 'status-active'
                                : 'status-blocked';

                        } elseif ($result['credit_result'] !== null) {

                            $passed = (int) $result['credit_result'] === 1;

                            $resultText = $passed
                                ? 'Зачтено'
                                : 'Не зачтено';

                            $resultClass = $passed
                                ? 'status-active'
                                : 'status-blocked';
                        }

                        $totalPoints = $result['semester_points'] !== null
                            ? (int) $result['semester_points']
                                + (int) ($result['assessment_points'] ?? 0)
                            : '—';

                        ?>

                        <tr>

                            <td>
                                <strong>
                                    <?= htmlspecialchars($result['subject_name']) ?>
                                </strong>

                                <div class="muted">
                                    <?= htmlspecialchars($result['department_name']) ?>
                                </div>
                            </td>

                            <td>
                                <?= htmlspecialchars($teacherName) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $controlTypes[$result['control_type']]
                                ) ?>
                            </td>

                            <td>
                                <?= (int) $result['hours'] ?>
                            </td>

                            <td>
                                <?= htmlspecialchars((string) (
                                    $result['semester_points'] ?? '—'
                                )) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars((string) (
                                    $result['assessment_points'] ?? '—'
                                )) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars((string) $totalPoints) ?>
                            </td>

                            <td>
                                <span class="<?= $resultClass ?>">
                                    <?= htmlspecialchars($resultText) ?>
                                </span>

                                <?php if ((int) $result['is_automatic'] === 1): ?>

                                    <div class="muted result-note">
                                        Автомат
                                    </div>

                                <?php endif; ?>
                            </td>

                            <td>
                                <?php
                                $resultDate = $result['assessment_date']
                                    ?? $result['unexcused_absence_date'];
                                ?>
                                
                                <?= $resultDate !== null
                                    ? date('d.m.Y', strtotime($resultDate))
                                    : '—' ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

    </section>

<?php endif; ?>

<?php require __DIR__ . '/../layouts/student_footer.php'; ?>