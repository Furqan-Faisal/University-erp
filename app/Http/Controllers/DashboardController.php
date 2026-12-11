<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $activeRole = session('active_role');
        $userRoles = session('user_roles', []);

        $view = 'dashboard.' . strtolower($activeRole);
        $data = [
            'activeRole' => $activeRole,
            'userRoles' => $userRoles,
        ];

        if ($activeRole === 'Admin') {
    // Helper: mock 7-point sparkline trend around a base value
    $generateSparkline = function ($baseValue) {
        $data = [];
        for ($i = 0; $i < 7; $i++) {
            $data[] = max(0, $baseValue * (1 + (rand(-15, 15) / 100)));
        }
        return $data;
    };

    // Helper: safe % growth between two numbers (for trend badges)
    $growthPct = function ($current, $previous) {
        if ($previous == 0) {
            return $current > 0 ? 100 : 0;
        }
        return round((($current - $previous) / $previous) * 100, 1);
    };

    $totalStudents = \App\Models\Student::count();
    $totalFaculty  = \App\Models\Teacher::count();
    $totalUsers    = \App\Models\User::count();
    $totalRevenue  = \App\Models\Payment::sum('amount_paid');
    $todayFees     = \App\Models\Payment::whereDate('created_at', Carbon::today())->sum('amount_paid');
    $pendingLeaves = \App\Models\LeaveApplication::where('status', 'pending')->count();

    // ----- This month vs last month (trend badges) -----
    $studentsThisMonth = \App\Models\Student::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count();
    $studentsLastMonth = \App\Models\Student::whereMonth('created_at', now()->subMonth()->month)->whereYear('created_at', now()->subMonth()->year)->count();

    $revenueThisMonth = \App\Models\Payment::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->sum('amount_paid');
    $revenueLastMonth = \App\Models\Payment::whereMonth('created_at', now()->subMonth()->month)->whereYear('created_at', now()->subMonth()->year)->sum('amount_paid');

    $usersThisMonth = \App\Models\User::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count();
    $usersLastMonth = \App\Models\User::whereMonth('created_at', now()->subMonth()->month)->whereYear('created_at', now()->subMonth()->year)->count();

    $data['stats'] = [
        'total_users'    => $totalUsers,
        'total_students' => $totalStudents,
        'total_faculty'  => $totalFaculty,
        'revenue'        => $totalRevenue,
        'today_fees'     => $todayFees,
        'pending_approvals' => $pendingLeaves,

        // Institution snapshot (NEW)
        'total_faculties'      => \App\Models\Faculty::count(),
        'total_departments'    => \App\Models\Department::count(),
        'total_programs'       => \App\Models\Program::count(),
        'pending_applications' => \App\Models\Application::where('status', 'pending')->count(),

        // Trend badges (NEW)
        'students_growth' => $growthPct($studentsThisMonth, $studentsLastMonth),
        'revenue_growth'  => $growthPct($revenueThisMonth, $revenueLastMonth),
        'users_growth'    => $growthPct($usersThisMonth, $usersLastMonth),

        // Sparkline Data
        'sparkline_users'      => $generateSparkline($totalUsers ?: 100),
        'sparkline_students'   => $generateSparkline($totalStudents ?: 100),
        'sparkline_faculty'    => $generateSparkline($totalFaculty ?: 50),
        'sparkline_revenue'    => $generateSparkline($totalRevenue ?: 500000),
        'sparkline_today_fees' => $generateSparkline($todayFees ?: 15000),
        'sparkline_pending'    => $generateSparkline($pendingLeaves ?: 5),
    ];

    // Monthly expenses & net profit
    $thisMonthExpenses = \App\Models\Expense::whereMonth('expense_date', now()->month)
        ->whereYear('expense_date', now()->year)
        ->sum('amount');

    $data['stats']['monthly_expenses'] = $thisMonthExpenses;
    $data['stats']['net_profit'] = $revenueThisMonth - $thisMonthExpenses;

    // Today's attendance % (NEW — Attendance model was unused before)
    $attendanceTotalToday   = \App\Models\Attendance::whereDate('date', Carbon::today())->count();
    $attendancePresentToday = \App\Models\Attendance::whereDate('date', Carbon::today())->where('status', 'present')->count();
    $data['stats']['attendance_today_pct'] = $attendanceTotalToday > 0
        ? round(($attendancePresentToday / $attendanceTotalToday) * 100, 1)
        : null;

    // This month's payroll total (NEW)
    $data['stats']['payroll_this_month'] = \App\Models\PayrollRun::where('month', now()->month)
        ->where('year', now()->year)
        ->sum('total_amount');

    // Expense breakdown by category (doughnut)
    $expensesByCategory = \App\Models\Expense::selectRaw('category, SUM(amount) as total')
        ->groupBy('category')
        ->pluck('total', 'category');

    $data['chartData']['expenseLabels'] = $expensesByCategory->keys()
        ->map(fn ($key) => \App\Models\Expense::categoryLabels()[$key] ?? ucfirst($key));
    $data['chartData']['expenseData'] = $expensesByCategory->values();

    // Revenue vs Expenses, last 6 months — expenses ab REAL hain (pehle rand() mock tha)
    $monthlyRevenue  = [];
    $monthlyExpenses = [];
    $revenueLabels   = [];
    for ($i = 5; $i >= 0; $i--) {
        $date = Carbon::now()->startOfMonth()->subMonths($i);
        $revenueLabels[] = $date->format('M');

        $monthlyRevenue[] = \App\Models\Payment::whereMonth('created_at', $date->month)
            ->whereYear('created_at', $date->year)
            ->sum('amount_paid');

        $monthlyExpenses[] = \App\Models\Expense::whereMonth('expense_date', $date->month)
            ->whereYear('expense_date', $date->year)
            ->sum('amount');
    }
    $data['chartData']['revenueLabels']   = $revenueLabels;
    $data['chartData']['monthlyRevenue']  = $monthlyRevenue;
    $data['chartData']['monthlyExpenses'] = $monthlyExpenses;

    // Program-wise student breakdown (doughnut)
    $programs = \App\Models\Program::withCount('students')->get();
    $data['chartData']['programLabels'] = $programs->pluck('name');
    $data['chartData']['programData']   = $programs->pluck('students_count');

    // Admissions trend — new students per month, last 6 months (NEW)
    $admissionLabels = [];
    $admissionData   = [];
    for ($i = 5; $i >= 0; $i--) {
        $date = Carbon::now()->startOfMonth()->subMonths($i);
        $admissionLabels[] = $date->format('M');
        $admissionData[] = \App\Models\Student::whereMonth('created_at', $date->month)
            ->whereYear('created_at', $date->year)
            ->count();
    }
    $data['chartData']['admissionLabels'] = $admissionLabels;
    $data['chartData']['admissionData']   = $admissionData;

    // Attendance trend — % present per day, last 7 days (NEW)
    $attendanceTrendLabels = [];
    $attendanceTrendData   = [];
    for ($i = 6; $i >= 0; $i--) {
        $date = Carbon::today()->subDays($i);
        $attendanceTrendLabels[] = $date->format('D');
        $total   = \App\Models\Attendance::whereDate('date', $date)->count();
        $present = \App\Models\Attendance::whereDate('date', $date)->where('status', 'present')->count();
        $attendanceTrendData[] = $total > 0 ? round(($present / $total) * 100, 1) : 0;
    }
    $data['chartData']['attendanceTrendLabels'] = $attendanceTrendLabels;
    $data['chartData']['attendanceTrendData']   = $attendanceTrendData;

    // Application status breakdown (NEW)
    $appStatusLabels = ['pending' => 'Pending', 'in_progress' => 'In Progress', 'resolved' => 'Resolved', 'rejected' => 'Rejected'];
    $appStatusCounts = \App\Models\Application::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

    $data['chartData']['applicationLabels'] = array_values($appStatusLabels);
    $data['chartData']['applicationData'] = collect(array_keys($appStatusLabels))
        ->map(fn ($key) => $appStatusCounts[$key] ?? 0)->values();

    // Top 5 programs by revenue collected (NEW)
    $topPrograms = \App\Models\Payment::join('fee_challans', 'payments.fee_challan_id', '=', 'fee_challans.id')
        ->join('students', 'fee_challans.student_id', '=', 'students.id')
        ->join('programs', 'students.program_id', '=', 'programs.id')
        ->selectRaw('programs.name as program_name, SUM(payments.amount_paid) as total_revenue')
        ->groupBy('programs.id', 'programs.name')
        ->orderByDesc('total_revenue')
        ->limit(5)
        ->get();

    $maxProgramRevenue = $topPrograms->max('total_revenue') ?: 1;
    $data['topPrograms'] = $topPrograms->map(function ($p) use ($maxProgramRevenue) {
        return (object) [
            'name'    => $p->program_name,
            'revenue' => $p->total_revenue,
            'percent' => round(($p->total_revenue / $maxProgramRevenue) * 100),
        ];
    });

    // ----- Recent Activity: users + enrollments + payments + leaves + applications -----
    $users = \App\Models\User::orderBy('created_at', 'desc')->limit(10)->get()->map(fn ($u) => (object) [
        'name' => $u->name,
        'action' => 'Registered an account',
        'created_at' => $u->created_at,
        'status' => 'Completed',
    ]);

    $enrollments = \App\Models\Enrollment::with(['student.user', 'subjectOffering.subject'])
        ->orderBy('created_at', 'desc')->limit(10)->get()->map(fn ($e) => (object) [
        'name' => $e->student->user->name ?? 'Student',
        'action' => 'Enrolled in ' . ($e->subjectOffering->subject->name ?? 'a course'),
        'created_at' => $e->created_at,
        'status' => 'Completed',
    ]);

    $payments = \App\Models\Payment::with(['feeChallan.student.user'])
        ->orderBy('created_at', 'desc')->limit(10)->get()->map(fn ($p) => (object) [
        'name' => $p->feeChallan->student->user->name ?? 'Student',
        'action' => 'Made a payment of PKR ' . number_format($p->amount_paid, 2),
        'created_at' => $p->created_at,
        'status' => 'Completed',
    ]);

    $leaves = \App\Models\LeaveApplication::with('enrollment.student')
        ->orderBy('created_at', 'desc')->limit(10)->get()->map(function ($l) {
        $student = $l->enrollment->student ?? null;
        return (object) [
            'name' => $student ? trim($student->first_name . ' ' . $student->last_name) : 'Student',
            'action' => 'Requested leave for ' . \Carbon\Carbon::parse($l->date)->format('M d'),
            'created_at' => $l->created_at,
            'status' => ucfirst($l->status),
        ];
    });

    $applications = \App\Models\Application::with('student')
        ->orderBy('created_at', 'desc')->limit(10)->get()->map(function ($a) {
        return (object) [
            'name' => $a->student ? trim($a->student->first_name . ' ' . $a->student->last_name) : 'Student',
            'action' => 'Filed application: ' . ($a->subject ?: (\App\Models\Application::categoryLabels()[$a->category] ?? 'Application')),
            'created_at' => $a->created_at,
            'status' => ucfirst(str_replace('_', ' ', $a->status)),
        ];
    });

    $data['recentActivities'] = $users->concat($enrollments)->concat($payments)
        ->concat($leaves)->concat($applications)
        ->sortByDesc('created_at')->take(15);
}

        if ($activeRole === 'Registrar') {
            $data['stats'] = [
                'total_students' => \App\Models\Student::count(),
                'total_faculty' => \App\Models\Teacher::count(),
                'total_programs' => \App\Models\Program::count(),
                'active_enrollments' => \App\Models\Enrollment::count(),
                'pending_leaves' => \App\Models\LeaveApplication::where('status', 'pending')->count(),
                'total_subjects' => \App\Models\Subject::count(),
            ];

            $programs = \App\Models\Program::withCount('students')->get();
            $data['chartData'] = [
                'programLabels' => $programs->pluck('name'),
                'programData' => $programs->pluck('students_count'),
            ];

            $data['recentActivities'] = \App\Models\Enrollment::with(['student.user', 'subjectOffering.subject'])
                ->orderByDesc('created_at')->limit(10)->get()->map(fn ($e) => (object) [
                    'name' => $e->student->user->name ?? 'Student',
                    'action' => 'Enrolled in ' . ($e->subjectOffering->subject->name ?? 'a course'),
                    'created_at' => $e->created_at,
                    'status' => 'Completed',
                ]);
        }

        if ($activeRole === 'Accountant') {
            $thisMonthExpenses = \App\Models\Expense::whereMonth('expense_date', now()->month)
                ->whereYear('expense_date', now()->year)
                ->sum('amount');

            $data['stats'] = [
                'revenue' => \App\Models\Payment::sum('amount_paid'),
                'today_fees' => \App\Models\Payment::whereDate('created_at', Carbon::today())->sum('amount_paid'),
                'unpaid_challans' => \App\Models\FeeChallan::where('status', 'unpaid')->count(),
                'overdue_challans' => \App\Models\FeeChallan::where('status', 'overdue')->count(),
                'total_students' => \App\Models\Student::count(),
                'monthly_expenses' => $thisMonthExpenses,
                'net_profit' => \App\Models\Payment::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->sum('amount_paid') - $thisMonthExpenses,
            ];

            $monthlyRevenue = [];
            $revenueLabels = [];
            for ($i = 5; $i >= 0; $i--) {
                $date = Carbon::now()->startOfMonth()->subMonths($i);
                $revenueLabels[] = $date->format('M');
                $monthlyRevenue[] = \App\Models\Payment::whereMonth('created_at', $date->month)
                    ->whereYear('created_at', $date->year)->sum('amount_paid');
            }
            $data['chartData'] = ['revenueLabels' => $revenueLabels, 'monthlyRevenue' => $monthlyRevenue];

            $data['recentActivities'] = \App\Models\Payment::with('feeChallan.student.user')
                ->orderByDesc('created_at')->limit(10)->get()->map(fn ($p) => (object) [
                    'name' => $p->feeChallan->student->user->name ?? 'Student',
                    'action' => 'Paid PKR ' . number_format($p->amount_paid, 2),
                    'created_at' => $p->created_at,
                    'status' => 'Completed',
                ]);
        }

        if ($activeRole === 'HOD') {
            $departmentId = auth()->user()->employee?->department_id;

            $data['stats'] = [
                'department_teachers' => \App\Models\Employee::where('department_id', $departmentId)->whereHas('teacher')->count(),
                'department_students' => \App\Models\Student::whereHas('program', fn ($q) => $q->where('department_id', $departmentId))->count(),
                'department_programs' => \App\Models\Program::where('department_id', $departmentId)->count(),
                'pending_applications' => \App\Models\Application::where('assigned_to', auth()->id())->where('status', 'in_progress')->count(),
                'pending_leaves' => \App\Models\LeaveApplication::where('status', 'pending')
                    ->whereHas('enrollment.subjectOffering.teacher.employee', fn ($q) => $q->where('department_id', $departmentId))
                    ->count(),
            ];

            $data['recentActivities'] = \App\Models\Application::where('assigned_to', auth()->id())
                ->with('student')->orderByDesc('created_at')->limit(10)->get()->map(fn ($a) => (object) [
                    'name' => $a->student->first_name . ' ' . $a->student->last_name,
                    'action' => 'Application: ' . $a->subject,
                    'created_at' => $a->created_at,
                    'status' => ucfirst($a->status),
                ]);
        }

        if ($activeRole === 'Dean') {
            $facultyId = auth()->user()->employee?->department?->faculty_id;

            $data['stats'] = [
                'faculty_departments' => \App\Models\Department::where('faculty_id', $facultyId)->count(),
                'faculty_teachers' => \App\Models\Employee::whereHas('department', fn ($q) => $q->where('faculty_id', $facultyId))->whereHas('teacher')->count(),
                'faculty_students' => \App\Models\Student::whereHas('program.department', fn ($q) => $q->where('faculty_id', $facultyId))->count(),
                'faculty_programs' => \App\Models\Program::whereHas('department', fn ($q) => $q->where('faculty_id', $facultyId))->count(),
                'pending_applications' => \App\Models\Application::where('assigned_to', auth()->id())->where('status', 'in_progress')->count(),
            ];

            $data['recentActivities'] = \App\Models\Application::where('assigned_to', auth()->id())
                ->with('student')->orderByDesc('created_at')->limit(10)->get()->map(fn ($a) => (object) [
                    'name' => $a->student->first_name . ' ' . $a->student->last_name,
                    'action' => 'Application: ' . $a->subject,
                    'created_at' => $a->created_at,
                    'status' => ucfirst($a->status),
                ]);
        }

        if ($activeRole === 'Teacher') {
            $teacher = auth()->user()->employee?->teacher;

            if ($teacher) {
                $offeringIds = \App\Models\SubjectOffering::where('teacher_id', $teacher->id)->pluck('id');

                $data['stats'] = [
                    'my_classes' => $offeringIds->count(),
                    'my_students' => \App\Models\Enrollment::whereIn('subject_offering_id', $offeringIds)->distinct('student_id')->count('student_id'),
                    'pending_leaves' => \App\Models\LeaveApplication::where('status', 'pending')
                        ->whereHas('enrollment.subjectOffering', fn ($q) => $q->where('teacher_id', $teacher->id))->count(),
                    'pending_applications' => \App\Models\Application::where('assigned_to', auth()->id())->where('status', 'in_progress')->count(),
                ];

                $data['recentActivities'] = \App\Models\LeaveApplication::whereHas('enrollment.subjectOffering', fn ($q) => $q->where('teacher_id', $teacher->id))
                    ->with('enrollment.student')->orderByDesc('created_at')->limit(10)->get()->map(fn ($l) => (object) [
                        'name' => $l->enrollment->student->first_name . ' ' . $l->enrollment->student->last_name,
                        'action' => 'Leave request for ' . $l->date,
                        'created_at' => $l->created_at,
                        'status' => ucfirst($l->status),
                    ]);
            }
        }

        if ($activeRole === 'ExamController') {
            $data['stats'] = [
                'pending_approvals' => \App\Models\CourseResultSubmission::where('status', 'submitted')->count(),
                'approved_courses' => \App\Models\CourseResultSubmission::where('status', 'approved')->count(),
                'scheduled_exams' => \App\Models\ExamSchedule::count(),
                'total_courses' => \App\Models\SubjectOffering::count(),
            ];

            $data['recentActivities'] = \App\Models\CourseResultSubmission::with('subjectOffering.subject')
                ->orderByDesc('updated_at')->limit(10)->get()->map(fn ($s) => (object) [
                    'name' => $s->subjectOffering->subject->name ?? 'Course',
                    'action' => 'Result status: ' . ucfirst($s->status),
                    'created_at' => $s->updated_at,
                    'status' => ucfirst($s->status),
                ]);
        }

        if ($activeRole === 'Student') {
            $data = array_merge($data, $this->studentDashboardData());
        }

        // ================= System Status panel =================
        $lastActivityAt = isset($data['recentActivities']) && $data['recentActivities']->count() > 0
            ? $data['recentActivities']->first()->created_at
            : null;

        $activeStudents = DB::table('sessions')
            ->join('users', 'sessions.user_id', '=', 'users.id')
            ->join('students', 'students.user_id', '=', 'users.id')
            ->where('sessions.last_activity', '>=', now()->subMinutes(15)->getTimestamp())
            ->distinct('users.id')
            ->count('users.id');

        $dbStart = microtime(true);
        try {
            DB::select('select 1');
            $dbHealthy = true;
        } catch (\Throwable $e) {
            $dbHealthy = false;
        }
        $dbResponseMs = round((microtime(true) - $dbStart) * 1000, 1);

        $data['systemStatus'] = [
            'operational' => $dbHealthy,
            'last_activity_at' => $lastActivityAt,
            'active_students' => $activeStudents,
            'db_response_ms' => $dbResponseMs,
        ];

        return view($view, $data);
    }

    public function switchRole(Request $request)
    {
        $request->validate(['role' => 'required|string']);

        $userRoles = session('user_roles', []);

        if (!in_array($request->role, $userRoles)) {
            abort(403, 'You are not assigned this role.');
        }

        session(['active_role' => $request->role]);

        return redirect()->route('dashboard', ['role' => strtolower($request->role)]);
    }

    /**
     * Everything the student dashboard needs, computed fresh on every load.
     */
    private function studentDashboardData(): array
    {
        $student = auth()->user()->student;

        if (! $student) {
            return ['student' => null];
        }

        $enrollments = $student->enrollments()
            ->with(['subjectOffering.subject', 'subjectOffering.section', 'subjectOffering.timetables'])
            ->get();

        $summaries = $student->academicSummaries()
            ->with('semester.academicSession')
            ->get()
            ->sortBy(fn ($s) => $s->semester->semester_number);

        $latestSummary = $summaries->last();

        $approvedResults = \App\Models\CourseResult::whereIn('enrollment_id', $enrollments->pluck('id'))
            ->with('grade', 'enrollment.subjectOffering.subject')
            ->get();

        $passCredits = $approvedResults
            ->filter(fn ($r) => $r->grade && $r->grade->gpa_point > 0)
            ->sum(fn ($r) => $r->enrollment->subjectOffering->subject->credit_hours ?? 0);

        $fGrades = $approvedResults->filter(fn ($r) => $r->grade?->letter === 'F')->count();

        $today = Carbon::now()->format('l');
        $todayClasses = $enrollments->flatMap(fn ($en) => $en->subjectOffering->timetables)
            ->filter(fn ($t) => $t->day_of_week === $today)
            ->sortBy('start_time');

        $upcomingFee = $student->feeChallans()
            ->with('feeStructure', 'payments')
            ->where('status', '!=', 'paid')
            ->orderBy('due_date')
            ->first();

            $attendanceRecords = \App\Models\Attendance::whereIn('enrollment_id', $enrollments->pluck('id'))->get();
        $totalAttendance   = $attendanceRecords->count();
        $presentCount      = $attendanceRecords->where('status', 'present')->count();
        $absentCount       = $attendanceRecords->where('status', 'absent')->count();
        $leaveCount        = $attendanceRecords->whereIn('status', ['late', 'leave'])->count();

        $attendancePercent = $totalAttendance > 0 ? round(($presentCount / $totalAttendance) * 100) : 0;
        $absentPercent     = $totalAttendance > 0 ? round(($absentCount / $totalAttendance) * 100) : 0;
        $leavePercent      = $totalAttendance > 0 ? round(($leaveCount / $totalAttendance) * 100) : 0;

        return [
            'student' => $student,
            'currentCgpa' => $latestSummary?->cgpa,
            'currentSgpa' => $latestSummary?->sgpa,
            'passCredits' => $passCredits,
            'fGrades' => $fGrades,
            'todayClasses' => $todayClasses,
            'gpaSummaries' => $summaries,
            'upcomingFee' => $upcomingFee,
            'totalAttendance'   => $totalAttendance,
            'attendancePercent' => $attendancePercent,
            'absentPercent'     => $absentPercent,
            'leavePercent'      => $leavePercent,
        ];
    }

    /**
     * Percentage change between two numbers. Returns 100 when previous was
     * zero and current is positive, and 0 when both are zero.
     */
    private function percentChange($current, $previous): float
    {
        if ($previous == 0) {
            return $current > 0 ? 100.0 : 0.0;
        }
        return round((($current - $previous) / $previous) * 100, 1);
    }
}
