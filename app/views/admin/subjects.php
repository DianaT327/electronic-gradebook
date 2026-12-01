<?php require __DIR__ . '/../layouts/admin_header.php'; ?>

<div class="page-header">
    <div>
        <h1 class="page-title">Дисциплины</h1>
        <p class="page-description">
            Управление учебными дисциплинами
        </p>
    </div>

    <a href="index.php?route=admin/subjects/create"
       class="btn">
        Добавить дисциплину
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
    <h2>Список дисциплин</h2>

    <?php if (empty($subjects)): ?>

        <p class="muted">Дисциплины отсутствуют.</p>

    <?php else: ?>

        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Название дисциплины</th>
                        <th>Кафедра</th>
                        <th>Описание</th>
                        <th>Действия</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($subjects as $subject): ?>
                        <tr>
                            <td>
                                <?= htmlspecialchars($subject['name']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($subject['department_name']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($subject['description'] ?? '—') ?>
                            </td>

                            <td>
                                <div class="table-actions">
                                    <a class="btn btn-small"
                                       href="index.php?route=admin/subjects/edit&id=<?= (int) $subject['id'] ?>">
                                        Изменить
                                    </a>

                                    <form method="post"
                                          action="index.php?route=admin/subjects/delete"
                                          onsubmit="return confirm('Удалить эту дисциплину?')">

                                        <input type="hidden"
                                               name="csrf_token"
                                               value="<?= htmlspecialchars($csrfToken) ?>">

                                        <input type="hidden"
                                               name="id"
                                               value="<?= (int) $subject['id'] ?>">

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
            Всего дисциплин: <?= count($subjects) ?>
        </p>

    <?php endif; ?>
</section>

<?php require __DIR__ . '/../layouts/admin_footer.php'; ?>