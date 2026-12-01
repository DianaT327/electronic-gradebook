<?php
require __DIR__ . '/../layouts/admin_header.php';

$isEdit = isset($teacher['id']);
?>

<h1 class="page-title">
    <?= htmlspecialchars($title) ?>
</h1>

<p class="page-description">
    Заполните данные преподавателя и его учётной записи
</p>

<?php if (!empty($error)): ?>
    <div class="alert-error">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<section class="card form-card">

    <form method="post"
          action="index.php?route=<?= htmlspecialchars($action) ?>">

        <input type="hidden"
               name="csrf_token"
               value="<?= htmlspecialchars($csrfToken) ?>">

        <?php if ($isEdit): ?>
            <input type="hidden"
                   name="id"
                   value="<?= (int) $teacher['id'] ?>">
        <?php endif; ?>

        <h2>Персональные данные</h2>

        <div class="form-row">
            <div class="form-group">
                <label for="last_name">Фамилия</label>

                <input type="text"
                       id="last_name"
                       name="last_name"
                       value="<?= htmlspecialchars($teacher['last_name']) ?>"
                       maxlength="50"
                       required>
            </div>

            <div class="form-group">
                <label for="first_name">Имя</label>

                <input type="text"
                       id="first_name"
                       name="first_name"
                       value="<?= htmlspecialchars($teacher['first_name']) ?>"
                       maxlength="50"
                       required>
            </div>
        </div>

        <div class="form-group">
            <label for="middle_name">Отчество</label>

            <input type="text"
                   id="middle_name"
                   name="middle_name"
                   value="<?= htmlspecialchars($teacher['middle_name'] ?? '') ?>"
                   maxlength="50">
        </div>

        <h2 class="form-section-title">Учётная запись</h2>

        <div class="form-row">
            <div class="form-group">
                <label for="login">Логин</label>

                <input type="text"
                       id="login"
                       name="login"
                       value="<?= htmlspecialchars($teacher['login']) ?>"
                       maxlength="50"
                       autocomplete="off"
                       required>
            </div>

            <div class="form-group">
                <label for="password">
                    <?= $isEdit ? 'Новый пароль' : 'Пароль' ?>
                </label>

                <input type="password"
                       id="password"
                       name="password"
                       minlength="8"
                       maxlength="72"
                       autocomplete="new-password"
                       <?= $isEdit ? '' : 'required' ?>>

                <?php if ($isEdit): ?>
                    <small class="muted">
                        Оставьте пустым, чтобы сохранить старый пароль.
                    </small>
                <?php else: ?>
                    <small class="muted">
                        Не менее 8 символов.
                    </small>
                <?php endif; ?>
            </div>
        </div>

        <div class="form-group">
            <label for="is_active">
                Статус учётной записи
            </label>

            <select id="is_active" name="is_active">
                <option value="1"
                    <?= (int) $teacher['is_active'] === 1 ? 'selected' : '' ?>>
                    Активна
                </option>

                <option value="0"
                    <?= (int) $teacher['is_active'] === 0 ? 'selected' : '' ?>>
                    Заблокирована
                </option>
            </select>
        </div>

        <h2 class="form-section-title">Кафедры</h2>

        <p class="muted">
            Выберите одну или несколько кафедр.
        </p>

        <?php if (empty($departments)): ?>

            <div class="alert-error">
                Сначала необходимо добавить хотя бы одну кафедру.
            </div>

        <?php else: ?>

            <div class="checkbox-list">

                <?php foreach ($departments as $department): ?>

                    <label class="checkbox-item">

                        <input type="checkbox"
                               name="department_ids[]"
                               value="<?= (int) $department['id'] ?>"
                               <?= in_array(
                                   (int) $department['id'],
                                   $selectedDepartments,
                                   true
                               ) ? 'checked' : '' ?>>

                        <span>
                            <?= htmlspecialchars($department['name']) ?>
                        </span>
                    </label>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

        <div class="form-actions">
            <button type="submit"
                    class="btn"
                    <?= empty($departments) ? 'disabled' : '' ?>>
                Сохранить
            </button>

            <a href="index.php?route=admin/teachers"
               class="btn btn-secondary">
                Отмена
            </a>
        </div>
    </form>
</section>

<?php require __DIR__ . '/../layouts/admin_footer.php'; ?>