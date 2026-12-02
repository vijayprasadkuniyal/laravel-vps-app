@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h1 class="h4 mb-0">Student Details</h1>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">Back</a>
    </div>
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">Name</dt>
            <dd class="col-sm-9">{{ $student->name }}</dd>

            <dt class="col-sm-3">Email</dt>
            <dd class="col-sm-9">{{ $student->email }}</dd>

            <dt class="col-sm-3">Phone</dt>
            <dd class="col-sm-9">{{ $student->phone }}</dd>

            <dt class="col-sm-3">Course</dt>
            <dd class="col-sm-9">{{ $student->course }}</dd>
        </dl>
    </div>
    <div class="card-footer">
        <a href="{{ route('students.edit', $student) }}" class="btn btn-warning">Edit</a>
    </div>
</div>
@endsection
