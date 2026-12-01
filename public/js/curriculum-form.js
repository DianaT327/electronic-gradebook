const groupSelect = document.getElementById('group_id');
const subjectSelect = document.getElementById('subject_id');
const teacherSelect = document.getElementById('teacher_id');
const semesterInput = document.getElementById('semester');

const teacherHint = document.getElementById('teacher-hint');
const semesterHint = document.getElementById('semester-hint');

const teacherOptions = Array.from(teacherSelect.options)
    .filter(option => option.value !== '');

function filterTeachers() {
    const selectedTeacher = teacherSelect.value;
    const selectedSubject = subjectSelect.selectedOptions[0];
    const departmentId = selectedSubject?.dataset.department;

    teacherSelect.replaceChildren();

    teacherSelect.add(
        new Option('Выберите преподавателя', '')
    );

    if (!departmentId) {
        teacherSelect.disabled = true;
        teacherHint.textContent = 'Сначала выберите дисциплину.';
        return;
    }

    teacherSelect.disabled = false;

    let count = 0;

    teacherOptions.forEach(option => {
        const departments = option.dataset.departments.split(',');

        if (departments.includes(departmentId)) {
            teacherSelect.add(option.cloneNode(true));
            count++;
        }
    });

    const exists = Array.from(teacherSelect.options)
        .some(option => option.value === selectedTeacher);

    teacherSelect.value = exists ? selectedTeacher : '';

    teacherHint.textContent = count > 0
        ? 'Доступно преподавателей: ' + count
        : 'На данной кафедре нет преподавателей.';
}

function updateSemesterLimit() {
    const selectedGroup = groupSelect.selectedOptions[0];
    const duration = Number(selectedGroup?.dataset.duration);

    if (!duration) {
        semesterInput.max = 12;
        semesterHint.textContent = 'Выберите учебную группу.';
        return;
    }

    semesterInput.max = duration;

    if (!semesterInput.disabled &&
        Number(semesterInput.value) > duration) {

        semesterInput.value = duration;
    }

    semesterHint.textContent =
        'Допустимый диапазон: от 1 до ' + duration;
}

subjectSelect.addEventListener('change', filterTeachers);
groupSelect.addEventListener('change', updateSemesterLimit);

filterTeachers();
updateSemesterLimit();