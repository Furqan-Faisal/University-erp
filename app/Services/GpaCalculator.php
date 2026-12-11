<?php

namespace App\Services;

use App\Models\Semester;
use App\Models\Student;
use App\Models\StudentAcademicSummary;

class GpaCalculator
{
    /**
     * Recompute one student's SGPA (this semester only) and CGPA (this semester
     * and every earlier one, by semester_number) from their currently-approved
     * course results, then store it in student_academic_summaries.
     *
     * Only counts subjects whose course result submission is 'approved' — a
     * subject still awaiting approval simply isn't counted yet, so the GPA
     * reflects whatever is officially locked in at the time this runs.
     */
    public static function recalculateForStudentSemester(Student $student, Semester $semester): StudentAcademicSummary
    {
        $sgpa = self::weightedGpa($student, function ($query) use ($semester) {
            $query->where('semester_id', $semester->id);
        });

        $cgpa = $semester->semester_number === null
            ? $sgpa
            : self::weightedGpa($student, function ($query) use ($semester) {
                $query->where('semester_number', '<=', $semester->semester_number);
            });

        return StudentAcademicSummary::updateOrCreate(
            ['student_id' => $student->id, 'semester_id' => $semester->id],
            ['sgpa' => $sgpa, 'cgpa' => $cgpa]
        );
    }

    /**
     * credit-hour weighted average of grade points, across approved course
     * results only, for whichever semesters the given filter matches.
     */
    private static function weightedGpa(Student $student, callable $semesterFilter): ?float
    {
        $enrollments = $student->enrollments()
            ->whereHas('subjectOffering.semester', $semesterFilter)
            ->with(['subjectOffering.subject', 'subjectOffering.courseResultSubmission', 'courseResult.grade'])
            ->get()
            ->filter(fn ($e) => $e->subjectOffering->courseResultSubmission?->status === 'approved'
                && $e->courseResult?->grade);

        $creditSum = $enrollments->sum(fn ($e) => $e->subjectOffering->subject->credit_hours ?? 0);

        if ($creditSum <= 0) {
            return null;
        }

        $pointSum = $enrollments->sum(
            fn ($e) => ($e->subjectOffering->subject->credit_hours ?? 0) * $e->courseResult->grade->gpa_point
        );

        return round($pointSum / $creditSum, 2);
    }
}
