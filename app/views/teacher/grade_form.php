<?php
require __DIR__ . '/../layouts/teacher_header.php';

$controlType = $curriculum['control_type'];

$usesPoints = in_array(
    $controlType,
    ['EXAM', 'CREDIT'],
    true
);

$fullName = implode(' ', array_filter([
    $student['last_name'],
    $student['first_name'],
    $student['middle_name']
]));

$absent = $student['unexcused_absence_date'] !== null;

$completed =
$student['grade'] !== null ||
$student['credit_result'] !== null ||
$absent;

if ($absent) {
    $defaultMode = 'absent';
} elseif (!$usesPoints) {
    $defaultMode = 'direct';
} elseif ((int) $student['is_automatic'] === 1) {
    $defaultMode = 'automatic';
} elseif ($completed) {
    $defaultMode = 'normal';
} else {
    $defaultMode = 'semester';
}

$modes = $usesPoints
? [
    'semester' => 'Только семестровые баллы',
    'normal' => 'Обычная аттестация',
    'automatic' => 'Автоматическая аттестация',
    'absent' => 'Неявка без уважительной причины'
]
: [
    'direct' => 'Прямое выставление оценки',
    'absent' => 'Неявка без уважительной причины'
];

if ($completed) {
    unset($modes['semester']);
}

$mode = $old['mode'] ?? $defaultMode;

if (!isset($modes[$mode])) {
    $mode = $defaultMode;
}

$semesterPoints =
    $old['semester_points'] ??
    $student['semester_points'] ?? '';

$assessmentPoints =
    $old['assessment_points'] ??
    $student['assessment_points'] ?? '';

$grade = $old['grade'] ?? $student['grade'] ?? '';
?>

<h1 class="page-title">Редактирование результата</h1>

<p class="page-description">
    Выставление и изменение результатов успеваемости.
</p>

<section class="card section-card form-card">
    <h2><?= htmlspecialchars($fullName) ?></h2>

    <div class="grade-details">
        <div>
            <span class="muted">Учебная группа</span>
            <strong>
                <?= htmlspecialchars($curriculum['group_name']) ?>
            </strong>
        </div>

        <div>
            <span class="muted">Дисциплина</span>
            <strong>
                <?= htmlspecialchars($curriculum['subject_name']) ?>
            </strong>
        </div>

        <div>
            <span class="muted">Форма контроля</span>
            <strong>
                <?= htmlspecialchars($controlTypes[$controlType]) ?>
            </strong>
        </div>

        <div>
            <span class="muted">Семестр</span>
            <strong><?= (int) $curriculum['semester'] ?></strong>
        </div>
    </div>
</section>

<section class="card form-card">

    <h2>Результат аттестации</h2>

    <?php if (!empty($error)): ?>
        <div class="alert-error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="post"
          action="index.php?route=teacher/grades/save"
          id="grade-form"
          data-control-type="<?= htmlspecialchars($controlType) ?>">

        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars($csrfToken) ?>">

        <input type="hidden" name="student_id"
               value="<?= (int) $student['student_id'] ?>">

        <input type="hidden" name="curriculum_id"
               value="<?= (int) $curriculum['id'] ?>">
               
        <input type="hidden" name="curriculum_signature"
           	   value="<?= htmlspecialchars($curriculumSignature, ENT_QUOTES, 'UTF-8') ?>">
	
        <div class="form-group">
            <label for="mode">Способ аттестации</label>
        
            <select name="mode" id="mode">
                <?php foreach ($modes as $value => $label): ?>
                    <option value="<?= htmlspecialchars($value) ?>"
                        <?= $mode === $value ? 'selected' : '' ?>>
                        <?= htmlspecialchars($label) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <?php if ($usesPoints): ?>
        
            <div class="form-group">
                <label for="semester_points">
                    Баллы за семестр (0–70)
                </label>
        
                <input type="number"
                       name="semester_points"
                       id="semester_points"
                       min="0" max="70" step="1"
                       value="<?= htmlspecialchars(
                           (string) $semesterPoints
                       ) ?>"
                       <?= $mode !== 'absent' ? 'required' : '' ?>>
            </div>
        
            <div class="form-group"
                 id="assessment-group"
                 <?= $mode !== 'normal' ? 'hidden' : '' ?>>
        
                <label for="assessment_points">
                    Баллы за аттестацию (0–30)
                </label>
        
                <input type="number"
                       name="assessment_points"
                       id="assessment_points"
                       min="0" max="30" step="1"
                       value="<?= htmlspecialchars(
                           (string) $assessmentPoints
                       ) ?>"
                       <?= $mode === 'normal'
                           ? 'required' : 'disabled' ?>>
            </div>
        
        <?php else: ?>
        
            <div class="form-group"
                 id="grade-group"
                 <?= $mode === 'absent' ? 'hidden' : '' ?>>
        
                <label for="grade">Итоговая оценка</label>
        
                <select name="grade" id="grade"
                    <?= $mode === 'absent'
                        ? 'disabled' : 'required' ?>>
        
                    <option value="">Выберите оценку</option>
        
                    <?php foreach ([2, 3, 4, 5] as $value): ?>
                        <option value="<?= $value ?>"
                            <?= (string) $grade === (string) $value
                                ? 'selected' : '' ?>>
                            <?= $value ?>
                        </option>
                    <?php endforeach; ?>
        
                </select>
            </div>
        
        <?php endif; ?>

        <div class="grade-preview" aria-live="polite">
            <span class="muted">Предварительный результат</span>

            <div id="preview-result"
                 class="grade-preview-value">—</div>

            <div id="preview-description"
                 class="muted"></div>
        </div>

        <p class="muted result-note">
            Дата аттестации или неявки устанавливается автоматически при сохранении результата.
        </p>

        <div class="form-actions">

            <button type="submit" class="btn">
                Сохранить результат
            </button>

            <a class="btn btn-secondary"
               href="index.php?route=teacher/grades&amp;curriculum_id=<?= (int) $curriculum['id'] ?>">
                Отмена
            </a>

        </div>

    </form>

</section>

<script src="js/grade-form.js"></script>

<?php require __DIR__ . '/../layouts/teacher_footer.php'; ?>