@php
    // $activeRole and $userRoles already come from the navbar partial,
    // but we re-read them here too in case the sidebar is ever included alone.
    $activeRole = session('active_role');
    $userRoles = session('user_roles', []);
@endphp

<!-- Sidebar -->
<div class="sidebar d-flex flex-column flex-shrink-0">
    <div class="sidebar-brand d-flex align-items-center px-4 py-3 mb-2 border-bottom"
        style="border-color: var(--erp-border-color) !important;">
        <div class="logo-icon bg-primary bg-gradient text-white rounded d-flex align-items-center justify-content-center me-2"
            style="width: 32px; height: 32px;">
            <span class="material-symbols-outlined fs-5">school</span>
        </div>
        <span class="fs-5 fw-bold text-dark tracking-wide">Falconic ERP</span>
    </div>

    <div class="sidebar-heading px-4">
        {{ $activeRole }} Menu
    </div>

    <ul class="nav flex-column mb-auto py-2">

        <li class="nav-item">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }} "
                aria-current="page">
                <span class="material-symbols-outlined">dashboard</span>
                Dashboard
            </a>
        </li>


        {{-- Admin + Registrar: full academic/organization management menu --}}
        @if (in_array($activeRole, ['Admin', 'Registrar']))
            <li class="nav-item">
                <a href="{{ route('faculties.index') }}"
                    class="nav-link {{ request()->routeIs('faculties.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">school</span>
                    Faculties
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('departments.index') }}"
                    class="nav-link {{ request()->routeIs('departments.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">apartment</span>
                    Departments
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('programs.index') }}"
                    class="nav-link {{ request()->routeIs('programs.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">book</span>
                    Programs
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('academic-sessions.index') }}"
                    class="nav-link {{ request()->routeIs('academic-sessions.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">calendar_month</span>
                    Academic Sessions
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('semesters.index') }}"
                    class="nav-link {{ request()->routeIs('semesters.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">event_note</span>
                    Semesters
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('employees.index') }}"
                    class="nav-link {{ request()->routeIs('employees.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">group</span>
                    Employees
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('students.index') }}"
                    class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">person</span>
                    Students
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admissions.applications.index') }}"
                    class="nav-link {{ request()->routeIs('admissions.applications.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">assignment_ind</span>
                    Admissions
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('subjects.index') }}"
                    class="nav-link {{ request()->routeIs('subjects.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">subject</span>
                    Subjects
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('program-subjects.index') }}"
                    class="nav-link {{ request()->routeIs('program-subjects.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">collections_bookmark</span>
                    Program Subjects
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('sections.index') }}"
                    class="nav-link {{ request()->routeIs('sections.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">view_list</span>
                    Sections
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('subject-offerings.index') }}"
                    class="nav-link {{ request()->routeIs('subject-offerings.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">view_list</span>
                    Subject Offerings
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('enrollments.index') }}"
                    class="nav-link {{ request()->routeIs('enrollments.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">how_to_reg</span>
                    Enrollments
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('timetables.index') }}"
                    class="nav-link {{ request()->routeIs('timetables.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">schedule</span>
                    Timetable
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('exam-types.index') }}"
                    class="nav-link {{ request()->routeIs('exam-types.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">quiz</span>
                    Exam Types
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('applications.assigned.index') }}"
                    class="nav-link {{ request()->routeIs('applications.assigned.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">inbox</span>
                    Assigned Applications
                </a>
            </li>
            {{-- Admin: --}}
            @if ($activeRole === 'Admin')
                <li class="nav-item">
                    <a href="{{ route('grades.index') }}"
                        class="nav-link {{ request()->routeIs('grades.*') ? 'active' : '' }}">
                        <span class="material-symbols-outlined">grade</span>
                        Grading Scale
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('applications.index') }}"
                        class="nav-link {{ request()->routeIs('applications.index') || request()->routeIs('applications.show') ? 'active' : '' }}">
                        <span class="material-symbols-outlined">inbox</span>
                        Student Applications
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('notification-log.index') }}"
                        class="nav-link {{ request()->routeIs('notification-log.*') ? 'active' : '' }}">
                        <span class="material-symbols-outlined">history</span>
                        Notification Log
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('send-email.create') }}"
                        class="nav-link {{ request()->routeIs('send-email.*') ? 'active' : '' }}">
                        <span class="material-symbols-outlined">mail</span>
                        Send Email
                    </a>
                </li>
            @endif
        @endif

        {{-- Accountant: Fee Management module (built in a later phase) --}}
        @if (in_array($activeRole, ['Admin', 'Accountant']))
            <li class="nav-item">
                <a href="{{ route('payment-methods.index') }}"
                    class="nav-link {{ request()->routeIs('payment-methods.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">credit_card</span>
                    Payment Methods
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('fee-structures.index') }}"
                    class="nav-link {{ request()->routeIs('fee-structures.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">receipt_long</span>
                    Fee Structures
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('fee-challans.index') }}"
                    class="nav-link {{ request()->routeIs('fee-challans.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">description</span>
                    Fee Challans
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('payments.index') }}"
                    class="nav-link {{ request()->routeIs('payments.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">paid</span>
                    Payments
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('expenses.index') }}"
                    class="nav-link {{ request()->routeIs('expenses.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">receipt</span>
                    Expenses
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('payroll.index') }}"
                    class="nav-link {{ request()->routeIs('payroll.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">payments</span>
                    Payroll
                </a>
            </li>


            @if (in_array($activeRole, ['Accountant']))
                <li class="nav-item">
                    <a href="{{ route('applications.assigned.index') }}"
                        class="nav-link {{ request()->routeIs('applications.assigned.*') ? 'active' : '' }}">
                        <span class="material-symbols-outlined">inbox</span>
                        Assigned Applications
                    </a>
                </li>
            @endif
        @endif

        {{-- Teacher, HOD, Dean all hold the Teacher role, so they can mark attendance for their own classes --}}
        @if (in_array('Teacher', $userRoles))
            <li class="nav-item">
                <a href="{{ route('teacher.attendance.my-classes') }}"
                    class="nav-link {{ request()->routeIs('teacher.attendance.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">fact_check</span>
                    My Classes
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('teacher.course.my-offerings') }}"
                    class="nav-link {{ request()->routeIs('teacher.course.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">grading</span>
                    My Courses — Exams &amp; Results
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('teacher.leave-approvals.index') }}"
                    class="nav-link {{ request()->routeIs('teacher.leave-approvals.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">event_busy</span>
                    Leave Approvals
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('applications.assigned.index') }}"
                    class="nav-link {{ request()->routeIs('applications.assigned.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">inbox</span>
                    Assigned Applications
                </a>
            </li>
        @endif

        {{-- HOD: department-level oversight (built in a later phase) --}}
        @if ($activeRole === 'HOD')
            <li class="nav-item">
                <span class="nav-link text-white-50" style="cursor: default;">
                    <span class="material-symbols-outlined">groups</span>
                    Department Overview (coming soon)
                </span>
            </li>

            <li class="nav-item">
                <a href="{{ route('applications.assigned.index') }}"
                    class="nav-link {{ request()->routeIs('applications.assigned.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">inbox</span>
                    Assigned Applications
                </a>
            </li>
        @endif

        {{-- Dean: faculty-level oversight (built in a later phase) --}}
        @if ($activeRole === 'Dean')
            <li class="nav-item">
                <span class="nav-link text-white-50" style="cursor: default;">
                    <span class="material-symbols-outlined">domain</span>
                    Faculty Overview (coming soon)
                </span>
            </li>
            <li class="nav-item">
                <a href="{{ route('applications.assigned.index') }}"
                    class="nav-link {{ request()->routeIs('applications.assigned.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">inbox</span>
                    Assigned Applications
                </a>
            </li>
        @endif

        {{-- Student: personal academic info (built in a later phase) --}}
        @if ($activeRole === 'Student')
            <li class="nav-item">
                <a href="{{ route('student.profile') }}"
                    class="nav-link {{ request()->routeIs('student.profile') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">account_circle</span>
                    My Profile
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('student.enrollments') }}"
                    class="nav-link {{ request()->routeIs('student.enrollments') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">menu_book</span>
                    My Enrollments
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('student.attendance') }}"
                    class="nav-link {{ request()->routeIs('student.attendance') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">fact_check</span>
                    My Attendance
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('student.results') }}"
                    class="nav-link {{ request()->routeIs('student.results') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">grading</span>
                    My Results
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('student.fee-challans') }}"
                    class="nav-link {{ request()->routeIs('student.fee-challans') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">receipt_long</span>
                    My Fee Challans
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('student.timetable') }}"
                    class="nav-link {{ request()->routeIs('student.timetable') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">schedule</span>
                    My Timetable
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('student.exam-slip') }}"
                    class="nav-link {{ request()->routeIs('student.exam-slip*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">description</span>
                    Exam Slip
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('student.leave-applications.index') }}"
                    class="nav-link {{ request()->routeIs('student.leave-applications.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">event_busy</span>
                    Leave Applications
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('student.applications.index') }}"
                    class="nav-link {{ request()->routeIs('student.applications.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">description</span>
                    My Applications
                </a>
            </li>
        @endif

        @if ($activeRole === 'ExamController')
            <li class="nav-item">
                <a href="{{ route('exam-office.pending') }}"
                    class="nav-link {{ request()->routeIs('exam-office.pending', 'exam-office.review') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">fact_check</span>
                    Pending Approvals
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('exam-office.schedules.index') }}"
                    class="nav-link {{ request()->routeIs('exam-office.schedules.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">calendar_month</span>
                    Exam Schedules
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('applications.assigned.index') }}"
                    class="nav-link {{ request()->routeIs('applications.assigned.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">inbox</span>
                    Assigned Applications
                </a>
            </li>
        @endif



    </ul>
</div>
