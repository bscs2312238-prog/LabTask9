@csrf

<div class="mb-3">
    <label class="form-label">Name</label>
    <input type="text" name="name" class="form-control" value="{{ old('name', $employee->name) }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control" value="{{ old('email', $employee->email) }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Position</label>
    <input type="text" name="position" class="form-control" value="{{ old('position', $employee->position) }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Department</label>
    <input type="text" name="department" class="form-control" value="{{ old('department', $employee->department) }}">
</div>

<div class="mb-3">
    <label class="form-label">Salary</label>
    <input type="number" step="0.01" name="salary" class="form-control" value="{{ old('salary', $employee->salary) }}">
</div>

<div class="mb-3">
    <label class="form-label">Hire Date</label>
    <input type="date" name="hire_date" class="form-control" value="{{ old('hire_date', optional($employee->hire_date)->format('Y-m-d')) }}">
</div>

<div class="mb-3">
    <label class="form-label">Resume (PDF/DOC/DOCX)</label>
    <input type="file" name="resume" class="form-control" accept=".pdf,.doc,.docx">
    @if ($employee->resume_path)
        <small class="text-muted d-block mt-1">Current: <a href="{{ asset('storage/' . $employee->resume_path) }}" target="_blank">{{ basename($employee->resume_path) }}</a></small>
    @endif
</div>
