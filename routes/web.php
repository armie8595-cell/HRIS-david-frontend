<?php

// File: routes/web.php
// i360 HCM — Complete Application Routes

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Recruitment\JobPostingController;
use App\Http\Controllers\Recruitment\ApplicantController;
use App\Http\Controllers\Recruitment\ExamAssessmentController;
use App\Http\Controllers\Selection\InterviewController;
use App\Http\Controllers\Selection\OfferLetterController;
use App\Http\Controllers\Hiring\OnboardingController;
use App\Http\Controllers\Promotion\PerformanceReviewController;
use App\Http\Controllers\Promotion\PromotionController;
use App\Http\Controllers\Organization\DepartmentController;
use App\Http\Controllers\Organization\PositionController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Employee\EmployeeController;
use App\Http\Controllers\Leave\LeaveController;
use App\Http\Controllers\Attendance\AttendanceController;
use App\Http\Controllers\Payroll\PayrollController;
use App\Http\Controllers\Training\TrainingController;
use App\Http\Controllers\Health\HealthController;
use App\Http\Controllers\Discipline\DisciplineController;

/*
|-----------------------------------------------------------------------
| APPLICANT PORTAL ROUTES
|-----------------------------------------------------------------------
*/
use App\Http\Controllers\Portal\PortalAuthController;
use App\Http\Controllers\Portal\PortalDashboardController;
use App\Http\Controllers\Portal\PortalJobController;
use App\Http\Controllers\Portal\PortalApplicationController;
use App\Http\Controllers\Portal\PortalProfileController;
use App\Http\Controllers\Portal\PortalPdsController;

Route::prefix('portal')->name('portal.')->group(function () {

    // Public job board (no login needed)
    Route::get('/jobs',          [PortalJobController::class, 'index'])->name('jobs.index');
    Route::get('/jobs/{id}',     [PortalJobController::class, 'show'])->name('jobs.show');

    // Guest-only auth routes
    Route::middleware('applicant.guest')->group(function () {
        Route::get('/login',           [PortalAuthController::class, 'showLogin'])->name('login');
        Route::post('/login',          [PortalAuthController::class, 'login']);
        Route::get('/register',        [PortalAuthController::class, 'showRegister'])->name('register');
        Route::post('/register',       [PortalAuthController::class, 'register']);
    });

    // Logout (outside auth middleware so expired sessions can still sign out)
    Route::match(['GET','POST'], '/logout', [PortalAuthController::class, 'logout'])->name('logout');

    // Protected portal routes
    Route::middleware('applicant.auth')->group(function () {

        // Dashboard
        Route::get('/',                [PortalDashboardController::class, 'index'])->name('dashboard');

        // Applications
        Route::get('/applications',            [PortalApplicationController::class, 'index'])->name('applications.index');
        Route::get('/apply/{jobId}',           [PortalApplicationController::class, 'create'])->name('apply');
        Route::post('/applications',           [PortalApplicationController::class, 'store'])->name('applications.store');
        Route::get('/applications/{id}',       [PortalApplicationController::class, 'show'])->name('applications.show');
        Route::delete('/applications/{id}',    [PortalApplicationController::class, 'cancel'])->name('applications.cancel');

        // Profile
        Route::get('/profile',         [PortalProfileController::class, 'show'])->name('profile.show');
        Route::put('/profile',         [PortalProfileController::class, 'update'])->name('profile.update');
        Route::post('/profile/password', [PortalProfileController::class, 'changePassword'])->name('profile.password');
        Route::post('/profile/photo',  [PortalProfileController::class, 'uploadPhoto'])->name('profile.photo');

        // PDS
        Route::get('/pds',             [PortalPdsController::class, 'show'])->name('pds.show');
        Route::post('/pds',            [PortalPdsController::class, 'save'])->name('pds.save');
    });
});

