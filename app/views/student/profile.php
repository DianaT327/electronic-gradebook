<?php

require __DIR__ . '/../layouts/student_header.php';

$fullName = implode(' ', array_filter([
    $student['last_name'],
    $student['first_name'],
    $student['middle_name']
]));

$initials = mb_substr($student['last_name'], 0, 1, 'UTF-8')
    . mb_substr($student['first_name'], 0, 1, 'UTF-8');

?>

<h1 class="page-title">
    Профиль студента
</h1>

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
                <span class="muted">Студент</span>
            </div>

        </div>

        <div class="profile-departments">

            <h2>Информация об обучении</h2>

            <div class="grade-details">

                <div>
                    <span class="muted">Учебная группа</span>
                    <strong>
                        <?= htmlspecialchars($student['group_name']) ?>
                    </strong>
                </div>

                <div>
                    <span class="muted">Номер зачётной книжки</span>
                    <strong>
                        <?= htmlspecialchars($student['record_book_number']) ?>
                    </strong>
                </div>

                <div>
                    <span class="muted">Код направления</span>
                    <strong>
                        <?= htmlspecialchars($student['specialty_code']) ?>
                    </strong>
                </div>

                <div>
                    <span class="muted">Направление подготовки</span>
                    <strong>
                        <?= htmlspecialchars($student['specialty_name']) ?>
                    </strong>
                </div>

                <div>
                    <span class="muted">Год поступления</span>
                    <strong>
                        <?= (int) $student['admission_year'] ?>
                    </strong>
                </div>

                <div>
                    <span class="muted">Продолжительность обучения</span>
                    <strong>
                        <?= (int) $student['study_duration'] ?> сем.
                    </strong>
                </div>

            </div>

        </div>

    </section>

    <section class="card">

        <h2>Учётная запись</h2>

        <div class="grade-details">

            <div>
                <span class="muted">Логин</span>
                <strong>
                    <?= htmlspecialchars($student['login']) ?>
                </strong>
            </div>

            <div>
                <span class="muted">Роль</span>
                <strong>Студент</strong>
            </div>

            <div>
                <span class="muted">Статус</span>

                <?php if ((int) $student['is_active'] === 1): ?>

                    <span class="status-active">
                        Активна
                    </span>

                <?php else: ?>

                    <span class="status-blocked">
                        Заблокирована
                    </span>

                <?php endif; ?>

            </div>

        </div>

        <p class="muted profile-note">
            Для изменения персональных или учётных данных
            обратитесь к администратору системы.
        </p>

    </section>

</div>

<?php require __DIR__ . '/../layouts/student_footer.php'; ?>