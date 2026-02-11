<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthManager;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\SalaryController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SavingController;



Route::get('/home', [HomeController::class, 'index'])
    ->name('home')->middleware('auth');

Route::get("login", [AuthManager::class, "login"])
    ->name("login");

Route::post("login", [AuthManager::class, "loginpost"])
    ->name("login.post");

Route::get("register", [AuthManager::class, "register"])
    ->name("register");

Route::post("register", [AuthManager::class, "registerpost"])
    ->name("register.post");


Route::post('salary', [SalaryController::class, 'Salary'])
    ->name('salary.Salary')->middleware('auth');

Route::get('salary', [SalaryController::class, 'Salarypost'])
    ->name('salary.Salarypost')->middleware('auth');

//عرض و إضافةو حذف فئات او اصناف
Route::get('/categories', [CategoryController::class, 'category'])->middleware('auth')
    ->name('categories.category');

Route::post('/categories', [CategoryController::class, 'categorypost'])->middleware('auth')
    ->name('categories.categorypost');

Route::delete('/categories/{id}', [CategoryController::class, 'DeleteCategory'])->middleware('auth')
    ->name('categories.DeleteCategory');

// عرض صفحة إضافة المدفوعات
Route::get('/expenses/add', [ExpenseController::class, 'showAddExpenseForm'])
    ->name('expenses.add');

// تنفيذ الإضافة
Route::post('/expenses/add', [ExpenseController::class, 'submitAddExpense'])
    ->name('expenses.submit');


Route::get('/expenses/edit/{id}', [ExpenseController::class, 'edit'])
    ->name('expenses.edit');

Route::put('/expenses/update/{id}', [ExpenseController::class, 'update'])
    ->name('expenses.update');

Route::delete('/expenses/delete/{id}', [ExpenseController::class, 'Delete'])
    ->name('expenses.delete');


Route::post('/language-switch', function () {
    session(['locale' => request('locale')]);
    return back();
})->name('language.switch');

//جدولة دفعة
Route::middleware(['auth'])->group(function () {
    Route::get('/payments/schedule', [PaymentController::class, 'viewScheduledPayments'])
        ->name('payments.viewScheduledPayments');

    Route::post('/payments/schedule', [PaymentController::class, 'postScheduledPayment'])
        ->name('payments.postScheduledPayment');

    Route::get('/payments/schedule/{id}/edit', [PaymentController::class, 'editScheduledPayment'])
        ->name('payments.editScheduledPayment');
    Route::put('/payments/schedule/{id}', [PaymentController::class, 'updateScheduledPayment'])
        ->name('payments.updateScheduledPayment');
    Route::delete('/payments/schedule/{id}', [PaymentController::class, 'deleteScheduledPayment'])
        ->name('payments.deleteScheduledPayment');
});

// طلب تقرير
Route::get('/reports', [ReportController::class, 'show'])
    ->name('reports.show');

Route::get('/reports/generate', [ReportController::class, 'generate'])
    ->name('reports.generate');

//إدخار

Route::middleware(['auth'])->group(function () {
    Route::get('/savings', [SavingController::class, 'showSavings'])
        ->name('savings.showSavings');

    Route::post('/savings', [SavingController::class, 'addSaving'])
        ->name('savings.addSaving');

    Route::delete('/savings/delete/{id}', [SavingController::class, 'Delete'])
        ->name('savings.delete');


    Route::put('/savings/{id}', [SavingController::class, 'update'])
        ->name('savings.update');
});


Route::post('logout', function () {
    Auth::logout();
    return redirect('/login');
})->name('logout');
