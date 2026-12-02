<div class="mb-3">
    <label for="name" class="form-label">Name</label>
    <input type="text" id="name" name="name"
           value="{{ old('name', $student->name ?? '') }}"
           class="form-control @error('name') is-invalid @enderror"
           required>
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input type="email" id="email" name="email"
           value="{{ old('email', $student->email ?? '') }}"
           class="form-control @error('email') is-invalid @enderror"
           required>
    @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="phone" class="form-label">Phone</label>
    <input type="text" id="phone" name="phone"
           value="{{ old('phone', $student->phone ?? '') }}"
           class="form-control @error('phone') is-invalid @enderror"
           required>
    @error('phone')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="course" class="form-label">Course</label>
    <input type="text" id="course" name="course"
           value="{{ old('course', $student->course ?? '') }}"
           class="form-control @error('course') is-invalid @enderror"
           required>
    @error('course')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
