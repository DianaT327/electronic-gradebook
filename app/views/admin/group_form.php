<?php require __DIR__ . '/../layouts/admin_header.php'; ?>

<h1 class="page-title">
    <?= htmlspecialchars($title) ?>
</h1>

<p class="page-description">
    Заполните сведения об учебной группе
</p>

<?php if ($error !== null): ?>
    <div class="alert-error" role="alert">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<section class="card form-card">

    <form
        action="index.php?route=<?= htmlspecialchars($action) ?>"
        method="POST"
    >

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($csrfToken) ?>"
        >

        <?php if (isset($group['id'])): ?>
            <input
                type="hidden"
                name="id"
                value="<?= (int) $group['id'] ?>"
            >
        <?php endif; ?>

        <div class="form-group">
            <label for="name">Номер группы</label>

            <input
                type="text"
                id="name"
                name="name"
                value="<?= htmlspecialchars($group['name']) ?>"
                maxlength="30"
                placeholder="ИКБО-01-26"
                required
            >
        </div>

        <div class="form-group">
            <label for="specialty_code">
                Код направления подготовки
            </label>

            <input
                type="text"
                id="specialty_code"
                name="specialty_code"
                value="<?= htmlspecialchars($group['specialty_code']) ?>"
                maxlength="20"
                placeholder="09.03.04"
                required
            >
        </div>

        <div class="form-group">
            <label for="specialty_name">
                Название направления подготовки
            </label>

            <input
                type="text"
                id="specialty_name"
                name="specialty_name"
                value="<?= htmlspecialchars($group['specialty_name']) ?>"
                maxlength="150"
                placeholder="Программная инженерия"
                required
            >
        </div>

        <div class="form-row">

            <div class="form-group">
                <label for="admission_year">
                    Год поступления
                </label>

                <input
                    type="number"
                    id="admission_year"
                    name="admission_year"
                    value="<?= (int) $group['admission_year'] ?>"
                    min="2000"
                    max="<?= (int) date('Y') + 1 ?>"
                    step="1"
                    required
                >
            </div>

            <div class="form-group">
                <label for="study_duration">
                    Срок обучения (семестров)
                </label>

                <input
                    type="number"
                    id="study_duration"
                    name="study_duration"
                    value="<?= (int) $group['study_duration'] ?>"
                    min="1"
                    max="12"
                    step="1"
                    required
                >
            </div>

        </div>

        <div class="form-actions">

            <button type="submit" class="btn">
                Сохранить
            </button>

            <a
                href="index.php?route=admin/groups"
                class="btn btn-secondary"
            >
                Отмена
            </a>

        </div>

    </form>

</section>

<?php require __DIR__ . '/../layouts/admin_footer.php'; ?>