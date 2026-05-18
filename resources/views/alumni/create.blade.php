@extends('alumni.layout')

@section('title', 'Create Alumni Record')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

<style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    .alumni-create-page {
        font-family: 'DM Sans', sans-serif;
        padding: 2.5rem 2rem;
        min-height: 100vh;
        background: #F7F6F2;
    }

    /* ── Header ── */
    .page-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        margin-bottom: 2rem;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .page-header-left { display: flex; align-items: center; gap: 14px; }

    .page-icon {
        width: 46px; height: 46px;
        background: #1A1A2E;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }

    .page-icon svg { width: 22px; height: 22px; stroke: #E8E4D8; fill: none; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }

    .page-title { font-size: 22px; font-weight: 600; color: #1A1A2E; letter-spacing: -0.02em; }
    .page-subtitle { font-size: 13px; color: #7A7870; margin-top: 2px; font-weight: 400; }

    .header-stat {
        background: #fff;
        border: 1px solid #E6E3DA;
        border-radius: 10px;
        padding: 10px 18px;
        text-align: right;
    }

    .header-stat-num { font-size: 20px; font-weight: 600; color: #1A1A2E; font-family: 'DM Mono', monospace; }
    .header-stat-label { font-size: 11px; color: #7A7870; text-transform: uppercase; letter-spacing: 0.07em; margin-top: 1px; }

    /* ── Form Card ── */
    .form-card {
        background: #fff;
        border: 1px solid #E6E3DA;
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.04), 0 4px 12px rgba(0,0,0,0.04);
        max-width: 1000px;
        margin: 0 auto;
    }

    /* ── Form Layout ── */
    .form-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.25rem;
    }

    .full-width {
        grid-column: 1 / -1;
    }

    /* ── Form Controls ── */
    .form-group { margin-bottom: 0.5rem; }

    .form-group label {
        display: block;
        font-size: 12.5px;
        font-weight: 600;
        color: #1A1A2E;
        margin-bottom: 4px;
    }

    .form-control, .form-control-file {
        width: 100%;
        padding: 8px 12px;
        font-size: 13px;
        font-family: 'DM Sans', sans-serif;
        color: #1A1A2E;
        background: #F8F7F3;
        border: 1px solid #D8D5CC;
        border-radius: 6px;
        outline: none;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .form-control:focus {
        border-color: #2B52CC;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(43, 82, 204, 0.15);
    }

    textarea.form-control { resize: vertical; min-height: 38px; }

    /* ── Actions ── */
    .form-actions {
        display: flex;
        justify-content: flex-end;
        margin-top: 1.5rem;
        gap: 12px;
    }

    .btn-submit {
        background: #1A1A2E;
        color: #E8E4D8;
        border: 1px solid #1A1A2E;
        padding: 9px 18px;
        font-size: 12.5px;
        font-weight: 500;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.15s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-family: 'DM Sans', sans-serif;
    }

    .btn-submit:hover {
        background: #2D2D47;
        border-color: #2D2D47;
        transform: translateY(-1px);
    }

    .btn-secondary {
        background: #fff;
        color: #5C5A55;
        border: 1px solid #D8D5CC;
        padding: 9px 18px;
        font-size: 12.5px;
        font-weight: 500;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.15s ease;
        text-decoration: none;
    }

    .btn-secondary:hover {
        background: #F7F6F2;
        border-color: #B8B5AC;
        transform: translateY(-1px);
    }

    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .form-card { animation: fadeUp 0.4s ease both; }

    @media (max-width: 900px) {
        .form-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 600px) {
        .alumni-create-page { padding: 1.5rem 1rem; }
        .form-card { padding: 1.25rem; }
        .form-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="alumni-create-page">

    {{-- Page Header --}}
    <div class="page-header">
        <div class="page-header-left">
            <div class="page-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                </svg>
            </div>
            <div>
                <div class="page-title">Alumni Records</div>
                <div class="page-subtitle">Create and manage your official alumni records</div>
            </div>
        </div>

        <div class="header-stat">
            <div class="header-stat-num">{{ count($departments ?? []) }}</div>
            <div class="header-stat-label">Departments</div>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="form-card">
        <form action="{{ route('alumni.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-grid">
                <div class="form-group">
                    <label for="batch">Select Batch (Level)</label>
                    <select name="batch" id="batch" class="form-control" required>
                        <option value="">Select a Batch</option>
                        @foreach($batches as $batch)
                            <option value="{{ $batch }}">{{ $batch }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="department">Select Department</label>
                    <select name="department" id="department" class="form-control" required>
                        <option value="">Select a Department</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->dept_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="user_id">Select Student</label>
                    <select name="user_id" id="user_id" class="form-control" required>
                        <option value="">Select a Student</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="job_title">Job Title</label>
                    <input type="text" name="job_title" id="job_title" class="form-control" placeholder="Enter job title" required>
                </div>

                <div class="form-group">
                    <label for="company_name">Company Name</label>
                    <input type="text" name="company_name" id="company_name" class="form-control" placeholder="Enter company name" required>
                </div>

                <div class="form-group">
                    <label for="location">Location</label>
                    <input type="text" name="location" id="location" class="form-control" placeholder="Enter location">
                </div>

                <div class="form-group">
                    <label for="coc_pass">COC Status</label>
                    <select name="coc_pass" id="coc_pass" class="form-control">
                        <option value="pass">Pass</option>
                        <option value="fail">Fail</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="job_status">Job Status</label>
                    <select name="job_status" id="job_status" class="form-control">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="current_status">Current Status</label>
                    <select name="current_status" id="current_status" class="form-control">
                        <option value="worker">Worker</option>
                        <option value="student">Student</option>
                        <option value="both">Both</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="album">Album (Photos)</label>
                    <input type="file" name="album[]" id="album" class="form-control-file" multiple>
                </div>

                <div class="form-group">
                    <label for="object_title">Object Title</label>
                    <input type="text" name="object_title" id="object_title" class="form-control" placeholder="Enter title for object">
                </div>

                <div class="form-group">
                    <label for="location_coordinates">Location Coordinates</label>
                    <input type="text" name="location_coordinates" id="location_coordinates" class="form-control" placeholder="Enter coordinates">
                </div>

                <div class="form-group full-width">
                    <label for="bio">Bio</label>
                    <textarea name="bio" id="bio" class="form-control" rows="2" placeholder="Write a brief bio..."></textarea>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ url()->previous() }}" class="btn-secondary">Cancel</a>
                <button type="submit" class="btn-submit">
                    <svg viewBox="0 0 24 24" width="14" height="14" stroke="currentColor" fill="none" stroke-width="2">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                        <polyline points="17 21 17 13 7 13 7 21"></polyline>
                        <polyline points="7 3 7 8 15 8"></polyline>
                    </svg>
                    Create Record
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const batch = document.getElementById('batch');
    const department = document.getElementById('department');
    const studentSelect = document.getElementById('user_id');

    function loadStudents() {
        let batchValue = batch.value;
        let deptValue = department.value;

        if (batchValue && deptValue) {
            fetch(`/get-students?batch=${batchValue}&department=${deptValue}`)
                .then(res => res.json())
                .then(data => {
                    studentSelect.innerHTML = '<option value="">Select a Student</option>';

                    data.forEach(student => {
                        let option = document.createElement('option');
                        option.value = student.id;
                        option.textContent = student.name;
                        studentSelect.appendChild(option);
                    });
                });
        } else {
            studentSelect.innerHTML = '<option value="">Select a Student</option>';
        }
    }

    batch.addEventListener('change', loadStudents);
    department.addEventListener('change', loadStudents);
});
</script>
@endsection