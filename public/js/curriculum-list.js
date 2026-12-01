const groupFilter = document.getElementById('filter-group');
const semesterFilter = document.getElementById('filter-semester');
const resetButton = document.getElementById('reset-filters');

const rows = document.querySelectorAll('#curriculum-table tr');

const visibleCount = document.getElementById('visible-count');
const noResults = document.getElementById('no-results');

function filterCurriculum() {
    const group = groupFilter.value;
    const semester = semesterFilter.value;

    let count = 0;

    rows.forEach(row => {
        const matchesGroup =
            group === '' || row.dataset.group === group;

        const matchesSemester =
            semester === '' || row.dataset.semester === semester;

        const visible = matchesGroup && matchesSemester;

        row.style.display = visible ? '' : 'none';

        if (visible) {
            count++;
        }
    });

    visibleCount.textContent = count;
    noResults.hidden = count !== 0;
}

groupFilter.addEventListener('change', filterCurriculum);
semesterFilter.addEventListener('change', filterCurriculum);

resetButton.addEventListener('click', () => {
    groupFilter.value = '';
    semesterFilter.value = '';

    filterCurriculum();
});

filterCurriculum();