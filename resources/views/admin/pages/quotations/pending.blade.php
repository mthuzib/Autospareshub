@extends('admin.layouts.app')

@section('title', 'All Transactions')

@section('content')
    <div class="pc-container">
        <div class="pc-content">
            <!-- [ breadcrumb ] start -->
            <div class="page-header">
                <div class="page-block">
                    <div class="row align-items-center">
                        <div class="col-md-12">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="../dashboard/index.html">Home</a></li>
                                <li class="breadcrumb-item"><a href="javascript: void(0)">Pending Quotations</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container mt-4">
                <h2>Pending Quotations</h2>

                @if ($quotations->isEmpty())
                    <div class="alert alert-info">No pending quotations.</div>
                @else
                    <table class="table table-bordered table-striped mt-3">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Item</th>
                                <th>Customer</th>
                                <th>Requested At</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($quotations as $index => $q)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $q->item_name }}</td>
                                    <td>{{ $q->user->name }}</td>
                                    <td>{{ $q->created_at->format('d M Y H:i') }}</td>
                                    <td><span class="badge bg-warning text-dark">{{ ucfirst($q->status) }}</span></td>
                                    <td>
                                        <a href="{{ route('admin.quotations.show', $q->id) }}"
                                            class="btn btn-sm btn-primary">View</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    {{ $quotations->links() }}
                @endif
            </div>
        </div>
    </div>
@endsection
