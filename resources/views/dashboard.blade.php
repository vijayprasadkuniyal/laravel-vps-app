@extends('layouts.app')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-md-items-center gap-3 mb-4">
    <div>
        <p class="text-primary fw-semibold small text-uppercase mb-1">Overview</p>
        <h1 class="h3 fw-bold mb-1">Dashboard</h1>
        <p class="text-secondary mb-0">Welcome, {{ auth()->user()->name }}.</p>
    </div>
    <a href="{{ route('students.create') }}" class="btn btn-primary px-3 py-2 shadow-sm">
        <i class="bi bi-plus-lg me-1"></i> Add Student
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card dashboard-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="d-flex align-items-center justify-content-center rounded-3 bg-primary-subtle text-primary" style="width:52px;height:52px;">
                    <i class="bi bi-person-lines-fill fs-4"></i>
                </div>
                <div>
                    <div class="text-secondary small">Total Students</div>
                    <div class="fs-4 fw-bold">{{ $totalStudents }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card dashboard-card">
    <div class="card-header bg-white border-0 px-4 pt-4 pb-3 d-flex justify-content-between align-items-center">
        <h2 class="h5 mb-0">Latest Students</h2>
        <a href="{{ route('students.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">Name</th>
                    <th>Email</th>
                    <th>Course</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($latestStudents as $student)
                    <tr>
                        <td class="ps-4 fw-semibold">{{ $student->name }}</td>
                        <td>{{ $student->email }}</td>
                        <td><span class="badge text-bg-primary-subtle text-primary">{{ $student->course }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-secondary py-5">No students have been added yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
