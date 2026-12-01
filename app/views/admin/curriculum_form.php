<?php
require __DIR__ . '/../layouts/admin_header.php';

$isEdit = isset($entry['id']);
?>

<h1 class="page-title">
    <?= htmlspecialchars($title) ?>
</h1>

<p class="page-description">
    Заполните сведения об учебной нагрузке
</p>

<?php if (!empty($error)): ?>
    <div class="alert-error">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<section class="card form-card">

    <?php if ($hasGrades): ?>
        <p class="muted">
            Для данной записи уже существуют сведения
            об успеваемости. Можно изменить только
            преподавателя и количество часов.
        </p>
    <?php endif; ?>

    <form method="post"
          action="index.php?route=<?= htmlspecialchars($action) ?>">

        <input type="hidden"
               name="csrf_token"
               value="<?= htmlspecialchars($csrfToken) ?>">

        <?php if ($isEdit): ?>
            <input type="hidden"
                   name="id"
                   value="<?= (int) $entry['id'] ?>">
        <?php endif; ?>

        <div class="form-group">
            <label for="group_id">Учебная группа</label>

            <select id="group_id"
                    name="group_id"
                    required
                    <?= $hasGrades ? 'disabled' : '' ?>>

                <option value="">Выберите группу</option>

                <?php foreach ($groups as $group): ?>

                    <option value="<?= (int) $group['id'] ?>"
                            data-duration="<?= (int) $group['study_duration'] ?>"
                        <?= (int) $entry['group_id'] ===
                            (int) $group['id'] ? 'selected' : '' ?>>

                        <?= htmlspecialchars($group['name']) ?>

                    </option>

                <?php endforeach; ?>
            </select>

            <?php if ($hasGrades): ?>
                <input type="hidden"
                       name="group_id"
                       value="<?= (int) $entry['group_id'] ?>">
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="subject_id">Дисциплина</label>

            <select id="subject_id"
                    name="subject_id"
                    required
                    <?= $hasGrades ? 'disabled' : '' ?>>

                <option value="">Выберите дисциплину</option>

                <?php foreach ($subjects as $subject): ?>

                    <option value="<?= (int) $subject['id'] ?>"
                            data-department="<?= (int) $subject['department_id'] ?>"
                        <?= (int) $entry['subject_id'] ===
                            (int) $subject['id'] ? 'selected' : '' ?>>

                        <?= htmlspecialchars(
                            $subject['name'] . ' — ' .
                            $subject['department_name']
                        ) ?>

                    </option>

                <?php endforeach; ?>
            </select>

            <?php if ($hasGrades): ?>
                <input type="hidden"
                       name="subject_id"
                       value="<?= (int) $entry['subject_id'] ?>">
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="teacher_id">Преподаватель</label>

            <select id="teacher_id"
                    name="teacher_id"
                    required>

                <option value="">Выберите преподавателя</option>

                <?php foreach ($teachers as $teacher): ?>

                    <option value="<?= (int) $teacher['id'] ?>"
                            data-departments="<?= htmlspecialchars(
                                implode(',', $teacher['department_ids'])
                            ) ?>"
                        <?= (int) $entry['teacher_id'] ===
                            (int) $teacher['id'] ? 'selected' : '' ?>>

                        <?= htmlspecialchars(trim(
                            $teacher['last_name'] . ' ' .
                            $teacher['first_name'] . ' ' .
                            ($teacher['middle_name'] ?? '')
                        )) ?>

                    </option>

                <?php endforeach; ?>
            </select>

            <small id="teacher-hint" class="muted">
                Выберите дисциплину.
            </small>
        </div>

        <div class="form-row">

            <div class="form-group">
                <label for="semester">Семестр</label>

                <input type="number"
                       id="semester"
                       name="semester"
                       min="1"
                       max="12"
                       value="<?= (int) $entry['semester'] ?>"
                       required
                       <?= $hasGrades ? 'disabled' : '' ?>>

                <?php if ($hasGrades): ?>
                    <input type="hidden"
                           name="semester"
                           value="<?= (int) $entry['semester'] ?>">
                <?php endif; ?>

                <small id="semester-hint" class="muted">
                    Выберите учебную группу.
                </small>
            </div>

            <div class="form-group">
                <label for="hours">Количество часов</label>

                <input type="number"
                       id="hours"
                       name="hours"
                       min="1"
                       max="65535"
                       value="<?= htmlspecialchars((string) $entry['hours']) ?>"
                       required>
            </div>
        </div>

        <div class="form-group">
            <label for="control_type">Форма контроля</label>

            <select id="control_type"
                    name="control_type"
                    required
                    <?= $hasGrades ? 'disabled' : '' ?>>

                <?php foreach ($controlTypes as $value => $label): ?>

                    <option value="<?= htmlspecialchars($value) ?>"
                        <?= $entry['control_type'] === $value
                            ? 'selected' : '' ?>>

                        <?= htmlspecialchars($label) ?>

                    </option>

                <?php endforeach; ?>
            </select>

            <?php if ($hasGrades): ?>
                <input type="hidden"
                       name="control_type"
                       value="<?= htmlspecialchars($entry['control_type']) ?>">
            <?php endif; ?>
        </div>

        <?php if (empty($groups) || empty($subjects) || empty($teachers)): ?>
            <div class="alert-error">
                Для формирования учебного плана необходимо
                добавить группы, дисциплины и преподавателей.
            </div>
        <?php endif; ?>

        <div class="form-actions">
            <button type="submit"
                    class="btn"
                    <?= empty($groups) || empty($subjects) || empty($teachers)
                        ? 'disabled' : '' ?>>
                Сохранить
            </button>

            <a href="index.php?route=admin/curriculum"
               class="btn btn-secondary">
                Отмена
            </a>
        </div>
    </form>
</section>

<script src="js/curriculum-form.js"></script>

<?php require __DIR__ . '/../layouts/admin_footer.php'; ?>