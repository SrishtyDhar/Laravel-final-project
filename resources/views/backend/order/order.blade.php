@extends('backend.layout')

@section('backend_content')
    <div class="container-fluid mt-4">

        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Orders List</h5>
            </div>

            <div class="card-body">

                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Customer</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th width="120">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($orders as $order)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $order->name }}</td>
                                <td>{{ $order->email }}</td>
                                <td>{{ $order->phone }}</td>
                                <td>
                                    <strong>{{ $order->currency }} {{ $order->amount }}</strong>
                                </td>
                                <td>
                                    @php
                                        $status = strtolower($order->status);
                                    @endphp

                                    @if ($status == 'pending')
                                        <span class="badge bg-warning">Pending</span>
                                    @elseif($status == 'completed')
                                        <span class="badge bg-success">Completed</span>
                                    @elseif($status == 'processing')
                                        <span class="badge bg-primary">Processing</span>
                                    @else
                                        <span class="badge bg-danger">{{ $order->status }}</span>
                                    @endif
                                </td>

                                <td>{{ $order->created_at ? $order->created_at->format('d M Y') : 'N/A' }}</td>
                                <td>
                                    <a href="{{ route('dashboard.dashboard.orders.view', $order->id) }}" class="btn btn-sm btn-outline-primary">
                                        View
                                    </a>
                                    <form action="{{ route('dashboard.orders.destroy', $order->id) }}" method="POST"
                                        style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Are you sure you want to delete this order?')">
                                            Delete
                                        </button>
                                    </form>

                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-danger">
                                    No orders found!
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <!-- Pagination -->
                <div class="mt-3">
                    {{ $orders->links() }}
                </div>

            </div>
        </div>

    </div>
@endsection
