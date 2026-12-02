<?php

require __DIR__ . '/../layouts/student_header.php';

$fullName = implode(' ', array_filter([
    $student['last_name'],
    $student['first_name'],
    $student['middle_name']
]));

$averageGrade = $stats['average_grade'] !== null
    ? number_format((float) $stats['average_grade'], 2, ',', '')
    : '—';

$cards = [
    'Средний балл' => $averageGrade,
    'Завершённые аттестации' => (int) $stats['completed_count'],
    'Успешные аттестации' => (int) $stats['passed_count'],
    'Задолженности' => (int) $stats['debts_count']
];

?>

<h1 class="page-title">
    Личный кабинет студента
</h1>

<p class="page-description">
    Добро пожаловать, <?= htmlspecialchars($fullName) ?>!
</p>

<div class="stats-grid">

    <?php foreach ($cards as $label => $value): ?>

        <div class="stat-card">

            <div class="stat-value">
                <?= htmlspecialchars((string) $value) ?>
            </div>

            <div class="stat-label">
                <?= htmlspecialchars($label) ?>
            </div>

        </div>

    <?php endforeach; ?>

</div>

<section class="card section-card">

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
            <span class="muted">Направление подготовки</span>
            <strong>
                <?= htmlspecialchars($student['specialty_code']) ?>
                <?= htmlspecialchars($student['specialty_name']) ?>
            </strong>
        </div>

        <div>
            <span class="muted">Год поступления</span>
            <strong>
                <?= (int) $student['admission_year'] ?>
            </strong>
        </div>

    </div>

</section>

<section class="card section-card">

    <h2>Академическая успеваемость</h2>

    <?php if ((int) $stats['debts_count'] > 0): ?>

        <p class="alert-error">
            У вас имеются академические задолженности.
            Подробная информация доступна в разделе
            «Задолженности».
        </p>

    <?php else: ?>

        <p class="alert-success">
            Академические задолженности отсутствуют.
        </p>

    <?php endif; ?>

    <p class="muted">
        Результаты аттестации отображаются в электронной
        зачётной книжке после их внесения преподавателем.
    </p>

</section>

<?php require __DIR__ . '/../layouts/student_footer.php'; ?>