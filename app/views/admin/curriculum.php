<?php
require __DIR__ . '/../layouts/admin_header.php';

$groupOptions = [];
$semesterOptions = [];

foreach ($curriculum as $entry) {
    $groupOptions[$entry['group_id']] = $entry['group_name'];
    $semesterOptions[] = (int) $entry['semester'];
}

asort($groupOptions);

$semesterOptions = array_unique($semesterOptions);
sort($semesterOptions);
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Учебные планы</h1>
        <p class="page-description">
            Управление учебной нагрузкой
        </p>
    </div>

    <a href="index.php?route=admin/curriculum/create"
       class="btn">
        Добавить запись
    </a>
</div>

<?php if (!empty($success)): ?>
    <div class="alert-success">
        <?= htmlspecialchars($success) ?>
    </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="alert-error">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<section class="card section-card">
    <div class="form-row">

        <div class="form-group">
            <label for="filter-group">Учебная группа</label>

            <select id="filter-group">
                <option value="">Все группы</option>

                <?php foreach ($groupOptions as $id => $name): ?>
                    <option value="<?= (int) $id ?>">
                        <?= htmlspecialchars($name) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="filter-semester">Семестр</label>

            <select id="filter-semester">
                <option value="">Все семестры</option>

                <?php foreach ($semesterOptions as $semester): ?>
                    <option value="<?= $semester ?>">
                        <?= $semester ?> семестр
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <button type="button"
            id="reset-filters"
            class="btn btn-secondary btn-small">
        Сбросить фильтры
    </button>
</section>

<section class="card section-card">
    <h2>Список учебных планов</h2>

    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Группа</th>
                    <th>Семестр</th>
                    <th>Дисциплина</th>
                    <th>Преподаватель</th>
                    <th>Форма контроля</th>
                    <th>Часы</th>
                    <th>Действия</th>
                </tr>
            </thead>

            <tbody id="curriculum-table">

                <?php foreach ($curriculum as $entry): ?>

                    <tr data-group="<?= (int) $entry['group_id'] ?>"
                        data-semester="<?= (int) $entry['semester'] ?>">

                        <td>
                            <?= htmlspecialchars($entry['group_name']) ?>
                        </td>

                        <td>
                            <?= (int) $entry['semester'] ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($entry['subject_name']) ?>

                            <div class="muted">
                                <?= htmlspecialchars($entry['department_name']) ?>
                            </div>
                        </td>

                        <td>
                            <?= htmlspecialchars(trim(
                                $entry['last_name'] . ' ' .
                                $entry['first_name'] . ' ' .
                                ($entry['middle_name'] ?? '')
                            )) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $controlTypes[$entry['control_type']]
                                ?? $entry['control_type']
                            ) ?>
                        </td>

                        <td>
                            <?= (int) $entry['hours'] ?>
                        </td>

                        <td>
                            <div class="table-actions">

                                <a class="btn btn-small"
                                   href="index.php?route=admin/curriculum/edit&id=<?= (int) $entry['id'] ?>">
                                    Изменить
                                </a>

                                <form method="post"
                                      action="index.php?route=admin/curriculum/delete"
                                      onsubmit="return confirm('Удалить эту запись учебного плана?')">

                                    <input type="hidden"
                                           name="csrf_token"
                                           value="<?= htmlspecialchars($csrfToken) ?>">

                                    <input type="hidden"
                                           name="id"
                                           value="<?= (int) $entry['id'] ?>">

                                    <button type="submit"
                                            class="btn btn-danger btn-small">
                                        Удалить
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                <?php endforeach; ?>

            </tbody>
        </table>
    </div>

    <p id="no-results"
       class="muted"
       <?= empty($curriculum) ? '' : 'hidden' ?>>
        Записи учебного плана не найдены.
    </p>

    <p class="muted">
        Найдено записей:
        <span id="visible-count"><?= count($curriculum) ?></span>
        из <?= count($curriculum) ?>
    </p>
</section>

<script src="js/curriculum-list.js"></script>

<?php require __DIR__ . '/../layouts/admin_footer.php'; ?>