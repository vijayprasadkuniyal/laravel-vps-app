@extends('layouts.app')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-md-items-center gap-3 mb-4">
    <div>
        <p class="text-primary fw-semibold small text-uppercase mb-1">Student Dashboard</p>
        <h1 class="h3 fw-bold mb-1">Students</h1>
        <p class="text-secondary mb-0">Manage student records and course information.</p>
    </div>
    <a href="{{ route('students.create') }}" class="btn btn-primary px-3 py-2 shadow-sm">
        <i class="bi bi-plus-lg me-1"></i> Add Student
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-4">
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

<div class="card dashboard-card overflow-hidden">
    <div class="card-header bg-white border-0 px-3 px-md-4 pt-4 pb-3">
        <div class="row align-items-center g-3">
            <div class="col-md">
                <h2 class="h5 mb-1">Student Directory</h2>
                <p class="text-secondary small mb-0">
                    {{ $students->total() }} {{ $students->total() === 1 ? 'record' : 'records' }} found
                </p>
            </div>
            <div class="col-md-auto">
                <form action="{{ route('students.index') }}" method="GET" class="d-flex gap-2">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="bi bi-search text-secondary"></i>
                        </span>
                        <input type="search" name="search" value="{{ $search }}"
                               class="form-control border-start-0 ps-0"
                               placeholder="Search name, email, phone or course"
                               aria-label="Search students">
                    </div>
                    <button type="submit" class="btn btn-dark">Search</button>
                    @if ($search !== '')
                        <a href="{{ route('students.index') }}" class="btn btn-outline-secondary" title="Clear search">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    @endif
                </form>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">Student</th>
                    <th>Phone</th>
                    <th>Course</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($students as $student)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="d-flex align-items-center justify-content-center rounded-circle bg-primary-subtle text-primary fw-bold"
                                     style="width:42px;height:42px;">
                                    {{ strtoupper(substr($student->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-semibold">{{ $student->name }}</div>
                                    <a class="small text-secondary text-decoration-none" href="mailto:{{ $student->email }}">
                                        {{ $student->email }}
                                    </a>
                                </div>
                            </div>
                        </td>
                        <td>
                            <i class="bi bi-telephone me-1 text-secondary"></i>
                            {{ $student->phone }}
                        </td>
                        <td>
                            <span class="badge rounded-pill text-bg-primary-subtle text-primary px-3 py-2">
                                {{ $student->course }}
                            </span>
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-inline-flex gap-2">
                                <a href="{{ route('students.show', $student) }}"
                                   class="btn btn-sm btn-outline-secondary"
                                   title="View student">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('students.edit', $student) }}"
                                   class="btn btn-sm btn-outline-primary"
                                   title="Edit student">
                                    <i class="bi bi-pencil-square me-md-1"></i>
                                    <span class="d-none d-md-inline">Edit</span>
                                </a>
                                <form action="{{ route('students.destroy', $student) }}" method="POST"
                                      onsubmit="return confirm('Delete this student?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete student">
                                        <i class="bi bi-trash3 me-md-1"></i>
                                        <span class="d-none d-md-inline">Delete</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-5">
                            <i class="bi bi-person-x fs-2 text-secondary d-block mb-2"></i>
                            <div class="fw-semibold">No students found</div>
                            @if ($search !== '')
                                <a href="{{ route('students.index') }}" class="btn btn-sm btn-outline-primary mt-3">Clear search</a>
                            @else
                                <a href="{{ route('students.create') }}" class="btn btn-sm btn-primary mt-3">Add your first student</a>
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($students->hasPages())
        <div class="card-footer bg-white border-0 px-4 py-3 d-flex justify-content-center justify-content-md-end">
            {{ $students->onEachSide(1)->links() }}
        </div>
    @endif
</div>

<script>
    const searchInput = document.querySelector('input[name="search"]');
    if (searchInput) {
        searchInput.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                searchInput.value = '';
                searchInput.form.submit();
            }
        });
    }
</script>
@endsection
