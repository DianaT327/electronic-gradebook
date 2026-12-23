document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('grade-form');

    if (!form) {
        return;
    }

    const controlType = form.dataset.controlType;

    const mode = document.getElementById('mode');
    const semester = document.getElementById('semester_points');
    const assessment = document.getElementById('assessment_points');
    const assessmentGroup = document.getElementById('assessment-group');
    const grade = document.getElementById('grade');
	const gradeGroup = document.getElementById('grade-group');

    const result = document.getElementById('preview-result');
    const description = document.getElementById('preview-description');

    function isValid(value, min, max) {
        return value !== '' &&
            Number.isInteger(Number(value)) &&
            Number(value) >= min &&
            Number(value) <= max;
    }

    function calculateGrade(total) {
        if (total >= 80) return 5;
        if (total >= 60) return 4;
        if (total >= 40) return 3;
        return 2;
    }

    function showResult(value, text, status = '') {
        result.textContent = value;
        description.textContent = text;

        result.classList.remove(
            'preview-success',
            'preview-danger'
        );

        if (status !== '') {
            result.classList.add(status);
        }
    }

    function updateForm() {

        const currentMode = mode.value;
		
		if (semester) {
		    semester.required = currentMode !== 'absent';
		}

		if (assessment && assessmentGroup) {
		    const needsAssessment = currentMode === 'normal';

		    assessmentGroup.hidden = !needsAssessment;
		    assessment.disabled = !needsAssessment;
		    assessment.required = needsAssessment;
		}

		if (grade && gradeGroup) {
		    gradeGroup.hidden = currentMode === 'absent';
		    grade.disabled = currentMode === 'absent';
		    grade.required = currentMode !== 'absent';
		}

		if (currentMode === 'absent') {
		    showResult(
		        'Неявка',
		        'Академическая задолженность',
		        'preview-danger'
		    );

		    return;
		}

        if (currentMode === 'direct') {

            if (!isValid(grade.value, 2, 5)) {
                showResult('—', 'Выберите итоговую оценку.');
                return;
            }

            const value = Number(grade.value);

            showResult(
                String(value),
                value === 2
                    ? 'Академическая задолженность'
                    : 'Аттестация завершена',
                value === 2
                    ? 'preview-danger'
                    : 'preview-success'
            );

            return;
        }

        if (!isValid(semester.value, 0, 70)) {
            showResult('—', 'Введите от 0 до 70 семестровых баллов.');
            return;
        }

        const semesterPoints = Number(semester.value);

        if (currentMode === 'semester') {

            showResult(
                semesterPoints + ' / 70',
                'Итоговая аттестация ещё не завершена.'
            );

            return;
        }

        let total = semesterPoints;

        if (currentMode === 'automatic') {

            if (semesterPoints < 40) {
                showResult(
                    'Автомат недоступен',
                    'Необходимо набрать минимум 40 баллов.',
                    'preview-danger'
                );

                return;
            }

        } else {

            if (!isValid(assessment.value, 0, 30)) {
                showResult(
                    '—',
                    'Введите от 0 до 30 баллов за аттестацию.'
                );

                return;
            }

            total += Number(assessment.value);
        }

        const finalResult = controlType === 'CREDIT'
            ? (total >= 40 ? 'Зачтено' : 'Не зачтено')
            : String(calculateGrade(total));

        showResult(
            finalResult,
            'Сумма баллов: ' + total + ' / 100',
            total >= 40
                ? 'preview-success'
                : 'preview-danger'
        );
    }

    form.addEventListener('input', updateForm);
    form.addEventListener('change', updateForm);

    updateForm();
});