@extends('depthead.layout')

@section('content')

<title>Course Management - MHC School</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

<style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    .course-management-page {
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

    /* ── Batch Navigation Bar ── */
    .batch-nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #1A1A2E;
        color: #EBF1FF;
        padding: 14px 20px;
        border-radius: 12px;
        margin-bottom: 1.75rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }

    .batch-nav a {
        color: #B3C5FF;
        text-decoration: none;
        font-size: 13px;
        font-weight: 500;
        transition: color 0.15s ease;
    }

    .batch-nav a:hover { color: #FFFFFF; }
    .batch-nav strong { font-size: 14px; font-weight: 600; letter-spacing: 0.02em; }

    /* ── Filter & Action Row ── */
    .filter-action-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .filter-bar {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        align-items: center;
    }

    .form-control, .btn-action {
        font-family: 'DM Sans', sans-serif;
        font-size: 13px;
        padding: 9px 12px;
        border-radius: 6px;
        outline: none;
    }

    .form-control {
        background: #FFFFFF;
        border: 1px solid #D8D5CC;
        color: #1A1A2E;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .form-control:focus {
        border-color: #2B52CC;
        box-shadow: 0 0 0 3px rgba(43, 82, 204, 0.15);
    }

    .btn-submit {
        background: #2B52CC;
        color: #EBF1FF;
        border: none;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.15s ease;
        padding: 9px 16px;
    }

    .btn-submit:hover {
        background: #1B3AA3;
        transform: translateY(-1px);
    }

    .btn-reset {
        background: #7A7870;
        color: #FFFFFF;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.15s ease;
        padding: 9px 14px;
        border-radius: 6px;
        font-size: 13px;
    }

    .btn-reset:hover {
        background: #5C5A55;
    }

    .btn-add {
        background: #1A7A42;
        color: #E8F7EE;
        padding: 9px 16px;
        text-decoration: none;
        font-weight: 500;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.15s ease;
        border: none;
    }

    .btn-add:hover {
        background: #12542B;
        transform: translateY(-1px);
    }

    /* ── Table Card ── */
    .table-card {
        background: #FFFFFF;
        border: 1px solid #E6E3DA;
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.03), 0 4px 12px rgba(0,0,0,0.03);
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
        font-size: 13px;
    }

    th {
        background: #F8F7F3;
        color: #5C5A55;
        font-weight: 600;
        padding: 12px 14px;
        border-bottom: 1px solid #D8D5CC;
        text-transform: uppercase;
        font-size: 10.5px;
        letter-spacing: 0.05em;
    }

    td {
        padding: 13px 14px;
        border-bottom: 1px solid #E6E3DA;
        color: #1A1A2E;
        vertical-align: middle;
    }

    .course-code {
        font-family: 'DM Mono', monospace;
        font-weight: 500;
        background: #F0EDE5;
        padding: 2px 6px;
        border-radius: 4px;
        color: #333;
    }

    /* ── Action Buttons ── */
    .action-cell {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .btn-grid {
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 11.5px;
        font-weight: 500;
        text-decoration: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        border: 1px solid transparent;
        transition: all 0.15s ease;
    }

    .btn-grid-edit {
        background: #FEF3E2;
        color: #9A5A00;
        border-color: #F8D99B;
    }

    .btn-grid-edit:hover {
        background: #F3E5C8;
    }

    .btn-grid-delete {
        background: #FEEBEF;
        color: #A0203A;
        border-color: #F9C5D0;
    }

    .btn-grid-delete:hover {
        background: #FCD7DF;
    }

    /* ── Animations ── */
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .course-management-page { animation: fadeUp 0.4s ease both; }

    @media (max-width: 900px) {
        .filter-action-row {
            flex-direction: column;
            align-items: stretch;
        }
        .filter-bar { flex-direction: column; align-items: stretch; }
        .form-control { width: 100%; }
        .batch-nav { flex-direction: column; gap: 8px; text-align: center; }
    }
</style>

<div class="course-management-page">

    {{-- Page Header --}}
    <div class="page-header">
        <div class="page-header-left">
            <div class="page-icon" style="background: #1A1A2E;">
                <svg viewBox="0 0 24 24">
                    <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"/>
                    <path d="M6 6h10M6 10h10"/>
                </svg>
            </div>
            <div>
                <div class="page-title">Course Management</div>
                <div class="page-subtitle">Manage curriculum, batches and teaching assignments</div>
            </div>
        </div>
    </div>

    {{-- NAVIGATION (Batch Prev / Next) --}}
    <div class="batch-nav">
        @if($prevBatch)
            <a href="{{ route('depthead.courses.index', ['batch' => $prevBatch]) }}">
                &larr; Batch {{ $prevBatch }}
            </a>
        @else
            <span></span>
        @endif

        <strong>Batch: {{ $selectedBatch ?? 'All' }}</strong>

        @if($nextBatch)
            <a href="{{ route('depthead.courses.index', ['batch' => $nextBatch]) }}">
                Batch {{ $nextBatch }} &rarr;
            </a>
        @else
            <span></span>
        @endif
    </div>

    {{-- FILTER & ACTION BAR --}}
    <div class="filter-action-row">
        <form method="GET" action="{{ route('depthead.courses.index') }}" class="filter-bar">
            <input 
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search name / code"
                class="form-control"
                style="width: 240px;"
            >

            <select name="batch" class="form-control">
                <option value="">All Batch</option>
                @foreach($existingBatches as $batch)
                    <option value="{{ $batch }}" {{ request('batch') == $batch ? 'selected' : '' }}>
                        {{ $batch }}
                    </option>
                @endforeach
            </select>

            <select name="level" class="form-control">
                <option value="">All Levels</option>
                @foreach($existingLevels as $level)
                    <option value="{{ $level }}" {{ request('level') == $level ? 'selected' : '' }}>
                        Level {{ $level }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn-action btn-submit">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
                </svg>
                Filter
            </button>

            <a href="{{ route('depthead.courses.index') }}" class="btn-reset">
                Reset
            </a>
        </form>

        {{-- CREATE BUTTON --}}
        <a href="{{ route('depthead.courses.create') }}" class="btn-add">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            Add Course
        </a>
    </div>

    {{-- TABLE --}}
    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Course</th>
                    <th>Batch</th>
                    <th>Level</th>
                    <th>Teacher</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($courses as $course)
                    <tr>
                        <td><span class="course-code">{{ $course->course_code }}</span></td>
                        <td style="font-weight: 500;">{{ $course->course_name }}</td>
                        <td>{{ $course->batch }}</td>
                        <td>Level {{ $course->level }}</td>
                        <td style="color: #5C5A55;">{{ $course->teacher->name ?? 'Not assigned' }}</td>
                        <td>
                            <div class="action-cell">
                                <a href="{{ route('depthead.courses.edit', $course->id) }}" class="btn-grid btn-grid-edit">
                                    Edit
                                </a>
                                
                                <form action="{{ route('depthead.courses.destroy', $course->id) }}"
                                      method="POST"
                                      style="display:inline;"
                                      onsubmit="return confirm('Delete this course?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn-grid btn-grid-delete" type="submit">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center; padding: 40px; color: #7A7870;">
                            No courses found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection