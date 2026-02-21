@extends('layouts.app')

@push('styles')
    <link rel="stylesheet"
        href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <style>
        .customer-status-chart-wrapper {
            min-height: 320px;
            position: relative;
        }

        #customerStatusChart {
            max-height: 320px;
            width: 100%;
        }

        .customer-status-table-wrapper {
            max-height: 260px;
            overflow-y: auto;
        }
    </style>
@endpush

@section('page-title', 'Home')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <div>
                        <h4 class="mb-sm-0">Welcome back, {{ auth()->user()->name ?? 'User' }}!</h4>
                        <p class="text-muted mb-0">Here is what’s happening with your workspace today.</p>
                    </div>
                    <div class="text-sm-end mt-3 mt-sm-0">
                        <a href="{{ route('landing') }}" class="btn btn-soft-primary me-2">
                            <i class="ri-external-link-line align-middle me-1"></i> Landing
                        </a>
                        <a href="javascript:void(0);" class="btn btn-primary">
                            <i class="ri-add-circle-line align-middle me-1"></i> Create Project
                        </a>
                    </div>
                </div>
            </div>
        </div>

        @php
            $metrics = [
                [
                    'label' => 'Revenue',
                    'value' => 57.8,
                    'prefix' => '$',
                    'suffix' => 'K',
                    'decimals' => 1,
                    'change' => '+12.5%',
                    'icon' => 'ri-exchange-dollar-line',
                    'badge' => 'success',
                    'description' => 'vs last month',
                ],
                [
                    'label' => 'Active Users',
                    'value' => 18247,
                    'decimals' => 0,
                    'change' => '+4.1%',
                    'icon' => 'ri-team-line',
                    'badge' => 'info',
                    'description' => 'in the last 7 days',
                ],
                [
                    'label' => 'New Orders',
                    'value' => 1203,
                    'decimals' => 0,
                    'change' => '-1.8%',
                    'icon' => 'ri-shopping-bag-3-line',
                    'badge' => 'danger',
                    'description' => 'vs previous period',
                ],
                [
                    'label' => 'Open Tickets',
                    'value' => 76,
                    'decimals' => 0,
                    'change' => '+8.6%',
                    'icon' => 'ri-customer-service-2-line',
                    'badge' => 'warning',
                    'description' => 'need attention',
                ],
            ];
        @endphp

        <div class="row">
            @foreach ($metrics as $metric)
                <div class="col-xl-3 col-md-6">
                    <div class="card card-animate">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1 overflow-hidden">
                                    <p class="text-uppercase fw-medium text-muted text-truncate mb-3">
                                        {{ $metric['label'] }}
                                    </p>
                                    <h4 class="fs-22 fw-semibold ff-secondary mb-0">
                                        <span class="counter-value"
                                            data-target="{{ $metric['value'] }}"
                                            data-prefix="{{ $metric['prefix'] ?? '' }}"
                                            data-suffix="{{ $metric['suffix'] ?? '' }}"
                                            data-decimals="{{ $metric['decimals'] ?? 0 }}">0</span>
                                    </h4>
                                </div>
                                <div class="flex-shrink-0">
                                    <div class="avatar-sm">
                                        <span class="avatar-title rounded-circle bg-light text-primary fs-24">
                                            <i class="{{ $metric['icon'] }}"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <p class="text-muted mb-0 mt-3">
                                <span class="badge bg-soft-{{ $metric['badge'] }} text-{{ $metric['badge'] }} fs-12 me-1">
                                    {{ $metric['change'] }}
                                </span>
                                {{ $metric['description'] }}
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="row">
            <div class="col-lg-6 col-xl-6">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="card-title mb-0">Customer Status Breakdown</h5>
                            <p class="text-muted mb-0 fs-13">Live chart updated via AJAX.</p>
                        </div>
                        <span class="badge bg-success">Realtime</span>
                    </div>
                    <div class="card-body customer-status-chart-wrapper">
                        <canvas id="customerStatusChart" height="260"></canvas>
                        <p class="text-center text-muted mt-3 mb-0">
                            Total customers: <span id="customer-status-total">0</span>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-xl-6">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="card-title mb-0">Status Details</h5>
                        <small class="text-muted">Updated via AJAX</small>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive customer-status-table-wrapper">
                            <table id="customerStatusTable" class="table table-bordered table-striped mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Status</th>
                                        <th class="text-end">Customers</th>
                                        <th class="text-end">Share</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Project Pipeline</h5>
                        <a href="javascript:void(0);" class="text-decoration-underline">View all</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive table-card">
                            <table class="table align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col">Project</th>
                                        <th scope="col">Owner</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Progress</th>
                                        <th scope="col">Due Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ([
        ['name' => 'CRM Revamp', 'owner' => 'Nadia', 'status' => 'In Review', 'badge' => 'warning', 'progress' => 68, 'due' => 'Feb 24'],
        ['name' => 'Mobile Banking', 'owner' => 'Ihsan', 'status' => 'In Progress', 'badge' => 'info', 'progress' => 42, 'due' => 'Mar 04'],
        ['name' => 'Data Warehouse', 'owner' => 'Firman', 'status' => 'Planning', 'badge' => 'secondary', 'progress' => 15, 'due' => 'Mar 18'],
        ['name' => 'Support Center', 'owner' => 'Laras', 'status' => 'QA', 'badge' => 'primary', 'progress' => 88, 'due' => 'Feb 28'],
    ] as $project)
                                        <tr>
                                            <td class="fw-medium">{{ $project['name'] }}</td>
                                            <td>{{ $project['owner'] }}</td>
                                            <td>
                                                <span class="badge bg-soft-{{ $project['badge'] }} text-{{ $project['badge'] }}">
                                                    {{ $project['status'] }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="progress flex-grow-1" style="height: 6px;">
                                                        <div class="progress-bar bg-{{ $project['badge'] }}" role="progressbar"
                                                            style="width: {{ $project['progress'] }}%;" aria-valuenow="{{ $project['progress'] }}"
                                                            aria-valuemin="0" aria-valuemax="100"></div>
                                                    </div>
                                                    <span class="text-muted fw-medium">{{ $project['progress'] }}%</span>
                                                </div>
                                            </td>
                                            <td>{{ $project['due'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Team Activity</h5>
                    </div>
                    <div class="card-body">
                        <div class="list-group list-group-flush">
                            @foreach ([
        ['name' => 'Randi', 'time' => '2h ago', 'activity' => 'Uploaded Q1 financial report'],
        ['name' => 'Vina', 'time' => '4h ago', 'activity' => 'Resolved 14 customer tickets'],
        ['name' => 'Jordi', 'time' => '5h ago', 'activity' => 'Published mobile sprint backlog'],
        ['name' => 'Aurora', 'time' => 'Yesterday', 'activity' => 'Invited 3 new collaborators'],
    ] as $activity)
                                <div class="list-group-item py-3">
                                    <div class="d-flex">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="avatar-xs">
                                                <span class="avatar-title rounded-circle bg-soft-success text-success">
                                                    {{ substr($activity['name'], 0, 1) }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">{{ $activity['name'] }}
                                                <span class="text-muted fw-normal fs-12">• {{ $activity['time'] }}</span>
                                            </h6>
                                            <p class="text-muted mb-0">{{ $activity['activity'] }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Announcements</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled vstack gap-3 mb-0">
                            @foreach ([
        ['title' => 'Dashboard 2.6 Released', 'details' => 'New RTL refinements and Vue 3 starter.'],
        ['title' => 'Planned Maintenance', 'details' => 'Saturday, Feb 21 from 01:00-03:00 AM UTC.'],
        ['title' => 'Hiring Referral Program', 'details' => 'Refer backend engineers and earn rewards.'],
    ] as $announcement)
                                <li>
                                    <div class="d-flex">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="avatar-xs">
                                                <span class="avatar-title rounded bg-soft-primary text-primary">
                                                    <i class="ri-megaphone-line"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">{{ $announcement['title'] }}</h6>
                                            <p class="text-muted mb-0">{{ $announcement['details'] }}</p>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.3.0/dist/chart.umd.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script>
        (function($) {
            'use strict';
            document.querySelectorAll('.counter-value').forEach(function(el) {
                const target = Number(el.dataset.target || 0);
                const prefix = el.dataset.prefix || '';
                const suffix = el.dataset.suffix || '';
                const decimals = Number(el.dataset.decimals || 0);
                let current = 0;
                const increment = Math.max(target / 60, target > 0 ? target / 120 : 1);
                const formatter = new Intl.NumberFormat(undefined, {
                    minimumFractionDigits: decimals,
                    maximumFractionDigits: decimals
                });

                const timer = setInterval(function() {
                    current += increment;
                    if (current >= target) {
                        current = target;
                        clearInterval(timer);
                    }
                    el.textContent = prefix + formatter.format(current) + suffix;
                }, 16);
            });
        })(window.jQuery);
    </script>
    <script>
        (function($) {
            'use strict';

            const chartCtx = document.getElementById('customerStatusChart');
            let statusChart = null;

            const statusTable = $('#customerStatusTable').DataTable({
                ordering: false,
                paging: false,
                searching: false,
                info: false,
                columns: [
                    { title: 'Status', className: 'align-middle' },
                    { title: 'Customers', className: 'text-end align-middle' },
                    { title: 'Share', className: 'text-end align-middle' }
                ]
            });

            const routes = {
                statusStats: "{{ route('customers.status.stats') }}"
            };

            function updateChart(labels, values) {
                if (!statusChart) {
                    statusChart = new Chart(chartCtx, {
                        type: 'doughnut',
                        data: {
                            labels,
                            datasets: [{
                                data: values,
                                backgroundColor: ['#0ab39c', '#405189'],
                                borderColor: '#ffffff',
                                borderWidth: 2
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    position: 'bottom',
                                    labels: {
                                        boxWidth: 12,
                                        padding: 12
                                    }
                                }
                            },
                            cutout: '60%'
                        }
                    });
                    return;
                }

                statusChart.data.labels = labels;
                statusChart.data.datasets[0].data = values;
                statusChart.update();
            }

            function refreshStatusData() {
                $.ajax({
                    url: routes.statusStats,
                    method: 'GET',
                    success(response) {
                        const dataset = response.data || [];
                        const labels = dataset.map(item => item.status);
                        const values = dataset.map(item => item.count);
                        updateChart(labels, values);
                        $('#customer-status-total').text(response.total || 0);

                        const rows = dataset.map(item => [
                            item.status,
                            item.count,
                            `${item.percentage}%`
                        ]);

                        statusTable.clear();
                        if (rows.length) {
                            statusTable.rows.add(rows);
                        }
                        statusTable.draw();
                    }
                });
            }

            refreshStatusData();
            setInterval(refreshStatusData, 60000);
        })(window.jQuery);
    </script>
@endpush
