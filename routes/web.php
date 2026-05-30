<?php
use App\Http\Controllers\DashboardsController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\DoctorsController;
use App\Http\Controllers\PatientsController;
use App\Http\Controllers\SlotsController;
use App\Http\Controllers\AppointmentsController;
use App\Http\Controllers\PaymentsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/* Users Route */
Route::get('/users-index',[UsersController::class,'index'])->name('users-index');
Route::get('/users-create',[UsersController::class,'create'])->name('users-create');
Route::post('/users-create',[UsersController::class,'store'])->name('users-store');
Route::get('/users-edit/{id}',[UsersController::class,'edit'])->name('users-edit');
Route::post('/users-update',[UsersController::class,'update'])->name('users-update');
Route::get('/users-delete/{id}',[UsersController::class,'delete'])->name('users-delete');

/* Doctors Route */
Route::get('/doctors-index',[DoctorsController::class,'index'])->name('doctors-index');
Route::get('/doctors-create',[DoctorsController::class,'create'])->name('doctors-create');
Route::post('/doctors-create',[DoctorsController::class,'store'])->name('doctors-store');
Route::get('/doctors-edit/{id}',[DoctorsController::class,'edit'])->name('doctors-edit');
Route::post('/doctors-update',[DoctorsController::class,'update'])->name('doctors-update');
Route::get('/doctors-delete/{id}',[DoctorsController::class,'delete'])->name('doctors-delete');

/* Patients Route */
Route::get('/patients-index',[PatientsController::class,'index'])->name('patients-index');
Route::get('/patients-create',[PatientsController::class,'create'])->name('patients-create');
Route::post('/patients-create',[PatientsController::class,'store'])->name('patients-store');
Route::get('/patients-edit/{id}',[PatientsController::class,'edit'])->name('patients-edit');
Route::post('/patients-update',[PatientsController::class,'update'])->name('patients-update');
Route::get('/patients-delete/{id}',[PatientsController::class,'delete'])->name('patients-delete');

/* Slots Route */
Route::get('/slots-index',[SlotsController::class,'index'])->name('slots-index');
Route::get('/slots-create',[SlotsController::class,'create'])->name('slots-create');
Route::post('/slots-create',[SlotsController::class,'store'])->name('slots-store');
Route::get('/slots-edit/{id}',[SlotsController::class,'edit'])->name('slots-edit');
Route::post('/slots-update',[SlotsController::class,'update'])->name('slots-update');
Route::get('/slots-delete/{id}',[SlotsController::class,'delete'])->name('slots-delete');

/* Appointments Route */
Route::get('/appointments-index',[AppointmentsController::class,'index'])->name('appointments-index');
Route::get('/appointments-create',[AppointmentsController::class,'create'])->name('appointments-create');
Route::post('/appointments-create',[AppointmentsController::class,'store'])->name('appointments-store');
Route::get('/appointments-edit/{id}',[AppointmentsController::class,'edit'])->name('appointments-edit');
Route::post('/appointments-update',[AppointmentsController::class,'update'])->name('appointments-update');
Route::get('/appointments-delete/{id}',[AppointmentsController::class,'delete'])->name('appointments-delete');
Route::get('appointments/{id}', [AppointmentsController::class, 'show'])->name('appointments-view');
Route::get('slots-by-date/{date}', [AppointmentsController::class, 'getAvailableSlots'])->name('appointments-get-slots');



/* Dashboards Route */
Route::get('/dashboards-index',[DashboardsController::class,'index'])->name('dashboards-index');
Route::get('/dashboards-create',[DashboardsController::class,'create'])->name('dashboards-create');
Route::post('/dashboards-create',[DashboardsController::class,'store'])->name('dashboards-store');
Route::get('/dashboards-edit/{id}',[DashboardsController::class,'edit'])->name('dashboards-edit');
Route::post('/dashboards-update',[DashboardsController::class,'update'])->name('dashboards-update');
Route::get('/dashboards-delete/{id}',[DashboardsController::class,'delete'])->name('dashboards-delete');


/* Payments Route */

// Route::middleware('auth')->group(function () {
//     Route::get('payments-index', [PaymentsController::class, 'index'])->name('payments.index');
//     Route::get('payments-index/create', [PaymentsController::class, 'create'])->name('payments.create');
//     Route::post('payments-index', [PaymentsController::class, 'store'])->name('payments.store');
// });

// Route::get('/payments.index',[PaymentsController::class,'index'])->name('payments.index');
// Route::get('/payments.create',[PaymentsController::class,'create'])->name('payments.create');
// Route::post('/payments.create',[PaymentsController::class,'store'])->name('payments.store');

Route::get('payments-index',[PaymentsController::class,'index'])->name('payments-index');
Route::get('payments-create',[PaymentsController::class,'create'])->name('payments-create');
Route::post('payments-create',[PaymentsController::class,'store'])->name('payments-store');

