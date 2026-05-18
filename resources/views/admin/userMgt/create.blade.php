@extends('admin.layout')

@section('content')
    <title>Register User - MHC Admin</title>
    <style>
        body { font-family: sans-serif; background: #f0f2f5; padding: 40px; }
        .form-container { max-width: 700px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        input, select { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        label { font-size: 0.9em; font-weight: bold; color: #444; }
        .full-width { grid-column: span 2; }
        .btn-submit { background: #343a40; color: white; border: none; padding: 12px; width: 100%; border-radius: 6px; cursor: pointer; font-size: 1em; margin-top: 20px; }
        .hidden { display: none; }
    </style>

    <div class="form-container">
        <h2>Register New User</h2>
        <form action="{{ route('admin.users.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-grid">
                <div class="full-width">
                    <label>Full Name</label>
                    <input type="text" name="name" required>
                </div>

                <div>
                    <label>Email Address</label>
                    <input type="email" name="email" required>
                </div>

                <div>
                    <label>Badge ID</label>
                    <input type="text" name="badge_id" required>
                </div>

                <div>
                    <label>Department</label>
                    <select name="department_id" required>
                        <option value="">-- Select Department --</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->dept_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label>Phone Number</label>
                    <input type="text" name="phone">
                </div>

                <div>
                    <label>Sex</label>
                    <select name="sex">
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                </div>

                <div>
                    <label>Birth Date</label>
                    <input type="date" name="birth_date">
                </div>

                <div>
                    <label>Status / Shift</label>
                    <select name="status">
                        <option value="Regular" selected>Regular</option>
                        <option value="Night">Night</option>
                    </select>
                </div>

                <div>
                    <label>Role</label>
                    <select name="role" id="roleSelect" onchange="toggleFields()">
                        <option value="student">Student</option>
                        <option value="teacher">Teacher</option>
                        <option value="admin">Admin</option>
                        <option value="financier">Financier</option>
                        <option value="dean">Dean</option>
                        <option value="dept_head">Department Head</option>
                        <option value="alumni_tracker">Alumni Tracker</option>
                    </select>
                </div>

            <!-- CHECKBOX -->
<div class="full-width">
    <input type="checkbox" id="useExisting" onclick="toggleBatchLevel()" style="width:auto;">
    <label for="useExisting">Use existing Batch & Level</label>
</div>

<!-- MANUAL INPUT -->
<div id="manualBatch">
    <label>Batch (Year)</label>
    <input type="number" name="batch">
</div>

<div id="manualLevel">
    <label>Level</label>
    <input type="number" name="level">
</div>

<!-- EXISTING FROM DATABASE -->
<div id="existingBatch" class="hidden">
    <label>Select Batch</label>
    <select name="batch">
        @foreach($batches as $batch)
            <option value="{{ $batch }}">{{ $batch }}</option>
        @endforeach
    </select>
</div>

<div id="existingLevel" class="hidden">
    <label>Select Level</label>
    <select name="level">
        @foreach($levels as $level)
            <option value="{{ $level }}">Level {{ $level }}</option>
        @endforeach
    </select>
</div>

                <div id="passwordField" class="full-width hidden">
                    <label>Login Password (Required for Admin/Teacher)</label>
                    <input type="password" name="password">
                </div>

                <div class="full-width" style="display: flex; align-items: center; gap: 10px; padding: 10px 0;">
                    <input type="checkbox" name="onSchool" id="onSchool" value="1" checked style="width: auto; margin: 0;"> 
                    <label for="onSchool" style="margin: 0;">Currently on School/Campus?</label>
                </div>

                <div class="full-width">
                    <label>Profile Photo</label>
                    <input type="file" name="photo" accept="image/*">
                </div>
            </div>

            <button type="submit" class="btn-submit">Complete Registration</button>
            <center style="margin-top:15px;">
                <a href="{{ route('admin.users.index') }}" style="color:#666; text-decoration:none;">Cancel</a>
            </center>
        </form>
    </div>

    <script>
        function toggleFields() {
            var role = document.getElementById("roleSelect").value;
            var passwordField = document.getElementById("passwordField");
            var batchGroup = document.getElementById("batchGroup");
            var levelGroup = document.getElementById("levelGroup");

            if (role === 'student') {
                passwordField.classList.add('hidden');
                batchGroup.classList.remove('hidden');
                levelGroup.classList.remove('hidden');
            } else {
                passwordField.classList.remove('hidden');
                batchGroup.classList.add('hidden');
                levelGroup.classList.add('hidden');
            }
        }

        window.onload = toggleFields;
       
function toggleBatchLevel() {
    let check = document.getElementById("useExisting").checked;

    document.getElementById("manualBatch").classList.toggle("hidden", check);
    document.getElementById("manualLevel").classList.toggle("hidden", check);

    document.getElementById("existingBatch").classList.toggle("hidden", !check);
    document.getElementById("existingLevel").classList.toggle("hidden", !check);
}

    </script>

@endsection