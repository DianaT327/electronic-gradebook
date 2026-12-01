<?php
require __DIR__ . '/../layouts/admin_header.php';

$isEdit = isset($student['id']);
?>

<h1 class="page-title">
    <?= htmlspecialchars($title) ?>
</h1>

<p class="page-description">
    Заполните данные студента и его учётной записи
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
                   value="<?= (int) $student['id'] ?>">
        <?php endif; ?>

        <h2>Персональные данные</h2>

        <div class="form-row">
            <div class="form-group">
                <label for="last_name">Фамилия</label>

                <input type="text"
                       id="last_name"
                       name="last_name"
                       value="<?= htmlspecialchars($student['last_name']) ?>"
                       maxlength="50"
                       required>
            </div>

            <div class="form-group">
                <label for="first_name">Имя</label>

                <input type="text"
                       id="first_name"
                       name="first_name"
                       value="<?= htmlspecialchars($student['first_name']) ?>"
                       maxlength="50"
                       required>
            </div>
        </div>

        <div class="form-group">
            <label for="middle_name">Отчество</label>

            <input type="text"
                   id="middle_name"
                   name="middle_name"
                   value="<?= htmlspecialchars($student['middle_name'] ?? '') ?>"
                   maxlength="50">
        </div>

        <h2 class="form-section-title">Учебные данные</h2>

        <div class="form-row">
            <div class="form-group">
                <label for="record_book_number">
                    Номер зачётной книжки
                </label>

                <input type="text"
                       id="record_book_number"
                       name="record_book_number"
                       value="<?= htmlspecialchars($student['record_book_number']) ?>"
                       maxlength="30"
                       required>
            </div>

            <div class="form-group">
                <label for="group_id">Учебная группа</label>

                <select id="group_id"
                        name="group_id"
                        required
                        <?= $hasGrades ? 'disabled' : '' ?>>

                    <option value="">Выберите группу</option>

                    <?php foreach ($groups as $group): ?>

                        <option value="<?= (int) $group['id'] ?>"
                            <?= (int) $student['group_id'] ===
                                (int) $group['id'] ? 'selected' : '' ?>>

                            <?= htmlspecialchars($group['name']) ?>

                        </option>

                    <?php endforeach; ?>
                </select>

                <?php if ($hasGrades): ?>

                    <input type="hidden"
                           name="group_id"
                           value="<?= (int) $student['group_id'] ?>">

                    <small class="muted">
                        Изменение группы недоступно:
                        имеются записи об успеваемости.
                    </small>

                <?php endif; ?>
            </div>
        </div>

        <?php if (empty($groups)): ?>
            <div class="alert-error">
                Сначала необходимо добавить учебную группу.
            </div>
        <?php endif; ?>

        <h2 class="form-section-title">Учётная запись</h2>

        <div class="form-row">
            <div class="form-group">
                <label for="login">Логин</label>

                <input type="text"
                       id="login"
                       name="login"
                       value="<?= htmlspecialchars($student['login']) ?>"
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
                    <?= (int) $student['is_active'] === 1 ? 'selected' : '' ?>>
                    Активна
                </option>

                <option value="0"
                    <?= (int) $student['is_active'] === 0 ? 'selected' : '' ?>>
                    Заблокирована
                </option>

            </select>
        </div>

        <div class="form-actions">
            <button type="submit"
                    class="btn"
                    <?= empty($groups) ? 'disabled' : '' ?>>
                Сохранить
            </button>

            <a href="index.php?route=admin/students"
               class="btn btn-secondary">
                Отмена
            </a>
        </div>
    </form>
</section>

<?php require __DIR__ . '/../layouts/admin_footer.php'; ?>