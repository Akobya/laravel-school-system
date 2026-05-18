@extends('dean.layout')

@section('content')

{{-- ================= HEADER ================= --}}
<div style="padding-bottom: 24px;">
    <div style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 10px;">

        <div>
            <h2 style="font-size: 22px; font-weight: 600; color: var(--text);">
                Student Status Records
            </h2>
            <p style="color: var(--muted); font-size: 14px; margin-top: 4px;">
                Manage and monitor disciplinary standings and behavior scores.
            </p>
        </div>

        <a href="{{ route('dean.student-status.create') }}"
           style="background: var(--accent); color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none;">
            + Add New Record
        </a>

    </div>
</div>

@if(session('success'))
    <div style="background:#EBFBEE; color:#2F855A; padding:12px; border-radius:8px; margin-bottom:15px;">
        {{ session('success') }}
    </div>
@endif


{{-- ================= SEARCH + FILTER ================= --}}
<div style="display:flex; justify-content:space-between; flex-wrap:wrap; gap:10px; margin-bottom:15px;">

    <form method="GET" style="display:flex; gap:10px; flex-wrap:wrap; align-items:center;">

        {{-- SEARCH --}}
        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="Search student name or ID..."
               style="padding:8px; border:1px solid var(--border); border-radius:6px; width:220px;">

        <button type="submit"
                style="padding:8px 12px; border:1px solid var(--border); border-radius:6px; background:var(--accent); color:white;">
            Search
        </button>

        {{-- Batch --}}
        <select name="batch" onchange="this.form.submit()"
                style="padding:8px; border:1px solid var(--border); border-radius:6px;">
            <option value="">All Batches</option>
            @foreach($batches as $batch)
                <option value="{{ $batch }}" {{ request('batch') == $batch ? 'selected' : '' }}>
                    Batch {{ $batch }}
                </option>
            @endforeach
        </select>

        {{-- Level --}}
        <select name="level" onchange="this.form.submit()"
                style="padding:8px; border:1px solid var(--border); border-radius:6px;">
            <option value="">All Levels</option>
            @foreach($levels as $level)
                <option value="{{ $level }}" {{ request('level') == $level ? 'selected' : '' }}>
                    Level {{ $level }}
                </option>
            @endforeach
        </select>

        {{-- Department --}}
        <select name="department" onchange="this.form.submit()"
                style="padding:8px; border:1px solid var(--border); border-radius:6px;">
            <option value="">All Departments</option>
            @foreach($departments as $dept)
                <option value="{{ $dept->id }}" {{ request('department') == $dept->id ? 'selected' : '' }}>
                    {{ $dept->dept_name }}
                </option>
            @endforeach
        </select>

    </form>

    {{-- ================= BATCH NAV ================= --}}
    <div style="display:flex; align-items:center; gap:10px;">

        @if($prevBatch)
            <a href="?batch={{ $prevBatch }}"
               style="padding:6px 10px; border:1px solid var(--border); border-radius:6px; text-decoration:none;">
                ← Prev
            </a>
        @endif

        <strong>
            Batch {{ request('batch', $currentBatch ?? 'All') }}
        </strong>

        @if($nextBatch)
            <a href="?batch={{ $nextBatch }}"
               style="padding:6px 10px; border:1px solid var(--border); border-radius:6px; text-decoration:none;">
                Next →
            </a>
        @endif

    </div>

</div>


{{-- ================= TABLE ================= --}}
<div style="background: var(--white); border-radius: 8px; border: 1px solid var(--border); overflow: hidden;">

    <table style="width:100%; border-collapse: collapse;">

        <thead>
            <tr style="background:#FAFAFA;">
                <th style="padding:14px;">Student</th>
                <th>Status</th>
                <th>Behavior</th>
                <th>Date</th>
                <th style="text-align:right; padding-right:20px;">Actions</th>
            </tr>
        </thead>

        <tbody>

        @forelse($statuses as $status)
            <tr style="border-top:1px solid var(--border);">

                {{-- Student --}}
                <td style="padding:14px;">
                    <div style="font-weight:600;">
                        {{ $status->student->name }}
                    </div>
                    <small style="color:var(--muted);">
                        ID: {{ $status->student->badge_id ?? 'N/A' }}
                    </small>
                </td>

                {{-- Discipline Status --}}
                <td>
                    @php
                        $colors = match($status->discipline_status) {
                            'Good Standing' => ['#EBFBEE', '#2F855A'],
                            'Warning' => ['#FFFBEB', '#B45309'],
                            'Probation' => ['#FFF5F5', '#C53030'],
                            default => ['#EDF2F7', '#4A5568']
                        };
                    @endphp

                    <span style="padding:4px 10px; border-radius:20px; font-size:12px;
                        background: {{ $colors[0] }}; color: {{ $colors[1] }};">
                        {{ $status->discipline_status }}
                    </span>
                </td>

                {{-- Score --}}
                <td>
                    <strong>{{ $status->behavior_score }}</strong>
                </td>

                {{-- Date --}}
                <td style="color:var(--muted);">
                    {{ $status->created_at->format('d M Y') }}
                </td>

                {{-- Actions --}}
                <td style="text-align:right; padding-right:20px;">

                    <a href="{{ route('dean.student-status.edit', $status->id) }}"
                       style="padding:6px 10px; border:1px solid var(--border); border-radius:6px;">
                        Edit
                    </a>

                    <form action="{{ route('dean.student-status.destroy', $status->id) }}"
                          method="POST"
                          style="display:inline;"
                          onsubmit="return confirm('Delete this record?')">
                        @csrf
                        @method('DELETE')

                        <button style="padding:6px 10px; border:1px solid red; color:red; border-radius:6px; background:none;">
                            Delete
                        </button>
                    </form>

                </td>

            </tr>

        @empty
            <tr>
                <td colspan="5" style="text-align:center; padding:40px; color:var(--muted);">
                    No records found.
                </td>
            </tr>
        @endforelse

        </tbody>

    </table>

</div>

@endsection