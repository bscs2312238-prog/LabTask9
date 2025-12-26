<?php

use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;

Route::get('/', fn () => redirect()->route('employees.index'));

Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
Route::get('/employees/create', [EmployeeController::class, 'create'])->name('employees.create');
Route::post('/employees', [EmployeeController::class, 'store'])->name('employees.store');
Route::get('/employees/{employee}/edit', [EmployeeController::class, 'edit'])->name('employees.edit');
Route::put('/employees/{employee}', [EmployeeController::class, 'update'])->name('employees.update');
Route::delete('/employees/{employee}', [EmployeeController::class, 'destroy'])->name('employees.destroy');

// Test email route
Route::get('/test-email', function () {
    try {
        Mail::raw('This is a test email from Laravel!', function ($message) {
            $message->to('your-test-email@gmail.com')
                    ->subject('Laravel Email Test');
        });
        
        return response()->json([
            'success' => true,
            'message' => 'Test email sent successfully! Check your inbox.'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Email failed to send: ' . $e->getMessage()
        ], 500);
    }
})->name('test.email');
