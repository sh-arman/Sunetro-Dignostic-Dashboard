<?php

use App\Http\Controllers\SMSPortal;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\SmsReminder;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BornController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\StoreCategoryController;
use App\Http\Controllers\IncomeExpensesController;
use App\Http\Controllers\StoreTransactionController;
use App\Http\Controllers\AssignDoctorScheduleController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return redirect('/home');
});

Auth::routes();
Route::group(['middleware' => 'auth'], function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard_search', [HomeController::class, 'dashboard_search'])->name('dashboard_search');
    Route::get('/appiontment_search', [ReportController::class, 'appiontment_search'])->name('appiontment_search');
    Route::get('/sales_search', [ReportController::class, 'sales_search'])->name('sales_search');
    # Room
    Route::get('/room', [RoomController::class, 'all_room'])->name('room');
    Route::get('/room/create', [RoomController::class, 'create'])->name('create_room');
    Route::post('/room/store', [RoomController::class, 'store_room'])->name('store_room');
    Route::get('/room/edit/{id}', [RoomController::class, 'edit_room'])->name('edit_room');
    Route::post('/room/update/{id}', [RoomController::class, 'update_room'])->name('update_room');
    Route::delete('delete/room/{id}', [RoomController::class, 'delete_room'])->name('delete_room');


    #Department
    Route::get('/department', [DepartmentController::class, 'all_department'])->name('department');
    Route::get('/department/create', [DepartmentController::class, 'create'])->name('create_department');
    Route::post('/department/store', [DepartmentController::class, 'store_department'])->name('store_department');
    Route::delete('/department/delete/{id}', [DepartmentController::class, 'delete'])->name('delete_department');
    Route::get('/department/edit/{id}', [DepartmentController::class, 'edit_department'])->name('edit_department');
    Route::post('/department/update/{id}', [DepartmentController::class, 'update_department'])->name('update_department');

    #Menu
    Route::get('/menu', [MenuController::class, 'all_menu'])->name('menu');
    Route::get('/menu/create', [MenuController::class, 'create'])->name('create_menu');
    Route::post('/menu/store', [MenuController::class, 'store_menu'])->name('store_menu');
    Route::delete('/menu/delete/{id}/', [MenuController::class, 'delete_menu'])->name('delete_menu');
    Route::get('/menu/edit/{id}/', [MenuController::class, 'edit_menu'])->name('edit_menu');
    Route::post('/menu/update/{id}/', [MenuController::class, 'update_menu'])->name('update_menu');

    #Service
    Route::get('/service', [ServiceController::class, 'all_service'])->name('service');
    Route::get('/service/create', [ServiceController::class, 'create'])->name('create_service');
    Route::post('/service/store', [ServiceController::class, 'store_service'])->name('store_service');
    Route::delete('/service/delete/{id}', [ServiceController::class, 'delete'])->name('delete_service');
    Route::get('/service/edit/{id}', [ServiceController::class, 'edit_service'])->name('edit_service');
    Route::post('/service/update/{id}', [ServiceController::class, 'update_service'])->name('update_service');

    #patient
    Route::get('/patient', [PatientController::class, 'all_patient'])->name('patient');
    Route::get('/patient/create', [PatientController::class, 'create_patient'])->name('create_patient');
    Route::post('/patient/store', [PatientController::class, 'store'])->name('store');
    Route::get('/patient/details/{id}', [PatientController::class, 'detail_patient'])->name('detail_patient');
    Route::delete('/patient/delete/{id}', [PatientController::class, 'delete_patient'])->name('delete_patient');
    Route::get('/patient/edit/{id}', [PatientController::class, 'edit_patient'])->name('edit_patient');
    Route::post('/patient/update/{id}', [PatientController::class, 'update_patient'])->name('update_patient');

    Route::get('/search_patient', [PatientController::class, 'search_patient'])->name('search_patient');
    Route::get('/search_patient_by_appointment_id', [PatientController::class, 'search_patient_by_appointment_id'])->name('search_patient_by_appointment_id');


    #users
    Route::get('/users', [UserController::class, 'index'])->name('users');
    Route::get('/users/create', [UserController::class, 'create_users'])->name('create_users');
    Route::post('/users/store', [UserController::class, 'store_users'])->name('store_users');
    Route::delete('/users/delete/{id}', [UserController::class, 'delete_users'])->name('delete_users');
    Route::get('/users/edit/{id}', [UserController::class, 'edit_users'])->name('edit_users');
    Route::post('/users/update/{id}', [UserController::class, 'update_users'])->name('update_users');

    #doctor
    Route::get('/doctors', [DoctorController::class, 'index'])->name('doctors');
    Route::get('/doctors/create', [DoctorController::class, 'create_doctors'])->name('create_doctors');
    Route::post('/doctors/store', [DoctorController::class, 'store_doctors'])->name('store_doctors');
    Route::get('/doctors/edit/{id}', [DoctorController::class, 'edit_doctors'])->name('edit_doctors');
    Route::post('/doctors/update/{id}', [DoctorController::class, 'update_doctors'])->name('update_doctors');
    Route::delete('/doctors/delete/{id}', [DoctorController::class, 'delete_doctors'])->name('delete_doctors');
    Route::get('/doctors/details/{id}', [DoctorController::class, 'profile_doctors'])->name('detail_doctors');

    Route::post('department-wise-doctor', [DoctorController::class, 'departmentWiseDoctor'])->name('department-wise-doctor');
    Route::get('/prescription/{id}/{invoice_id?}', [AppointmentController::class, 'prescription'])->name('prescription');
    // Route::get('/prescriptionSelf/{id}', [AppointmentController::class, 'prescriptionSelf'])->name('prescriptionSelf');
    Route::get('/appointment_list/{type?}', [AppointmentController::class, 'appointment_list'])->name('appointment_list');
    # new born
    Route::get('/born', [BornController::class, 'index'])->name('born');
    Route::get('/born/create', [BornController::class, 'create'])->name('create_born');
    Route::post('/born/store', [BornController::class, 'store'])->name('store_born');
    Route::delete('/born/destory/{id}', [BornController::class, 'destory'])->name('destory_born');
    Route::get('/born/edit/{id}', [BornController::class, 'edit'])->name('edit_born');
    Route::post('/born/update/{id}', [BornController::class, 'update'])->name('update_born');
    Route::get('/born/profile/{id}', [BornController::class, 'born_profile'])->name('born_profile');
    Route::post('/death/store', [BornController::class, 'death_store'])->name('death_store');
    Route::delete('/death/destory/{id}', [BornController::class, 'death_destory'])->name('death_destory');

    Route::get('/death/edit/{id}', [BornController::class, 'death_edit'])->name('edit_death');
    Route::post('/death/update/{id}', [BornController::class, 'death_update'])->name('update_death');
    Route::get('/death/profile/{id}', [BornController::class, 'death_profile'])->name('death_profile');
    Route::get('/invoice/{inv_id}', [BillingController::class, 'invoice'])->name('billing_invoice');

    Route::get('collect_payment', [BillingController::class, 'collect_payment'])->name('collect_payment');
    Route::get('get_bill_info', [BillingController::class, 'getBillInfo'])->name('get_bill_info');
    Route::post('store_collection_payment', [BillingController::class, 'store_collection_payment'])->name('store_collection_payment');
    Route::get('pay_list', [BillingController::class, 'pay_list'])->name('pay_list');
    Route::get('collection_delete/{id}', [BillingController::class, 'collection_delete'])->name('collection_delete');
    Route::get('bill_details/{id}', [BillingController::class, 'bill_details'])->name('bill_details');
    Route::get('schedule_delete/{id}', [AssignDoctorScheduleController::class, 'schedule_delete'])->name('schedule_delete');
    Route::get('package_delete/{id}', [PackageController::class, 'package_delete'])->name('package_delete');

    Route::resource("AssignDoctorSchedule", "AssignDoctorScheduleController");
    Route::get("Appointment", [AppointmentController::class, 'index'])->name('Appointment.index');
    Route::resource("package", "PackageController");
    Route::resource("billing", "BillingController");

    Route::get('/category', [CategoryController::class, 'index'])->name('category');
    Route::post('/category/store', [CategoryController::class, 'store'])->name('category_store');
    Route::delete('/cateogry/destroy/{id}', [CategoryController::class, 'destroy'])->name('category_destroy');
    Route::post('/cateogry/update/', [CategoryController::class, 'update'])->name('category_update');
    Route::get('/cateogry/edit/', [CategoryController::class, 'edit'])->name('category_edit');

    Route::get('/income', [IncomeExpensesController::class, 'index'])->name('income');
    Route::post('/income/store', [IncomeExpensesController::class, 'store'])->name('income_store');
    Route::delete('/income/destroy/{id}', [IncomeExpensesController::class, 'destroy'])->name('income_destroy');
    Route::post('/income', [IncomeExpensesController::class, 'search'])->name('income_search');

    //settings
    Route::get('/settings', [HomeController::class, 'settings'])->name('settings');
    Route::post('/settings', [HomeController::class, 'settings1'])->name('settings1');

    // sms
    Route::get('/reminder', [SmsReminder::class, 'create'])->name('reminder');

    Route::get('/sms/doctor', [SmsReminder::class, 'doctor_index'])->name('doctor_index');
    Route::get('/sms/patient', [SmsReminder::class, 'patient_index'])->name('patient_index');

    Route::get('/sms/history/', [SmsReminder::class, 'index'])->name('sms_history_index');
    Route::post('/reminder/store', [SmsReminder::class, 'store'])->name('reminder_store');
    Route::get('/reminder/dlt/{id?}', [SmsReminder::class, 'dlt'])->name('reminder_dlt');

    Route::get('paitent_sms', [SMSPortal::class, 'paitent_sms'])->name('paitent_sms');
    Route::get('doctor_sms', [SMSPortal::class, 'doctor_sms'])->name('doctor_sms');
    Route::get('reminder_sms', [SMSPortal::class, 'reminder_sms'])->name('reminder_sms');
    Route::get('custom_sms', [SMSPortal::class, 'custom_sms'])->name('custom_sms');

    //store
    Route::get('/store-category', [StoreCategoryController::class, 'index'])->name('store_category');
    Route::post('/store-category-create', [StoreCategoryController::class, 'store'])->name('store_category_create');
    Route::delete('/store-category-delete/{id}', [StoreCategoryController::class, 'destroy'])->name('store_category_destroy');

    Route::get('/stock', [StockController::class, 'index'])->name('stock');
    Route::post('/stock-create', [StockController::class, 'store'])->name('stock_create');
    Route::delete('/stock-delete/{id}', [StockController::class, 'destroy'])->name('stock_destroy');

    Route::get('/store-transaction', [StoreTransactionController::class, 'index'])->name('store_transaction');
    Route::post('/store-transaction-create', [StoreTransactionController::class, 'store'])->name('store_transaction_create');
    Route::delete('/store-transaction-delete/{id}', [StoreTransactionController::class, 'destroy'])->name('store_transaction_destroy');
    Route::post('/store-transaction-search', [StoreTransactionController::class, 'search'])->name('store_transaction_search');

    Route::post('/discharge/store', [BornController::class, 'discharge_store'])->name('discharge_store');
    Route::delete('/discharge/destory/{id}', [BornController::class, 'discharge_destory'])->name('discharge_destory');

    Route::get('/discharge/edit/{id}', [BornController::class, 'discharge_edit'])->name('edit_discharge');
    Route::post('/discharge/update/{id}', [BornController::class, 'discharge_update'])->name('update_discharge');
    Route::get('/discharge/profile/{id}', [BornController::class, 'discharge_profile'])->name('discharge_profile');


    Route::get('appointment-report', [ReportController::class, 'appointmentReport'])->name('appointment-report');
    Route::get('sales-report', [ReportController::class, 'salesReport'])->name('sales-report');

    Route::resource("AssignDoctorSchedule", AssignDoctorScheduleController::class);
    Route::resource("Appointment", AppointmentController::class);
    Route::resource("package", PackageController::class);
    Route::resource("billing", BillingController::class);
});
