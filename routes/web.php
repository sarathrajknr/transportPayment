<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BusRouteController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Student\BusBookingController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\StaffAttendanceController as AdminSideAttendanceController;
use App\Http\Controllers\Staff\StaffAttendanceController;
use App\Http\Controllers\Student\StudentRegisterController;
use App\Http\Controllers\Admin\StudentRequestController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\Student\AttendanceMarkingController;
use App\Http\Controllers\Admin\DeallocationController;
use App\Http\Controllers\Admin\RTOInstructionController as AdminRTOInstructionController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\Busmanager\RTOInstructionController as BusmanagerRTOInstructionController;
use App\Http\Controllers\BoardingPointController;
use App\Http\Controllers\FeeGroupController;
use App\Http\Controllers\Student\ChangePasswordController;
use App\Http\Controllers\AcademicYearController;
use App\Http\Controllers\RouteDetailController;
use App\Http\Controllers\Admin\BusBookingRequestController;
use App\Http\Controllers\TermAndConditionController;
// use App\Http\Controllers\VehicleBoardingPointsController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\BusManagerController;
use App\Http\Controllers\PassIssuer\DailyPassController;
//use App\Http\Controllers\TopNavController;
use App\Http\Controllers\Supervisor\BusSupervisorController;
// use App\Http\Controllers\Supervisor\FuelLogController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ServiceLogController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\Staff\StaffBookingController;

use App\Http\Controllers\Admin\ServiceLogController as AdminServiceLogController;
use App\Http\Controllers\Supervisor\ServiceLogController as SupervisorServiceLogController;

use App\Http\Controllers\Busmanager\ServiceLogController as BusmanagerServiceLogController;
use App\Http\Controllers\Coordinator\Auth\LoginController;
use App\Http\Controllers\Coordinator\DashboardController as CoordinatorDashboardController;
use App\Http\Controllers\Coordinator\AttendanceController;
use App\Http\Controllers\Coordinator\CoordinatorController;

//Notification testing
use App\Models\User;
use App\Models\Vehicle;
use App\Notifications\VehicleExpiryNotification;
use Carbon\Carbon;

use App\Http\Controllers\Admin\RouteDetailController as AdminRouteDetailController;
//use App\Http\Controllers\Auth\LoginController;

// use App\Http\Controllers\Admin\BusFeeReductionController;
use App\Http\Controllers\Admin\TransportStudentsController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Student\PaymentController as StudentPaymentController;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/





require __DIR__.'/auth.php';
//Route::get('/',[HomeController::class,'index']);
Auth::routes();

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/logout', [\App\Http\Controllers\Auth\LoginController::class,'logout']);


// ✅ Move webhook OUTSIDE all middleware groups and fix controller reference
Route::post('/webhook/razorpay', [App\Http\Controllers\Admin\PaymentController::class, 'handle'])
    ->name('webhook.razorpay');

// Remove the incorrect webhook route from admin section



