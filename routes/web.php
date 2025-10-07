<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FileUploadController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\AdminDashboardController;

Route::get('/', fn () => view('welcome'));

// Auth scaffolding (login, register, etc.)
require __DIR__ . '/auth.php';

Route::middleware(['auth'])->group(function () {

    /**
     * Profile
     */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /**
     * Dashboard
     */
    Route::get('/dashboard', [FileUploadController::class, 'showDashboard'])->name('dashboard');

    /**
     * Uploads / CSV
     */
    Route::get('/upload', [FileUploadController::class, 'showForm'])->name('upload.form');
    Route::post('/upload', [FileUploadController::class, 'handleUpload'])->name('upload.file');
    Route::get('/uploaded-files', [FileUploadController::class, 'showUploadedFiles'])->name('uploaded.files');
    Route::get('/parse-csv/{filename}', [FileUploadController::class, 'parseCsvFile'])->name('parse.csv');
    Route::get('/csv-preview/{filename}', [FileUploadController::class, 'parseCsvFile'])->name('csv.preview');
    Route::post('/import-csv/{filename}', [FileUploadController::class, 'importCsvToDatabase'])->name('csv.import');

    /**
     * Invoices (list + search + pdf + delete)
     */
    Route::get('/invoices', [InvoiceController::class, 'viewAllInvoices'])
        ->middleware('permission:invoice.view')     // remove this line if you haven't set permissions yet
        ->name('invoices.index');

    Route::get('/invoice/{id}/pdf', [InvoiceController::class, 'generatePDF'])
        ->middleware('permission:invoice.view')     // remove if permissions not set yet
        ->name('invoice.pdf');

    // Delete invoice (Admin or any role with invoice.delete)
    Route::delete('/invoices/{invoice}', [InvoiceController::class, 'destroy'])
        ->middleware('permission:invoice.delete')   // remove if permissions not set yet
        ->name('invoices.destroy');

    /**
     * Customers & Statements
     */
    Route::get('/customers', [InvoiceController::class, 'showAllCustomers'])->name('customers.index');
    Route::get('/customers/{id}/statement', [InvoiceController::class, 'generateCustomerStatement'])->name('customer.statement');
    Route::get('/statements', [InvoiceController::class, 'showAllCustomers'])->name('statements');

    /**
     * Admin only
     */
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->middleware('role:Admin')
        ->name('admin.dashboard');

    /**
     * Debug helpers
     */
    Route::get('/test-admin', fn () => 'You are Admin ✅')->middleware('role:Admin');

    Route::get('/me', fn () => [
        'id'    => auth()->id(),
        'email' => auth()->user()->email,
        'roles' => auth()->user()->getRoleNames(),
    ]);
});
