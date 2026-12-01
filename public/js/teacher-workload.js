document.addEventListener('DOMContentLoaded', function () {

    const groupFilter = document.getElementById('group-filter');
    const semesterFilter = document.getElementById('semester-filter');
    const resetButton = document.getElementById('reset-filters');
    const table = document.getElementById('workload-table');
    const countLabel = document.getElementById('workload-count');
    const emptyMessage = document.getElementById('workload-empty');

    if (!table) {
        return;
    }

    const rows = table.querySelectorAll('tbody tr');

    function applyFilters() {

        const selectedGroup = groupFilter.value;
        const selectedSemester = semesterFilter.value;

        let visibleCount = 0;

        rows.forEach(function (row) {

            const matchesGroup =
                selectedGroup === '' ||
                row.dataset.group === selectedGroup;

            const matchesSemester =
                selectedSemester === '' ||
                row.dataset.semester === selectedSemester;

            const isVisible = matchesGroup && matchesSemester;

            row.hidden = !isVisible;

            if (isVisible) {
                visibleCount++;
            }
        });

        countLabel.textContent =
            'Показано записей: ' + visibleCount +
            ' из ' + rows.length;

        emptyMessage.hidden = visibleCount !== 0;
    }

    groupFilter.addEventListener('change', applyFilters);

    semesterFilter.addEventListener('change', applyFilters);

    resetButton.addEventListener('click', function () {

        groupFilter.value = '';
        semesterFilter.value = '';

        applyFilters();
    });

    applyFilters();
});