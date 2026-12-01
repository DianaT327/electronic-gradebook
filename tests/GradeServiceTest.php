<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Доступ запрещён.');
}

require_once __DIR__ . '/../app/services/GradeService.php';

$service = new GradeService();

$passed = 0;
$failed = 0;

function check(
    string $name,
    mixed $expected,
    mixed $actual
): void
{
    global $passed, $failed;

    if ($expected === $actual) {
        echo "[PASS] $name" . PHP_EOL;
        $passed++;
    } else {
        echo "[FAIL] $name" . PHP_EOL;
        $failed++;
    }
}

function checkException(
    string $name,
    callable $action
): void
{
    global $passed, $failed;

    try {
        $action();

        echo "[FAIL] $name" . PHP_EOL;
        $failed++;

    } catch (InvalidArgumentException $e) {
        echo "[PASS] $name" . PHP_EOL;
        $passed++;
    }
}

$cases = [
    0 => 2,
    39 => 2,
    40 => 3,
    59 => 3,
    60 => 4,
    79 => 4,
    80 => 5,
    100 => 5
];

foreach ($cases as $points => $expected) {
    check(
        "Grade for $points points",
        $expected,
        $service->calculateGrade($points)
    );
}

check('Credit: 39 points', false,
    $service->calculateCredit(39));

check('Credit: 40 points', true,
    $service->calculateCredit(40));

check('Pending semester result', [
    'semester_points' => 56,
    'assessment_points' => null,
    'grade' => null,
    'credit_result' => null,
    'is_automatic' => false,
    'assessment_date' => null
], $service->prepareSemesterResult('EXAM', 56));

check('Exam: 55 + 25', 5,
    $service->prepareAssessmentResult(
        'EXAM', 55, 25, false
    )['grade']);

check('Automatic exam: 65 points', 4,
    $service->prepareAssessmentResult(
        'EXAM', 65, null, true
    )['grade']);

check('Automatic credit: 40 points', 1,
    $service->prepareAssessmentResult(
        'CREDIT', 40, null, true
    )['credit_result']);

check('Differentiated credit', 4,
    $service->prepareDirectResult(
        'DIFF_CREDIT', 4
    )['grade']);

check('Coursework', 5,
    $service->prepareDirectResult(
        'COURSEWORK', 5
    )['grade']);

checkException('Semester points: 71',
    fn() => $service->validateSemesterPoints(71));

checkException('Assessment points: 31',
    fn() => $service->validateAssessmentPoints(31));

checkException('Negative points',
    fn() => $service->validateSemesterPoints(-1));

checkException('Fractional points',
    fn() => $service->validateSemesterPoints('4.5'));

checkException('Automatic exam: 39 points',
    fn() => $service->prepareAssessmentResult(
        'EXAM', 39, null, true
    ));

checkException('Automatic exam with assessment points',
    fn() => $service->prepareAssessmentResult(
        'EXAM', 65, 10, true
    ));

checkException('Invalid grade: 6',
    fn() => $service->validateGrade(6));

checkException('Direct grade for exam',
    fn() => $service->prepareDirectResult('EXAM', 5));

echo PHP_EOL;
echo "Total: " . ($passed + $failed) . PHP_EOL;
echo "Passed: $passed" . PHP_EOL;
echo "Failed: $failed" . PHP_EOL;

exit($failed === 0 ? 0 : 1);