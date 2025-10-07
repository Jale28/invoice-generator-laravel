<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\InvoiceItem;

class FileUploadController extends Controller
{
    // ✅ NEW: Show Dashboard with Invoices
    public function showDashboard()
    {
        $invoices = Invoice::with('customer')->get();
        return view('dashboard', compact('invoices'));
    }

    // Show upload form
    public function showForm()
    {
        return view('upload');
    }

    // Handle uploaded file and redirect to parsed CSV preview if it's CSV
    public function handleUpload(Request $request)
    {
        $request->validate([
            'upload_file' => 'required|file|mimes:jpg,jpeg,png,pdf,csv,txt|max:2048'
        ]);

        $file = $request->file('upload_file');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads'), $filename);

        // If the uploaded file is CSV, redirect to preview
        if ($file->getClientOriginalExtension() === 'csv') {
            return redirect()->route('csv.preview', ['filename' => $filename]);
        }

        return back()->with('success', 'File uploaded successfully!')->with('file', $filename);
    }

    // View all uploaded files
    public function showUploadedFiles()
    {
        $uploadPath = public_path('uploads');
        $files = [];

        if (file_exists($uploadPath)) {
            $files = array_diff(scandir($uploadPath), ['..', '.']);
        }

        return view('upload_files', ['files' => $files]);
    }

    // ✅ Preview CSV content (with header)
    public function parseCsvFile($filename)
    {
        $filePath = public_path('uploads/' . $filename);
        $data = [];
        $header = [];

        if (file_exists($filePath)) {
            if (($handle = fopen($filePath, 'r')) !== false) {
                $header = fgetcsv($handle, 1000, ','); // ✅ Get header from first row

                while (($row = fgetcsv($handle, 1000, ',')) !== false) {
                    $data[] = $row;
                }

                fclose($handle);
            }
        }

        return view('parsed_csv', [
            'data' => $data,
            'header' => $header,  // ✅ Pass header to Blade view
            'filename' => $filename
        ]);
    }

    // ✅ Save parsed CSV data to the database
    public function importCsvToDatabase($filename)
    {
        $path = public_path('uploads/' . $filename);

        if (!file_exists($path)) {
            return redirect()->route('uploaded.files')->with('error', 'File not found.');
        }

        $file = fopen($path, 'r');
        $header = fgetcsv($file); // Skip header

        while (($row = fgetcsv($file)) !== false) {
            $customerName   = $row[0] ?? null;
            $customerEmail  = $row[1] ?? null;
            $invoiceNumber  = $row[2] ?? null;
            $invoiceDate    = isset($row[3]) && strtotime($row[3]) ? date('Y-m-d', strtotime($row[3])) : now();
            $itemName       = $row[4] ?? null;
            $itemPrice      = floatval($row[5] ?? 0);
            $itemQuantity   = intval($row[6] ?? 1);

            // Save or get customer
            $customer = Customer::firstOrCreate(
                ['email' => $customerEmail],
                ['name' => $customerName]
            );

            // Create invoice with amount
            $invoice = Invoice::create([
                'customer_id'    => $customer->id,
                'invoice_number' => $invoiceNumber,
                'invoice_date'   => $invoiceDate,
                'amount'         => $itemPrice * $itemQuantity,
            ]);

            // Optional: Create invoice item
            // InvoiceItem::create([...]);
        }

        fclose($file);

        return redirect()->route('uploaded.files')->with('success', 'CSV data saved to database.');
    }
}
