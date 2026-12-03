<!-- Dynamic Per-Subject Monthly Hours Section -->
<div class="col-12 mt-3" id="adminSubjectHoursSection" style="display: none;">
    <div class="bg-white border rounded p-3">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
            <label class="form-label fw-semibold mb-0">
                <i class="ti ti-clock-hour-4 me-1 text-primary"></i> Monthly Hours per Selected Subject <span class="text-danger">*</span>
            </label>
            <span id="adminSubjectHoursTotal" class="badge bg-primary-subtle text-primary border border-primary-subtle fs-12 px-3 py-1 fw-bold">
                Total: 0 Hrs / Month
            </span>
        </div>
        <div id="adminSubjectHoursGrid" class="row g-3"></div>
        @if($errors->has('subject_hours') || $errors->has('subject_hours.*'))
            <div class="invalid-feedback d-block mt-2">
                {{ $errors->first('subject_hours') ?: $errors->first('subject_hours.*') }}
            </div>
        @endif
    </div>
</div>
