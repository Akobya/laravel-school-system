@extends('admin.layout')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

<style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    .admin-dashboard-page {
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

    /* ── Grid Layout ── */
    .admin-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.25rem;
        margin-bottom: 1.5rem;
    }

    /* ── Metric Card ── */
    .metric-card {
        background: #fff;
        border: 1px solid #E6E3DA;
        border-radius: 16px;
        padding: 1.5rem;
        text-align: center;
        box-shadow: 0 1px 3px rgba(0,0,0,0.03), 0 4px 12px rgba(0,0,0,0.03);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 155px;
    }

    .metric-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 16px rgba(0,0,0,0.06);
    }

    .metric-value {
        font-size: 32px;
        font-weight: 700;
        font-family: 'DM Mono', monospace;
        letter-spacing: -0.02em;
        margin-bottom: 4px;
    }

    .metric-label {
        font-size: 13px;
        color: #5C5A55;
        font-weight: 500;
        margin-bottom: 12px;
    }

    .metric-btn {
        display: block;
        padding: 8px 12px;
        font-size: 11.5px;
        font-weight: 500;
        border-radius: 6px;
        text-decoration: none;
        transition: all 0.15s ease;
        border: 1px solid transparent;
        text-align: center;
    }

    /* ── Colors ── */
    .metric-student .metric-value { color: #2B52CC; }
    .metric-student .metric-btn { background: #EBF1FF; color: #2B52CC; border-color: #D0DFFD; }
    .metric-student .metric-btn:hover { background: #D9E4FF; }

    .metric-teacher .metric-value { color: #1A7A42; }
    .metric-teacher .metric-btn { background: #E8F7EE; color: #1A7A42; border-color: #B2E6C1; }
    .metric-teacher .metric-btn:hover { background: #D1F0DD; }

    .metric-dept .metric-value { color: #69248C; }
    .metric-dept .metric-btn { background: #F6EBF8; color: #69248C; border-color: #E3BEEB; }
    .metric-dept .metric-btn:hover { background: #EED1F3; }

    .metric-users .metric-value { color: #1A1A2E; }
    .metric-users .metric-btn { background: #F8F7F3; color: #1A1A2E; border-color: #D8D5CC; }
    .metric-users .metric-btn:hover { background: #EFECE6; }

    /* ── Register Banner ── */
    .register-card {
        background: #fff;
        border: 1px dashed #D8D5CC;
        border-radius: 16px;
        padding: 2rem;
        text-align: center;
        margin-top: 1rem;
        box-shadow: inset 0 1px 3px rgba(0,0,0,0.02);
    }

    .register-title { font-size: 16px; font-weight: 600; color: #1A1A2E; margin-bottom: 4px; }
    .register-desc { font-size: 12.5px; color: #7A7870; margin-bottom: 1.25rem; }

    .btn-register {
        background: #1A1A2E;
        color: #E8E4D8;
        border: 1px solid #1A1A2E;
        padding: 9px 24px;
        font-size: 12.5px;
        font-weight: 500;
        border-radius: 6px;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.15s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-family: 'DM Sans', sans-serif;
    }

    .btn-register:hover {
        background: #2D2D47;
        border-color: #2D2D47;
        transform: translateY(-1px);
    }

    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .admin-grid, .register-card { animation: fadeUp 0.4s ease both; }

    @media (max-width: 992px) {
        .admin-grid { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 600px) {
        .admin-dashboard-page { padding: 1.5rem 1rem; }
        .admin-grid { grid-template-columns: 1fr; }
        .page-header { flex-direction: column; align-items: stretch; }
    }
</style>

<div class="admin-dashboard-page">

    {{-- Page Header --}}
    <div class="page-header">
        <div class="page-header-left">
            <div class="page-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
            </div>
            <div>
                <div class="page-title">Admin Dashboard</div>
                <div class="page-subtitle">School Management System overview</div>
            </div>
        </div>
    </div>

    {{-- Grid Layout --}}
    <div class="admin-grid">
        
        {{-- Students --}}
        <div class="metric-card metric-student">
            <div>
                <div class="metric-value">{{ $studentCount ?? 0 }}</div>
                <div class="metric-label">Students</div>
            </div>
            <a href="{{ route('admin.users.role', 'student') }}" class="metric-btn">
                Manage Students
            </a>
        </div>

        {{-- Teachers --}}
        <div class="metric-card metric-teacher">
            <div>
                <div class="metric-value">{{ $teacherCount ?? 0 }}</div>
                <div class="metric-label">Teachers</div>
            </div>
            <a href="{{ route('admin.users.role', 'teacher') }}" class="metric-btn">
                Manage Teachers
            </a>
        </div>

        {{-- Departments --}}
        <div class="metric-card metric-dept">
            <div>
                <div class="metric-value">{{ $deptCount ?? 0 }}</div>
                <div class="metric-label">Departments</div>
            </div>
            <a href="{{ route('admin.departments.index') }}" class="metric-btn">
                Manage Depts
            </a>
        </div>

        {{-- All Users --}}
        <div class="metric-card metric-users">
            <div>
                <div class="metric-value">👥</div>
                <div class="metric-label">All Users</div>
            </div>
            <a href="{{ route('admin.users.index') }}" class="metric-btn">
                Open
            </a>
        </div>

    </div>

    {{-- Register Panel --}}
    <div class="register-card">
        <div class="register-title">Need to add someone new?</div>
        <div class="register-desc">This will take you to the registration form.</div>
        <a href="{{ route('admin.users.create') }}" class="btn-register">
            + Register New User
        </a>
    </div>

</div>
@endsection