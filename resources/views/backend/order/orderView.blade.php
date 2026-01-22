@extends('backend.layout')

@section('backend_content')
    <div class="container-fluid mt-5"> {{-- mt-5 = 50px in Bootstrap --}}

        <div class="card shadow-sm border-0">
            <div class="card-header bg-light text-dark d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Order Details</h5>
                <a href="{{ route('dashboard.dashboard.orders.index') }}" class="btn btn-outline-secondary btn-sm">← Back</a>
            </div>

            <div class="card-body bg-white">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong class="text-muted">Customer Name:</strong>
                        <p>{{ $order->name }}</p>
                    </div>

                    <div class="col-md-6">
                        <strong class="text-muted">Email:</strong>
                        <p>{{ $order->email }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong class="text-muted">Phone:</strong>
                        <p>{{ $order->phone }}</p>
                    </div>

                    <div class="col-md-6">
                        <strong class="text-muted">Amount:</strong>
                        <p>{{ $order->amount }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong class="text-muted">Status:</strong>
                        <br>
                        <span
                            class="badge 
                        @if ($order->status == 'Processing') bg-primary
                        @elseif($order->status == 'Pending') bg-warning
                        @elseif($order->status == 'Completed') bg-success
                        @else bg-secondary @endif
                    ">
                            {{ $order->status }}
                        </span>
                    </div>

                    <div class="col-md-6">
                        <strong class="text-muted">Order Date:</strong>
                        <p>
                            {{ $order->created_at ? $order->created_at->format('d M Y') : 'N/A' }}
                        </p>
                    </div>
                </div>

                <div class="mb-3">
                    <strong class="text-muted">Shipping Address:</strong>
                    <p>{{ $order->address ?? 'N/A' }}</p>
                </div>

                <hr>

                <div class="d-flex gap-2">
                    <a href="#" class="btn btn-success">Mark as Completed</a>
                    <a href="#" class="btn btn-primary">Change Status</a>
                    <a href="#" class="btn btn-danger">Delete Order</a>
                    <!-- Download Invoice PDF Button -->
                    <a href="{{ route('generate.pdf', $order->id) }}" class="btn btn-info">
                        Download Invoice PDF
                    </a>
                </div>

            </div>
        </div>

    </div>
@endsection
