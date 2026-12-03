<?php

use App\Http\Controllers\Admin\ApplicationController as AdminApplicationController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BatchController;
use App\Http\Controllers\Admin\CurriculumController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\FacultyController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\GradeController;
use App\Http\Controllers\Admin\LayoutController;
use App\Http\Controllers\Admin\StudentDetailController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\TuitionPaymentController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\NoteController;
use App\Http\Controllers\Admin\WeeklyTuitionController;
use App\Http\Controllers\Admin\CancelledClassController as AdminCancelledClassController;
use App\Http\Controllers\Admin\AdminNotificationController;
use App\Http\Controllers\Admin\ExtraHourController;


// ----------------------------------------------------------


use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\User\CourseController;
use App\Http\Controllers\User\ContactController;
use App\Http\Controllers\User\ApplicationController;
use App\Http\Controllers\Faculty\DashboardController as FacultyDashboardController;
use App\Http\Controllers\Faculty\BatchController as FacultyBatchController;
use App\Http\Controllers\Faculty\StudentController as FacultyStudentController;
use App\Http\Controllers\Faculty\TuitionController as FacultyTuitionController;
use App\Http\Controllers\Faculty\ScheduleController as FacultyScheduleController;
use App\Http\Controllers\Faculty\DemoClassController as FacultyDemoClassController;
use App\Http\Controllers\Faculty\DailyClassController as FacultyDailyClassController;
use App\Http\Controllers\Faculty\AttendanceController as FacultyAttendanceController;
use App\Http\Controllers\Faculty\NoteController as FacultyNoteController;
use App\Http\Controllers\Faculty\FacultyClassNoteController;
use App\Http\Controllers\Faculty\CancelledClassController as FacultyCancelledClassController;
use App\Http\Controllers\Student\StudentPortalController;
use App\Http\Controllers\Student\StudentAttendanceController;
use App\Http\Controllers\Student\CancelledClassController as StudentCancelledClassController;
use App\Http\Controllers\GoogleMeetController;
use App\Http\Controllers\GoogleOAuthController;
use App\Http\Controllers\PublicInvoiceController;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application.
|
*/

// Public Website Routes (Accessible without login)
Route::get('/', [HomeController::class, 'index'])->name('index');
Route::get('/userlayout', [HomeController::class, 'userlayout'])->name('userlayout');
Route::get('/about-us', [HomeController::class, 'about'])->name('about');
Route::get('/founder', [HomeController::class, 'founder'])->name('founder');
Route::get('/gallery', [HomeController::class, 'gallery'])->name('gallery');

Route::get('/cbse', [CourseController::class, 'cbse'])->name('cbse');
Route::get('/gcse', [CourseController::class, 'gcse'])->name('gcse');
Route::get('/igcse', [CourseController::class, 'igcse'])->name('igcse');
Route::get('/languages', [CourseController::class, 'languages'])->name('languages');
Route::get('/kerala-state', [CourseController::class, 'keralastate'])->name('keralastate');

