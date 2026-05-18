@extends('depthead.layout')

@section('content')

<title>Create New Course - MHC School</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    .create-course-page {
        font-family: 'DM Sans', sans-serif;
        padding: 2.5rem 2rem;
        min-height: 100vh;
        background: #F7F6F2;
    }

    /* ── Page Header ── */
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

    /* ── Form Card ── */
    .form-card {
        max-width: 850px;
        margin: 0 auto;
        background: #FFFFFF;
        border: 1px solid #E6E3DA;
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.03), 0 4px 12px rgba(0,0,0,0.03);
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.25rem;
    }

    .form-group {
        margin-bottom: 1.25rem;
    }

    .form-group.full-width {
        grid-column: span 2;
    }

    .form-group label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #5C5A55;
        margin-bottom: 6px;
    }

    .form-control {
        width: 100%;
        padding: 10px 14px;
        font-size: 13px;
        font-family: 'DM Sans', sans-serif;
        color: #1A1A2E;
        background: #F8F7F3;
        border: 1px solid #D8D5CC;
        border-radius: 8px;
        outline: none;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
        resize: vertical;
    }

    .form-control:focus {
        border-color: #2B52CC;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(43, 82, 204, 0.15);
    }

    select.form-control {
        appearance: none;
        background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%235C5A55' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 14px center;
        background-size: 14px;
        cursor: pointer;
        padding-right: 36px;
    }

    .dept-static-box {
        padding: 11px 14px;
        background: #F0EDE5;
        color: #33312B;
        border: 1px solid #D8D5CC;
        border-radius: 8px;
        font-size: 13px;
    }

    /* ── Buttons ── */
    .btn-submit {
        background: #1A7A42;
        color: #E8F7EE;
        border: 1px solid #1A7A42;
        padding: 12px;
        font-size: 13.5px;
        font-weight: 600;
        border-radius: 8px;
        cursor: pointer;
        width: 100%;
        transition: all 0.15s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        font-family: 'DM Sans', sans-serif;
        margin-top: 0.5rem;
    }

    .btn-submit:hover {
        background: #12542B;
        border-color: #12542B;
        transform: translateY(-1px);
    }

    .btn-cancel {
        display: block;
        text-align: center;
        margin-top: 1.25rem;
        color: #7A7870;
        font-size: 13px;
        font-weight: 500;
        text-decoration: none;
        transition: color 0.15s ease;
    }

    .btn-cancel:hover {
        color: #1A1A2E;
    }

    /* ── Animations ── */
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .form-card { animation: fadeUp 0.4s ease both; }

    @media (max-width: 768px) {
        .create-course-page { padding: 1.5rem 1rem; }
        .form-row { grid-template-columns: 1fr; gap: 0; }
        .form-group.full-width { grid-column: span 1; }
    }
</style>

<div class="create-course-page">

    {{-- Page Header --}}
    <div class="page-header">
        <div class="page-header-left">
            <div class="page-icon" style="background: #1A1A2E;">
                <svg viewBox="0 0 24 24">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
            </div>
            <div>
                <div class="page-title">Create New Course</div>
                <div class="page-subtitle">Add new courses to the curriculum</div>
            </div>
        </div>
    </div>

    <div class="form-card">
        <form action="{{ route('depthead.courses.store') }}" method="POST">
            @csrf

            <div class="form-row">
                {{-- COURSE NAME --}}
                <div class="form-group">
                    <label>Course Name</label>
                    <input type="text" name="course_name" class="form-control" placeholder="e.g. Data Structures & Algorithms" required>
                </div>

                {{-- COURSE CODE --}}
                <div class="form-group">
                    <label>Course Code</label>
                    <input type="text" name="course_code" class="form-control" placeholder="e.g. CS-201" required>
                </div>
            </div>

            <div class="form-row">
                {{-- CREDIT HOUR --}}
                <div class="form-group">
                    <label>Credit Hour</label>
                    <input type="number" name="credit_hour" class="form-control" placeholder="e.g. 3" required>
                </div>

                {{-- BATCH --}}
                <div class="form-group">
                    <label>Batch (Year)</label>
                    <select name="batch" class="form-control" required>
                        <option value="">-- Select Batch --</option>
                        @foreach($existingBatches as $batch)
                            <option value="{{ $batch }}">Batch {{ $batch }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-row">
                {{-- LEVEL --}}
                <div class="form-group">
                    <label>Level</label>
                    <select name="level" class="form-control" required>
                        <option value="">-- Select Level --</option>
                        @foreach($existingLevels as $level)
                            <option value="{{ $level }}">Level {{ $level }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- DEPARTMENT (AUTO FIXED FOR DEPT HEAD) --}}
                <div class="form-group">
                    <label>Department</label>
                    <input type="hidden" name="department_id" value="{{ $department->id }}">
                    <div class="dept-static-box">
                        {{ $department->dept_name }}
                    </div>
                </div>
            </div>

            <div class="form-row">
                {{-- TEACHER --}}
                <div class="form-group full-width">
                    <label>Assign Teacher</label>
                    <select name="teacher_id" class="form-control" required>
                        <option value="">-- Select Teacher --</option>
                        @foreach($teachers as $teacher)
                            <option value="{{ $teacher->id }}">
                                {{ $teacher->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-row">
                {{-- DESCRIPTION --}}
                <div class="form-group full-width">
                    <label>Description</label>
                    <textarea name="description" class="form-control" placeholder="Briefly describe the course scope and requirements" rows="4"></textarea>
                </div>
            </div>

            {{-- BUTTON --}}
            <button type="submit" class="btn-submit">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                Create Course
            </button>

            <a href="{{ route('depthead.courses.index') }}" class="btn-cancel">
                Cancel
            </a>

        </form>
    </div>

</div>

@endsection