@extends('teacher.layout')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

<style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    .courses-page {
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

    /* ── Table Card ── */
    .table-card {
        background: #fff;
        border: 1px solid #E6E3DA;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0,0,0,0.04), 0 4px 12px rgba(0,0,0,0.04);
    }

    /* ── Table ── */
    table { width: 100%; border-collapse: collapse; }

    thead tr { background: #F7F6F2; border-bottom: 1px solid #E6E3DA; }

    th {
        padding: 11px 20px;
        font-size: 10.5px;
        font-weight: 600;
        color: #7A7870;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        text-align: left;
        white-space: nowrap;
    }

    th:last-child { text-align: right; }

    tbody tr {
        border-bottom: 1px solid #F0EDE5;
        transition: background 0.15s ease;
    }

    tbody tr:last-child { border-bottom: none; }

    tbody tr:hover { background: #FAFAF7; }

    td { padding: 16px 20px; vertical-align: middle; }
    td:last-child { text-align: right; }

    /* ── Course Name Cell ── */
    .course-cell { display: flex; align-items: center; gap: 12px; }

    .course-avatar {
        width: 36px; height: 36px;
        border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        font-size: 13px; font-weight: 600;
        flex-shrink: 0;
        font-family: 'DM Mono', monospace;
    }

    .avatar-blue  { background: #EBF1FF; color: #2B52CC; }
    .avatar-green { background: #E8F7EE; color: #1A7A42; }
    .avatar-amber { background: #FEF3E2; color: #9A5A00; }
    .avatar-rose  { background: #FEEBEF; color: #A0203A; }
    .avatar-teal  { background: #E5F5F4; color: #0E7372; }

    .course-name { font-size: 14px; font-weight: 500; color: #1A1A2E; }
    .course-id   { font-size: 11px; color: #A9A69D; margin-top: 2px; font-family: 'DM Mono', monospace; }

    /* ── Dept Badge ── */
    .dept-badge {
        display: inline-flex; align-items: center; gap: 5px;
        font-size: 12px; font-weight: 500;
        padding: 4px 10px;
        border-radius: 6px;
        border: 1px solid;
        white-space: nowrap;
    }

    .dept-badge .dot-badge { width: 5px; height: 5px; border-radius: 50%; flex-shrink: 0; }

    /* Level pill */
    .level-pill {
        display: inline-block;
        font-size: 12px; font-weight: 600;
        padding: 4px 10px;
        border-radius: 99px;
        background: #F0EDE5;
        color: #4A4740;
        font-family: 'DM Mono', monospace;
        letter-spacing: 0.03em;
    }

    /* Batch */
    .batch-text { font-size: 13px; color: #5C5A55; font-family: 'DM Mono', monospace; }

    /* ── Action Buttons ── */
    .action-group { display: flex; align-items: center; justify-content: flex-end; gap: 8px; flex-wrap: wrap; }

    .btn {
        display: inline-flex; align-items: center; gap: 6px;
        font-size: 12.5px; font-weight: 500;
        padding: 7px 14px;
        border-radius: 8px;
        border: 1px solid;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.15s ease;
        font-family: 'DM Sans', sans-serif;
        white-space: nowrap;
    }

    .btn svg { width: 13px; height: 13px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; flex-shrink: 0; }

    .btn-students {
        background: #fff;
        color: #1A1A2E;
        border-color: #D8D5CC;
    }
    .btn-students:hover { background: #F7F6F2; border-color: #B8B5AC; transform: translateY(-1px); }

    .btn-attendance {
        background: #1A1A2E;
        color: #E8E4D8;
        border-color: #1A1A2E;
    }
    .btn-attendance:hover { background: #2D2D47; border-color: #2D2D47; transform: translateY(-1px); }

    /* ── Empty State ── */
    .empty-state {
        padding: 4rem 2rem;
        text-align: center;
    }

    .empty-icon {
        width: 52px; height: 52px;
        background: #F0EDE5;
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 1rem;
    }

    .empty-icon svg { width: 24px; height: 24px; stroke: #7A7870; fill: none; stroke-width: 1.6; stroke-linecap: round; stroke-linejoin: round; }
    .empty-title { font-size: 15px; font-weight: 500; color: #1A1A2E; }
    .empty-sub   { font-size: 13px; color: #7A7870; margin-top: 4px; }

    /* ── Fade-in animation ── */
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .table-card { animation: fadeUp 0.4s ease both; }

    tbody tr { animation: fadeUp 0.35s ease both; }
    tbody tr:nth-child(1) { animation-delay: 0.05s; }
    tbody tr:nth-child(2) { animation-delay: 0.10s; }
    tbody tr:nth-child(3) { animation-delay: 0.15s; }
    tbody tr:nth-child(4) { animation-delay: 0.20s; }
    tbody tr:nth-child(5) { animation-delay: 0.25s; }
    tbody tr:nth-child(n+6) { animation-delay: 0.30s; }

    /* ── Responsive ── */
    @media (max-width: 768px) {
        .courses-page { padding: 1.5rem 1rem; }
        th:nth-child(3), td:nth-child(3),
        th:nth-child(4), td:nth-child(4) { display: none; }
        .action-group { flex-direction: column; align-items: flex-end; }
    }
</style>

{{-- Helper: pick an avatar colour class by index --}}
@php
    $avatarClasses = ['avatar-blue','avatar-green','avatar-amber','avatar-rose','avatar-teal'];

    $deptStyles = [
        'default' => ['bg'=>'#F0EDE5','color'=>'#4A4740','dot'=>'#9A9690'],
        0 => ['bg'=>'#EBF1FF','color'=>'#2B52CC','dot'=>'#2B52CC'],
        1 => ['bg'=>'#E8F7EE','color'=>'#1A7A42','dot'=>'#1A7A42'],
        2 => ['bg'=>'#FEF3E2','color'=>'#9A5A00','dot'=>'#D98000'],
        3 => ['bg'=>'#FEEBEF','color'=>'#A0203A','dot'=>'#C93050'],
        4 => ['bg'=>'#E5F5F4','color'=>'#0E7372','dot'=>'#0E7372'],
    ];

    $courseInitials = function(string $name): string {
        $words = explode(' ', $name);
        $init  = '';
        foreach (array_slice($words, 0, 2) as $w) {
            $init .= strtoupper(substr($w, 0, 1));
        }
        return $init ?: 'C';
    };

    $totalCourses = $courses->count();
@endphp

<div class="courses-page">

    {{-- Page Header --}}
    <div class="page-header">
        <div class="page-header-left">
            <div class="page-icon">
                <svg viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            </div>
            <div>
                <div class="page-title">My Courses</div>
                <div class="page-subtitle">Manage attendance and students for your assigned courses</div>
            </div>
        </div>

        <div class="header-stat">
            <div class="header-stat-num">{{ $totalCourses }}</div>
            <div class="header-stat-label">Assigned courses</div>
        </div>
    </div>

    {{-- Table Card --}}
    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>Course</th>
                    <th>Department</th>
                    <th>Level</th>
                    <th>Batch</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($courses as $index => $course)
                    @php
                        $avatarClass = $avatarClasses[$index % count($avatarClasses)];
                        $ds          = $deptStyles[$index % 5] ?? $deptStyles['default'];
                        $initials    = $courseInitials($course->course_name);
                    @endphp

                    <tr>
                        {{-- Course Name --}}
                        <td>
                            <div class="course-cell">
                                <div class="course-avatar {{ $avatarClass }}">{{ $initials }}</div>
                                <div>
                                    <div class="course-name">{{ $course->course_name }}</div>
                                    <div class="course-id">#{{ str_pad($course->id, 4, '0', STR_PAD_LEFT) }}</div>
                                </div>
                            </div>
                        </td>

                        {{-- Department --}}
                        <td>
                            <span class="dept-badge"
                                  style="background:{{ $ds['bg'] }};color:{{ $ds['color'] }};border-color:{{ $ds['bg'] }};">
                                <span class="dot-badge" style="background:{{ $ds['dot'] }};"></span>
                                {{ $course->department->dept_name ?? 'N/A' }}
                            </span>
                        </td>

                        {{-- Level --}}
                        <td><span class="level-pill">L{{ $course->level }}</span></td>

                        {{-- Batch --}}
                        <td><span class="batch-text">{{ $course->batch }}</span></td>

                        {{-- Actions --}}
                        <td>
                            <div class="action-group">
                                <a href="{{ route('teacher.students', $course->id) }}" class="btn btn-students">
                                    <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                    Students
                                </a>

                                <a href="{{ route('teacher.attendance', $course->id) }}" class="btn btn-attendance">
                                    <svg viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                                    Attendance
                                </a>
                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <div class="empty-icon">
                                    <svg viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/><line x1="12" y1="6" x2="12" y2="12"/><line x1="9" y1="9" x2="15" y2="9"/></svg>
                                </div>
                                <div class="empty-title">No courses assigned yet</div>
                                <div class="empty-sub">Contact your administrator to get courses assigned to your account.</div>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection