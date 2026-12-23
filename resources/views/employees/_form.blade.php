@php($employee = $employee ?? null)

<div class="row g-4">
    @if ($errors->any())
        <div class="alert alert-danger col-12">
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    {{-- Identity --}}
    <div class="col-lg-5">
        <div class="mb-3">
            <label for="matricule" class="form-label fw-semibold">Matricule <span class="text-danger">*</span></label>
            <input type="text" name="matricule" id="matricule"
                   class="form-control @error('matricule') is-invalid @enderror"
                   value="{{ old('matricule', $employee?->matricule) }}" maxlength="50">
            @error('matricule')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="full_name" class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
            <input type="text" name="full_name" id="full_name"
                   class="form-control @error('full_name') is-invalid @enderror"
                   value="{{ old('full_name', $employee?->full_name) }}" maxlength="255">
            @error('full_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="photo" class="form-label fw-semibold">Profile Picture</label>
            <div class="d-flex align-items-center gap-3 mb-2">
                @if ($employee)
                    <x-avatar :employee="$employee" :size="80" id="photo-current" />
                @else
                    <span id="photo-placeholder" class="avatar-initials rounded-circle bg-light text-muted"
                          style="width: 80px; height: 80px;"><i class="fas fa-user"></i></span>
                @endif
                <img id="photo-preview" class="rounded-circle d-none avatar-img" style="width:80px;height:80px;" alt="Preview">
            </div>
            <input type="file" name="photo" id="photo" accept="image/png,image/jpeg,image/webp"
                   class="form-control @error('photo') is-invalid @enderror">
                   
            <div class="form-text">JPG, PNG or WEBP. Max 2 MB.{{ $employee ? ' Leave empty to keep the current photo.' : '' }}</div>
            @error('photo')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
    </div>

    {{-- Indicators --}}
    <div class="col-lg-7">
        <h6 class="fw-bold text-navy mb-3">Performance Indicators (0 - 100%)</h6>
        <div class="row g-3">
            @foreach (\App\Models\Employee::INDICATORS as $key => $label)
                <div class="col-sm-6">
                    <label for="{{ $key }}" class="form-label fw-semibold">{{ $label }} <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="number"
                            inputmode="numeric"
                            name="{{ $key }}"
                            id="{{ $key }}"
                            class="form-control indicator-input @error($key) is-invalid @enderror"
                            value="{{ old($key, $employee?->$key ?? 0) }}"
                            min="0"
                            max="100"
                            step="1">

                        <span class="input-group-text">%</span>
                    </div>

                    @error($key)
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            @endforeach
        </div>

        <div class="card bg-light border-0 mt-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-semibold">Overall Score</span>
                    <span id="overall-value" class="fs-4 fw-bold text-navy">0%</span>
                </div>
                <div class="progress" style="height: 12px;">
                    <div id="overall-bar" class="progress-bar bg-primary" style="width: 0%"></div>
                </div>
                <div class="form-text mt-2">Calculated automatically: (Productivity * Safety * Quality * Compliance)</div>
            </div>
        </div>
    </div>
</div>

<hr class="my-4">
<div class="d-flex justify-content-end gap-2">
    <a href="{{ route('employees.index') }}" class="btn btn-light">Cancel</a>
    <button type="submit" class="btn btn-navy"><i class="fas fa-floppy-disk me-1"></i>{{ $employee ? 'Update Employee' : 'Save Employee' }}</button>
</div>

@push('scripts')
<script>
document.querySelector('input[name="photo"]')?.addEventListener('change', function () {
    if (this.files[0] && this.files[0].size > 2 * 1024 * 1024) {
        alert('The photo must not be larger than 2 MB.');
        this.value = '';
    }
});
</script>
@endpush