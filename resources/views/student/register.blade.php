@extends('layouts.student.app')

@section('content')
<div class="container">
    <h2>Student / Staff Registration</h2>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('student.register.store') }}" id="registerForm">
        @csrf

        <div class="form-group">
            <label for="role">Role</label>
            <select name="role" id="role" class="form-control" required>
                <option value="">Select Role</option>
                <option value="student">Student</option>
                <option value="staff">Staff</option>
            </select>
        </div>

        <div class="form-group">
            <label for="admission_no">Admission No / Staff ID</label>
            <input type="text" class="form-control" id="admission_no" name="admission_no" required>
            @error('admission_no') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div id="studentFields" style="display: none;">
            <div class="form-group">
                <label for="branch">Branch</label>
                <input type="text" class="form-control" name="branch" id="branch" readonly>
                @error('branch') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label for="course">Course</label>
                <input type="text" class="form-control" name="course" id="course">
                @error('course') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" class="form-control" name="name" id="name" required>
            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" class="form-control" name="email" id="email" required>
            @error('email') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="form-group">
            <label for="phone">Phone</label>
            <input type="text" class="form-control" name="phone" id="phone" required>
            @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <button type="submit" class="btn btn-primary">Submit Registration</button>
    </form>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const roleSelect = document.getElementById('role');
    const studentFields = document.getElementById('studentFields');
    const admissionNoInput = document.getElementById('admission_no');
    const nameInput = document.getElementById('name');
    const emailInput = document.getElementById('email');
    const phoneInput = document.getElementById('phone');
    const branchInput = document.getElementById('branch');
    const courseInput = document.getElementById('course');

    roleSelect.addEventListener('change', function () {
        const role = this.value;

        // Reset all fields
        admissionNoInput.value = '';
        nameInput.value = '';
        emailInput.value = '';
        phoneInput.value = '';
        branchInput.value = '';
        courseInput.value = '';

        nameInput.readOnly = false;
        emailInput.readOnly = false;
        phoneInput.readOnly = false;

        if (role === 'student') {
            studentFields.style.display = 'block';
        } else {
            studentFields.style.display = 'none';
        }
    });

    admissionNoInput.addEventListener('blur', function () {
        const admissionNo = this.value.trim();
        const role = roleSelect.value;

        if (!admissionNo || !role) return;

        fetch(`/student/fetch/${admissionNo}?role=${role}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Record not found');
                }
                return response.json();
            })
            .then(data => {
                nameInput.value = data.name || '';
                emailInput.value = data.email || '';
                phoneInput.value = data.phone || '';

                if (role === 'student') {
                    branchInput.value = data.branch || '';
                    courseInput.value = data.course || '';
                }

                nameInput.readOnly = true;
                emailInput.readOnly = true;
                phoneInput.readOnly = true;
            })
            .catch(error => {
                alert(error.message);

                nameInput.value = '';
                emailInput.value = '';
                phoneInput.value = '';
                branchInput.value = '';
                courseInput.value = '';

                nameInput.readOnly = false;
                emailInput.readOnly = false;
                phoneInput.readOnly = false;
            });
    });
});
</script>
@endsection