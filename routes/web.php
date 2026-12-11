<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PublicController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\StudentLoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\FacultyController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Admin\AcademicSessionController;
use App\Http\Controllers\Admin\SemesterController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\ProgramSubjectController;
use App\Http\Controllers\Admin\SectionController;
use App\Http\Controllers\Admin\SubjectOfferingController;
use App\Http\Controllers\Admin\EnrollmentController;
use App\Http\Controllers\Admin\TimetableController;
use App\Http\Controllers\Teacher\AttendanceController;
use App\Http\Controllers\Admin\GradeController;
use App\Http\Controllers\Admin\ExamTypeController;
use App\Http\Controllers\Admin\ExamController;
use App\Http\Controllers\Teacher\ResultController;
use App\Http\Controllers\Teacher\GradingPolicyController;
use App\Http\Controllers\Teacher\ExaminationController;
use App\Http\Controllers\ExamOffice\ResultApprovalController;
use App\Http\Controllers\Accountant\PaymentMethodController;
use App\Http\Controllers\Accountant\FeeStructureController;
use App\Http\Controllers\Accountant\FeeChallanController;
use App\Http\Controllers\Accountant\PaymentController;
use App\Http\Controllers\Student\PortalController;
use App\Http\Controllers\Student\ProfileController;
use App\Http\Controllers\Student\LeaveApplicationController;
use App\Http\Controllers\Teacher\LeaveApprovalController;
use App\Http\Controllers\ExamOffice\ExamScheduleController;
use App\Http\Controllers\Student\ExamSlipController;
use App\Http\Controllers\Student\ApplicationController as StudentApplicationController;
use App\Http\Controllers\Admin\ApplicationController as AdminApplicationController;
use App\Http\Controllers\Shared\ApplicationResolutionController;
use App\Http\Controllers\Shared\NotificationController;
use App\Http\Controllers\Admin\NotificationLogController;
use App\Http\Controllers\Admin\SendEmailController;
use App\Http\Controllers\Auth\ForgotPasswordController;
 use App\Http\Controllers\Accountant\ExpenseController;
use App\Http\Controllers\Accountant\PayrollController;
use App\Http\Controllers\Admin\AdmissionApplicationController;
use App\Http\Controllers\Auth\ApplicantAuthController;
use App\Http\Controllers\ApplicantDashboardController;



Route::prefix('erp')->group(function () {

// Applicant Routes

Route::get('/apply/register', [ApplicantAuthController::class, 'showRegisterForm'])->name('applicant.register');
Route::post('/apply/register', [ApplicantAuthController::class, 'register'])->name('applicant.register.submit');
Route::get('/apply/login', [ApplicantAuthController::class, 'showLoginForm'])->name('applicant.login');
Route::post('/apply/login', [ApplicantAuthController::class, 'login'])->name('applicant.login.submit');

Route::middleware('applicant.auth')->group(function () {
    Route::post('/apply/logout', [ApplicantAuthController::class, 'logout'])->name('applicant.logout');
    Route::get('/applicant/dashboard', [ApplicantDashboardController::class, 'index'])->name('applicant.dashboard');

    Route::get('/admissions/apply', [PublicController::class, 'applyForm'])->name('public.admissions.apply');
    Route::post('/admissions/apply', [PublicController::class, 'applyStore'])->name('public.admissions.apply.submit');
    Route::get('/admissions/apply/success/{reference}', [PublicController::class, 'applySuccess'])->name('public.admissions.apply.success');
    Route::get('/admissions/apply/challan/{challan}/download', [PublicController::class, 'downloadFeeChallan'])->name('public.admissions.apply.challan');
});

// Employee Login Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');

// Student Login Routes
Route::get('/student/login', [StudentLoginController::class, 'showLoginForm'])->name('student.login');
Route::post('/student/login', [StudentLoginController::class, 'login'])->name('student.login.submit');

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


// Password Reset Routes
Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ForgotPasswordController::class, 'reset'])->name('password.update');

// Authenticated Routes (Dashboard + Role Switching)


Route::middleware('auth')->group(function () {
    Route::post('/switch-role', [DashboardController::class, 'switchRole'])->name('switch-role');

});

