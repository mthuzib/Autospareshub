@extends('admin.layouts.app')

@section('title', 'All Businesses')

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
                                <li class="breadcrumb-item"><a href="javascript: void(0)">Businesses</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container mt-4">
                <div class="row">
                    <div class="col-md-12">
                        <h2 class="mb-4">Onboarded Businesses</h2>

                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        @if ($businesses->isEmpty())
                            <div class="alert alert-info">No businesses onboarded yet.</div>
                        @else
                            <div class="card">
                                <div class="card-body table-responsive">
                                    <table class="table table-striped table-bordered">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>#</th>
                                                <th>Business Name</th>
                                                <th>Email</th>
                                                <th>Phone</th>
                                                <th>Status</th>
                                                <th>Date Onboarded</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($businesses as $index => $business)
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>{{ $business->name }}</td>
                                                    <td>{{ $business->email }}</td>
                                                    <td>{{ $business->phone }}</td>
                                                    <td>
                                                        @if ($business->status == 'approved')
                                                            <span class="badge bg-success">Approved</span>
                                                        @elseif ($business->status == 'pending')
                                                            <span class="badge bg-warning text-dark">Pending</span>
                                                        @else
                                                            <span class="badge bg-secondary">Inactive</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $business->created_at->format('d M Y') }}</td>
                                                    <td>
                                                        <a href="{{ Route('admin.businesses.show', $business) }}"
                                                            class="btn btn-sm btn-primary">View</a>
                                                        <a href="{{ Route('admin.businesses.edit', $business) }}"
                                                            class="btn btn-sm btn-warning">Edit</a>
                                                        {{-- Optional delete button
                                <form action="{{ route('admin.businesses.destroy', $business->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                                --}}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    {{ $businesses->links() }} {{-- If paginated --}}
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
