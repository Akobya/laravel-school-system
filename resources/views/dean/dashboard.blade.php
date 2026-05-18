@extends('dean.layout')

@section('content')

<style>
    .dashboard-title {
        font-size: 22px;
        font-weight: 600;
        color: var(--text);
        margin-bottom: 6px;
    }

    .dashboard-subtitle {
        color: var(--muted);
        font-size: 14px;
        margin-bottom: 20px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 16px;
        margin-bottom: 25px;
    }

    .card {
        background: var(--white);
        padding: 20px;
        border-radius: var(--radius);
        border: 1px solid var(--border);
    }

    .label {
        font-size: 12px;
        color: var(--muted);
        text-transform: uppercase;
        font-weight: 600;
    }

    .value {
        font-size: 28px;
        font-weight: 700;
        margin-top: 6px;
        color: var(--text);
    }

    .muted { color: var(--muted); font-size: 13px; }

    .danger { color: #C53030; }
    .success { color: #2F855A; }
    .warning { color: #B45309; }

    .filter-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 20px;
    }

    select {
        padding: 8px;
        border: 1px solid var(--border);
        border-radius: 6px;
        background: white;
    }
</style>

{{-- ================= TITLE ================= --}}
<div>
    <h2 class="dashboard-title">Dean Dashboard</h2>
    <p class="dashboard-subtitle">Overview of student discipline and behavior analytics.</p>
</div>

{{-- ================= FILTERS ================= --}}
<div class="filter-bar">

    <form method="GET" style="display:flex; gap:10px; flex-wrap:wrap;">

        {{-- Batch --}}
        <select name="batch" onchange="this.form.submit()">
            <option value="">All Batches</option>
            @foreach($batches as $batch)
                <option value="{{ $batch }}" {{ request('batch') == $batch ? 'selected' : '' }}>
                    Batch {{ $batch }}
                </option>
            @endforeach
        </select>

        {{-- Level --}}
        <select name="level" onchange="this.form.submit()">
            <option value="">All Levels</option>
            @foreach($levels as $level)
                <option value="{{ $level }}" {{ request('level') == $level ? 'selected' : '' }}>
                    Level {{ $level }}
                </option>
            @endforeach
        </select>

        {{-- Department --}}
        <select name="department" onchange="this.form.submit()">
            <option value="">All Departments</option>
            @foreach($departments as $dept)
                <option value="{{ $dept->id }}" {{ request('department') == $dept->id ? 'selected' : '' }}>
                    {{ $dept->dept_name }}
                </option>
            @endforeach
        </select>

        <a href="{{ route('dean.dashboard') }}"
           style="padding:8px 12px; border:1px solid var(--border); border-radius:6px; text-decoration:none;">
            Reset
        </a>

    </form>

</div>

{{-- ================= STATS ================= --}}
<div class="stats-grid">

    {{-- Total Records --}}
    <div class="card">
        <div class="label">Total Records</div>
        <div class="value">
            {{ $statuses->count() }}
        </div>
        <div class="muted">All filtered student reports</div>
    </div>

    {{-- Average Score --}}
    <div class="card">
        <div class="label">Average Behavior Score</div>
        <div class="value success">
            {{ round($statuses->avg('behavior_score') ?? 0, 1) }}
            <span class="muted">/100</span>
        </div>
    </div>

    {{-- Good Standing --}}
    <div class="card">
        <div class="label">Good Standing</div>
        <div class="value success">
            {{ $statuses->where('discipline_status', 'good')->count() }}
        </div>
    </div>

    {{-- Warning --}}
    <div class="card">
        <div class="label">Warnings</div>
        <div class="value warning">
            {{ $statuses->where('discipline_status', 'warning')->count() }}
        </div>
    </div>

    {{-- Probation --}}
    <div class="card">
        <div class="label">Probation</div>
        <div class="value danger">
            {{ $statuses->where('discipline_status', 'bad')->count() }}
        </div>
    </div>

    {{-- Unique Students --}}
    <div class="card">
        <div class="label">Active Students</div>
        <div class="value">
            {{ $statuses->pluck('student_id')->unique()->count() }}
        </div>
    </div>

</div>

{{-- ================= LATEST ACTIVITY ================= --}}
<div class="card">

    <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
        <h3 style="font-size:16px; font-weight:600;">Latest Behavior Updates</h3>
        <a href="{{ route('dean.student-status.index') }}" style="color:var(--accent); font-size:13px;">
            View All →
        </a>
    </div>

    @foreach($statuses->sortByDesc('created_at')->take(5) as $item)

        <div style="display:flex; justify-content:space-between; padding:10px 0; border-bottom:1px solid #f3f3f3;">

            <div>
                <strong>{{ $item->student->name }}</strong>
                <div class="muted">{{ $item->discipline_status }}</div>
            </div>

            <div style="text-align:right;">
                <div style="font-weight:700;">
                    {{ $item->behavior_score }}
                </div>
                <div class="muted">
                    {{ $item->created_at->diffForHumans() }}
                </div>
            </div>

        </div>

    @endforeach

</div>

@endsection