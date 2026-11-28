<?php require __DIR__ . '/../layouts/admin_header.php'; ?>

<h1 class="page-title">Кафедры</h1>

<p class="page-description">
    Управление кафедрами образовательной организации
</p>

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

    <h2>Добавление кафедры</h2>

    <form
        action="index.php?route=admin/departments/create"
        method="POST"
    >

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($csrfToken) ?>"
        >

        <div class="form-group">
            <label for="name">Название кафедры</label>

            <input
                type="text"
                id="name"
                name="name"
                maxlength="150"
                placeholder="Введите название кафедры"
                required
            >
        </div>

        <button type="submit" class="btn">
            Добавить
        </button>

    </form>

</section>

<section class="card section-card">

    <h2>Список кафедр</h2>

    <?php if (empty($departments)): ?>

        <p class="muted">Кафедры пока не добавлены.</p>

    <?php else: ?>

        <div class="table-wrapper">

            <table class="data-table">

                <thead>
                    <tr>
                        <th>Название кафедры</th>
                        <th>Действия</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($departments as $department): ?>

                        <tr>

                            <td>

                                <form
                                    id="edit-<?= (int) $department['id'] ?>"
                                    action="index.php?route=admin/departments/update"
                                    method="POST"
                                >

                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?= htmlspecialchars($csrfToken) ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= (int) $department['id'] ?>"
                                    >

                                    <input
                                        type="text"
                                        name="name"
                                        aria-label="Название кафедры"
                                        value="<?= htmlspecialchars($department['name']) ?>"
                                        maxlength="150"
                                        required
                                    >

                                </form>

                            </td>

                            <td>

                                <div class="table-actions">

                                    <button
                                        type="submit"
                                        form="edit-<?= (int) $department['id'] ?>"
                                        class="btn btn-small"
                                    >
                                        Сохранить
                                    </button>

                                    <form
                                        action="index.php?route=admin/departments/delete"
                                        method="POST"
                                        onsubmit="return confirm('Удалить эту кафедру?');"
                                    >

                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= htmlspecialchars($csrfToken) ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= (int) $department['id'] ?>"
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
        Всего кафедр: <?= count($departments) ?>
    </p>

</section>

<?php require __DIR__ . '/../layouts/admin_footer.php'; ?>