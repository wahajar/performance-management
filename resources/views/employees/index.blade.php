@extends('layouts.app')

@section('title', 'Employees')

@section('content')
    {{-- Page header --}}
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-1 text-navy">Operators</h1>
            <p class="text-muted mb-0">Manage operators and their performance indicators.</p>
        </div>
        <div class="d-flex gap-2 mt-3 mt-sm-0">
            <button type="button" class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#importModal">
                <i class="fas fa-file-excel me-1"></i> Import Excel
            </button>
            <a href="{{ route('employees.create') }}" class="btn btn-navy">
                <i class="fas fa-plus me-1"></i> Add Employee
            </a>
        </div>
    </div>

    {{-- Skipped-rows alert after an import --}}
    @include('employees._import-result')

    <div class="card shadow-sm border-0">

        <div class="card-header bg-white py-3">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                <h6 class="m-0 fw-bold text-navy">Operators List</h6>

                {{-- Live search (top right) --}}
                <div class="input-group" style="max-width: 320px;">
                    <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                    <input type="search" id="searchInput" value="{{ request('search') }}"
                           class="form-control" placeholder="Search name or matricule..."
                           autocomplete="off">
                </div>
            </div>
        </div>

        {{-- Everything inside this wrapper gets refreshed by the live search --}}
        <div id="employees-results">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Operator</th>
                                <th>Matricule</th>
                                <th class="text-center">Productivity</th>
                                <th class="text-center">Safety</th>
                                <th class="text-center">Quality</th>
                                <th class="text-center">Compliance</th>
                                <th style="min-width: 170px;">Overall Score</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($employees as $employee)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <x-avatar :employee="$employee" :size="42" class="me-3" />
                                            <span class="fw-semibold">{{ $employee->full_name }}</span>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-secondary-subtle text-secondary-emphasis">{{ $employee->matricule }}</span></td>
                                    @foreach (array_keys(\App\Models\Employee::INDICATORS) as $key)
                                        <td class="text-center">
                                            <span class="badge bg-{{ \App\Models\Employee::colorFor($employee->$key) }}-subtle text-{{ \App\Models\Employee::colorFor($employee->$key) }}-emphasis">
                                                {{ $employee->$key }}%
                                            </span>
                                        </td>
                                    @endforeach
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="flex-grow-1">
                                                <x-score-bar :value="$employee->overall_score" :height="10" />
                                            </div>
                                            <span class="fw-bold text-{{ $employee->score_color }}">
                                                {{ number_format($employee->overall_score, 1) }}%
                                            </span>
                                        </div>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <a href="{{ route('employees.edit', $employee) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger btn-delete" title="Delete"
                                                data-action="{{ route('employees.destroy', $employee) }}"
                                                data-name="{{ $employee->full_name }}"
                                                data-bs-toggle="modal" data-bs-target="#deleteModal">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-5">
                                        <i class="fas fa-users fa-2x mb-2 d-block"></i>
                                        @if (request()->filled('search'))
                                            No operator found for "<strong>{{ request('search') }}</strong>".
                                        @else
                                            No Operator found.
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($employees->hasPages())
                <div class="card-footer bg-white">
                    {{ $employees->links() }}
                </div>
            @endif
        </div>
    </div>

    {{-- Delete confirmation modal --}}
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form id="deleteForm" method="POST" class="modal-content">
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-triangle-exclamation text-danger me-2"></i>Delete Operator</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete <strong id="deleteName"></strong>? This action cannot be undone.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger"><i class="fas fa-trash me-1"></i>Delete</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Import Excel modal --}}
    @include('employees._import-modal')

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const input       = document.getElementById('searchInput');
            const results     = document.getElementById('employees-results');
            const baseUrl     = @json(route('employees.index'));
            const deleteModal = document.getElementById('deleteModal');
            let timer = null;
            let controller = null;

            // Load a URL via fetch and swap only the results block
            function load(url) {
                if (controller) controller.abort();
                controller = new AbortController();

                results.style.opacity = '0.5';

                fetch(url, {
                    signal: controller.signal,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                    .then(r => r.text())
                    .then(html => {
                        const doc = new DOMParser().parseFromString(html, 'text/html');
                        const fresh = doc.getElementById('employees-results');
                        if (fresh) results.innerHTML = fresh.innerHTML;
                        results.style.opacity = '1';
                        history.replaceState(null, '', url); // keep URL shareable
                    })
                    .catch(err => {
                        if (err.name !== 'AbortError') results.style.opacity = '1';
                    });
            }

            // Debounced live search
            input.addEventListener('input', function () {
                clearTimeout(timer);
                timer = setTimeout(function () {
                    const value = input.value.trim();
                    const url = value ? baseUrl + '?search=' + encodeURIComponent(value) : baseUrl;
                    load(url);
                }, 300);
            });

            // Pagination links: load via fetch too, keeping the search term
            results.addEventListener('click', function (e) {
                const link = e.target.closest('.pagination a');
                if (!link) return;
                e.preventDefault();
                load(link.href);
            });

            // Delete modal: filled from the clicked button (works after table refresh)
            deleteModal.addEventListener('show.bs.modal', function (e) {
                const btn = e.relatedTarget;
                if (!btn) return;
                document.getElementById('deleteForm').action = btn.dataset.action;
                document.getElementById('deleteName').textContent = btn.dataset.name;
            });
        });
    </script>
@endsection