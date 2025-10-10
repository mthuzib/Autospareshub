@extends('admin.layouts.app')
@section('title', 'Admin Dashboard')
@section('content')
    <div class="pc-container">
        <div class="pc-content">
            <!-- [ breadcrumb ] start -->
            <div class="page-header">
                <div class="page-block">
                    <div class="row align-items-center">
                        <div class="col-md-12">
                            <div class="page-header-title">
                                <h5 class="m-b-10">Admin Dashboard</h5>
                            </div>
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                                <li class="breadcrumb-item">Dashboard</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- [ breadcrumb ] end -->

            <!-- [ Main Content ] start -->
            <div class="row">
                <!-- Total Users -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body text-center">
                            <div class="mb-3">
                                <i class="ti ti-users" style="font-size: 3rem; color: #405189;"></i>
                            </div>
                            <h4 class="mb-2">{{ \App\Models\User::count() }}</h4>
                            <h6 class="text-muted">Total Users</h6>
                        </div>
                    </div>
                </div>

                <!-- Total Businesses -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body text-center">
                            <div class="mb-3">
                                <i class="ti ti-building-store" style="font-size: 3rem; color: #405189;"></i>
                            </div>
                            <h4 class="mb-2">{{ \App\Models\Business::count() }}</h4>
                            <h6 class="text-muted">Total Businesses</h6>
                        </div>
                    </div>
                </div>

                <!-- Total Orders -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body text-center">
                            <div class="mb-3">
                                <i class="ti ti-shopping-cart" style="font-size: 3rem; color: #405189;"></i>
                            </div>
                            <h4 class="mb-2">{{ \App\Models\Order::count() }}</h4>
                            <h6 class="text-muted">Total Orders</h4>
                        </div>
                    </div>
                </div>
            </div>


                </div>
            </div>
            <!-- [ Main Content ] end -->
        </div>
    </div>
@endsection
