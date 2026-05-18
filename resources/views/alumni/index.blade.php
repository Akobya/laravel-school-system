@extends('alumni.layout')

@section('title', 'Alumni Records')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

<style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    .alumni-index-page {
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

    /* ── Batch Navigation ── */
    .batch-nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #fff;
        padding: 1rem 1.25rem;
        border: 1px solid #E6E3DA;
        border-radius: 12px;
        margin-bottom: 1.5rem;
    }

    .batch-nav strong { color: #1A1A2E; font-size: 14px; }

    /* ── Filter & Search Bar ── */
    .filter-card {
        background: #fff;
        border: 1px solid #E6E3DA;
        border-radius: 12px;
        padding: 1.25rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.02);
    }

    .filter-form {
        display: grid;
        grid-template-columns: 2fr repeat(4, 1fr) auto auto;
        gap: 10px;
        align-items: flex-end;
    }

    .form-group-filter {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .form-group-filter label {
        font-size: 11px;
        font-weight: 600;
        color: #7A7870;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .form-control-sm {
        padding: 8px 12px;
        font-size: 12.5px;
        font-family: 'DM Sans', sans-serif;
        color: #1A1A2E;
        background: #F8F7F3;
        border: 1px solid #D8D5CC;
        border-radius: 6px;
        outline: none;
        height: 36px;
        width: 100%;
    }

    .form-control-sm:focus {
        border-color: #2B52CC;
        background: #fff;
    }

    /* ── Table Card ── */
    .table-card {
        background: #fff;
        border: 1px solid #E6E3DA;
        border-radius: 16px;
        overflow-x: auto;
        box-shadow: 0 1px 3px rgba(0,0,0,0.04), 0 4px 12px rgba(0,0,0,0.04);
    }

    table { width: 100%; border-collapse: collapse; min-width: 900px; }
    thead tr { background: #F7F6F2; border-bottom: 1px solid #E6E3DA; }

    th {
        padding: 11px 16px;
        font-size: 10.5px;
        font-weight: 600;
        color: #7A7870;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        text-align: left;
        white-space: nowrap;
    }

    tbody tr {
        border-bottom: 1px solid #F0EDE5;
        transition: background 0.15s ease;
    }

    tbody tr:last-child { border-bottom: none; }
    tbody tr:hover { background: #FAFAF7; }

    td { padding: 12px 16px; vertical-align: middle; font-size: 13px; color: #1A1A2E; }

    /* ── Badges & Pills ── */
    .badge {
        display: inline-block;
        padding: 4px 8px;
        font-size: 11px;
        font-weight: 500;
        border-radius: 6px;
        text-transform: capitalize;
    }

    .badge-success { background: #E8F7EE; color: #1A7A42; }
    .badge-secondary { background: #F0EDE5; color: #4A4740; }
    .badge-danger { background: #FEEBEF; color: #A0203A; }

    /* ── Buttons ── */
    .btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 11.5px;
        font-weight: 500;
        padding: 6px 12px;
        border-radius: 6px;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.15s ease;
        font-family: 'DM Sans', sans-serif;
        border: 1px solid transparent;
        white-space: nowrap;
    }

    .btn-primary { background: #1A1A2E; color: #E8E4D8; border-color: #1A1A2E; }
    .btn-primary:hover { background: #2D2D47; transform: translateY(-1px); }

    .btn-secondary { background: #F8F7F3; color: #5C5A55; border-color: #D8D5CC; }
    .btn-secondary:hover { background: #EFECE6; transform: translateY(-1px); }

    .btn-info { background: #EBF1FF; color: #2B52CC; border-color: #D0DFFD; }
    .btn-info:hover { background: #D9E4FF; }

    .btn-warning { background: #FEF3E2; color: #9A5A00; border-color: #FCD8A5; }
    .btn-warning:hover { background: #FCE6C4; }

    .btn-danger { background: #FEEBEF; color: #A0203A; border-color: #F9C3CD; }
    .btn-danger:hover { background: #F9D5DC; }

    .btn-light { background: #fff; color: #1A1A2E; border: 1px solid #D8D5CC; }
    .btn-light:hover { background: #F7F6F2; }

    .action-group { display: flex; align-items: center; gap: 4px; }

    /* ── Empty State ── */
    .empty-state { padding: 4rem 2rem; text-align: center; }
    .empty-title { font-size: 15px; font-weight: 500; color: #1A1A2E; margin-bottom: 4px; }
    .empty-sub { font-size: 13px; color: #7A7870; }

    /* ── Card Footer ── */
    .card-footer { padding: 1rem 1.25rem; background: #F7F6F2; border-top: 1px solid #E6E3DA; }

    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .table-card, .batch-nav, .filter-card { animation: fadeUp 0.4s ease both; }

    @media (max-width: 992px) {
        .filter-form { grid-template-columns: 1fr 1fr; }
        .batch-nav { flex-direction: column; gap: 12px; text-align: center; }
        .batch-nav > div { width: 100%; display: flex; justify-content: center; }
    }
    
    @media (max-width: 600px) {
        .alumni-index-page { padding: 1.5rem 1rem; }
        .filter-form { grid-template-columns: 1fr; }
        .page-header { flex-direction: column; align-items: stretch; }
        .page-header > div { width: 100%; justify-content: space-between; }
        .header-stat { text-align: center; }
    }
</style>

<div class="alumni-index-page">

    @if(session('success'))
        <div class="alert alert-success" style="margin-bottom:1.5rem; padding:10px 16px; background:#E8F7EE; color:#1A7A42; border-radius:8px;">
            {{ session('success') }}
        </div>
    @endif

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
                <div class="page-subtitle">View and manage official alumni records</div>
            </div>
        </div>

        <div style="display:flex; gap:10px; align-items:center;">
            <div class="header-stat">
                <div class="header-stat-num">{{ $alumnis->total() }}</div>
                <div class="header-stat-label">Total Records</div>
            </div>
            <a href="{{ route('alumni.create') }}" class="btn btn-primary" style="height: 42px;">+ Add</a>
        </div>
    </div>

    {{-- Batch Navigation --}}
    @php
        $currentBatch = request('batch');
        $prevBatch = $currentBatch ? $currentBatch - 1 : null;
        $nextBatch = $currentBatch ? $currentBatch + 1 : null;
    @endphp

    <div class="batch-nav">
        <div>
            @if($prevBatch)
                <a href="{{ route('alumni.index', array_merge(request()->all(), ['batch' => $prevBatch])) }}" class="btn btn-light">
                    ⬅ Previous
                </a>
            @endif
        </div>
        <div>
            <strong>Batch: {{ $currentBatch ?? 'Latest' }}</strong>
        </div>
        <div>
            @if($nextBatch)
                <a href="{{ route('alumni.index', array_merge(request()->all(), ['batch' => $nextBatch])) }}" class="btn btn-light">
                    Next ➡
                </a>
            @endif
        </div>
    </div>

    {{-- Filter & Search Panel --}}
    <div class="filter-card">
        <form method="GET" action="{{ route('alumni.index') }}" class="filter-form">
            
            <div class="form-group-filter">
                <label>Search</label>
                <input type="text" name="search"
                       value="{{ request('search') }}"
                       placeholder="Name, ID, company..."
                       class="form-control-sm">
            </div>

            <div class="form-group-filter">
                <label>Batch</label>
                <select name="batch" class="form-control-sm">
                    <option value="">Select Batch</option>
                    @foreach($batches as $batch)
                        <option value="{{ $batch }}" {{ request('batch') == $batch ? 'selected' : '' }}>
                            {{ $batch }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group-filter">
                <label>Department</label>
                <select name="department" class="form-control-sm">
                    <option value="">All Departments</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ request('department') == $dept->id ? 'selected' : '' }}>
                            {{ $dept->dept_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group-filter">
                <label>Level</label>
                <select name="level" class="form-control-sm">
                    <option value="">All Levels</option>
                    @foreach($levels as $level)
                        <option value="{{ $level }}" {{ request('level') == $level ? 'selected' : '' }}>
                            Level {{ $level }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group-filter" style="visibility:hidden; height:0px;"></div>

            <button type="submit" class="btn btn-primary" style="height:36px; width: 100%;">Filter</button>
            <a href="{{ route('alumni.index') }}" class="btn btn-secondary" style="height:36px; width: 100%;">Reset</a>
        </form>
    </div>

    {{-- Table Layout --}}
    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Batch</th>
                    <th>Level</th>
                    <th>Department</th>
                    <th>Job Title</th>
                    <th>Company</th>
                    <th>Status</th>
                    <th>COC</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($alumnis as $alumni)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $alumni->user->name ?? '—' }}</td>
                    <td><span style="font-family: 'DM Mono', monospace;">{{ $alumni->user->batch ?? '—' }}</span></td>
                    <td><span style="font-family: 'DM Mono', monospace;">{{ $alumni->user->level ?? '—' }}</span></td>
                    <td>{{ $alumni->user->department->dept_name ?? '—' }}</td>
                    <td>{{ $alumni->job_title }}</td>
                    <td>{{ $alumni->company_name }}</td>
                    
                    <td>
                        <span class="badge {{ $alumni->job_status === 'yes' ? 'badge-success' : 'badge-secondary' }}">
                            {{ ucfirst($alumni->job_status) }}
                        </span>
                    </td>

                    <td>
                        <span class="badge {{ $alumni->coc_pass === 'pass' ? 'badge-success' : 'badge-danger' }}">
                            {{ ucfirst($alumni->coc_pass) }}
                        </span>
                    </td>

                    <td>
                        <div class="action-group">
                            <a href="{{ route('alumni.show', $alumni->id) }}" class="btn btn-info">View</a>
                            <a href="{{ route('alumni.edit', $alumni->id) }}" class="btn btn-warning">Edit</a>

                            <form action="{{ route('alumni.destroy', $alumni->id) }}" method="POST"
                                  style="margin: 0;"
                                  onsubmit="return confirm('Delete this record?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10">
                        <div class="empty-state">
                            <div class="empty-title">No alumni records found.</div>
                            <div class="empty-sub">Try adjusting your search parameters or add a new record.</div>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        
        <div class="card-footer">
            {{ $alumnis->links() }}
        </div>
    </div>
</div>
@endsection