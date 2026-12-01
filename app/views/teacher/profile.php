<?php
require __DIR__ . '/../layouts/teacher_header.php';

$fullName = implode(' ', array_filter([
    $teacher['last_name'],
    $teacher['first_name'],
    $teacher['middle_name']
]));

$initials =
    mb_substr($teacher['last_name'], 0, 1, 'UTF-8') .
    mb_substr($teacher['first_name'], 0, 1, 'UTF-8');
?>

<h1 class="page-title">Профиль преподавателя</h1>

<p class="page-description">
    Персональные данные и информация об учётной записи.
</p>

<div class="profile-grid">
    <section class="card">

    <div class="profile-heading">

        <div class="profile-avatar">
            <?= htmlspecialchars($initials) ?>
        </div>

        <div>
            <h2><?= htmlspecialchars($fullName) ?></h2>
            <span class="muted">Преподаватель</span>
        </div>

    </div>

    <div class="profile-departments">

        <span class="muted">Кафедры</span>

        <p>
            <?= htmlspecialchars(
                $teacher['departments'] ?? 'Не назначены'
            ) ?>
        </p>

    </div>

</section>

<section class="card">

    <h2>Учётная запись</h2>

    <div class="grade-details">

        <div>
            <span class="muted">Логин</span>

            <strong>
                <?= htmlspecialchars($teacher['login']) ?>
            </strong>
        </div>

        <div>
            <span class="muted">Роль</span>
            <strong>Преподаватель</strong>
        </div>

        <div>
            <span class="muted">Статус</span>

            <div>
                <span class="<?= (int) $teacher['is_active'] === 1
                    ? 'status-active'
                    : 'status-blocked' ?>">

                    <?= (int) $teacher['is_active'] === 1
                        ? 'Активна'
                        : 'Заблокирована' ?>

                </span>
            </div>
        </div>

    </div>

    <p class="profile-note muted">
        Для изменения персональных данных или учётных
        данных обратитесь к администратору.
    </p>

</section>
</div>

<?php require __DIR__ . '/../layouts/teacher_footer.php'; ?>