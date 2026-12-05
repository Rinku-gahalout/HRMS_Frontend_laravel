<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\DashboardController;

use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\LeaveController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\PayrollSlipController;
use App\Http\Controllers\Admin\CompanyPolicyController;
use App\Http\Controllers\Admin\EmployeeSalaryController;
use App\Http\Controllers\Admin\HolidaysController;
use App\Http\Controllers\Admin\AdminBreakController;

use App\Http\Controllers\Night\NightDashboardController;

use App\Http\Controllers\IndexPageController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\EmployeController;
use App\Http\Controllers\SalaryController;
use App\Http\Controllers\BreakController;


Route::get('/', function () {
    return view('welcome');
});

// login route
Route::middleware('hr.guest')->group(function() {
    Route::get('/admin/login',[AdminController::class,'login'])->name('admin.login');
    Route::post('/admin/authenticate',[AdminController::class,'authenticate'])->name('admin.authenticate');
});

Route::middleware('night.auth')->group(function () {
    Route::get('/admin/dashboard',[NightDashboardController::class,'NightAdminDashboard'])->name('nightshift.dashboard');

    // employee route
    Route::get('/admin/employees',[NightDashboardController::class, 'list_employee'])->name('night.employee');
    Route::get('/admin/employees/{id}/detail',[NightDashboardController::class,'employee_detail'])->name('night.employee.detail');

    // attandance route
    Route::get('/admin/attandance',[NightDashboardController::class, 'list_attandance'])->name('night.employee.attandance');
    Route::get('/admin/{id}/employee/attandance',[NightDashboardController::class,'employee_attandance'])->name('night.employees.attandance');

    // leaves route
    Route::get('/admin/leaves',[NightDashboardController::class,'list_leaves'])->name('night.employee.leaves');
    Route::get('/admin/leaves/{id}/detail',[NightDashboardController::class,'leaves_details'])->name('night.employee.levaves.detail');

    // Announcement
    Route::get('/admin/announcement',[NightDashboardController::class,'show_announcement'])->name('night.announcement');

    // Company policy
    Route::get('/admin/company/policy',[NightDashboardController::class,'list_policy'])->name('night.policy');

    // company list
    Route::get('/admin/policy',[NightDashboardController::class,'company_list'])->name('night.company.list');

    // department list
    Route::get('/admin/department',[NightDashboardController::class,'department_list'])->name('night.department.list');

    // holidays list
    Route::get('/admin/holidays',[NightDashboardController::class,'holidays_list'])->name('night.holidays.list');
});