/*
|-----------------------------------------------------------------------
| ROOT
|-----------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route(auth()->check() ? 'dashboard' : 'login');
});

/*
|-----------------------------------------------------------------------
| AUTH ROUTES (Guests only)
|-----------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login',            [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',           [AuthController::class, 'login']);
    Route::get('/forgot-password',  [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|-----------------------------------------------------------------------
| AUTHENTICATED ROUTES
|-----------------------------------------------------------------------
*/
Route::middleware(['auth', 'active.user'])->group(function () {

    // ---- Dashboard ----
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    /*
    |-------------------------------------------------------------------
    | EMPLOYEE MANAGEMENT MODULE
    |-------------------------------------------------------------------
    */
    Route::prefix('employees')->name('employees.')->group(function () {
        Route::get('/',                                      [EmployeeController::class, 'index'])->name('index');
        Route::get('/create',                                [EmployeeController::class, 'create'])->name('create');
        Route::post('/',                                     [EmployeeController::class, 'store'])->name('store');
        Route::get('/{employee}',                            [EmployeeController::class, 'show'])->name('show');
        Route::get('/{employee}/edit',                       [EmployeeController::class, 'edit'])->name('edit');
        Route::put('/{employee}',                            [EmployeeController::class, 'update'])->name('update');
        Route::delete('/{employee}',                         [EmployeeController::class, 'destroy'])->name('destroy');
        // Sub-resources
        Route::post('/{employee}/dependents',                [EmployeeController::class, 'storeDependent'])->name('dependents.store');
        Route::delete('/dependents/{dependent}',             [EmployeeController::class, 'destroyDependent'])->name('dependents.destroy');
        Route::post('/{employee}/emergency-contacts',        [EmployeeController::class, 'storeEmergencyContact'])->name('emergency-contacts.store');
        Route::delete('/emergency-contacts/{contact}',       [EmployeeController::class, 'destroyEmergencyContact'])->name('emergency-contacts.destroy');
        Route::post('/{employee}/contracts',                 [EmployeeController::class, 'storeContract'])->name('contracts.store');
        Route::post('/{employee}/documents',                 [EmployeeController::class, 'storeDocument'])->name('documents.store');
        // PDS (Personal Data Sheet)
        Route::get('/{employee}/pds',                        [EmployeeController::class, 'pds'])->name('pds');
        Route::post('/{employee}/pds',                       [EmployeeController::class, 'savePds'])->name('pds.save');
        Route::get('/{employee}/pds/print',                  [EmployeeController::class, 'printPds'])->name('pds.print');
    });

    // ---- Profile ----
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/',          [ProfileController::class, 'show'])->name('show');
        Route::put('/',          [ProfileController::class, 'update'])->name('update');
        Route::post('/password', [ProfileController::class, 'changePassword'])->name('password');
        Route::post('/photo',    [ProfileController::class, 'uploadPhoto'])->name('photo');
    });

    // ---- Notifications ----
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/',              [NotificationController::class, 'index'])->name('index');
        Route::get('/read/{id}',     [NotificationController::class, 'read'])->name('read');
        Route::post('/mark-all-read',[NotificationController::class, 'markAllRead'])->name('mark-all-read');
        Route::post('/mark-read/{id}',[NotificationController::class, 'markAsRead'])->name('mark-read');
        Route::delete('/{id}',       [NotificationController::class, 'destroy'])->name('destroy');
    });

    /*
    |-------------------------------------------------------------------
    | RECRUITMENT MODULE
    |-------------------------------------------------------------------
    */
    Route::prefix('recruitment')->name('recruitment.')->group(function () {
        Route::resource('job-postings', JobPostingController::class);
        Route::patch('job-postings/{id}/status', [JobPostingController::class, 'updateStatus'])
             ->name('job-postings.status');
        Route::resource('applicants', ApplicantController::class);
        Route::patch('applicants/{id}/stage', [ApplicantController::class, 'updateStage'])
             ->name('applicants.stage');
        Route::get('applicants/{applicant}/pds', [ApplicantController::class, 'pds'])
             ->name('applicants.pds');
        Route::resource('exam-assessments', ExamAssessmentController::class);

        // AJAX helpers
        Route::get('positions-by-dept', [JobPostingController::class, 'positionsByDept'])
             ->name('positions-by-dept');
        Route::get('position-template/{id}', [JobPostingController::class, 'positionTemplate'])
             ->name('position-template');
    });

    /*
    |-------------------------------------------------------------------
    | SELECTION MODULE
    |-------------------------------------------------------------------
    */
    Route::prefix('selection')->name('selection.')->group(function () {
        Route::resource('interviews', InterviewController::class);
        Route::post('interviews/{id}/result', [InterviewController::class, 'recordResult'])
             ->name('interviews.result');
        Route::patch('interviews/{id}/cancel', [InterviewController::class, 'cancel'])
             ->name('interviews.cancel');
        Route::resource('offer-letters', OfferLetterController::class);
        Route::get('offer-letters/{id}/pdf',    [OfferLetterController::class, 'downloadPdf'])
             ->name('offer-letters.pdf');
        Route::patch('offer-letters/{id}/status', [OfferLetterController::class, 'updateStatus'])
             ->name('offer-letters.status');
    });

    /*
    |-------------------------------------------------------------------
    | HIRING MODULE
    |-------------------------------------------------------------------
    */
    Route::prefix('hiring')->name('hiring.')->group(function () {
        Route::resource('onboarding', OnboardingController::class);
        Route::patch('onboarding/{id}/checklist', [OnboardingController::class, 'updateChecklistItem'])
             ->name('onboarding.checklist');
        Route::patch('onboarding/{id}/regularize', [OnboardingController::class, 'regularize'])
             ->name('onboarding.regularize');
        Route::post('onboarding/{newHire}/upload-document', [OnboardingController::class, 'uploadDocument'])
             ->name('onboarding.upload-document');
        Route::post('onboarding/{document}/document-status', [OnboardingController::class, 'updateDocumentStatus'])
             ->name('onboarding.document-status');
    });

    /*
    |-------------------------------------------------------------------
    | PROMOTION MODULE
    |-------------------------------------------------------------------
    */
    Route::prefix('promotion')->name('promotion.')->group(function () {
        Route::resource('reviews', PerformanceReviewController::class);
        Route::post('reviews/{id}/submit', [PerformanceReviewController::class, 'submit'])
             ->name('reviews.submit');
        Route::resource('promotions', PromotionController::class);
        Route::patch('promotions/{promotion}/update-status', [PromotionController::class, 'updateStatus'])
             ->name('promotions.update-status');
        Route::post('promotions/{id}/approve',    [PromotionController::class, 'approve'])
             ->name('promotions.approve');
        Route::post('promotions/{id}/disapprove', [PromotionController::class, 'disapprove'])
             ->name('promotions.disapprove');
        Route::post('promotions/{id}/implement',  [PromotionController::class, 'implement'])
             ->name('promotions.implement');
    });

    /*
    |-------------------------------------------------------------------
    | ORGANIZATION MODULE
    |-------------------------------------------------------------------
    */
    Route::prefix('organization')->name('organization.')->group(function () {
        Route::resource('departments', DepartmentController::class);
        Route::resource('positions',   PositionController::class);
    });

    /*
    |-------------------------------------------------------------------
    | ADMINISTRATION
    |-------------------------------------------------------------------
    */
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', UserController::class);
        Route::patch('users/{id}/toggle-status', [UserController::class, 'toggleStatus'])
             ->name('users.toggle-status');
        Route::post('users/{id}/reset-password',  [UserController::class, 'resetPassword'])
             ->name('users.reset-password');
    });

    // Settings
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/',  [SettingsController::class, 'index'])->name('index');
        Route::post('/', [SettingsController::class, 'update'])->name('update');
    });

    /*
    |-------------------------------------------------------------------
    | LEAVE MANAGEMENT MODULE
    |-------------------------------------------------------------------
    */
    Route::prefix('leave')->name('leave.')->group(function () {
        // Leave Types (admin)
        Route::get('/types',                                    [LeaveController::class, 'types'])->name('types.index');
        Route::post('/types',                                   [LeaveController::class, 'storeType'])->name('types.store');
        Route::put('/types/{leaveType}',                        [LeaveController::class, 'updateType'])->name('types.update');
        // Applications
        Route::get('/applications',                             [LeaveController::class, 'index'])->name('applications.index');
        Route::get('/applications/create',                      [LeaveController::class, 'create'])->name('applications.create');
        Route::post('/applications',                            [LeaveController::class, 'store'])->name('applications.store');
        Route::get('/applications/{leaveApplication}',          [LeaveController::class, 'show'])->name('applications.show');
        Route::post('/applications/{leaveApplication}/approve', [LeaveController::class, 'approve'])->name('applications.approve');
        Route::post('/applications/{leaveApplication}/reject',  [LeaveController::class, 'reject'])->name('applications.reject');
        // Balance & Calendar
        Route::get('/balances',                                 [LeaveController::class, 'balances'])->name('balances.index');
        Route::get('/calendar',                                 [LeaveController::class, 'calendar'])->name('calendar.index');
    });

    /*
    |-------------------------------------------------------------------
    | ATTENDANCE MODULE
    |-------------------------------------------------------------------
    */
    Route::prefix('attendance')->name('attendance.')->group(function () {
        Route::get('/',                                         [AttendanceController::class, 'index'])->name('index');
        Route::get('/dtr',                                      [AttendanceController::class, 'dtr'])->name('dtr.index');
        Route::get('/overtime',                                 [AttendanceController::class, 'overtime'])->name('overtime.index');
        Route::post('/overtime',                                [AttendanceController::class, 'storeOvertime'])->name('overtime.store');
        Route::post('/overtime/{overtime}/approve',             [AttendanceController::class, 'approveOvertime'])->name('overtime.approve');
        Route::get('/adjustments',                              [AttendanceController::class, 'adjustments'])->name('adjustments.index');
        Route::post('/adjustments',                             [AttendanceController::class, 'storeAdjustment'])->name('adjustments.store');
        Route::get('/shifts',                                   [AttendanceController::class, 'shifts'])->name('shifts.index');
        Route::post('/shifts',                                  [AttendanceController::class, 'storeShift'])->name('shifts.store');
    });

    /*
    |-------------------------------------------------------------------
    | PAYROLL MODULE
    |-------------------------------------------------------------------
    */
    Route::prefix('payroll')->name('payroll.')->group(function () {
        Route::get('/setup',                                    [PayrollController::class, 'setup'])->name('setup.index');
        Route::post('/setup/grades',                            [PayrollController::class, 'storeGrade'])->name('grades.store');
        Route::get('/salary',                                   [PayrollController::class, 'salaryStructure'])->name('salary.index');
        Route::get('/periods',                                  [PayrollController::class, 'index'])->name('periods.index');
        Route::get('/periods/create',                           [PayrollController::class, 'create'])->name('periods.create');
        Route::post('/periods',                                 [PayrollController::class, 'store'])->name('periods.store');
        Route::get('/periods/{period}',                         [PayrollController::class, 'show'])->name('periods.show');
        Route::post('/periods/{period}/process',                [PayrollController::class, 'process'])->name('periods.process');
        Route::get('/records/{record}/payslip',                 [PayrollController::class, 'payslip'])->name('payslip');
        Route::get('/thirteenth',                               [PayrollController::class, 'thirteenthMonth'])->name('thirteenth.index');
        Route::get('/remittances',                              [PayrollController::class, 'remittances'])->name('remittances.index');
    });

    /*
    |-------------------------------------------------------------------
    | TRAINING & DEVELOPMENT MODULE
    |-------------------------------------------------------------------
    */
    Route::prefix('training')->name('training.')->group(function () {
        Route::get('/programs',                                         [TrainingController::class, 'index'])->name('programs.index');
        Route::get('/programs/create',                                  [TrainingController::class, 'create'])->name('programs.create');
        Route::post('/programs',                                        [TrainingController::class, 'store'])->name('programs.store');
        Route::get('/programs/{program}',                               [TrainingController::class, 'show'])->name('programs.show');
        Route::post('/programs/{program}/enroll',                       [TrainingController::class, 'enroll'])->name('programs.enroll');
        Route::patch('/participants/{participant}',                      [TrainingController::class, 'updateParticipant'])->name('participants.update');
        Route::get('/calendar',                                         [TrainingController::class, 'calendar'])->name('calendar.index');
        Route::get('/certifications',                                   [TrainingController::class, 'certifications'])->name('certifications.index');
        Route::post('/certifications',                                  [TrainingController::class, 'storeCertification'])->name('certifications.store');
        Route::get('/tna',                                              [TrainingController::class, 'tna'])->name('tna.index');
    });

    /*
    |-------------------------------------------------------------------
    | HEALTH & WELFARE MODULE
    |-------------------------------------------------------------------
    */
    Route::prefix('health')->name('health.')->group(function () {
        Route::get('/medical',                                  [HealthController::class, 'medical'])->name('medical.index');
        Route::post('/medical',                                 [HealthController::class, 'storeMedical'])->name('medical.store');
        Route::get('/hmo',                                      [HealthController::class, 'hmo'])->name('hmo.index');
        Route::post('/hmo',                                     [HealthController::class, 'storeHmo'])->name('hmo.store');
        Route::get('/incidents',                                [HealthController::class, 'incidents'])->name('incidents.index');
        Route::post('/incidents',                               [HealthController::class, 'storeIncident'])->name('incidents.store');
        Route::get('/wellness',                                 [HealthController::class, 'wellness'])->name('wellness.index');
        Route::post('/wellness',                                [HealthController::class, 'storeWellness'])->name('wellness.store');
    });

    /*
    |-------------------------------------------------------------------
    | DISCIPLINE & COMPLIANCE MODULE
    |-------------------------------------------------------------------
    */
    Route::prefix('discipline')->name('discipline.')->group(function () {
        Route::get('/cases',                                            [DisciplineController::class, 'index'])->name('cases.index');
        Route::post('/cases',                                           [DisciplineController::class, 'store'])->name('cases.store');
        Route::get('/cases/{case}',                                     [DisciplineController::class, 'show'])->name('cases.show');
        Route::patch('/cases/{case}/status',                            [DisciplineController::class, 'updateStatus'])->name('cases.status');
        Route::get('/notices',                                          [DisciplineController::class, 'notices'])->name('notices.index');
        Route::post('/cases/{case}/notices',                            [DisciplineController::class, 'storeNotice'])->name('cases.notices.store');
        Route::get('/monitoring',                                       [DisciplineController::class, 'monitoring'])->name('monitoring.index');
    });

    /*
    |-------------------------------------------------------------------
    | REPORTS
    |-------------------------------------------------------------------*/
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/',            [ReportController::class, 'index'])->name('index');
        Route::get('/recruitment', [ReportController::class, 'recruitmentReport'])->name('recruitment');
        Route::get('/headcount',   [ReportController::class, 'headcountReport'])->name('headcount');
        Route::get('/promotions',  [ReportController::class, 'promotionReport'])->name('promotions');
        Route::get('/hiring',      [ReportController::class, 'hiringReport'])->name('hiring');
    });

});
