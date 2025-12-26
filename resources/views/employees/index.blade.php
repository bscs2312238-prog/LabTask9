@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Employees</h1>
        <a class="btn btn-primary" href="{{ route('employees.create') }}">Add Employee</a>
    </div>

    <form method="GET" action="{{ route('employees.index') }}" class="row g-2 mb-3">
        <div class="col-md-4">
            <input type="search" name="q" class="form-control" placeholder="Search by name, position, or department" value="{{ $search }}">
        </div>
        <div class="col-md-2">
            <button class="btn btn-outline-secondary w-100" type="submit">Search</button>
        </div>
    </form>

    @if ($employees->count())
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Position</th>
                        <th>Department</th>
                        <th>Salary</th>
                        <th>Hire Date</th>
                        <th>Resume</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($employees as $employee)
                        <tr>
                            <td>{{ $employee->name }}</td>
                            <td>{{ $employee->email }}</td>
                            <td>{{ $employee->position }}</td>
                            <td>{{ $employee->department ?? '—' }}</td>
                            <td>{{ $employee->salary ? '$' . number_format($employee->salary, 2) : '—' }}</td>
                            <td>{{ optional($employee->hire_date)->format('Y-m-d') ?? '—' }}</td>
                            <td>
                                @if ($employee->resume_path)
                                    <a href="{{ asset('storage/' . $employee->resume_path) }}" target="_blank">View</a>
                                @else
                                    —
                                @endif
                            </td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('employees.edit', $employee) }}">Edit</a>
                                <form action="{{ route('employees.destroy', $employee) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this employee?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $employees->links() }}
    @else
        <p class="text-muted">No employees found.</p>
    @endif
@endsection