// Admin Routes
Route::group(['prefix'=>'admin','middleware'=>['auth:sanctum','verified','admin'], 'as' => 'admin.'],function(){
    // Dedicated dashboard page
    Route::get('/dashboard', [App\Http\Controllers\AdminController::class, 'index'])->name('dashboard');    // Route::get('/', [App\Http\Controllers\BusRouteController::class, 'index'])->name('admin.dashboard');
    Route::resource('routes', BusRouteController::class);
    Route::resource('vehicles', VehicleController::class);
    Route::resource('route-details', RouteDetailController::class);
    Route::resource('termsandcondition', TermAndConditionController::class);
    
    //Route::get('admin/vehicles/{vehicle}', [VehicleController::class, 'show'])->name('admin.vehicles.show');
    Route::resource('boarding-points', BoardingPointController::class);
    Route::resource('fee-groups', FeeGroupController::class);
    Route::resource('academic-years',AcademicYearController::class);
    Route::resource('termsandcondition', TermAndConditionController::class);
    Route::get('/top-notifications', [NotificationController::class, 'getNotifications'])->name('topnav.notifications');
    // Route::resource('vehicle-boarding-points', VehicleBoardingPointsController::class);
    //Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    //Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    //Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
    //Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.markAllRead');
    Route::post('notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])
        ->name('notifications.markAllAsRead');
    Route::get('notifications/{id}/read-redirect', [NotificationController::class, 'markAsReadAndRedirect'])
        ->name('notifications.readRedirect');

    Route::resource('servicelog', AdminServiceLogController::class);
    Route::get('servicelog/download-invoice/{id}', [AdminServiceLogController::class, 'downloadInvoice'])
        ->name('servicelog.download-invoice');
    Route::put('servicelog/{id}/admin-comment', [AdminServiceLogController::class, 'updateAdminComment'])
    ->name('servicelog.update-admin-comment'); 

    Route::resource('rto_instructions',  AdminRTOInstructionController::class);
    Route::get('/staff-attendance', [AdminSideAttendanceController::class, 'index'])->name('staff.attendance.index');
    Route::post('staff-attendance/mark', [AdminSideAttendanceController::class, 'mark'])->name('staff-attendance.mark');





    Route::resource('student-requests', StudentRequestController::class)->only(['index', 'destroy']);
    Route::post('student-requests/{id}/approve', [StudentRequestController::class, 'approve'])->name('student-requests.approve');
    Route::post('student-requests/{id}/cancel', [StudentRequestController::class, 'cancel'])->name('student-requests.cancel');
    

    Route::get('/bus-booking-requests', [BusBookingRequestController::class, 'index'])
         ->name('bus-booking-requests.index');

    Route::post('/bus-booking-requests/{id}/approve', [BusBookingRequestController::class, 'approve'])
         ->name('bus-booking-requests.approve');

    Route::post('/bus-booking-requests/{id}/reject', [BusBookingRequestController::class, 'reject'])
         ->name('bus-booking-requests.reject');

     Route::get('bus-booking-requests/{id}/assign-vehicle', [BusBookingRequestController::class, 'showAssignVehicleForm'])
        ->name('bus-booking-requests.assign-vehicle');

    Route::post('bus-booking-requests/{id}/assign-vehicle', [BusBookingRequestController::class, 'assignVehicle'])
        ->name('bus-booking-requests.store-vehicle');

    Route::post('/student/bus-booking-submit', [StudentController::class, 'storeBookingRequest'])
        ->name('student.bus.booking.submit');


    Route::post('/bus-booking-requests/{id}/assign-vehicle', 
        [BusBookingRequestController::class, 'assignVehicle']
    )->name('bus-booking-requests.assign-vehicle');

    Route::get('/admin/bus-booking-requests/{id}', [BusBookingRequestController::class, 'show'])->name('bus-booking-requests.show');



    Route::get('vehicles/{vehicle}/download-rc', [VehicleController::class, 'downloadRC'])->name('vehicles.download-rc');


    Route::post('routes/{route}/assign-boarding-point', [BusRouteController::class, 'assignBoardingPoint'])
    ->name('routes.assignBoardingPoint');

    Route::delete('routes/{route}/unassign-boarding-point/{boardingPoint}', [BusRouteController::class, 'unassignBoardingPoint'])
        ->name('routes.unassignBoardingPoint');


    Route::get('/bus-deallocation', [DeallocationController::class, 'index'])->name('bus-deallocation.index');
    Route::post('/bus-deallocation', [DeallocationController::class, 'store'])->name('bus-deallocation.store');


    // here i add ✅✅
        // View for bus fee reduction
    Route::get('bus-booking-requests/{id}', [BusBookingRequestController::class, 'show'])
    ->name('bus-booking-requests.show');

    // Route::post('/bus-fee-reduction/store', [BusFeeReductionController::class, 'store'])
    // ->name('bus-fee-reduction.store');

    Route::post('/pay-for-student/{id}', [BusBookingRequestController::class, 'payAsAdmin'])
    ->name('pay-for-student');

    Route::get('bus-booking-requests/{id}/assign-vehicle', [BusBookingRequestController::class, 'showAssignVehicleForm'])
    ->name('bus-booking-requests.showAssignVehicleForm'); // ✅ add this correct name

    //Transport Students ✅
    Route::get('/transport-students', [App\Http\Controllers\Admin\TransportStudentsController::class, 'index'])
    ->name('transport-students.index');
    Route::get('/transport-students/{id}', [App\Http\Controllers\Admin\TransportStudentsController::class, 'show'])
    ->name('transport-students.show');
    Route::get('/transport-students/create/{student_id}', [App\Http\Controllers\Admin\TransportStudentsController::class, 'create'])
    ->name('transport-students.create');
    // Route::post('/transport-students/store', [TransportStudentsController::class, 'store'])
    // ->name('transport-students.store');
    Route::get('/transport-students/verify', [TransportStudentsController::class, 'verifyDetails'])
    ->name('transport-students.verify');
    Route::post('/transport-students/verify', [TransportStudentsController::class, 'verifyDetails'])->name('admin.transport-students.verify');


// web.php or admin route group
    Route::get('/get-boarding-points/{routeId}', [TransportStudentsController::class, 'getBoardingPoints']);
    Route::get('/get-fee-group/{boardingPointId}', [TransportStudentsController::class, 'getFeeGroup']);

    // routes/web.php

Route::get('/check-seat-availability/{routeId}', [TransportStudentsController::class, 'checkSeatAvailability']);

// Razorpay routes
// Route::post('/admin/transport/payment/submit', [TransportStudentsController::class, 'submitPayment'])->name('transport.submit');
// Route::post('/admin/transport/payment/verify', [TransportStudentsController::class, 'verifyPayment'])->name('transport.verify');

//Razorpay 
Route::post('/transport/payment/process', [PaymentController::class, 'process'])->name('transport-students.store');
Route::post('/transport/payment/success', [PaymentController::class, 'paymentSuccess'])->name('razorpay.payment.success');


// Route::get('/transport-students/{student}/verify-modal', [PaymentController::class, 'verifyModal'])
//     ->name('admin.transport-students.verify-modal');




// Route::post('/webhook/razorpay', [\App\Http\Controllers\Webhook\PaymentController::class, 'handle']);

// Webhook logs routes

Route::get('webhook-logs', [App\Http\Controllers\Admin\LogController::class, 'webhookLogs'])->name('webhook-logs');
Route::post('webhook-logs/clear', [App\Http\Controllers\Admin\LogController::class, 'clearWebhookLogs'])->name('webhook-logs.clear');

Route::get('/admin/payments', [PaymentController::class, 'index'])->name('payments.index');
Route::get('/admin/payments/{payment}', [PaymentController::class, 'show'])->name('payments.show');

// Add this route for refund processing
Route::post('/admin/payments/{payment}/refund', [PaymentController::class, 'processRefund'])->name('payments.refund');


});

//end admin routes






Route::group(['prefix'=>'employee','middleware'=>['auth:sanctum','verified','employee'], 'as' => 'employee.'],function(){
    //Route::get('/dashboard',)
    Route::get('/dashboard', [App\Http\Controllers\EmployeeController::class, 'index'])->name('dashboard');
    //Route::get('/', [App\Http\Controllers\BusRouteController::class, 'index'])->name('employee.dashboard');
    Route::resource('routes', BusRouteController::class);

});





Route::group(['prefix'=>'bus-supervisor','middleware'=>['auth:sanctum','verified','bussupervisor'], 'as' => 'bussupervisor.'],function(){
    //Route::get('/dashboard',)
    Route::get('/dashboard', [App\Http\Controllers\Supervisor\BusSupervisorController::class, 'index'])->name('dashboard');
    Route::resource('servicelog', SupervisorServiceLogController::class);
    Route::get('servicelog/download-invoice/{id}', [SupervisorServiceLogController::class, 'downloadInvoice'])
        ->name('servicelog.download-invoice');
    
});



//Student Routes

Route::group(['prefix'=>'student','middleware'=>['auth:sanctum','verified','student'], 'as' => 'student.'],function(){
    Route::get('/dashboard', [App\Http\Controllers\Student\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/attendance', [AttendanceMarkingController::class, 'index'])->name('attendance.index');
    Route::post('/attendance/mark', [AttendanceMarkingController::class, 'markAttendance'])->name('attendance.mark');
    Route::get('/change-password', fn() => view('student.change-password'))->name('student.change-password');
    Route::post('/update-password', [ChangePasswordController::class, 'update'])->name('student.update-password');

    Route::post('/bus-booking-submit', [StudentController::class, 'storeBookingRequest'])->name('bus.booking.submit');
    Route::post('/check-vacancy', [BusBookingController::class, 'checkVacancy'])->name('check.vacancy');
    Route::get('/check-availability/{route}', [BusBookingController::class, 'checkAvailability']);
    Route::get('/check-vehicle-availability/{routeId}', [BusBookingController::class, 'checkVacancy'])->name('check.availability');

    
    Route::post('/bus-booking',[BusBookingController::class, 'store'])->name('bus.booking.store');
    Route::post('/payment-summary', [BusBookingController::class, 'showPaymentSummary'])->name('student.bus.payment.summary');
    Route::post('/process-payment', [BusBookingController::class, 'processPayment'])->name('bus.payment.process');
    Route::get('/bus-booking', [BusBookingController::class, 'index'])->name('bus.booking');
    Route::get('/get-boarding-points', [BusBookingController::class, 'getBoardingPoints']);


    Route::get('/get-boarding-points/{routeId}', [BusBookingController::class, 'getBoardingPoints'])->name('get.boarding.points');
    Route::get('/get-fee-group/{boardingPointId}', [BusBookingController::class, 'getFeeGroup'])->name('get.fee.group');
    Route::get('/check-existing-booking', [BusBookingController::class, 'checkExistingBooking'])->name('check-existing-booking');

    Route::get('/deallocation', [App\Http\Controllers\Student\DeallocationController::class, 'index'])->name('deallocation.index');
    Route::post('/deallocation', [App\Http\Controllers\Student\DeallocationController::class, 'store'])->name('deallocation.store');

    // ✅ Student Payment routes
    Route::post('/payment/process', [StudentPaymentController::class, 'processPayment'])
        ->name('payment.process');
    
    Route::post('/payment/verify', [StudentPaymentController::class, 'verifyPayment'])
        ->name('payment.verify');
    
    Route::post('/payment/failure', [StudentPaymentController::class, 'handlePaymentFailure'])
        ->name('payment.failure');

Route::get('/check-existing-booking', [BusBookingController::class, 'checkExistingBooking'])
    ->name('check-existing-booking');

    Route::post('/retry-payment', [StudentPaymentController::class, 'retryPayment'])->name('retry-payment');

    // ✅ Add this new route using existing payment controller
    Route::post('/student/payment/history', [StudentPaymentController::class, 'getPaymentHistory'])->name('payment.history');

    Route::get('/payment/details', [App\Http\Controllers\Student\DashboardController::class, 'paymentDetails'])->name('payment.details');

    Route::get('/receipt/download/{bookingId}', [App\Http\Controllers\Student\DashboardController::class, 'downloadReceipt'])->name('receipt.download');



    Route::post('/logout', function () {
        Auth::logout();
        return redirect('/login');
    })->name('student.logout');

});

// End Student


Route::get('/student/register', [StudentRegisterController::class, 'showForm'])->name('student.register');
Route::post('/student/register', [StudentRegisterController::class, 'store'])->name('student.register.submit');
Route::post('/student/register', [StudentRegisterController::class, 'store'])->name('student.register.store');
Route::get('/student/fetch/{admissionNo}', [StudentRegisterController::class, 'fetch']);


Route::group(['prefix'=>'staff','middleware'=>['auth:sanctum','verified','staff'], 'as' => 'staff.'],function(){
    Route::get('/dashboard', [App\Http\Controllers\Staff\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/bus-booking', [StaffBookingController::class, 'index'])->name('bus.booking');
    Route::post('/bus-booking', [StaffBookingController::class, 'store'])->name('bus.booking.store');
    // For fetching boarding points based on route ID
    Route::get('/get-boarding-points/{routeId}', [StaffBookingController::class, 'getBoardingPoints']);

    // For fetching fee group info based on boarding point
    Route::get('/get-fee-group/{boardingPointId}', [StaffBookingController::class, 'getFeeGroup']);
    
    Route::get('/bus-booking/payment', [StaffBookingController::class, 'payment'])->name('bus.booking.payment');
    Route::get('/attendance', [StaffAttendanceController::class, 'index'])->name('attendance.index');
    Route::post('/attendance/mark', [StaffAttendanceController::class, 'mark'])->name('attendance.mark');
});



Route::group(['prefix'=>'bus-coordinator','middleware'=>['auth:sanctum','verified','bus-coordinator'], 'as' => 'bus-coordinator.'],function(){
    
    Route::get('/dashboard', [CoordinatorDashboardController::class, 'index'])->name('coordinator.dashboard');
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('coordinator.attendance');
    Route::post('/attendance/submit', [AttendanceController::class, 'submit'])->name('coordinator.attendance.submit');
    Route::get('/bus_coordinator/students', [CoordinatorController::class, 'viewAllStudents'])->name('coordinator.students');

});


Route::get('/test-notify', function () {
    $user = User::where('email', 'sayoojsuresan1024@gmail.com')->first();
    $vehicle = Vehicle::first();

    if (!$user || !$vehicle) {
        return '❌ User or vehicle not found';
    }

    $user->notify(new \App\Notifications\VehicleExpiryNotification($vehicle, 'Insurance', \Carbon\Carbon::now()->addDays(7)));

    return '✅ Test notification sent to ' . $user->email;
});




Route::group(['prefix'=>'passissuer','middleware'=>['auth:sanctum','verified','passissuer'], 'as' => 'passissuer.'], function() {
    Route::get('/dashboard', [DailyPassController::class, 'index'])->name('dashboard');
    Route::resource('dailypass', DailyPassController::class);
});





Route::group(['prefix'=>'busmanager','middleware'=>['auth:sanctum','verified','busmanager'], 'as' => 'busmanager.'],function(){
    // Dedicated dashboard page
    Route::get('/dashboard', [App\Http\Controllers\BusManagerController::class, 'index'])->name('dashboard');    
    Route::resource('routes', BusRouteController::class);
    Route::resource('vehicles', VehicleController::class);
    Route::resource('fee-groups', FeeGroupController::class);
    Route::resource('dailypass', DailyPassController::class);
    Route::resource('student-requests', StudentRequestController::class)->only(['index', 'destroy']);
    Route::post('student-requests/{id}/approve', [StudentRequestController::class, 'approve'])->name('student-requests.approve');
    Route::post('student-requests/{id}/cancel', [StudentRequestController::class, 'cancel'])->name('student-requests.cancel');
    

    Route::get('/bus-booking-requests', [BusBookingRequestController::class, 'index'])
         ->name('bus-booking-requests.index');

    Route::post('/bus-booking-requests/{id}/approve', [BusBookingRequestController::class, 'approve'])
         ->name('bus-booking-requests.approve');

    Route::post('/bus-booking-requests/{id}/reject', [BusBookingRequestController::class, 'reject'])
         ->name('bus-booking-requests.reject');

     Route::get('bus-booking-requests/{id}/assign-vehicle', [BusBookingRequestController::class, 'showAssignVehicleForm'])
        ->name('bus-booking-requests.assign-vehicle');

    Route::post('bus-booking-requests/{id}/assign-vehicle', [BusBookingRequestController::class, 'assignVehicle'])
        ->name('bus-booking-requests.store-vehicle');

    // Route::post('/student/bus-booking-submit', [StudentDashboardController::class, 'storeBookingRequest'])
    //     ->name('student.bus.booking.submit');


    Route::post('/busmanager/bus-booking-requests/{id}/assign-vehicle', 
        [BusBookingRequestController::class, 'assignVehicle']
    )->name('bus-booking-requests.assign-vehicle');
    
    Route::resource('servicelog', BusmanagerServiceLogController::class);
    Route::get('servicelog/download-invoice/{id}', [BusmanagerServiceLogController::class, 'downloadInvoice'])
        ->name('servicelog.download-invoice');
    Route::put('servicelog/{id}/busmanager-comment', [BusmanagerServiceLogController::class, 'updateBusManagerComment'])
    ->name('servicelog.update-busmanager-comment');


    Route::resource('boarding-points', BoardingPointController::class);
    Route::resource('termsandcondition', TermAndConditionController::class);
    Route::resource('academic-years',AcademicYearController::class);
    
    Route::resource('rto_instructions',  BusmanagerRTOInstructionController::class);
    Route::get('/vehicles/rto-instruction', [VehicleController::class, 'rtoInstructionView'])
    ->name('admin.vehicles.rto_instruction');

//in app push notification for admin
Route::get('/test-notify-admin', function () {
    $admin = User::where('email', 'admin@example.com')->first();
    $vehicle = Vehicle::first();

    if (!$admin || !$vehicle) {
        return '❌ Admin or vehicle not found';
    }

    $admin->notify(new VehicleExpiryNotification($vehicle, 'Fitness', now()->addDays(5)));

    return '✅ Test notification sent to admin@example.com';
});


});