Route::middleware('hr.auth')->group(function() {
    Route::get('/master/dashboard',[DashboardController::class,'admin_dashboard'])->name('admin.dashboard');

    // Employee Route
    Route::get('/employee',[EmployeeController::class,'list_employee'])->name('employee');
      Route::get('/past-employees',[EmployeeController::class,'past_employees'])->name('past.employees');
    Route::get('/past-attendance',[AttendanceController::class,'past_attendance'])->name('past.attendance');
    Route::get('/past-employees/{id}/attendance',[AttendanceController::class,'past_employee_attendance'])->name('past.employee.attendance');
    Route::get('/create/employee',[EmployeeController::class,'create_employee'])->name('create.employee');
    Route::post('/store/employee',[EmployeeController::class,'store_employee'])->name('store.employee');
    Route::get('/employee/{id}/detail',[EmployeeController::class,'employee_detail'])->name('employee.detail');
    Route::get('/employee/{id}/edit',[EmployeeController::class,'employee_edit'])->name('employee.edit');
    Route::put('/employee/{id}/update',[EmployeeController::class,'employee_update'])->name('update.employee');
    Route::delete('/employee/{id}/delete',[EmployeeController::class,'employee_delete'])->name('employee.delete');

    // Attendance Route
    Route::get('/attendance',[AttendanceController::class,'list_attendance'])->name('employees.attendance');
    // Route::get('/search-attendance',[AttendanceController::class,'search_attendance'])->name('search.attendance');
    route::get('/{id}/attendance',[AttendanceController::class,'employee_attendance'])->name('employee.attendance');
    Route::get('/edit/{id}/attendance',[AttendanceController::class,'edit_attendance'])->name('edit.employee.attendance');
    Route::put('/update/{id}/attendance',[AttendanceController::class,'update_attendance'])->name('update.employee.attendance');
      Route::get('/employees/attendance/export-excel', [AttendanceController::class, 'exportMonthlyAttendanceExcel'])->name('employees.attendance.export');
    Route::get('/employees/attendance/export-full-month', [AttendanceController::class, 'exportMonthlyAttendanceMatrix'])->name('employees.attendance.export.matrix');
    Route::get('/employees/attendance/export-daily', [AttendanceController::class, 'exportDailyAttendance'])->name('employees.attendance.export.daily');
      Route::get('/{id}/attendance/export-evs',
    [AttendanceController::class, 'exportEmployeeAttendanceEvs']
)->name('employee.attendance.export.evs');

    // leaves Route 
    Route::get('/approved/leaves',[LeaveController::class,'approved_leaves'])->name('approved.leaves');
    Route::get('/leaves',[LeaveController::class,'pending_leaves'])->name('pending.leaves');
    Route::get('/all/employee/leaves',[LeaveController::class,'all_employee_leaves'])->name('all.employee.leaves');
    Route::get('/leaves/{id}/details',[LeaveController::class,'view_leave_detail'])->name('view.leave.details');
    Route::post('/leave/status', [LeaveController::class, 'updateStatus'])->name('leave.status');
    Route::get('/leaves/{id}/edit',[LeaveController::class,'edit_leaves'])->name('edit.leave');
    Route::put('/leaves/{id}/update',[LeaveController::class,'update_leaves'])->name('update.leaves');
    Route::get('/leaves/employee/{id}/detail', [LeaveController::class, 'employee_leave_detail'])
    ->name('employee.edit.leave');
  Route::get('/{id}/attendance/export', [AttendanceController::class, 'exportEmployeeAttendance'])->name('employee.attendance.export');

    // payroll slip
    Route::get('/payroll-slip',[PayrollSlipController::class,'list_employee_payslip'])->name('list_employee_payslip');
    Route::get('/admin/payrolls/filter', [PayrollSlipController::class, 'filter_employee_payslip'])->name('payrolls.filter');

    // HR change password
    route::get('/re-change-password',[DashboardController::class,'password_change_form'])->name('admin.password');
    Route::post('/change/password',[DashboardController::class, 'change_password'])->name('admin.change.password');

    // Announcement Route
    Route::get('/announcement',[AnnouncementController::class,'list_announcement'])->name('list.announcement');
    Route::get('/announcement/post',[AnnouncementController::class,'post_announcement'])->name('post.announcement');
    Route::post('/announcement/store',[AnnouncementController::class,'store_announcement'])->name('store.announcement');
    Route::get('/announcement/{id}/edit',[AnnouncementController::class,'edit_announcement'])->name('edit.announcement');
    Route::put('/announcement/{id}/update',[AnnouncementController::class,'update_announcement'])->name('update.announcement');
    Route::delete('/announcement/{id}/delete',[AnnouncementController::class,'delete_announcement'])->name('delete.announcement');


    // company route
    Route::get('/Company',[CompanyController::class,'company_list'])->name('company.list');
    Route::get('/company/create',[CompanyController::class,'company_create'])->name('company.create');
    Route::post('/company/store', [CompanyController::class, 'company_store'])->name('company.store');
    Route::get('/company/{id}/edit',[CompanyController::class,'company_edit'])->name('edit.company');
    Route::put('/company/{id}', [CompanyController::class, 'company_update'])->name('company.update'); 
    Route::delete('/company/{id}/delete',[CompanyController::class,'company_delete'])->name('delete.company');

    // Department Route
    Route::get('/department',[DepartmentController::class,'department_list'])->name('department.list');
    Route::get('/department/create',[DepartmentController::class,'create_department'])->name('create.department');
    Route::post('/department/store',[DepartmentController::class,'store_department'])->name('store.department');
    Route::get('/department/{id}/store',[DepartmentController::class,'edit_department'])->name('edit.department');
    Route::put('/department/{id}/update', [DepartmentController::class, 'update_department'])->name('update.department');
    Route::delete('/department/{id}/delete',[DepartmentController::class,'delete_department'])->name('delete.department');

    // company policy
    Route::get('/company-policy',[CompanyPolicyController::class,'company_policy'])->name('company.policy');
    Route::get('/company-policy/create',[CompanyPolicyController::class,'Company_policy_create'])->name('companypolicy.create');
    Route::post('/company-policy/store',[CompanyPolicyController::class,'company_policy_store'])->name('companypolicy.store');
    Route::get('/company-policy/{id}/edit',[CompanyPolicyController::class,'company_policy_edit'])->name('company_policy.edit');
    Route::put('/company-policy/{id}/update',[CompanyPolicyController::class,'company_policy_update'])->name('companypolicy.update');
    Route::delete('/company-policy/{id}/delete',[CompanyPolicyController::class,'company_policy_delete'])->name('company_policy.delete');

    // employee salary
    Route::get('/employee/salary',[EmployeeSalaryController::class,'list_employee_salary'])->name('employee.salary');
    Route::get('/employee/salary/create',[EmployeeSalaryController::class,'employee_salary_create'])->name('employee.salary.create');
    Route::post('/employee/salary/store',[EmployeeSalaryController::class,'employee_salary_store'])->name('employee.salary.store');
    Route::get('/employee/{id}/salary/edit',[EmployeeSalaryController::class,'employee_salary_edit'])->name('employee.salary.edit');
    Route::put('/employee/{id}/salary/update',[EmployeeSalaryController::class,'employee_salary_update'])->name('employee.salary.update');
    Route::delete('/employee/{id}/salary/delete',[EmployeeSalaryController::class,'employee_salary_delete'])->name('employee.salary.delete');

    // holidays
    Route::get('/holiday',[HolidaysController::class,'list_holidays'])->name('holidays.list');
    Route::get('/holidays/add',[HolidaysController::class,'create_holidays'])->name('holidays.add');
    Route::post('/holidays/store',[HolidaysController::class,'store_holidays'])->name('holidays.store');
    Route::get('/holidays/{id}/edit',[HolidaysController::class,'edit_holidays'])->name('holidays.edit');
    Route::put('/holidays/{id}/update',[HolidaysController::class,'update_holidays'])->name('holidays.update');
    Route::delete('/holidays/{id}/delete',[HolidaysController::class,'delete_holidays'])->name('holidays.delete');
    // celebration
    route::get('/admin-upcoming-events',[HolidaysController::class,'admin_upcoming_events'])->name('admin.upcoming.events');
  
      // Admin: reset employee password (no old password required)
    Route::get('/employee/{id}/reset-password',[EmployeeController::class,'showResetPassword'])->name('admin.employee.password.show');
    Route::post('/employee/{id}/reset-password',[EmployeeController::class,'resetPassword'])->name('admin.employee.password.reset');

    Route::get('/employees/break', [AdminBreakController::class, 'list_employees_breaks'])->name('employees.break');

    Route::prefix('break')->name('break.')->group(function () {
      Route::post('/start', [BreakController::class, 'start'])->name('start');
      Route::post('/pause', [BreakController::class, 'pause'])->name('pause');
      Route::get('/status', [BreakController::class, 'status'])->name('status');
      Route::get('/notifications', [BreakController::class, 'notifications'])->name('notifications');
      Route::post('/notifications/{id}/read', [BreakController::class, 'markRead'])->name('notifications.read');
    });
});

