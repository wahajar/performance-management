@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-1 text-navy">Dashboard</h1>
            <p class="text-muted mb-0">Top 3 performing Operators by overall score.</p>
        </div>
        <a href="{{ route('employees.index') }}" class="btn btn-navy view-employees-btn">
    <i class="fas fa-users"></i>
    <span>View All Operators</span>
</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h6 class="m-0 fw-bold text-navy"><i class="fas fa-trophy me-2 text-warning"></i>Top 3 Operators Podium</h6>
        </div>
        <div class="card-body podium-wrap">
            @php
                $order = [1 => 'order-1 order-md-2', 2 => 'order-2 order-md-1', 3 => 'order-3 order-md-3'];
                $sizes = [1 => 130, 2 => 100, 3 => 90];
                $icons = [1 => 'gold', 2 => 'silver', 3 => 'bronze'];
            @endphp

            <div class="row g-4 align-items-end justify-content-center">
                @foreach ($podium as $rank => $employee)
                    <div class="col-12 col-md-4 {{ $order[$rank] }}">
                        <div class="podium-slot rank-{{ $rank }} text-center">
                            @if ($employee)
                                <div class="podium-person {{ $rank === 1 ? 'podium-first' : '' }}">
                                    @if ($rank === 1)
                                        <i class="fas fa-crown crown mb-2"></i>
                                    @endif
                                    <div class="avatar-ring ring-{{ $icons[$rank] }}">
                                        <x-avatar :employee="$employee" :size="$sizes[$rank]" />
                                    </div>
                                    <h5 class="mt-3 mb-1 fw-bold text-navy">{{ $employee->full_name }}</h5>
                                    <div class="text-muted small mb-2">
                                        <i class="fas fa-id-badge me-1"></i>{{ $employee->matricule }}
                                    </div>
                                    <span class="badge bg-{{ $employee->score_color }} score-badge {{ $rank === 1 ? 'fs-5' : 'fs-6' }}">
                                        {{ number_format($employee->overall_score, 1) }}%
                                    </span>
                                </div>
                            @else
                                <div class="podium-person podium-empty text-muted">
                                    <div class="avatar-ring ring-empty">
                                        <span class="avatar-initials rounded-circle bg-light text-muted"
                                              style="width: {{ $sizes[$rank] }}px; height: {{ $sizes[$rank] }}px;">
                                            <i class="fas fa-user"></i>
                                        </span>
                                    </div>
                                    <p class="mt-3 mb-0 small">Awaiting Operator</p>
                                </div>
                            @endif

                            <div class="podium-step step-{{ $rank }}">
                                <span>{{ $rank }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if (! $podium[1])
                <div class="text-center mt-4">
                    <p class="text-muted">No Operators yet. Add your first Operator to build the podium.</p>
                    <a href="{{ route('employees.create') }}" class="btn btn-navy">
                        <i class="fas fa-plus me-1"></i> Add Operator
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection
