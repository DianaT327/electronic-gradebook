<?php require __DIR__ . '/../layouts/admin_header.php'; ?>

<div class="page-header">
    <div>
        <h1 class="page-title">Студенты</h1>
        <p class="page-description">
            Управление студентами и их учётными записями
        </p>
    </div>

    <a href="index.php?route=admin/students/create"
       class="btn">
        Добавить студента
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
    <h2>Список студентов</h2>

    <?php if (empty($students)): ?>

        <p class="muted">Студенты отсутствуют.</p>

    <?php else: ?>

        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ФИО</th>
                        <th>Группа</th>
                        <th>№ зачётной книжки</th>
                        <th>Статус</th>
                        <th>Действия</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td>
                                <?= htmlspecialchars(trim(
                                    $student['last_name'] . ' ' .
                                    $student['first_name'] . ' ' .
                                    ($student['middle_name'] ?? '')
                                )) ?>

                                <div class="muted">
                                    <?= htmlspecialchars($student['login']) ?>
                                </div>
                            </td>

                            <td>
                                <?= htmlspecialchars($student['group_name']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($student['record_book_number']) ?>
                            </td>

                            <td>
                                <?php if ($student['is_active']): ?>
                                    <span class="status-active">
                                        Активен
                                    </span>
                                <?php else: ?>
                                    <span class="status-blocked">
                                        Заблокирован
                                    </span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <div class="table-actions">
                                    <a class="btn btn-small"
                                       href="index.php?route=admin/students/edit&id=<?= (int) $student['id'] ?>">
                                        Изменить
                                    </a>

                                    <form method="post"
                                          action="index.php?route=admin/students/delete"
                                          onsubmit="return confirm('Удалить студента и его учётную запись?')">

                                        <input type="hidden"
                                               name="csrf_token"
                                               value="<?= htmlspecialchars($csrfToken) ?>">

                                        <input type="hidden"
                                               name="id"
                                               value="<?= (int) $student['id'] ?>">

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

        <p class="muted">
            Всего студентов: <?= count($students) ?>
        </p>

    <?php endif; ?>
</section>

<?php require __DIR__ . '/../layouts/admin_footer.php'; ?>