Route::delete('/logout', [AdminController::class, 'logout'])->name('admin.logout');


// frontend-login
Route::middleware(['employee.guest'])->group(function () {

    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/employee/login', [LoginController::class, 'loginEmployee'])->name('user.login');
});

Route::middleware(['employee.auth'])->group(function () {
    route::get('/',[IndexPageController::class,'index'])->name('index.page');
    Route::get('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/employee/{id}', [EmployeController::class, 'show'])->name('employee.show');
      Route::post(
    '/employee/profile-upload/{employeeCode}',
    [EmployeController::class, 'uploadProfile']
)->name('employee.profile.upload');
    route::get('/leave',[IndexPageController::class,'leave'])->name('leave.page');
    route::post('/apply/leave',[IndexPageController::class,'leave_apply'])->name('applyleaves'); 

    route::get('/upcoming-events',[IndexPageController::class,'upcoming_events'])->name('upcoming.events');
    Route::get('/salary-slip', [SalaryController::class, 'index'])->name('salary.slip');
    Route::get('/policy', [IndexPageController::class, 'policy'])->name('policy.company');
    //Route::get('/team-members', [IndexPageController::class, 'team_members'])->name('team.memebers');
    Route::get('/holidays', [IndexPageController::class, 'holidays'])->name('holidays');
    route::post('/attendance/punch-in',[IndexPageController::class,'punch'])->name('attendance.punch');
  
      Route::post('/break/start', [BreakController::class, 'start'])->name('break.start');
    Route::post('/break/pause', [BreakController::class, 'pause'])->name('break.pause');  
    Route::get('/break/status', [BreakController::class, 'status'])->name('break.status');
    Route::post('/break/heartbeat', [BreakController::class, 'heartbeat'])->name('break.heartbeat');
    Route::get('/break/notifications', [BreakController::class, 'notifications'])->name('break.notifications');
  
      route::get('/employee/change/password',[LoginController::class,'changeemployeepassword'])->name('employee.password');
    Route::post('/change-password', [LoginController::class, 'changePassword'])->name('change.password');
  
  Route::post('/employee/profile/update/{id}', [EmployeController::class, 'updateProfile'])->name('employee.profile.update');
      Route::post('/employee/document/upload', [EmployeController::class, 'uploadDocument'])
    ->name('employee.document.upload');
});