@extends('layouts.admin')

@section('title', 'Users Management')

@section('content')
<div class="card-premium border-0 shadow-sm overflow-hidden rounded-4">
    <div class="p-4 border-bottom bg-white">
        <div class="row align-items-center g-3">
            <div class="col-md-6">
                <h4 class="fw-bold mb-1">Users Directory</h4>
                <p class="text-secondary small mb-0">Overview of all registered users and their permissions.</p>
            </div>
            <div class="col-md-6">
                <div class="d-flex flex-column flex-sm-row gap-3 justify-content-md-end">
                    <div class="input-group shadow-sm rounded-3 overflow-hidden border-0" style="max-width: 300px;">
                        <span class="input-group-text bg-light border-0"><i class="fas fa-search text-secondary"></i></span>
                        <input type="text" class="form-control bg-light border-0 small" placeholder="Search users...">
                    </div>
                    <button class="btn btn-gold shadow-sm px-4">
                        <i class="fas fa-user-plus me-2"></i> Add User
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="border-0 px-4 py-3 text-secondary smaller text-uppercase fw-bold">User</th>
                    <th class="border-0 py-3 text-secondary smaller text-uppercase fw-bold">Role</th>
                    <th class="border-0 py-3 text-secondary smaller text-uppercase fw-bold">Status</th>
                    <th class="border-0 py-3 text-secondary smaller text-uppercase fw-bold">Joined</th>
                    <th class="border-0 px-4 py-3 text-secondary smaller text-uppercase fw-bold text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach([
                    ['name' => 'John Doe', 'email' => 'john@example.com', 'role' => 'Administrator', 'status' => 'Active', 'date' => 'Oct 12, 2023'],
                    ['name' => 'Sarah Smith', 'email' => 'sarah@example.com', 'role' => 'Customer', 'status' => 'Active', 'date' => 'Nov 05, 2023'],
                    ['name' => 'Robert Johnson', 'email' => 'robert@example.com', 'role' => 'Staff', 'status' => 'Banned', 'date' => 'Sep 28, 2023'],
                    ['name' => 'Emily Davis', 'email' => 'emily@example.com', 'role' => 'Customer', 'status' => 'Active', 'date' => 'Dec 15, 2023'],
                    ['name' => 'Michael Wilson', 'email' => 'michael@example.com', 'role' => 'Editor', 'status' => 'Inactive', 'date' => 'Jan 10, 2024']
                ] as $user)
                <tr>
                    <td class="px-4 py-3">
                        <div class="d-flex align-items-center">
                            <div class="position-relative me-3">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($user['name']) }}&background=f8f9fa&color=E3A034&bold=true" class="rounded-3" width="45" height="45">
                                @if($user['status'] == 'Active')
                                <span class="position-absolute bottom-0 end-0 bg-success border border-white border-2 rounded-circle" style="width: 12px; height: 12px; transform: translate(25%, 25%);"></span>
                                @endif
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold small">{{ $user['name'] }}</h6>
                                <p class="text-secondary smaller mb-0">{{ $user['email'] }}</p>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="badge {{ $user['role'] == 'Administrator' ? 'bg-dark text-white' : 'bg-light text-dark border' }} px-3 py-2 rounded-pill smaller fw-bold">
                            {{ $user['role'] }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle me-2 {{ $user['status'] == 'Active' ? 'bg-success' : ($user['status'] == 'Banned' ? 'bg-danger' : 'bg-secondary') }}" style="width: 8px; height: 8px;"></div>
                            <span class="small fw-bold {{ $user['status'] == 'Active' ? 'text-success' : ($user['status'] == 'Banned' ? 'text-danger' : 'text-secondary') }}">
                                {{ $user['status'] }}
                            </span>
                        </div>
                    </td>
                    <td><span class="text-secondary small">{{ $user['date'] }}</span></td>
                    <td class="px-4 text-end">
                        <div class="dropdown">
                            <button class="btn btn-light btn-sm rounded-3 shadow-sm border" data-bs-toggle="dropdown">
                                <i class="fas fa-ellipsis-h text-secondary"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3">
                                <li><a class="dropdown-item py-2" href="#"><i class="fas fa-eye me-2 text-primary"></i> View Details</a></li>
                                <li><a class="dropdown-item py-2" href="#"><i class="fas fa-edit me-2 text-gold"></i> Edit User</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item py-2 text-danger" href="#"><i class="fas fa-trash me-2"></i> Delete User</a></li>
                            </ul>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="p-4 bg-white border-top">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center g-3">
            <span class="text-secondary small">Showing <span class="fw-bold text-dark">5</span> of <span class="fw-bold text-dark">150</span> users</span>
            <nav>
                <ul class="pagination pagination-sm mb-0">
                    <li class="page-item disabled"><a class="page-link border-0 rounded-3 me-2" href="#"><i class="fas fa-chevron-left small"></i></a></li>
                    <li class="page-item active"><a class="page-link border-0 rounded-3 me-2 bg-gold text-dark fw-bold" href="#">1</a></li>
                    <li class="page-item"><a class="page-link border-0 rounded-3 me-2 text-dark" href="#">2</a></li>
                    <li class="page-item"><a class="page-link border-0 rounded-3 me-2 text-dark" href="#">3</a></li>
                    <li class="page-item"><a class="page-link border-0 rounded-3" href="#"><i class="fas fa-chevron-right small"></i></a></li>
                </ul>
            </nav>
        </div>
    </div>
</div>
@endsection
