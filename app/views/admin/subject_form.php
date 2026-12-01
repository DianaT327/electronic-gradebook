<?php
require __DIR__ . '/../layouts/admin_header.php';

$isEdit = isset($subject['id']);
?>

<h1 class="page-title">
    <?= htmlspecialchars($title) ?>
</h1>

<p class="page-description">
    Заполните сведения об учебной дисциплине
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
                   value="<?= (int) $subject['id'] ?>">
        <?php endif; ?>

        <div class="form-group">
            <label for="name">Название дисциплины</label>

            <input type="text"
                   id="name"
                   name="name"
                   value="<?= htmlspecialchars($subject['name']) ?>"
                   placeholder="Введите название дисциплины"
                   maxlength="150"
                   required>
        </div>

        <div class="form-group">
            <label for="department_id">Кафедра</label>

            <select id="department_id"
                    name="department_id"
                    required
                    <?= $hasCurriculum ? 'disabled' : '' ?>>

                <option value="">Выберите кафедру</option>

                <?php foreach ($departments as $department): ?>

                    <option value="<?= (int) $department['id'] ?>"
                        <?= (int) $subject['department_id'] ===
                            (int) $department['id'] ? 'selected' : '' ?>>

                        <?= htmlspecialchars($department['name']) ?>

                    </option>

                <?php endforeach; ?>
            </select>

            <?php if ($hasCurriculum): ?>

                <input type="hidden"
                       name="department_id"
                       value="<?= (int) $subject['department_id'] ?>">

                <small class="muted">
                    Изменение кафедры недоступно:
                    дисциплина используется в учебном плане.
                </small>

            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="description">Описание</label>

            <textarea id="description"
                      name="description"
                      rows="5"
                      maxlength="2000"
                      placeholder="Введите описание дисциплины"><?= htmlspecialchars($subject['description'] ?? '') ?></textarea>

            <small class="muted">
                Необязательное поле. До 2000 символов.
            </small>
        </div>

        <?php if (empty($departments)): ?>
            <div class="alert-error">
                Сначала необходимо добавить кафедру.
            </div>
        <?php endif; ?>

        <div class="form-actions">
            <button type="submit"
                    class="btn"
                    <?= empty($departments) ? 'disabled' : '' ?>>
                Сохранить
            </button>

            <a href="index.php?route=admin/subjects"
               class="btn btn-secondary">
                Отмена
            </a>
        </div>
    </form>
</section>

<?php require __DIR__ . '/../layouts/admin_footer.php'; ?>