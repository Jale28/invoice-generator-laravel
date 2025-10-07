<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Invoice;
use App\Models\Customer;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    /**
     * Download a single invoice as PDF.
     */
    public function generatePDF($id)
    {
        $invoice = Invoice::with('customer', 'items')->findOrFail($id);

        $pdf = Pdf::loadView('invoices.pdf', compact('invoice'));

        return $pdf->download('invoice_' . $invoice->id . '.pdf');
    }

    /**
     * List invoices with search + pagination.
     * Search supports:
     *  - numeric invoice id (exact)
     *  - customer name or email (contains)
     *
     * Pagination size can be controlled with ?per_page=10|25|50|100
     * and we keep the query string on page links.
     */
    public function viewAllInvoices(Request $request)
    {
        $q = trim($request->query('q', ''));
        $perPage = (int) $request->query('per_page', 10);
        $perPage = ($perPage > 0 && $perPage <= 100) ? $perPage : 10;

        $invoices = Invoice::query()
            ->with('customer')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($qq) use ($q) {
                    // numeric invoice id
                    if (ctype_digit($q)) {
                        $qq->orWhere('id', (int) $q);
                    }

                    // customer name/email
                    $qq->orWhereHas('customer', function ($c) use ($q) {
                        $c->where('name', 'like', "%{$q}%")
                          ->orWhere('email', 'like', "%{$q}%");
                    });

                    // If you later add an invoice number column:
                    // $qq->orWhere('number', 'like', "%{$q}%");
                });
            })
            ->orderBy('invoice_date', 'desc')
            ->paginate($perPage)      // <-- paginate results
            ->withQueryString();      // <-- keep ?q= and ?per_page= in links

        return view('invoices.index', [
            'invoices' => $invoices,
            'q'        => $q,
            'perPage'  => $perPage,
        ]);
    }

    /**
     * Generate a customer statement PDF.
     */
    public function generateCustomerStatement($id)
    {
        $customer = Customer::with('invoices')->findOrFail($id);

        $total = $customer->invoices->sum(function ($invoice) {
            return $invoice->total_amount ?? $invoice->amount;
        });

        $pdf = Pdf::loadView('invoices.statement', [
            'customer' => $customer,
            'invoices' => $customer->invoices,
            'total'    => $total,
        ]);

        return $pdf->download('statement_' . $customer->name . '.pdf');
    }

    /**
     * Show all customers.
     */
    public function showAllCustomers()
    {
        $customers = Customer::with('invoices')->get();
        return view('customers.index', compact('customers'));
    }

    /**
     * Delete an invoice (and its items). Protected by route middleware: permission:invoice.delete
     */
    public function destroy(Invoice $invoice)
    {
        try {
            DB::transaction(function () use ($invoice) {
                // Delete child items first if relation exists
                if (method_exists($invoice, 'items')) {
                    $invoice->loadMissing('items');
                    $invoice->items()->delete();
                }

                // If you have other relations (payments, attachments), handle them here

                $invoice->delete();
            });

            return redirect()
                ->route('invoices.index')
                ->with('status', "Invoice #{$invoice->id} deleted.");
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'Failed to delete invoice. Please try again.');
        }
    }
}
