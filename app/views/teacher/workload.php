<?php

require __DIR__ . '/../layouts/teacher_header.php';

$groups = [];
$semesters = [];

foreach ($workload as $entry) {
    $groups[$entry['group_id']] = $entry['group_name'];
    $semesters[$entry['semester']] = $entry['semester'];
}

asort($groups);
sort($semesters);

?>

<h1 class="page-title">Учебная нагрузка</h1>

<p class="page-description">
    Просмотр назначенных дисциплин и учебных групп.
</p>

<section class="card section-card">

    <h2>Фильтры</h2>

    <div class="form-row">

        <div class="form-group">

            <label for="group-filter">
                Учебная группа
            </label>

            <select id="group-filter">

                <option value="">Все группы</option>

                <?php foreach ($groups as $id => $name): ?>

                    <option value="<?= (int) $id ?>">
                        <?= htmlspecialchars($name) ?>
                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <div class="form-group">

            <label for="semester-filter">
                Семестр
            </label>

            <select id="semester-filter">

                <option value="">Все семестры</option>

                <?php foreach ($semesters as $semester): ?>

                    <option value="<?= (int) $semester ?>">
                        <?= (int) $semester ?>
                    </option>

                <?php endforeach; ?>

            </select>

        </div>

    </div>

    <button
        type="button"
        id="reset-filters"
        class="btn btn-secondary"
    >
        Сбросить фильтры
    </button>

</section>

<section class="card">

    <h2>Назначенные дисциплины</h2>

    <p class="muted" id="workload-count">
        Всего записей: <?= count($workload) ?>
    </p>

    <?php if (empty($workload)): ?>

        <p class="muted">
            Учебная нагрузка пока не назначена.
        </p>

    <?php else: ?>

        <div class="table-wrapper">

            <table class="data-table" id="workload-table">

                <thead>
                    <tr>
                        <th>Дисциплина</th>
                        <th>Группа</th>
                        <th>Семестр</th>
                        <th>Форма контроля</th>
                        <th>Часы</th>
                        <th>Аттестация</th>
                        <th>Действия</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($workload as $entry): ?>

                        <?php

                        $studentsCount =
                            (int) $entry['students_count'];

                        $completedCount =
                            (int) $entry['completed_count'];

                        $percent = $studentsCount > 0
                            ? min(100, (int) round(
                                $completedCount
                                / $studentsCount * 100
                            ))
                            : 0;

                        ?>

                        <tr
                            data-group="<?= (int) $entry['group_id'] ?>"
                            data-semester="<?= (int) $entry['semester'] ?>"
                        >

                            <td>
                                <strong>
                                    <?= htmlspecialchars(
                                        $entry['subject_name']
                                    ) ?>
                                </strong>

                                <div class="muted">
                                    <?= htmlspecialchars(
                                        $entry['department_name']
                                    ) ?>
                                </div>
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

                            <td>

                                <div class="attestation-progress">

                                    <div class="muted">
                                        <?= $completedCount ?>
                                        из
                                        <?= $studentsCount ?>
                                    </div>

                                    <progress
                                        class="attestation-bar"
                                        value="<?= $percent ?>"
                                        max="100"
                                        aria-label="Заполнение ведомости"
                                    >
                                        <?= $percent ?>%
                                    </progress>

                                    <div class="muted">
                                        <?= $percent ?>%
                                    </div>

                                </div>

                            </td>

                            <td>

                                <a
                                    class="btn btn-small"
                                    href="index.php?route=teacher/grades&amp;curriculum_id=<?= (int) $entry['id'] ?>"
                                >
                                    Ведомость
                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

        <p class="muted" id="workload-empty" hidden>
            По выбранным фильтрам ничего не найдено.
        </p>

    <?php endif; ?>

</section>

<script src="js/teacher-workload.js"></script>

<?php

require __DIR__ . '/../layouts/teacher_footer.php';

?>