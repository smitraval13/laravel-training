<!DOCTYPE html>
<html>
<head>
    <title>Student Form</title>
    @extends('layouts.app')

    @section('content')
</head>
<body>

  <div class="container mt-5">
    <div class="card shadow">
        <div class="card-header">
            <h3>{{ isset($student) ? 'Edit Student' : 'Add Student' }}</h3>
        </div>
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="card-body">

            <form action="{{ isset($student) ? route('students.update', $student->id) : route('students.store') }}" method="POST">

                @csrf

                @if(isset($student))
                    @method('PUT')
                @endif

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">First Name</label>
                        <input type="text"
                               name="first_name"
                               class="form-control"
                               value="{{ old('first_name', $student->first_name ?? '') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Last Name</label>
                        <input type="text"
                               name="last_name"
                               class="form-control"
                               value="{{ old('last_name', $student->last_name ?? '') }}">
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Address</label>
                        <textarea name="address"
                                  class="form-control"
                                  rows="3">{{ old('address', $student->address ?? '') }}</textarea>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email"
                               name="email"
                               class="form-control"
                               value="{{ old('email', $student->email ?? '') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Date of Birth</label>
                        <input type="date"
                               name="dob"
                               class="form-control"
                               value="{{ old('dob', $student->dob ?? '') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-select">
                            <option value="">Select Category</option>
                            <option value="General" {{ old('category', $student->category ?? '') == 'General' ? 'selected' : '' }}>General</option>
                            <option value="OBC" {{ old('category', $student->category ?? '') == 'OBC' ? 'selected' : '' }}>OBC</option>
                            <option value="SC" {{ old('category', $student->category ?? '') == 'SC' ? 'selected' : '' }}>SC</option>
                            <option value="ST" {{ old('category', $student->category ?? '') == 'ST' ? 'selected' : '' }}>ST</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label d-block">Gender</label>

                        <div class="form-check form-check-inline">
                            <input class="form-check-input"
                                   type="radio"
                                   name="gender"
                                   value="Male"
                                   {{ old('gender', $student->gender ?? '') == 'Male' ? 'checked' : '' }}>
                            <label class="form-check-label">Male</label>
                        </div>

                        <div class="form-check form-check-inline">
                            <input class="form-check-input"
                                   type="radio"
                                   name="gender"
                                   value="Female"
                                   {{ old('gender', $student->gender ?? '') == 'Female' ? 'checked' : '' }}>
                            <label class="form-check-label">Female</label>
                        </div>

                        <div class="form-check form-check-inline">
                            <input class="form-check-input"
                                   type="radio"
                                   name="gender"
                                   value="Other"
                                   {{ old('gender', $student->gender ?? '') == 'Other' ? 'checked' : '' }}>
                            <label class="form-check-label">Other</label>
                        </div>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Course</label>
                        <input type="text"
                               name="course"
                               class="form-control"
                               value="{{ old('course', $student->course ?? '') }}">
                    </div>

                </div>

                <button type="submit" class="btn btn-primary">
                    {{ isset($student) ? 'Update Student' : 'Save Student' }}
                </button>

                <a href="{{ route('students.index') }}" class="btn btn-secondary">
                    Back
                </a>

            </form>

        </div>
    </div>
</div>
@endsection
</body>

</html>