Route::get('/contact', [ContactController::class, 'contact'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/application', [ApplicationController::class, 'application'])->name('application');
Route::post('/application', [ApplicationController::class, 'store'])->name('application.store');

// Standalone Public Digital Invoice with Razorpay Pay Now (Masked Stripe-style URL)
Route::get('/invoice/{token}', [PublicInvoiceController::class, 'show'])->name('invoice.public_view');

// Student Demo Class Self-Booking Routes
Route::get('/demo/timeselection/{token}', [\App\Http\Controllers\User\DemoBookingController::class, 'show'])->name('demo.time_selection');
Route::get('/DEMO/TIMESELECTION/{token}', [\App\Http\Controllers\User\DemoBookingController::class, 'show'])->name('demo.time_selection.caps');
Route::get('/api/demo/available-slots', [\App\Http\Controllers\User\DemoBookingController::class, 'getAvailableSlots'])->name('api.demo.available_slots');
Route::post('/api/demo/confirm-booking', [\App\Http\Controllers\User\DemoBookingController::class, 'confirmBooking'])->name('api.demo.confirm_booking');

// Cascading Dropdown Helper API Routes (for Admin and User Side)
Route::get('/api/cascading/grades', [CurriculumController::class, 'getGradesByCurriculum'])->name('api.cascading.grades');
Route::get('/api/cascading/subjects', [SubjectController::class, 'getSubjectsByGrade'])->name('api.cascading.subjects');
Route::get('/api/cascading/faculties', [FacultyController::class, 'getFacultiesBySubject'])->name('api.cascading.faculties');
Route::middleware('throttle:30,1')->get('/api/student-by-enrollment', [StudentDetailController::class, 'getByEnrollmentNumber'])->name('api.student.by-enrollment');

// Guest Routes (Accessible only when NOT logged in)
Route::middleware('guest')->group(function () {
    // Admin & Faculty Portal Login Routes
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'loginStore'])->name('login.store');

    // Separate Student Portal Login Routes
    Route::get('/student/login', [AuthController::class, 'studentLogin'])->name('student.login');
    Route::post('/student/login', [AuthController::class, 'studentLoginStore'])->name('student.login.store');

    Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');

    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

// Authenticated Routes (Accessible only when logged in)
Route::middleware(['auth', 'prevent-back-history'])->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Secure Google Meet Join Redirect (Role-Checked)
    Route::get('/meet/join/{id}', [GoogleMeetController::class, 'join'])->name('meet.join');

    // Google OAuth Routes (Admin & Faculty for connect/callback; Admin-only for disconnect/credentials)
    Route::middleware('usertype:admin,faculty')->group(function () {
        Route::get('/google/connect', [GoogleOAuthController::class, 'redirectToGoogle'])->name('google.connect');
        Route::get('/google/callback', [GoogleOAuthController::class, 'handleCallback'])->name('google.callback');
    });
    Route::middleware('usertype:admin')->group(function () {
        Route::post('/google/disconnect', [GoogleOAuthController::class, 'disconnect'])->name('google.disconnect');
        Route::post('/google/credentials', [GoogleOAuthController::class, 'saveCredentials'])->name('google.credentials');
    });

    // Usertype Role-Protected Routes
    Route::middleware('usertype:admin')->group(function () {
        Route::get('/admin/dashboard', [AuthController::class, 'adminDashboard'])->name('admin.dashboard');
        Route::get('/admin/panel', function () {
            return redirect()->route('admin.dashboard');
        })->name('admin.panel');

        // Subject Routes
        Route::get('/admin/subject', [SubjectController::class, 'index'])->name('admin.subject.index');
        Route::post('/admin/subject', [SubjectController::class, 'store'])->name('admin.subject.store');
        Route::put('/admin/subject/{id}', [SubjectController::class, 'update'])->name('admin.subject.update');
        Route::delete('/admin/subject/{id}', [SubjectController::class, 'destroy'])->name('admin.subject.destroy');

        // Curriculum Routes
        Route::get('/admin/curriculum', [CurriculumController::class, 'index'])->name('admin.curriculum.index');
        Route::post('/admin/curriculum', [CurriculumController::class, 'store'])->name('admin.curriculum.store');
        Route::put('/admin/curriculum/{id}', [CurriculumController::class, 'update'])->name('admin.curriculum.update');
        Route::delete('/admin/curriculum/{id}', [CurriculumController::class, 'destroy'])->name('admin.curriculum.destroy');

        // Grade Routes
        Route::get('/admin/grade', [GradeController::class, 'index'])->name('admin.grade.index');
        Route::post('/admin/grade', [GradeController::class, 'store'])->name('admin.grade.store');
        Route::put('/admin/grade/{id}', [GradeController::class, 'update'])->name('admin.grade.update');
        Route::delete('/admin/grade/{id}', [GradeController::class, 'destroy'])->name('admin.grade.destroy');

        // Study Materials Routes (supports both /admin/study-materials and /admin/notes)
        Route::get('/admin/study-materials', [NoteController::class, 'index'])->name('admin.study-materials.index');
        Route::get('/admin/study-materials/create', [NoteController::class, 'create'])->name('admin.study-materials.create');
        Route::post('/admin/study-materials', [NoteController::class, 'store'])->name('admin.study-materials.store');
        Route::get('/admin/study-materials/{id}/edit', [NoteController::class, 'edit'])->name('admin.study-materials.edit');
        Route::put('/admin/study-materials/{id}', [NoteController::class, 'update'])->name('admin.study-materials.update');
        Route::delete('/admin/study-materials/{id}', [NoteController::class, 'destroy'])->name('admin.study-materials.destroy');
        Route::patch('/admin/study-materials/{id}/toggle-status', [NoteController::class, 'toggleStatus'])->name('admin.study-materials.toggle-status');
        Route::get('/admin/study-materials/{id}/preview', [NoteController::class, 'preview'])->name('admin.study-materials.preview');
        Route::get('/admin/study-materials/{id}/download', [NoteController::class, 'download'])->name('admin.study-materials.download');

        Route::get('/admin/notes', [NoteController::class, 'index'])->name('admin.notes.index');
        Route::get('/admin/notes/create', [NoteController::class, 'create'])->name('admin.notes.create');
        Route::post('/admin/notes', [NoteController::class, 'store'])->name('admin.notes.store');
        Route::get('/admin/notes/{id}/edit', [NoteController::class, 'edit'])->name('admin.notes.edit');
        Route::put('/admin/notes/{id}', [NoteController::class, 'update'])->name('admin.notes.update');
        Route::delete('/admin/notes/{id}', [NoteController::class, 'destroy'])->name('admin.notes.destroy');
        Route::patch('/admin/notes/{id}/toggle-status', [NoteController::class, 'toggleStatus'])->name('admin.notes.toggle-status');
        Route::get('/admin/notes/{id}/preview', [NoteController::class, 'preview'])->name('admin.notes.preview');
        Route::get('/admin/notes/{id}/download', [NoteController::class, 'download'])->name('admin.notes.download');

        // Faculty Routes
        Route::get('/admin/faculty', [FacultyController::class, 'index'])->name('admin.faculty.index');
        Route::get('/admin/faculty/create', [FacultyController::class, 'create'])->name('admin.faculty.create');
        Route::post('/admin/faculty', [FacultyController::class, 'store'])->name('admin.faculty.store');
        Route::get('/admin/faculty/{id}', [FacultyController::class, 'show'])->name('admin.faculty.show');
        Route::get('/admin/faculty/{id}/schedule', [FacultyController::class, 'schedule'])->name('admin.faculty.schedule');
        Route::post('/admin/faculty/{id}/availability/toggle', [FacultyController::class, 'toggleSlotAvailability'])->name('admin.faculty.availability.toggle');
        Route::post('/admin/faculty/{id}/availability/bulk', [FacultyController::class, 'updateBulkAvailability'])->name('admin.faculty.availability.bulk');
        Route::get('/admin/faculty/{id}/students', [FacultyController::class, 'students'])->name('admin.faculty.students');
        Route::get('/admin/faculty/{id}/edit', [FacultyController::class, 'edit'])->name('admin.faculty.edit');
        Route::put('/admin/faculty/{id}', [FacultyController::class, 'update'])->name('admin.faculty.update');
        Route::patch('/admin/faculty/{id}/status', [FacultyController::class, 'toggleStatus'])->name('admin.faculty.status');
        Route::delete('/admin/faculty/{id}', [FacultyController::class, 'destroy'])->name('admin.faculty.destroy');
        Route::get('/admin/faculty/{id}/attendance-hours', [FacultyController::class, 'attendanceHours'])->name('admin.faculty.attendance_hours');

        // Gallery Routes
        Route::get('/admin/gallery', [GalleryController::class, 'index'])->name('admin.gallery.index');
        Route::post('/admin/gallery', [GalleryController::class, 'store'])->name('admin.gallery.store');
        Route::put('/admin/gallery/{id}', [GalleryController::class, 'update'])->name('admin.gallery.update');
        Route::delete('/admin/gallery/{id}', [GalleryController::class, 'destroy'])->name('admin.gallery.destroy');

        // Application Routes
        Route::get('/admin/application', [AdminApplicationController::class, 'index'])->name('admin.application.index');
        Route::get('/admin/application/create', [AdminApplicationController::class, 'create'])->name('admin.application.create');
        Route::post('/admin/application', [AdminApplicationController::class, 'store'])->name('admin.application.store');
        Route::get('/admin/application/{id}', [AdminApplicationController::class, 'show'])->name('admin.application.show');
        Route::get('/admin/application/{id}/convert', [AdminApplicationController::class, 'showConvertForm'])->name('admin.application.convert');
        Route::get('/admin/application/{id}/edit', [AdminApplicationController::class, 'edit'])->name('admin.application.edit');
        Route::put('/admin/application/{id}', [AdminApplicationController::class, 'update'])->name('admin.application.update');
        Route::patch('/admin/application/{id}/status', [AdminApplicationController::class, 'updateStatus'])->name('admin.application.status');
        Route::patch('/admin/application/{id}/payment-status', [AdminApplicationController::class, 'updatePaymentStatus'])->name('admin.application.payment_status');
        Route::post('/admin/application/{id}/convert-tuition', [AdminApplicationController::class, 'convertToTuition'])->name('admin.application.convert_tuition');
        Route::patch('/admin/application/{id}/subject-status', [AdminApplicationController::class, 'updateSubjectStatus'])->name('admin.application.subject_status');
        Route::post('/admin/application/{id}/subject-convert-tuition', [AdminApplicationController::class, 'convertSubjectToTuition'])->name('admin.application.subject_convert_tuition');
        Route::post('/admin/application/{id}/assign-subject-batch', [AdminApplicationController::class, 'assignSubjectBatch'])->name('admin.application.assign_subject_batch');
        Route::get('/admin/application/{id}/student-schedule', [AdminApplicationController::class, 'getStudentScheduleJson'])->name('admin.application.student.schedule');
        Route::delete('/admin/application/{id}', [AdminApplicationController::class, 'destroy'])->name('admin.application.destroy');

        // Tuition Management Routes
        Route::get('/admin/tuition', [AdminApplicationController::class, 'tuitionList'])->name('admin.tuition.index');
        Route::get('/admin/tuition/{id}', [AdminApplicationController::class, 'showTuition'])->name('admin.tuition.show');
        Route::get('/admin/tuition/{id}/edit', [AdminApplicationController::class, 'editTuition'])->name('admin.tuition.edit');
        Route::put('/admin/tuition/{id}', [AdminApplicationController::class, 'updateTuition'])->name('admin.tuition.update');
        Route::patch('/admin/tuition/{id}/status', [AdminApplicationController::class, 'updateTuitionStatus'])->name('admin.tuition.status');

        // Weekly & Daily Tuition Class Session Management Routes
        Route::get('/admin/weekly-tuitions', [WeeklyTuitionController::class, 'index'])->name('admin.weekly_tuition.index');
        Route::patch('/admin/weekly-tuitions/{id}/status', [WeeklyTuitionController::class, 'updateStatus'])->name('admin.weekly_tuition.status');
        Route::post('/admin/weekly-tuitions/bulk-status', [WeeklyTuitionController::class, 'bulkStatus'])->name('admin.weekly_tuition.bulk_status');
        Route::post('/admin/weekly-tuitions/{id}/send-reminder', [WeeklyTuitionController::class, 'sendReminder'])->name('admin.weekly_tuition.send_reminder');
        Route::post('/admin/weekly-tuitions/bulk-send-reminder', [WeeklyTuitionController::class, 'bulkSendReminder'])->name('admin.weekly_tuition.bulk_send_reminder');
        Route::get('/admin/weekly-tuitions/{id}/check-availability', [WeeklyTuitionController::class, 'checkRescheduleAvailability'])->name('admin.weekly_tuition.check_availability');
        Route::post('/admin/weekly-tuitions/{id}/reschedule', [WeeklyTuitionController::class, 'reschedule'])->name('admin.weekly_tuition.reschedule');

        // Cancelled Classes & Rescheduling Management Routes
        Route::get('/admin/cancelled-classes', [AdminCancelledClassController::class, 'index'])->name('admin.cancelled_classes.index');
        Route::get('/admin/cancelled-classes/{id}/reschedule', [AdminCancelledClassController::class, 'showReschedulePage'])->name('admin.cancelled_classes.reschedule_page');
        Route::get('/admin/cancelled-classes/{id}/weekly-availability', [AdminCancelledClassController::class, 'getWeeklyAvailabilityJson'])->name('admin.cancelled_classes.weekly_availability');
        Route::get('/admin/cancelled-classes/{id}/check-availability', [AdminCancelledClassController::class, 'checkAvailability'])->name('admin.cancelled_classes.check_availability');
        Route::post('/admin/cancelled-classes/{id}/reschedule', [AdminCancelledClassController::class, 'reschedule'])->name('admin.cancelled_classes.reschedule');
        Route::post('/admin/cancelled-classes/{id}/restore', [AdminCancelledClassController::class, 'restore'])->name('admin.cancelled_classes.restore');

        // Extra Hours Management Routes
        Route::get('/admin/extra-hours', [ExtraHourController::class, 'index'])->name('admin.extra_hours.index');
        Route::get('/admin/extra-hours/student/{id}/subjects', [ExtraHourController::class, 'getStudentSubjects'])->name('admin.extra_hours.student_subjects');
        Route::get('/admin/extra-hours/assign/{tuitionSubjectId}', [ExtraHourController::class, 'assign'])->name('admin.extra_hours.assign');
        Route::get('/admin/extra-hours/assign/{tuitionSubjectId}/availability', [ExtraHourController::class, 'getWeeklyAvailabilityJson'])->name('admin.extra_hours.availability');
        Route::post('/admin/extra-hours/assign/{tuitionSubjectId}', [ExtraHourController::class, 'store'])->name('admin.extra_hours.store');
        Route::post('/admin/extra-hours/session/{id}/cancel', [ExtraHourController::class, 'cancelSession'])->name('admin.extra_hours.cancel_session');
        Route::delete('/admin/extra-hours/assignment/{id}', [ExtraHourController::class, 'cancelAssignment'])->name('admin.extra_hours.cancel_assignment');

        // Batch Management Routes
        Route::get('/admin/batches', [BatchController::class, 'index'])->name('admin.batches.index');
        Route::get('/admin/batches/create', [BatchController::class, 'create'])->name('admin.batches.create');
        Route::post('/admin/batches', [BatchController::class, 'store'])->name('admin.batches.store');
        Route::get('/admin/batches/{id}', [BatchController::class, 'show'])->name('admin.batches.show');
        Route::get('/admin/batches/{id}/edit', [BatchController::class, 'edit'])->name('admin.batches.edit');
        Route::put('/admin/batches/{id}', [BatchController::class, 'update'])->name('admin.batches.update');
        Route::patch('/admin/batches/{id}/status', [BatchController::class, 'toggleStatus'])->name('admin.batches.status');
        Route::delete('/admin/batches/{id}', [BatchController::class, 'destroy'])->name('admin.batches.destroy');
        Route::post('/admin/batches/{id}/assign-student', [BatchController::class, 'assignStudent'])->name('admin.batches.assign_student');
        Route::delete('/admin/batches/{batchId}/remove-student/{tuitionSubjectId}', [BatchController::class, 'removeStudent'])->name('admin.batches.remove_student');

        // Student Details Routes
        Route::get('/admin/students', [StudentDetailController::class, 'index'])->name('admin.students.index');
        Route::get('/admin/students/{id}', [StudentDetailController::class, 'show'])->name('admin.students.show');
        Route::get('/admin/students/{id}/edit', [StudentDetailController::class, 'edit'])->name('admin.students.edit');
        Route::put('/admin/students/{id}', [StudentDetailController::class, 'update'])->name('admin.students.update');
        Route::get('/admin/students/{id}/payment-history', [StudentDetailController::class, 'paymentHistory'])->name('admin.students.payment_history');
        Route::post('/admin/students/{id}/resend-credentials', [StudentDetailController::class, 'resendCredentials'])->name('admin.students.resend_credentials');
        Route::post('/admin/students/{id}/add-subject', [StudentDetailController::class, 'addSubject'])->name('admin.students.add_subject');
        Route::delete('/admin/students/{id}', [StudentDetailController::class, 'destroy'])->name('admin.students.destroy');

        // Payment Management Routes
        Route::get('/admin/payments', [TuitionPaymentController::class, 'index'])->name('admin.payments.index');
        Route::get('/admin/payments/student/{id}', [TuitionPaymentController::class, 'studentView'])->name('admin.payments.student');
        Route::get('/admin/payments/transactions', [TuitionPaymentController::class, 'transactions'])->name('admin.payments.transactions');
        Route::post('/admin/payments', [TuitionPaymentController::class, 'store'])->name('admin.payments.store');
        Route::post('/admin/payments/pay-combined', [TuitionPaymentController::class, 'payCombined'])->name('admin.payments.pay_combined');
        Route::get('/admin/payments/course-history/{tuitionSubjectId}', [TuitionPaymentController::class, 'courseHistory'])->name('admin.payments.course_history');
        Route::put('/admin/payments/{id}', [TuitionPaymentController::class, 'update'])->name('admin.payments.update');
        Route::delete('/admin/payments/{id}', [TuitionPaymentController::class, 'destroy'])->name('admin.payments.destroy');

        // Consolidated Invoice & Razorpay Integration Routes
        Route::post('/admin/payments/student/{id}/generate-invoice', [TuitionPaymentController::class, 'generateInvoice'])->name('admin.payments.generate_invoice');
        Route::post('/admin/payments/student/{id}/send-whatsapp', [TuitionPaymentController::class, 'sendWhatsAppInvoice'])->name('admin.payments.send_whatsapp');
        Route::post('/admin/payments/student/{id}/send-first-reminder', [TuitionPaymentController::class, 'sendFirstReminderWhatsApp'])->name('admin.payments.send_first_reminder');
        Route::post('/admin/payments/student/{id}/send-second-reminder', [TuitionPaymentController::class, 'sendSecondReminderWhatsApp'])->name('admin.payments.send_second_reminder');
        Route::post('/admin/payments/student/{id}/send-final-reminder', [TuitionPaymentController::class, 'sendFinalReminderWhatsApp'])->name('admin.payments.send_final_reminder');
        Route::post('/admin/payments/student/{id}/send-confirmation', [TuitionPaymentController::class, 'sendConfirmationWhatsApp'])->name('admin.payments.send_confirmation');
        Route::post('/admin/payments/invoice/{id}/mark-paid', [TuitionPaymentController::class, 'markInvoicePaid'])->name('admin.payments.mark_invoice_paid');
        Route::patch('/admin/payments/subject/{id}/update-rate', [TuitionPaymentController::class, 'updateSubjectRate'])->name('admin.payments.update_rate');

        // Consolidated Invoice Viewing & Download Routes
        Route::get('/admin/payments/student/{id}/invoice/{month}', [TuitionPaymentController::class, 'viewInvoice'])->name('admin.payments.invoice.view');
        Route::get('/admin/payments/student/{id}/invoice/{month}/download', [TuitionPaymentController::class, 'downloadInvoice'])->name('admin.payments.invoice.download');
        Route::get('/admin/payments/record/{paymentId}/invoice', [TuitionPaymentController::class, 'viewInvoiceByPayment'])->name('admin.payments.invoice.by_payment');
        Route::get('/admin/payments/record/{paymentId}/invoice/download', [TuitionPaymentController::class, 'downloadInvoiceByPayment'])->name('admin.payments.invoice.by_payment.download');


        // Enquiry Routes
        Route::get('/admin/enquiry', [EnquiryController::class, 'index'])->name('admin.enquiry.index');
        Route::get('/admin/enquiry/create', [EnquiryController::class, 'create'])->name('admin.enquiry.create');
        Route::post('/admin/enquiry', [EnquiryController::class, 'store'])->name('admin.enquiry.store');
        Route::get('/admin/enquiry/{id}', [EnquiryController::class, 'show'])->name('admin.enquiry.show');
        Route::get('/admin/enquiry/{id}/edit', [EnquiryController::class, 'edit'])->name('admin.enquiry.edit');
        Route::put('/admin/enquiry/{id}', [EnquiryController::class, 'update'])->name('admin.enquiry.update');
        Route::patch('/admin/enquiry/{id}/status', [EnquiryController::class, 'updateStatus'])->name('admin.enquiry.status');
        Route::delete('/admin/enquiry/{id}', [EnquiryController::class, 'destroy'])->name('admin.enquiry.destroy');
        Route::post('/admin/enquiry/{id}/send-link-whatsapp', [EnquiryController::class, 'sendLinkWhatsApp'])->name('admin.enquiry.send_link_whatsapp');
        Route::get('/admin/enquiry/{id}/matching-faculties', [EnquiryController::class, 'getMatchingFacultiesForDemo'])->name('admin.enquiry.matching_faculties');
        Route::post('/admin/enquiry/{id}/generate-demo-link', [EnquiryController::class, 'generateDemoLink'])->name('admin.enquiry.generate_demo_link');
        Route::get('/admin/enquiry/{id}/demo-class/{demoId}/join', [EnquiryController::class, 'joinDemo'])->name('admin.enquiry.demo_class.join');
        Route::delete('/admin/enquiry/{id}/demo-class/{demoId}', [EnquiryController::class, 'destroyDemoClass'])->name('admin.enquiry.demo_class.destroy');
        Route::post('/admin/enquiry/{id}/demo-class/{demoId}/send-whatsapp', [EnquiryController::class, 'sendDemoWhatsApp'])->name('admin.enquiry.demo_class.send_whatsapp');
        Route::post('/admin/enquiry/{id}/send-demo-booking-whatsapp', [EnquiryController::class, 'sendDemoBookingWhatsApp'])->name('admin.enquiry.send_demo_booking_whatsapp');

        // Enquiry Follow-up Routes
        Route::post('/admin/enquiry/{id}/followup', [EnquiryController::class, 'storeFollowup'])->name('admin.enquiry.followup.store');
        Route::put('/admin/enquiry/followup/{id}', [EnquiryController::class, 'updateFollowup'])->name('admin.enquiry.followup.update');
        Route::delete('/admin/enquiry/followup/{id}', [EnquiryController::class, 'destroyFollowup'])->name('admin.enquiry.followup.destroy');

        // Google Meet Management Routes
        Route::get('/admin/meetings', [GoogleMeetController::class, 'adminIndex'])->name('admin.meetings.index');
        Route::post('/admin/meetings/batch/{batchId}', [GoogleMeetController::class, 'adminBatchSave'])->name('admin.meetings.batch.save');
        Route::post('/admin/meetings/tuition/{tuitionId}', [GoogleMeetController::class, 'adminTuitionSave'])->name('admin.meetings.tuition.save');
        Route::post('/admin/meetings/{id}/generate-real', [GoogleMeetController::class, 'adminGenerateReal'])->name('admin.meetings.generate_real');
        Route::post('/admin/meetings/generate-all-real', [GoogleMeetController::class, 'adminGenerateAllReal'])->name('admin.meetings.generate_all_real');
        Route::post('/admin/meetings/sync-all', [GoogleMeetController::class, 'adminSyncAllAttendees'])->name('admin.meetings.sync_all');
        Route::post('/admin/meetings/{id}/renew', [GoogleMeetController::class, 'adminRenew'])->name('admin.meetings.renew');
        Route::post('/admin/meetings/{id}/regenerate', [GoogleMeetController::class, 'adminRegenerate'])->name('admin.meetings.regenerate');
        Route::post('/admin/meetings/{id}/sync-attendees', [GoogleMeetController::class, 'adminSyncAttendees'])->name('admin.meetings.sync_attendees');
        Route::delete('/admin/meetings/{id}', [GoogleMeetController::class, 'adminDestroy'])->name('admin.meetings.destroy');

        // Web Settings Routes
        Route::get('/admin/settings/google', [GoogleOAuthController::class, 'settings'])->name('admin.settings.google');
        Route::get('/admin/settings/demo', [\App\Http\Controllers\Admin\DemoSettingsController::class, 'index'])->name('admin.settings.demo');
        Route::put('/admin/settings/demo', [\App\Http\Controllers\Admin\DemoSettingsController::class, 'update'])->name('admin.settings.demo.update');

        // Admin Schedule APIs (formerly unauthenticated)
        Route::get('/api/faculty/{id}/schedule', [FacultyController::class, 'getFacultyScheduleJson'])->name('api.faculty.schedule');
        Route::get('/api/application/{id}/student-schedule', [AdminApplicationController::class, 'getStudentScheduleJson'])->name('api.application.student.schedule');
        Route::get('/api/tuition/{id}/student-schedule', [AdminApplicationController::class, 'getTuitionStudentScheduleJson'])->name('api.tuition.student.schedule');

        // Class Session Reminder Manual Trigger (Admin)
        Route::post('/admin/classes/send-3hour-reminders', function (\Illuminate\Http\Request $request) {
            $force = $request->boolean('force', false);
            \Illuminate\Support\Facades\Artisan::call('classes:send-3hour-reminders', array_filter([
                '--force' => $force,
            ]));
            $output = \Illuminate\Support\Facades\Artisan::output();
            if ($request->wantsJson()) {
                return response()->json(['success' => true, 'output' => $output]);
            }
            return redirect()->back()->with('success', '3-Hour class reminder check executed: ' . trim($output));
        })->name('admin.classes.send_3hour_reminders');

        // Admin Cache Clear & Cron Trigger
        Route::post('/clear-cache', function () {
            Artisan::call('cache:clear');
            Artisan::call('config:clear');
            Artisan::call('route:clear');
            Artisan::call('view:clear');

            return redirect()->back()->with('success', 'Cache Cleared!');
        })->name('admin.clear_cache');

        Route::post('/cron/classes/send-3hour-reminders', function (\Illuminate\Http\Request $request) {
            \Illuminate\Support\Facades\Artisan::call('classes:send-3hour-reminders');
            return response()->json([
                'status' => 'completed',
                'output' => \Illuminate\Support\Facades\Artisan::output(),
            ]);
        })->name('cron.classes_3hour_reminders');

        Route::get('/admin/layout', [LayoutController::class, 'admin_index'])->name('admin.layout');

        // Review Management Routes
        Route::get('/admin/reviews', [ReviewController::class, 'index'])->name('admin.reviews.index');
        Route::post('/admin/reviews', [ReviewController::class, 'store'])->name('admin.reviews.store');
        Route::put('/admin/reviews/{id}', [ReviewController::class, 'update'])->name('admin.reviews.update');
        Route::patch('/admin/reviews/{id}/status', [ReviewController::class, 'toggleStatus'])->name('admin.reviews.status');
        Route::delete('/admin/reviews/{id}', [ReviewController::class, 'destroy'])->name('admin.reviews.destroy');

        // Attendance Sheet Routes (Admin view-only attendance sheet & calendar)
        Route::get('/admin/attendance', [\App\Http\Controllers\Admin\AdminAttendanceController::class, 'index'])->name('admin.attendance.index');

        // Admin Notification Dropdown Routes (Followup & Payment)
        Route::prefix('/admin/notifications')->name('admin.notifications.')->group(function () {
            Route::get('/followup', [AdminNotificationController::class, 'followup'])->name('followup');
            Route::post('/followup/{id}/quick-update', [AdminNotificationController::class, 'quickUpdateFollowup'])->name('followup.quick_update');
            Route::get('/payment', [AdminNotificationController::class, 'payment'])->name('payment');
            Route::post('/payment/{id}/resend-reminder', [AdminNotificationController::class, 'resendPaymentReminder'])->name('payment.resend_reminder');
        });
    });

    // Faculty Role-Protected Routes
    Route::middleware('usertype:faculty')->prefix('faculty')->name('faculty.')->group(function () {
        // Faculty Dashboard
        Route::get('/dashboard', [FacultyDashboardController::class, 'index'])->name('dashboard');
        Route::get('/portal', function () {
            return redirect()->route('faculty.dashboard');
        })->name('portal');

        // Faculty Profile Management
        Route::get('/profile', [FacultyDashboardController::class, 'profile'])->name('profile');
        Route::put('/profile', [FacultyDashboardController::class, 'updateProfile'])->name('profile.update');

        // Allotted Batches (Only batches assigned to this staff member)
        Route::get('/batches', [FacultyBatchController::class, 'index'])->name('batches.index');
        Route::get('/batches/{id}', [FacultyBatchController::class, 'show'])->name('batches.show');

        // My Students (Students enrolled under this staff's batches / tuition subjects)
        Route::get('/students', [FacultyStudentController::class, 'index'])->name('students.index');
        Route::get('/students/{id}', [FacultyStudentController::class, 'show'])->name('students.show');

        // Tuition Courses (Tuition course list assigned to this staff member)
        Route::get('/tuitions', [FacultyTuitionController::class, 'index'])->name('tuitions.index');

        // Timing & Schedule Calendar / Time Sheet
        Route::get('/calendar', [FacultyScheduleController::class, 'index'])->name('calendar');
        Route::get('/schedule', [FacultyScheduleController::class, 'index'])->name('schedule');
        Route::post('/schedule/availability/toggle', [FacultyScheduleController::class, 'toggleSlotAvailability'])->name('schedule.availability.toggle');
        Route::post('/schedule/availability/bulk', [FacultyScheduleController::class, 'updateBulkAvailability'])->name('schedule.availability.bulk');

        // Google Meet Classrooms
        Route::get('/meetings', [GoogleMeetController::class, 'facultyIndex'])->name('meetings.index');
        Route::post('/meetings/{id}/generate-real', [GoogleMeetController::class, 'facultyGenerateReal'])->name('meetings.generate_real');
        Route::put('/meetings/{id}/update-link', [GoogleMeetController::class, 'facultyUpdateLink'])->name('meetings.update_link');
        Route::post('/meetings/{id}/renew', [GoogleMeetController::class, 'facultyRenew'])->name('meetings.renew');
        Route::post('/meetings/{id}/regenerate', [GoogleMeetController::class, 'facultyRegenerate'])->name('meetings.regenerate');
        Route::post('/meetings/{id}/sync-attendees', [GoogleMeetController::class, 'facultySyncAttendees'])->name('meetings.sync_attendees');

        // Demo Classes & Links
        Route::get('/demos', [FacultyDemoClassController::class, 'index'])->name('demos.index');
        Route::get('/demos/{id}/join', [FacultyDemoClassController::class, 'join'])->name('demos.join');

        // Today's Classes & Staff Availability Management
        Route::get('/daily-classes', [FacultyDailyClassController::class, 'index'])->name('daily_classes.index');
        Route::patch('/daily-classes/{id}/status', [FacultyDailyClassController::class, 'updateStatus'])->name('daily_classes.status');
        Route::post('/daily-classes/{id}/send-reminder', [FacultyDailyClassController::class, 'sendReminder'])->name('daily_classes.send_reminder');
        Route::get('/daily-classes/{id}/check-availability', [FacultyDailyClassController::class, 'checkRescheduleAvailability'])->name('daily_classes.check_availability');
        Route::post('/daily-classes/{id}/reschedule', [FacultyDailyClassController::class, 'reschedule'])->name('daily_classes.reschedule');

        // Cancelled Classes & Rescheduling Management
        Route::get('/cancelled-classes', [FacultyCancelledClassController::class, 'index'])->name('cancelled_classes.index');
        Route::get('/cancelled-classes/{id}/reschedule', [FacultyCancelledClassController::class, 'showReschedulePage'])->name('cancelled_classes.reschedule_page');
        Route::get('/cancelled-classes/{id}/weekly-availability', [FacultyCancelledClassController::class, 'getWeeklyAvailabilityJson'])->name('cancelled_classes.weekly_availability');
        Route::get('/cancelled-classes/{id}/check-availability', [FacultyCancelledClassController::class, 'checkAvailability'])->name('cancelled_classes.check_availability');
        Route::post('/cancelled-classes/{id}/reschedule', [FacultyCancelledClassController::class, 'reschedule'])->name('cancelled_classes.reschedule');
        Route::post('/cancelled-classes/{id}/restore', [FacultyCancelledClassController::class, 'restore'])->name('cancelled_classes.restore');

        // Attendance & Class Records Management
        Route::get('/attendance/records', [FacultyAttendanceController::class, 'records'])->name('attendance.records');
        Route::get('/attendance/session/{id}', [FacultyAttendanceController::class, 'markSession'])->name('attendance.session');
        Route::post('/attendance/session/{id}', [FacultyAttendanceController::class, 'storeSessionAttendance'])->name('attendance.session.store');
        Route::get('/attendance/student-sheet', [FacultyAttendanceController::class, 'studentSheet'])->name('attendance.student_sheet');
        Route::get('/attendance/student-sheet/{studentId}', [FacultyAttendanceController::class, 'studentSheet'])->name('attendance.student_sheet.detail');
        Route::get('/timesheet', [FacultyAttendanceController::class, 'timesheet'])->name('timesheet');

        // Study Materials & Notes (Curriculum, Grade & Subject Scoped)
        Route::get('/study-materials', [FacultyNoteController::class, 'index'])->name('study-materials.index');
        Route::get('/study-materials/{id}/preview', [FacultyNoteController::class, 'preview'])->name('study-materials.preview');
        Route::get('/study-materials/{id}/download', [FacultyNoteController::class, 'download'])->name('study-materials.download');
        Route::get('/notes', [FacultyNoteController::class, 'index'])->name('notes.index');
        Route::get('/notes/{id}/preview', [FacultyNoteController::class, 'preview'])->name('notes.preview');
        Route::get('/notes/{id}/download', [FacultyNoteController::class, 'download'])->name('notes.download');

        // Faculty Class Notes (Upload notes for Batches and 1-on-1 Tuitions)
        Route::get('/class-notes', [FacultyClassNoteController::class, 'index'])->name('class-notes.index');
        Route::get('/class-notes/create', [FacultyClassNoteController::class, 'create'])->name('class-notes.create');
        Route::post('/class-notes', [FacultyClassNoteController::class, 'store'])->name('class-notes.store');
        Route::get('/class-notes/{id}/edit', [FacultyClassNoteController::class, 'edit'])->name('class-notes.edit');
        Route::put('/class-notes/{id}', [FacultyClassNoteController::class, 'update'])->name('class-notes.update');
        Route::delete('/class-notes/{id}', [FacultyClassNoteController::class, 'destroy'])->name('class-notes.destroy');
        Route::get('/class-notes/{id}/preview', [FacultyClassNoteController::class, 'preview'])->name('class-notes.preview');
        Route::get('/class-notes/{id}/download', [FacultyClassNoteController::class, 'download'])->name('class-notes.download');
        Route::get('/layout', [LayoutController::class, 'faculty_index'])->name('layout.preview');
    });

    Route::middleware('usertype:student')->prefix('student')->name('student.')->group(function () {
        Route::get('/dashboard', [StudentPortalController::class, 'dashboard'])->name('dashboard');
        Route::get('/portal', function () {
            return redirect()->route('student.dashboard');
        })->name('portal');

        // Student Profile Management
        Route::get('/profile', [StudentPortalController::class, 'profile'])->name('profile');
        Route::put('/profile', [StudentPortalController::class, 'updateProfile'])->name('profile.update');

        // Enrolled Subjects
        Route::get('/subjects', [StudentPortalController::class, 'subjects'])->name('subjects');

        // Attendance (Subject-wise & Class Session breakdown)
        Route::get('/attendance', [StudentAttendanceController::class, 'index'])->name('attendance.index');

        // Tuition Courses
        Route::get('/tuitions', [StudentPortalController::class, 'tuitions'])->name('tuitions');

        // Timing & Schedule Calendar / Time Sheet
        Route::get('/calendar', [StudentPortalController::class, 'schedule'])->name('calendar');
        Route::get('/schedule', [StudentPortalController::class, 'schedule'])->name('schedule');

        // Today's Classes & Student Availability
        Route::get('/daily-classes', [StudentPortalController::class, 'dailyClasses'])->name('daily_classes.index');
        Route::patch('/daily-classes/{id}/status', [StudentPortalController::class, 'updateDailyClassStatus'])->name('daily_classes.status');

        // Cancelled Classes & Rescheduled Makeup Sessions
        Route::get('/cancelled-classes', [StudentCancelledClassController::class, 'index'])->name('cancelled_classes.index');

        // Live Google Meet Classrooms
        Route::get('/meetings', [GoogleMeetController::class, 'studentIndex'])->name('meetings.index');

        // Fees History & Details
        Route::get('/fees', [StudentPortalController::class, 'fees'])->name('fees');
        Route::get('/fees/invoice/{month}', [StudentPortalController::class, 'viewInvoice'])->name('invoice.view');
        Route::get('/fees/invoice/{month}/download', [StudentPortalController::class, 'downloadInvoice'])->name('invoice.download');
        Route::get('/fees/payment/{paymentId}/invoice', [StudentPortalController::class, 'viewInvoiceByPayment'])->name('invoice.by_payment');
        Route::get('/fees/payment/{paymentId}/invoice/download', [StudentPortalController::class, 'downloadInvoiceByPayment'])->name('invoice.by_payment.download');

        // Study Materials & Notes (scoped to enrolled subjects)
        Route::get('/study-materials', [StudentPortalController::class, 'notes'])->name('study-materials.index');
        Route::get('/study-materials/{id}/preview', [StudentPortalController::class, 'previewNote'])->name('study-materials.preview');
        Route::get('/study-materials/{id}/download', [StudentPortalController::class, 'downloadNote'])->name('study-materials.download');
        Route::get('/notes', [StudentPortalController::class, 'notes'])->name('notes.index');
        Route::get('/notes/{id}/preview', [StudentPortalController::class, 'previewNote'])->name('notes.preview');
        Route::get('/notes/{id}/download', [StudentPortalController::class, 'downloadNote'])->name('notes.download');

        // Faculty Class Notes for Students (Scoped to enrolled batches & 1-on-1 tuitions)
        Route::get('/class-notes', [StudentPortalController::class, 'classNotes'])->name('class-notes.index');
        Route::get('/class-notes/{id}/preview', [StudentPortalController::class, 'previewClassNote'])->name('class-notes.preview');
        Route::get('/class-notes/{id}/download', [StudentPortalController::class, 'downloadClassNote'])->name('class-notes.download');

        // Student Logout
        Route::post('/logout', [AuthController::class, 'studentLogout'])->name('logout');
        Route::get('/layout', [LayoutController::class, 'student_index'])->name('layout');
    });
});

// Razorpay Payment Callback & Webhook
Route::get('/payment/razorpay/callback', [TuitionPaymentController::class, 'razorpayCallback'])->name('payment.razorpay.callback');
Route::post('/payment/razorpay/webhook', [TuitionPaymentController::class, 'razorpayWebhook'])->name('payment.razorpay.webhook');

