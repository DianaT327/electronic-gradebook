<?php require __DIR__ . '/../layouts/admin_header.php'; ?>

<div class="page-header">
    <div>
        <h1 class="page-title">Преподаватели</h1>
        <p class="page-description">
            Управление преподавателями и их учётными записями
        </p>
    </div>

    <a href="index.php?route=admin/teachers/create"
       class="btn">
        Добавить преподавателя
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
    <h2>Список преподавателей</h2>

    <?php if (empty($teachers)): ?>

        <p class="muted">Преподаватели отсутствуют.</p>

    <?php else: ?>

        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ФИО</th>
                        <th>Кафедры</th>
                        <th>Статус</th>
                        <th>Действия</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($teachers as $teacher): ?>
                        <tr>
                            <td>
                                <?= htmlspecialchars(trim(
                                    $teacher['last_name'] . ' ' .
                                    $teacher['first_name'] . ' ' .
                                    ($teacher['middle_name'] ?? '')
                                )) ?>

                                <div class="muted">
                                    <?= htmlspecialchars($teacher['login']) ?>
                                </div>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $teacher['departments'] ?? 'Не назначены'
                                ) ?>
                            </td>

                            <td>
                                <?php if ($teacher['is_active']): ?>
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
                                       href="index.php?route=admin/teachers/edit&id=<?= (int) $teacher['id'] ?>">
                                        Изменить
                                    </a>

                                    <form method="post"
                                          action="index.php?route=admin/teachers/delete"
                                          onsubmit="return confirm('Удалить преподавателя и его учётную запись?')">

                                        <input type="hidden"
                                               name="csrf_token"
                                               value="<?= htmlspecialchars($csrfToken) ?>">

                                        <input type="hidden"
                                               name="id"
                                               value="<?= (int) $teacher['id'] ?>">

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
            Всего преподавателей: <?= count($teachers) ?>
        </p>

    <?php endif; ?>
</section>

<?php require __DIR__ . '/../layouts/admin_footer.php'; ?>