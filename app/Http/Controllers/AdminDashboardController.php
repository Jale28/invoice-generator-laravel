<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Invoice;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalCustomers = Customer::count();
        $totalInvoices = Invoice::count();
        $invoices = Invoice::latest()->take(10)->get(); // Get latest 10 invoices

        return view('dashboard', compact(
            'totalCustomers',
            'totalInvoices',
            'invoices'
        ));
    }
}
