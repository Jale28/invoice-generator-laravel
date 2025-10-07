@extends('layouts.app')


@section('content')
<div class="container">

    {{-- Small logo + title (top-left) --}}
    <div class="d-flex align-items-center mb-3">
        <img src="{{ asset('brand/logo.png') }}"
             alt="Logo"
             style="height:40px;width:auto;max-width:160px;object-fit:contain;">
        <h1 class="h3 ms-3 mb-0">Admin Dashboard</h1>
    </div>


    {{-- Summary Cards --}}
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-header">Total Customers</div>
                <div class="card-body">
                    <h5 class="card-title">{{ $totalCustomers }}</h5>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-header">Total Invoices</div>
                <div class="card-body">
                    <h5 class="card-title">{{ $totalInvoices }}</h5>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-warning mb-3">
                <div class="card-header">Uploaded Files</div>
                <div class="card-body">
                    <h5 class="card-title">{{ $totalFiles }}</h5>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-danger mb-3">
                <div class="card-header">Total Invoice Amount</div>
                <div class="card-body">
                    <h5 class="card-title">R {{ number_format($totalAmount, 2) }}</h5>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
