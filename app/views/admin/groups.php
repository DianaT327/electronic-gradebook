<?php require __DIR__ . '/../layouts/admin_header.php'; ?>

<div class="page-header">
    <div>
        <h1 class="page-title">Учебные группы</h1>
        <p class="page-description">
            Управление учебными группами
        </p>
    </div>

    <a href="index.php?route=admin/groups/create" class="btn">
        Добавить группу
    </a>
</div>

<?php if ($success !== null): ?>
    <div class="alert-success" role="status">
        <?= htmlspecialchars($success) ?>
    </div>
<?php endif; ?>

<?php if ($error !== null): ?>
    <div class="alert-error" role="alert">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<section class="card section-card">

    <h2>Список учебных групп</h2>

    <?php if (empty($groups)): ?>

        <p class="muted">Учебные группы пока не добавлены.</p>

    <?php else: ?>

        <div class="table-wrapper">

            <table class="data-table">

                <thead>
                    <tr>
                        <th>Группа</th>
                        <th>Направление подготовки</th>
                        <th>Год поступления</th>
                        <th>Семестров</th>
                        <th>Действия</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($groups as $group): ?>

                        <tr>

                            <td>
                                <?= htmlspecialchars($group['name']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($group['specialty_code']) ?>

                                <div class="muted">
                                    <?= htmlspecialchars($group['specialty_name']) ?>
                                </div>
                            </td>

                            <td>
                                <?= (int) $group['admission_year'] ?>
                            </td>

                            <td>
                                <?= (int) $group['study_duration'] ?>
                            </td>

                            <td>
                                <div class="table-actions">

                                    <a
                                        href="index.php?route=admin/groups/edit&id=<?= (int) $group['id'] ?>"
                                        class="btn btn-small"
                                    >
                                        Изменить
                                    </a>

                                    <form
                                        action="index.php?route=admin/groups/delete"
                                        method="POST"
                                        onsubmit="return confirm('Удалить эту учебную группу?');"
                                    >

                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= htmlspecialchars($csrfToken) ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= (int) $group['id'] ?>"
                                        >

                                        <button
                                            type="submit"
                                            class="btn btn-danger btn-small"
                                        >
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

    <?php endif; ?>

    <p class="muted">
        Всего учебных групп: <?= count($groups) ?>
    </p>

</section>

<?php require __DIR__ . '/../layouts/admin_footer.php'; ?>