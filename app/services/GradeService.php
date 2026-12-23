<?php

class GradeService
{
    public const MAX_SEMESTER_POINTS = 70;
    public const MAX_ASSESSMENT_POINTS = 30;
    public const PASS_POINTS = 40;

    public function calculateGrade(int $totalPoints): int
    {
        if ($totalPoints < 0 || $totalPoints > 100) {
            throw new InvalidArgumentException(
                'Сумма баллов должна быть от 0 до 100.'
            );
        }

        if ($totalPoints >= 80) {
            return 5;
        }

        if ($totalPoints >= 60) {
            return 4;
        }

        if ($totalPoints >= self::PASS_POINTS) {
            return 3;
        }

        return 2;
    }

    public function calculateCredit(int $totalPoints): bool
    {
        if ($totalPoints < 0 || $totalPoints > 100) {
            throw new InvalidArgumentException(
                'Сумма баллов должна быть от 0 до 100.'
            );
        }

        return $totalPoints >= self::PASS_POINTS;
    }
    
    private function validateInteger(
        mixed $value,
        int $min,
        int $max,
        string $fieldName
        ): int
        {
            if (!is_int($value) && !is_string($value)) {
                throw new InvalidArgumentException(
                    $fieldName . ': необходимо ввести целое число.'
                    );
            }
            
            $result = filter_var(
                $value,
                FILTER_VALIDATE_INT,
                [
                    'options' => [
                        'min_range' => $min,
                        'max_range' => $max
                    ]
                ]
                );
            
            if ($result === false) {
                throw new InvalidArgumentException(
                    $fieldName . ': допустимое целое число от '
                    . $min . ' до ' . $max . '.'
                    );
            }
            
            return $result;
    }
    
    public function validateSemesterPoints(mixed $value): int
    {
        return $this->validateInteger(
            $value,
            0,
            self::MAX_SEMESTER_POINTS,
            'Баллы за семестр'
            );
    }
    
    public function validateAssessmentPoints(mixed $value): int
    {
        return $this->validateInteger(
            $value,
            0,
            self::MAX_ASSESSMENT_POINTS,
            'Баллы за аттестацию'
            );
    }
    
    public function validateGrade(mixed $value): int
    {
        return $this->validateInteger(
            $value,
            2,
            5,
            'Оценка'
            );
    }
    
    public function prepareSemesterResult(
        string $controlType,
        mixed $semesterPoints
        ): array
        {
            if (!in_array($controlType, ['EXAM', 'CREDIT'], true)) {
                throw new InvalidArgumentException(
                    'Для данной формы контроля семестровые баллы не предусмотрены.'
                    );
            }
            
            $semesterPoints = $this->validateSemesterPoints(
                $semesterPoints
                );
            
            return [
                'semester_points' => $semesterPoints,
                'assessment_points' => null,
                'grade' => null,
                'credit_result' => null,
                'is_automatic' => false,
                'assessment_date' => null
            ];
    }
    
    public function prepareAssessmentResult(
        string $controlType,
        mixed $semesterPoints,
        mixed $assessmentPoints,
        bool $isAutomatic
        ): array
        {
            if (!in_array($controlType, ['EXAM', 'CREDIT'], true)) {
                throw new InvalidArgumentException(
                    'Для данной формы контроля балльная аттестация не предусмотрена.'
                    );
            }
            
            $semesterPoints = $this->validateSemesterPoints(
                $semesterPoints
                );
            
            if ($isAutomatic) {
                
                if ($semesterPoints < self::PASS_POINTS) {
                    throw new InvalidArgumentException(
                        'Для автоматической аттестации необходимо набрать минимум 40 семестровых баллов.'
                        );
                }
                
                if ($assessmentPoints !== null && $assessmentPoints !== '') {
                    throw new InvalidArgumentException(
                        'При автоматической аттестации баллы за аттестацию не указываются.'
                        );
                }
                
                $assessmentPoints = null;
                $totalPoints = $semesterPoints;
                
            } else {
                
                $assessmentPoints = $this->validateAssessmentPoints(
                    $assessmentPoints
                    );
                
                $totalPoints = $semesterPoints + $assessmentPoints;
            }
            
            $grade = null;
            $creditResult = null;
            
            if ($controlType === 'EXAM') {
                $grade = $this->calculateGrade($totalPoints);
            }
            
            if ($controlType === 'CREDIT') {
                $creditResult = (int) $this->calculateCredit(
                    $totalPoints
                    );
            }
            
            return [
                'semester_points' => $semesterPoints,
                'assessment_points' => $assessmentPoints,
                'grade' => $grade,
                'credit_result' => $creditResult,
                'is_automatic' => $isAutomatic,
                'assessment_date' => date('Y-m-d')
            ];
    }
    
    public function prepareAbsenceResult(
        string $controlType,
        mixed $semesterPoints
        ): array {
            if (!in_array(
                $controlType,
                ['EXAM', 'CREDIT', 'DIFF_CREDIT', 'COURSEWORK'],
                true
                )) {
                    throw new InvalidArgumentException(
                        'Некорректная форма контроля.'
                        );
                }
                
                $points = null;
                
                if (
                    in_array($controlType, ['EXAM', 'CREDIT'], true)
                    && $semesterPoints !== null
                    && $semesterPoints !== ''
                    ) {
                        $points = $this->validateSemesterPoints($semesterPoints);
                    }
                    
                    return [
                        'semester_points' => $points,
                        'assessment_points' => null,
                        'grade' => null,
                        'credit_result' => null,
                        'is_automatic' => false,
                        'assessment_date' => null,
                        'unexcused_absence_date' => date('Y-m-d')
                    ];
    }
    
    public function prepareDirectResult(
        string $controlType,
        mixed $grade
        ): array
        {
            if (!in_array(
                $controlType,
                ['DIFF_CREDIT', 'COURSEWORK'],
                true
                )) {
                    throw new InvalidArgumentException(
                        'Для данной формы контроля прямое выставление оценки не предусмотрено.'
                        );
                }
                
                $grade = $this->validateGrade($grade);
                
                return [
                    'semester_points' => null,
                    'assessment_points' => null,
                    'grade' => $grade,
                    'credit_result' => null,
                    'is_automatic' => false,
                    'assessment_date' => date('Y-m-d')
                ];
    }
}