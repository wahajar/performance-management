<div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('employees.import') }}" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-file-excel text-success me-2"></i>Import Indicators from Excel</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="small text-muted mb-2">
                    Upload an <strong>.xlsx</strong>, <strong>.xls</strong> or <strong>.csv</strong> file. The first row must contain these headers:
                </p>
                <div class="table-responsive mb-3">
                    <table class="table table-sm table-bordered text-center small mb-0">
                        <thead class="table-light">
                            <tr><th>matricule</th><th>productivity</th><th>safety</th><th>quality</th><th>compliance</th></tr>
                        </thead>
                        <tbody>
                            <tr class="text-muted"><td>E1001</td><td>90</td><td>85</td><td>78</td><td>92</td></tr>
                        </tbody>
                    </table>
                </div>
                <p class="small text-muted">
                    Employees are matched by matricule and their indicators are updated. Unknown matricules or invalid values (outside 0-100) are skipped and reported.
                </p>

                <input type="file" name="file" accept=".xlsx,.xls,.csv"
                       class="form-control @error('file') is-invalid @enderror" required>
                @error('file')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-navy"><i class="fas fa-upload me-1"></i>Import</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
    @if ($errors->has('file'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                new bootstrap.Modal(document.getElementById('importModal')).show();
            });
        </script>
    @endif
@endpush