// Role-Prefixed Routes
Route::prefix('{role}')->middleware(['auth', 'role.prefix'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Notifications Routes
    Route::get('notifications/latest', [NotificationController::class, 'latest'])->name('notifications.latest');
    Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');

    // Admin + Registrar Routes
    Route::middleware('role:Admin,Registrar')->group(function () {
        Route::get('faculties/export/pdf', [FacultyController::class, 'exportPdf'])->name('faculties.export');
        Route::resource('faculties', FacultyController::class)->except(['show']);
        Route::get('departments/export/pdf', [DepartmentController::class, 'exportPdf'])->name('departments.export');
        Route::resource('departments', DepartmentController::class)->except(['show']);
        Route::get('programs/export/pdf', [ProgramController::class, 'exportPdf'])->name('programs.export');
        Route::resource('programs', ProgramController::class)->except(['show']);
        Route::get('academic-sessions/export/pdf', [AcademicSessionController::class, 'exportPdf'])->name('academic-sessions.export');
        Route::resource('academic-sessions', AcademicSessionController::class)->except(['show']);
        Route::get('semesters/export/pdf', [SemesterController::class, 'exportPdf'])->name('semesters.export');
        Route::resource('semesters', SemesterController::class)->except(['show']);
        Route::get('semesters/{semester}', [SemesterController::class, 'show'])->name('semesters.show');
        Route::get('employees/export/pdf', [EmployeeController::class, 'exportPdf'])->name('employees.export');
        Route::resource('employees', EmployeeController::class)->except(['show']);
        Route::get('students/export/pdf', [StudentController::class, 'exportPdf'])->name('students.export');
        Route::resource('students', StudentController::class)->except(['show']);
        Route::get('subjects/export/pdf', [SubjectController::class, 'exportPdf'])->name('subjects.export');
        Route::resource('subjects', SubjectController::class)->except(['show']);
        Route::get('sections/export/pdf', [SectionController::class, 'exportPdf'])->name('sections.export');
        Route::resource('sections', SectionController::class)->except(['show']);
        Route::get('subject-offerings/export/pdf', [SubjectOfferingController::class, 'exportPdf'])->name('subject-offerings.export');
        Route::resource('subject-offerings', SubjectOfferingController::class)->except(['show']);
        Route::get('enrollments/export/pdf', [EnrollmentController::class, 'exportPdf'])->name('enrollments.export');
        Route::resource('enrollments', EnrollmentController::class)->except(['show']);
        Route::get('timetables/export/pdf', [TimetableController::class, 'exportPdf'])->name('timetables.export');
        Route::resource('timetables', TimetableController::class)->except(['show']);
        Route::get('program-subjects', [ProgramSubjectController::class, 'index'])->name('program-subjects.index');
        Route::get('program-subjects/{program}/edit', [ProgramSubjectController::class, 'edit'])->name('program-subjects.edit');
        Route::put('program-subjects/{program}', [ProgramSubjectController::class, 'update'])->name('program-subjects.update');
        Route::get('exam-types/export/pdf', [ExamTypeController::class, 'exportPdf'])->name('exam-types.export');
        Route::resource('exam-types', ExamTypeController::class)->except(['show']);
        Route::get('admissions/applications', [AdmissionApplicationController::class, 'index'])->name('admissions.applications.index');
Route::get('admissions/applications/{application}', [AdmissionApplicationController::class, 'show'])->name('admissions.applications.show');
Route::post('admissions/applications/{application}/status', [AdmissionApplicationController::class, 'updateStatus'])->name('admissions.applications.update-status');

Route::get('admissions/applications', [AdmissionApplicationController::class, 'index'])->name('admissions.applications.index');
Route::get('admissions/applications/{application}', [AdmissionApplicationController::class, 'show'])->name('admissions.applications.show');
Route::post('admissions/applications/{application}/status', [AdmissionApplicationController::class, 'updateStatus'])->name('admissions.applications.update-status');
Route::post('admissions/applications/{application}/challans/{challan}/mark-paid', [AdmissionApplicationController::class, 'markFeePaid'])->name('admissions.applications.mark-fee-paid');
    });

// Accountant and Admin Shared Routes

Route::middleware('role:Admin,Accountant')->group(function () {
    Route::get('payment-methods/export/pdf', [PaymentMethodController::class, 'exportPdf'])->name('payment-methods.export');
    Route::resource('payment-methods', PaymentMethodController::class)->except(['show']);
    Route::get('fee-structures/export/pdf', [FeeStructureController::class, 'exportPdf'])->name('fee-structures.export');
    Route::resource('fee-structures', FeeStructureController::class)->except(['show']);
    Route::get('fee-challans/export/pdf', [FeeChallanController::class, 'exportPdf'])->name('fee-challans.export');
    Route::resource('fee-challans', FeeChallanController::class)->except(['show']);
    Route::get('payments/export/pdf', [PaymentController::class, 'exportPdf'])->name('payments.export');
    Route::resource('payments', PaymentController::class)->only(['index', 'create', 'store']);

Route::resource('expenses', ExpenseController::class)->only(['index', 'create', 'store', 'destroy']);
Route::get('payroll', [PayrollController::class, 'index'])->name('payroll.index');
Route::get('payroll/create', [PayrollController::class, 'create'])->name('payroll.create');
Route::post('payroll', [PayrollController::class, 'store'])->name('payroll.store');
Route::get('payroll/{payrollRun}', [PayrollController::class, 'show'])->name('payroll.show');
});

            // Admin

    Route::middleware('role:Admin')->group(function () {
        Route::get('grades/export/pdf', [GradeController::class, 'exportPdf'])->name('grades.export');
        Route::resource('grades', GradeController::class)->except(['show']);
        Route::get('applications/export/pdf', [AdminApplicationController::class, 'exportPdf'])->name('applications.export');
        Route::get('applications', [AdminApplicationController::class, 'index'])->name('applications.index');
        Route::get('applications/{application}', [AdminApplicationController::class, 'show'])->name('applications.show');
        Route::post('applications/{application}/approve', [AdminApplicationController::class, 'approveAndAssign'])->name('applications.approve');
        Route::post('applications/{application}/reject', [AdminApplicationController::class, 'reject'])->name('applications.reject');
        Route::get('notification-log/export/pdf', [NotificationLogController::class, 'exportPdf'])->name('notification-log.export');
        Route::get('notification-log', [NotificationLogController::class, 'index'])->name('notification-log.index');
        Route::get('send-email', [SendEmailController::class, 'create'])->name('send-email.create');
        Route::post('send-email', [SendEmailController::class, 'send'])->name('send-email.send');

    });

    Route::middleware('role:Teacher')->name('teacher.')->group(function () {
        Route::get('my-classes', [AttendanceController::class, 'myClasses'])->name('attendance.my-classes');
        Route::get('attendance/{subjectOffering}', [AttendanceController::class, 'create'])->name('attendance.create');
        Route::post('attendance/{subjectOffering}', [AttendanceController::class, 'store'])->name('attendance.store');

        Route::get('course', [ExaminationController::class, 'myOfferings'])->name('course.my-offerings');
        Route::get('course/{subjectOffering}', [ExaminationController::class, 'show'])->name('course.show');
        Route::post('course/{subjectOffering}/exam-types', [ExaminationController::class, 'storeExamType'])->name('course.exam-types.store');
        Route::put('course/{subjectOffering}/weightage', [ExaminationController::class, 'updateWeightage'])->name('course.weightage');

        Route::post('course/{subjectOffering}/exams', [ExaminationController::class, 'storeExam'])->name('course.exams.store');
        Route::delete('course/{subjectOffering}/exams/{exam}', [ExaminationController::class, 'destroyExam'])->name('course.exams.destroy');

        Route::get('course/{subjectOffering}/exams/{exam}/results', [ExaminationController::class, 'editResults'])->name('course.exams.results');
        Route::post('course/{subjectOffering}/exams/{exam}/results', [ExaminationController::class, 'storeResults'])->name('course.exams.results.store');
        Route::get('course/{subjectOffering}/preview', [ExaminationController::class, 'preview'])->name('course.preview');
        Route::post('course/{subjectOffering}/submit', [ExaminationController::class, 'submit'])->name('course.submit');
        Route::get('leave-approvals', [LeaveApprovalController::class, 'index'])->name('leave-approvals.index');
        Route::post('leave-approvals/{leaveApplication}/approve', [LeaveApprovalController::class, 'approve'])->name('leave-approvals.approve');
        Route::post('leave-approvals/{leaveApplication}/reject', [LeaveApprovalController::class, 'reject'])->name('leave-approvals.reject');
    });

    Route::middleware('role:ExamController')->name('exam-office.')->group(function () {

        Route::get('pending', [ResultApprovalController::class, 'pending'])->name('pending');
        Route::get('review/{courseResultSubmission}', [ResultApprovalController::class, 'review'])->name('review');
        Route::post('review/{courseResultSubmission}/approve', [ResultApprovalController::class, 'approve'])->name('approve');
        Route::post('review/{courseResultSubmission}/reject', [ResultApprovalController::class, 'reject'])->name('reject');
        Route::get('schedules', [ExamScheduleController::class, 'index'])->name('schedules.index');
Route::get('schedules/{subjectOffering}/edit', [ExamScheduleController::class, 'edit'])->name('schedules.edit');
Route::put('schedules/{subjectOffering}', [ExamScheduleController::class, 'update'])->name('schedules.update');
Route::delete('schedules/{subjectOffering}', [ExamScheduleController::class, 'destroy'])->name('schedules.destroy');

    });


     Route::middleware('role:Student')->prefix('my')->name('student.')->group(function () {
        Route::get('enrollments', [PortalController::class, 'enrollments'])->name('enrollments');
        Route::get('attendance', [PortalController::class, 'attendance'])->name('attendance');
        Route::get('results', [PortalController::class, 'results'])->name('results');
        Route::get('fee-challans', [PortalController::class, 'feeChallans'])->name('fee-challans');
        Route::get('timetable', [PortalController::class, 'timetable'])->name('timetable');
        Route::get('fee-challans/{feeChallan}/download', [PortalController::class, 'downloadChallan'])->name('fee-challans.download');
        Route::get('profile', [ProfileController::class, 'show'])->name('profile');
        Route::post('profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo');
        Route::get('leave-applications', [LeaveApplicationController::class, 'index'])->name('leave-applications.index');
        Route::post('leave-applications', [LeaveApplicationController::class, 'store'])->name('leave-applications.store');
        Route::get('exam-slip', [ExamSlipController::class, 'show'])->name('exam-slip');
        Route::get('exam-slip/download', [ExamSlipController::class, 'download'])->name('exam-slip.download');
        Route::get('results/semester/{semester}/download', [PortalController::class, 'downloadSemesterResult'])->name('results.semester.download');
        Route::get('enrollments/{enrollment}', [PortalController::class, 'subjectDetail'])->name('enrollments.show');
        Route::get('applications', [StudentApplicationController::class, 'index'])->name('applications.index');
        Route::get('applications/create', [StudentApplicationController::class, 'create'])->name('applications.create');
        Route::post('applications', [StudentApplicationController::class, 'store'])->name('applications.store');
     });
    // shared application resolution routes

Route::middleware('role:Teacher,HOD,Dean,Accountant,Registrar,Admin')->group(function () {
    Route::get('my-applications', [ApplicationResolutionController::class, 'index'])->name('applications.assigned.index');
    Route::get('my-applications/{application}', [ApplicationResolutionController::class, 'show'])->name('applications.assigned.show');
    Route::post('my-applications/{application}/resolve', [ApplicationResolutionController::class, 'resolve'])->name('applications.assigned.resolve');
    Route::post('my-applications/{application}/reject', [ApplicationResolutionController::class, 'reject'])->name('applications.assigned.reject');
});
});

// Root Redirect


Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/about', [PublicController::class, 'about'])->name('public.about');
Route::get('/faculties/{faculty?}', [PublicController::class, 'faculties'])->name('public.faculties.index');
Route::get('/admissions', [PublicController::class, 'admissions'])->name('public.admissions');

Route::get('/contact', [PublicController::class, 'contact'])->name('public.contact');
Route::post('/contact', [PublicController::class, 'contactSubmit'])->name('public.contact.submit');

}); // end erp prefix group
