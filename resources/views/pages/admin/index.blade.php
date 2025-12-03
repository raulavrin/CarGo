@extends('admin-master')
@section('main_content')

<style>
.dashboard-card {
    display: block;
    text-decoration: none;
    color: inherit;
    transition: all 0.3s ease;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.dashboard-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    text-decoration: none;
    color: inherit;
}

.dashboard-card .small-box {
    margin-bottom: 0;
    border-radius: 15px;
    position: relative;
    padding: 25px 20px;
    min-height: 140px;
}

.dashboard-card .inner {
    position: relative;
    z-index: 2;
}

.dashboard-card .inner h3 {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 5px;
    color: #fff !important;
}

.dashboard-card .inner p {
    font-size: 1rem;
    font-weight: 500;
    opacity: 0.9;
    margin-bottom: 0;
    color: #fff !important;
}

.dashboard-card .icon {
    position: absolute;
    top: 50%;
    right: 20px;
    transform: translateY(-50%);
    font-size: 4rem;
    opacity: 0.2;
    transition: all 0.3s ease;
    color: #fff !important;
}

.dashboard-card:hover .icon {
    opacity: 0.3;
    transform: translateY(-50%) scale(1.1);
}

.card-info { background: linear-gradient(135deg, #17a2b8 0%, #138496 100%); }
.card-success { background: linear-gradient(135deg, #28a745 0%, #218838 100%); }
.card-warning { background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%); }
.card-danger { background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); }

/* Dark theme specific styles */
[data-theme="dark"] .card {
    background-color: #2d3748 !important;
    border-color: #4a5568 !important;
}

[data-theme="dark"] .card-header {
    background-color: rgba(0, 0, 0, 0.2) !important;
    border-bottom-color: #4a5568 !important;
    color: #e2e8f0 !important;
}

[data-theme="dark"] .card-body {
    background-color: #2d3748 !important;
    color: #e2e8f0 !important;
}

[data-theme="dark"] table.table {
    color: #e2e8f0 !important;
    background-color: transparent !important;
}

[data-theme="dark"] .table thead th {
    border-color: #4a5568 !important;
    background-color: rgba(0, 0, 0, 0.2) !important;
    color: #e2e8f0 !important;
}

[data-theme="dark"] .table td,
[data-theme="dark"] .table th {
    border-color: #4a5568 !important;
}

[data-theme="dark"] .table-striped tbody tr:nth-of-type(odd) {
    background-color: rgba(0, 0, 0, 0.1) !important;
}

[data-theme="dark"] .bg-light {
    background-color: #374151 !important;
    color: #e2e8f0 !important;
}

[data-theme="dark"] .info-box {
    background-color: #2d3748 !important;
    color: #e2e8f0 !important;
}

[data-theme="dark"] .info-box-text {
    color: #a0aec0 !important;
}

[data-theme="dark"] .info-box-number {
    color: #e2e8f0 !important;
}

[data-theme="dark"] .text-muted {
    color: #a0aec0 !important;
}

[data-theme="dark"] .table-bordered {
    border-color: #4a5568 !important;
}

[data-theme="dark"] strong {
    color: #e2e8f0 !important;
}
</style>

<div class="row">
    <!-- Total Vehicles Card -->
    <div class="col-lg-3 col-md-6 col-12 mb-4">
        <a href="/dashboard/car-list" class="dashboard-card">
            <div class="small-box card-info text-white">
                <div class="inner">
                    <h3>{{ $totalCars }}</h3>
                    <p>Total Vehicles</p>
                </div>
                <div class="icon">
                    <i class="fas fa-car"></i>
                </div>
            </div>
        </a>
    </div>

    <!-- Total Appointments Card -->
    <div class="col-lg-3 col-md-6 col-12 mb-4">
        <a href="/dashboard/appointment-list" class="dashboard-card">
            <div class="small-box card-success text-white">
                <div class="inner">
                    <h3>{{ $totalAppointments }}</h3>
                    <p>Total Appointments</p>
                </div>
                <div class="icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
            </div>
        </a>
    </div>

    <!-- Total Users Card -->
    <div class="col-lg-3 col-md-6 col-12 mb-4">
        <div class="dashboard-card" style="cursor: default;">
            <div class="small-box card-warning text-white">
                <div class="inner">
                    <h3>{{ $totalUsers }}</h3>
                    <p>Registered Users</p>
                </div>
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Contact Messages Card -->
    <div class="col-lg-3 col-md-6 col-12 mb-4">
        <a href="{{ route('contactList') }}" class="dashboard-card">
            <div class="small-box card-danger text-white">
                <div class="inner">
                    <h3>{{ $totalContacts }}</h3>
                    <p>Contact Messages</p>
                </div>
                <div class="icon">
                    <i class="fas fa-envelope"></i>
                </div>
            </div>
        </a>
    </div>
</div>

<!-- Main row -->
<div class="row">
    <!-- Left col -->
    <section class="col-lg-6 connectedSortable">
        <!-- Vehicles by Type -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-car mr-1"></i>
                    Vehicles by Type
                </h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Vehicle Type</th>
                                <th>Count</th>
                                <th>Percentage</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($carsByType as $type)
                            <tr>
                                <td>
                                    <i class="fas fa-car text-primary mr-2"></i>
                                    <strong>{{ $type->car_type }}</strong>
                                </td>
                                <td>
                                    <span class="badge badge-info">{{ $type->count }}</span>
                                </td>
                                <td>
                                    @if($totalCars > 0)
                                        <div class="progress progress-xs">
                                            <div class="progress-bar bg-primary" style="width: {{ ($type->count / $totalCars) * 100 }}%"></div>
                                        </div>
                                        <span class="badge badge-success">{{ number_format(($type->count / $totalCars) * 100, 1) }}%</span>
                                    @else
                                        <span class="badge badge-secondary">0%</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    No vehicles registered yet
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                        @if($totalCars > 0)
                        <tfoot>
                            <tr class="bg-light">
                                <th>Total</th>
                                <th><span class="badge badge-primary">{{ $totalCars }}</span></th>
                                <th><span class="badge badge-primary">100%</span></th>
                            </tr>
                        </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        </div>
    </section>

    <!-- Right col -->
    <section class="col-lg-6 connectedSortable">
        <!-- Appointments by Status -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-calendar-alt mr-1"></i>
                    Appointments by Status
                </h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Status</th>
                                <th>Count</th>
                                <th>Percentage</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($appointmentsByStatus as $status)
                            <tr>
                                <td>
                                    @if($status->status == 'pending')
                                        <i class="fas fa-clock text-warning mr-2"></i>
                                        <strong class="text-warning">Pending</strong>
                                    @elseif($status->status == 'approved')
                                        <i class="fas fa-check-circle text-success mr-2"></i>
                                        <strong class="text-success">Approved</strong>
                                    @elseif($status->status == 'declined')
                                        <i class="fas fa-times-circle text-danger mr-2"></i>
                                        <strong class="text-danger">Declined</strong>
                                    @else
                                        <i class="fas fa-question-circle text-secondary mr-2"></i>
                                        <strong>{{ ucfirst($status->status) }}</strong>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge 
                                        @if($status->status == 'pending') badge-warning
                                        @elseif($status->status == 'approved') badge-success
                                        @elseif($status->status == 'declined') badge-danger
                                        @else badge-secondary
                                        @endif">
                                        {{ $status->count }}
                                    </span>
                                </td>
                                <td>
                                    @if($totalAppointments > 0)
                                        <div class="progress progress-xs">
                                            <div class="progress-bar 
                                                @if($status->status == 'pending') bg-warning
                                                @elseif($status->status == 'approved') bg-success
                                                @elseif($status->status == 'declined') bg-danger
                                                @else bg-secondary
                                                @endif" 
                                                style="width: {{ ($status->count / $totalAppointments) * 100 }}%">
                                            </div>
                                        </div>
                                        <span class="badge 
                                            @if($status->status == 'pending') badge-warning
                                            @elseif($status->status == 'approved') badge-success
                                            @elseif($status->status == 'declined') badge-danger
                                            @else badge-secondary
                                            @endif">
                                            {{ number_format(($status->count / $totalAppointments) * 100, 1) }}%
                                        </span>
                                    @else
                                        <span class="badge badge-secondary">0%</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    No appointments yet
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                        @if($totalAppointments > 0)
                        <tfoot>
                            <tr class="bg-light">
                                <th>Total</th>
                                <th><span class="badge badge-primary">{{ $totalAppointments }}</span></th>
                                <th><span class="badge badge-primary">100%</span></th>
                            </tr>
                        </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Additional Statistics Row -->
<div class="row">
    <section class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-chart-bar mr-1"></i>
                    Quick Statistics
                </h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 col-sm-6 col-12">
                        <div class="info-box">
                            <span class="info-box-icon bg-info"><i class="fas fa-toggle-on"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Active Vehicles</span>
                                <span class="info-box-number">{{ $activeCars }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-6 col-12">
                        <div class="info-box">
                            <span class="info-box-icon bg-warning"><i class="fas fa-clock"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Pending Appointments</span>
                                <span class="info-box-number">{{ $pendingAppointments }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-6 col-12">
                        <div class="info-box">
                            <span class="info-box-icon bg-success"><i class="fas fa-check"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Approved Appointments</span>
                                <span class="info-box-number">{{ $approvedAppointments }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-6 col-12">
                        <div class="info-box">
                            <span class="info-box-icon bg-danger"><i class="fas fa-envelope-open"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Unread Messages</span>
                                <span class="info-box-number">{{ $unreadContacts }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection