@extends('teacher.layout')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;1,400&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

body, .attendance-page { font-family: 'DM Sans', sans-serif; }

.attendance-page {
    padding: 2.5rem 2rem;
    min-height: 100vh;
    background: #F7F6F2;
}

/* ── Fade-up animation ── */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(12px); }
    to   { opacity: 1; transform: translateY(0); }
}
.anim { animation: fadeUp 0.4s ease both; }
.anim-1 { animation-delay: 0.05s; }
.anim-2 { animation-delay: 0.10s; }
.anim-3 { animation-delay: 0.15s; }

/* ── Page Header ── */
.page-header {
    display: flex; align-items: flex-start;
    justify-content: space-between; flex-wrap: wrap; gap: 1rem;
    margin-bottom: 1.75rem;
}
.page-header-left { display: flex; align-items: center; gap: 14px; }
.page-icon {
    width: 46px; height: 46px; background: #1A1A2E; border-radius: 12px;
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.page-icon svg { width: 22px; height: 22px; stroke: #E8E4D8; fill: none; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
.page-title { font-size: 21px; font-weight: 600; color: #1A1A2E; letter-spacing: -0.02em; }
.page-subtitle { font-size: 13px; color: #7A7870; margin-top: 2px; }
.breadcrumb { display: flex; align-items: center; gap: 6px; font-size: 12px; color: #9A9690; margin-bottom: 6px; }
.breadcrumb a { color: #9A9690; text-decoration: none; }
.breadcrumb a:hover { color: #1A1A2E; }
.breadcrumb-sep { font-size: 10px; }

/* ── Stats Row ── */
.stats-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
    gap: 12px;
    margin-bottom: 1.5rem;
}
.stat-card {
    background: #fff; border: 1px solid #E6E3DA; border-radius: 12px;
    padding: 14px 16px;
}
.stat-num { font-size: 24px; font-weight: 600; color: #1A1A2E; font-family: 'DM Mono', monospace; }
.stat-label { font-size: 11px; color: #7A7870; text-transform: uppercase; letter-spacing: 0.07em; margin-top: 3px; }
.stat-bar { height: 3px; border-radius: 99px; margin-top: 10px; background: #F0EDE5; overflow: hidden; }
.stat-bar-fill { height: 100%; border-radius: 99px; }

/* ── Controls Card ── */
.controls-card {
    background: #fff; border: 1px solid #E6E3DA; border-radius: 16px;
    padding: 16px 20px; margin-bottom: 1.5rem;
    display: flex; align-items: center; justify-content: space-between;
    flex-wrap: wrap; gap: 12px;
}
.search-wrap { position: relative; flex: 1; min-width: 200px; max-width: 320px; }
.search-wrap svg { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); width: 15px; height: 15px; stroke: #9A9690; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; pointer-events: none; }
.search-input {
    width: 100%; padding: 9px 12px 9px 36px;
    border: 1px solid #E6E3DA; border-radius: 8px;
    font-size: 13.5px; font-family: 'DM Sans', sans-serif;
    background: #F7F6F2; color: #1A1A2E;
    outline: none; transition: border-color 0.15s, background 0.15s;
}
.search-input:focus { border-color: #1A1A2E; background: #fff; }
.search-input::placeholder { color: #A9A69D; }

.bulk-btns { display: flex; gap: 8px; flex-wrap: wrap; }
.bulk-btn {
    display: inline-flex; align-items: center; gap: 6px;
    font-size: 12.5px; font-weight: 500; padding: 8px 14px;
    border-radius: 8px; border: 1px solid; cursor: pointer;
    font-family: 'DM Sans', sans-serif; transition: all 0.15s;
}
.bulk-btn svg { width: 13px; height: 13px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
.bulk-btn-present { background: #E8F7EE; color: #1A7A42; border-color: #B8E8C8; }
.bulk-btn-present:hover { background: #D0F0DE; }
.bulk-btn-absent  { background: #FEEBEF; color: #A0203A; border-color: #F5BAC5; }
.bulk-btn-absent:hover  { background: #FDDDE4; }

/* ── Table Card ── */
.table-card {
    background: #fff; border: 1px solid #E6E3DA; border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(0,0,0,0.04), 0 4px 16px rgba(0,0,0,0.04);
}

table { width: 100%; border-collapse: collapse; }
thead tr { background: #F7F6F2; border-bottom: 1px solid #E6E3DA; }
th {
    padding: 11px 18px; font-size: 10.5px; font-weight: 600;
    color: #7A7870; text-transform: uppercase; letter-spacing: 0.08em;
    text-align: left; white-space: nowrap;
}
tbody tr { border-bottom: 1px solid #F0EDE5; transition: background 0.15s; }
tbody tr:last-child { border-bottom: none; }
tbody tr:hover { background: #FAFAF7; }
td { padding: 14px 18px; vertical-align: middle; }

/* ── Student Cell ── */
.student-cell { display: flex; align-items: center; gap: 12px; }
.student-avatar {
    width: 34px; height: 34px; border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 12px; font-weight: 600; flex-shrink: 0;
    font-family: 'DM Mono', monospace;
}
.student-name-main { font-size: 14px; font-weight: 500; color: #1A1A2E; }
.student-id-sub    { font-size: 11px; color: #A9A69D; font-family: 'DM Mono', monospace; margin-top: 1px; }

/* Avatar colour cycling */
.av-0 { background: #EBF1FF; color: #2B52CC; }
.av-1 { background: #E8F7EE; color: #1A7A42; }
.av-2 { background: #FEF3E2; color: #9A5A00; }
.av-3 { background: #FEEBEF; color: #A0203A; }
.av-4 { background: #E5F5F4; color: #0E7372; }

/* ── Status Badge (current) ── */
.status-badge {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 4px 10px; border-radius: 99px;
    font-size: 12px; font-weight: 500; border: 1px solid;
}
.status-badge .dot { width: 5px; height: 5px; border-radius: 50%; }
.badge-present { background: #E8F7EE; color: #1A7A42; border-color: #B8E8C8; }
.badge-present .dot { background: #1A7A42; }
.badge-absent  { background: #FEEBEF; color: #A0203A; border-color: #F5BAC5; }
.badge-absent .dot  { background: #A0203A; }
.badge-unmarked { background: #F7F6F2; color: #7A7870; border-color: #E0DDD5; font-style: italic; }

/* ── Select ── */
.status-select {
    padding: 7px 32px 7px 12px; border: 1px solid #E6E3DA;
    border-radius: 8px; font-size: 13px; font-family: 'DM Sans', sans-serif;
    background: #F7F6F2 url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%239A9690' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E") no-repeat right 10px center;
    -webkit-appearance: none; appearance: none;
    color: #1A1A2E; cursor: pointer; outline: none;
    transition: border-color 0.15s;
    min-width: 120px;
}
.status-select:focus { border-color: #1A1A2E; background-color: #fff; }
.status-select option { font-family: 'DM Sans', sans-serif; }

/* ── Detail History ── */
.detail-toggle {
    display: inline-flex; align-items: center; gap: 5px;
    font-size: 12px; font-weight: 500; color: #4A4740;
    background: #F0EDE5; border: 1px solid #E0DDD5;
    border-radius: 6px; padding: 5px 10px; cursor: pointer;
    font-family: 'DM Sans', sans-serif; transition: all 0.15s;
}
.detail-toggle:hover { background: #E8E4DC; }
.detail-toggle svg { width: 12px; height: 12px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; transition: transform 0.2s; }
.detail-toggle.open svg { transform: rotate(180deg); }

.detail-row { display: none; }
.detail-row.visible { display: table-row; }
.detail-cell {
    background: #FAFAF7;
    padding: 12px 18px 16px 64px;
    border-bottom: 1px solid #F0EDE5;
}
.detail-heading { font-size: 11px; font-weight: 600; color: #7A7870; text-transform: uppercase; letter-spacing: 0.07em; margin-bottom: 10px; }
.history-list { display: flex; flex-wrap: wrap; gap: 8px; }
.history-chip {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 5px 10px; border-radius: 8px; border: 1px solid;
    font-size: 12px; font-family: 'DM Mono', monospace;
}
.chip-p { background: #E8F7EE; color: #1A7A42; border-color: #B8E8C8; }
.chip-a { background: #FEEBEF; color: #A0203A; border-color: #F5BAC5; }
.chip-dot { width: 5px; height: 5px; border-radius: 50%; flex-shrink: 0; }
.chip-p .chip-dot { background: #1A7A42; }
.chip-a .chip-dot { background: #A0203A; }
.history-empty { font-size: 13px; color: #A9A69D; font-style: italic; }

/* ── Mini progress bar inside history ── */
.history-summary { display: flex; align-items: center; gap: 10px; margin-bottom: 10px; }
.mini-bar { flex: 1; height: 4px; border-radius: 99px; background: #F0EDE5; overflow: hidden; max-width: 160px; }
.mini-bar-fill { height: 100%; border-radius: 99px; background: #1A7A42; }
.mini-bar-label { font-size: 11px; font-family: 'DM Mono', monospace; color: #7A7870; }

/* ── Save Button ── */
.form-footer {
    padding: 16px 20px;
    border-top: 1px solid #F0EDE5;
    display: flex; align-items: center; justify-content: space-between;
    flex-wrap: wrap; gap: 12px;
    background: #FAFAF7;
}
.footer-note { font-size: 12.5px; color: #7A7870; display: flex; align-items: center; gap: 6px; }
.footer-note svg { width: 13px; height: 13px; stroke: #7A7870; fill: none; stroke-width: 2; stroke-linecap: round; }
.save-btn {
    display: inline-flex; align-items: center; gap: 8px;
    background: #1A1A2E; color: #E8E4D8; border: none;
    padding: 10px 22px; border-radius: 10px; font-size: 14px;
    font-weight: 500; cursor: pointer; font-family: 'DM Sans', sans-serif;
    transition: background 0.15s, transform 0.1s;
}
.save-btn:hover { background: #2D2D47; }
.save-btn:active { transform: scale(0.98); }
.save-btn svg { width: 15px; height: 15px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

/* ── No-results ── */
.no-results { text-align: center; padding: 2.5rem 1rem; color: #A9A69D; font-size: 14px; display: none; }

/* ── Responsive ── */
@media (max-width: 720px) {
    .attendance-page { padding: 1.25rem 1rem; }
    th:nth-child(4), td:nth-child(4) { display: none; }
    .detail-cell { padding-left: 18px; }
}
</style>

@php
    $totalStudents  = $students->count();
    $presentCount   = collect($attendance)->where('status','present')->count();
    $absentCount    = collect($attendance)->where('status','absent')->count();
    $unmarkedCount  = $totalStudents - $presentCount - $absentCount;
    $presentPct     = $totalStudents > 0 ? round($presentCount / $totalStudents * 100) : 0;

    $avatarColors   = ['av-0','av-1','av-2','av-3','av-4'];

    $initials = fn(string $name) =>
        implode('', array_map(fn($w) => strtoupper(substr($w,0,1)),
                              array_slice(explode(' ', $name), 0, 2)));
@endphp

<div class="attendance-page">

    {{-- ── Header ── --}}
    <div class="page-header anim">
        <div class="page-header-left">
            <div class="page-icon">
                <svg viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
            </div>
            <div>
                <div class="breadcrumb">
                    <a href="{{ route('teacher.courses') }}">My Courses</a>
                    <span class="breadcrumb-sep">›</span>
                    <span>{{ $course->course_name }}</span>
                    <span class="breadcrumb-sep">›</span>
                    <span>Attendance</span>
                </div>
                <div class="page-title">Take Attendance</div>
                <div class="page-subtitle">{{ $course->course_name }} &nbsp;·&nbsp; {{ now()->format('l, d M Y') }}</div>
            </div>
        </div>
    </div>

    {{-- ── Stats ── --}}
    <div class="stats-row anim anim-1">
        <div class="stat-card">
            <div class="stat-num">{{ $totalStudents }}</div>
            <div class="stat-label">Total students</div>
            <div class="stat-bar"><div class="stat-bar-fill" style="width:100%;background:#D8D5CC;"></div></div>
        </div>
        <div class="stat-card">
            <div class="stat-num">{{ $presentCount }}</div>
            <div class="stat-label">Present</div>
            <div class="stat-bar"><div class="stat-bar-fill" style="width:{{ $presentPct }}%;background:#1A7A42;"></div></div>
        </div>
        <div class="stat-card">
            <div class="stat-num">{{ $absentCount }}</div>
            <div class="stat-label">Absent</div>
            <div class="stat-bar"><div class="stat-bar-fill" style="width:{{ $totalStudents > 0 ? round($absentCount/$totalStudents*100) : 0 }}%;background:#A0203A;"></div></div>
        </div>
        <div class="stat-card">
            <div class="stat-num">{{ $presentPct }}%</div>
            <div class="stat-label">Attendance rate</div>
            <div class="stat-bar"><div class="stat-bar-fill" style="width:{{ $presentPct }}%;background:#1A1A2E;"></div></div>
        </div>
        @if($unmarkedCount > 0)
        <div class="stat-card">
            <div class="stat-num">{{ $unmarkedCount }}</div>
            <div class="stat-label">Not yet marked</div>
            <div class="stat-bar"><div class="stat-bar-fill" style="width:{{ round($unmarkedCount/$totalStudents*100) }}%;background:#9A9690;"></div></div>
        </div>
        @endif
    </div>

    {{-- ── Controls ── --}}
    <div class="controls-card anim anim-2">
        <div class="search-wrap">
            <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="text" id="searchInput" class="search-input" placeholder="Search student by name…">
        </div>
        <div class="bulk-btns">
            <button type="button" class="bulk-btn bulk-btn-present" onclick="setAll('present')">
                <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                Mark all present
            </button>
            <button type="button" class="bulk-btn bulk-btn-absent" onclick="setAll('absent')">
                <svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                Mark all absent
            </button>
        </div>
    </div>

    {{-- ── Table ── --}}
    <div class="table-card anim anim-3">
        <form action="{{ route('teacher.attendance.store') }}" method="POST">
            @csrf
            <input type="hidden" name="course_id" value="{{ $course->id }}">

            <table id="studentTable">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Last recorded</th>
                        <th>History</th>
                        <th>Mark today</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $i => $student)
                        @php
                            $record      = $attendance[$student->id] ?? null;
                            $history     = $attendanceHistory[$student->id] ?? collect();
                            $avClass     = $avatarColors[$i % 5];
                            $initStr     = $initials($student->name);
                            $histPresent = $history->where('status','present')->count();
                            $histTotal   = $history->count();
                            $histPct     = $histTotal > 0 ? round($histPresent/$histTotal*100) : 0;
                        @endphp

                        {{-- Main row --}}
                        <tr class="student-row" data-name="{{ strtolower($student->name) }}">

                            {{-- Student --}}
                            <td>
                                <div class="student-cell">
                                    <div class="student-avatar {{ $avClass }}">{{ $initStr }}</div>
                                    <div>
                                        <div class="student-name-main">{{ $student->name }}</div>
                                        <div class="student-id-sub">#{{ str_pad($student->id, 4, '0', STR_PAD_LEFT) }}</div>
                                    </div>
                                </div>
                            </td>

                            {{-- Last recorded status --}}
                            <td>
                                @if($record)
                                    <span class="status-badge {{ $record->status == 'present' ? 'badge-present' : 'badge-absent' }}">
                                        <span class="dot"></span>
                                        {{ ucfirst($record->status) }}
                                    </span>
                                @else
                                    <span class="status-badge badge-unmarked">Not marked</span>
                                @endif
                            </td>

                            {{-- History toggle --}}
                          <td>
    @php
        $count = $student->attendance->count();
    @endphp

    <button type="button"
            class="detail-toggle"
            onclick="toggleDetail(this, 'detail-{{ $student->id }}')"
            aria-expanded="false">
        <svg viewBox="0 0 24 24">
            <polyline points="6 9 12 15 18 9"/>
        </svg>

        {{ $count > 0 ? $count.' sessions' : 'No history' }}
    </button>
</td>

                            {{-- Mark today --}}
                            <td>
                                <input type="hidden"
                                       name="attendance[{{ $student->id }}][user_id]"
                                       value="{{ $student->id }}">

                                <select name="attendance[{{ $student->id }}][status]"
                                        class="status-select"
                                        onchange="highlightRow(this)">
                                    <option value="present" {{ $record && $record->status=='present' ? 'selected' : '' }}>Present</option>
                                    <option value="absent"  {{ $record && $record->status=='absent'  ? 'selected' : '' }}>Absent</option>
                                </select>
                            </td>
                        </tr>

                        {{-- Detail / history row --}}
                       <tr class="detail-row" id="detail-{{ $student->id }}">
    <td colspan="4" class="detail-cell">
        <div class="detail-heading">Attendance history</div>

    @php
    $history = $student->attendance ?? collect(); // fallback safe
    $histTotal = $history->count();
    $histPresent = $history->where('status', 'present')->count();
    $histPct = $histTotal > 0 ? round(($histPresent / $histTotal) * 100) : 0;
@endphp

     @if($history->isNotEmpty())
            <div class="history-summary">
                <div class="mini-bar">
                    <div class="mini-bar-fill" style="width:{{ $histPct }}%;"></div>
                </div>
                <span class="mini-bar-label">
                    {{ $histPresent }}/{{ $histTotal }} present ({{ $histPct }}%)
                </span>
            </div>

            <div class="history-list">
                @foreach($history->sortByDesc('date') as $h)
                    <span class="history-chip {{ $h->status=='present' ? 'chip-p' : 'chip-a' }}">
                        <span class="chip-dot"></span>
                        {{ \Carbon\Carbon::parse($h->date)->format('d M') }}
                        ·
                        {{ ucfirst($h->status) }}
                    </span>
                @endforeach
            </div>
        @else
            <p class="history-empty">
                No previous attendance records found for this student.
            </p>
        @endif
    </td>
</tr>

                    @empty
                        <tr>
                            <td colspan="4" style="text-align:center;padding:3rem 1rem;color:#A9A69D;font-size:14px;">
                                No students enrolled in this course.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="no-results" id="noResults">No students match your search.</div>

            <div class="form-footer">
                <span class="footer-note">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    Changes will overwrite today's existing records.
                </span>
                <button type="submit" class="save-btn">
                    <svg viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                    Save attendance
                </button>
            </div>
        </form>
    </div>

</div>

<script>
/* Search */
document.getElementById('searchInput').addEventListener('keyup', function () {
    const val  = this.value.toLowerCase().trim();
    const rows = document.querySelectorAll('.student-row');
    let   vis  = 0;

    rows.forEach(row => {
        const name   = row.dataset.name;
        const show   = name.includes(val);
        const detId  = row.nextElementSibling?.id;

        row.style.display = show ? '' : 'none';
        if (detId) {
            const det = document.getElementById(detId);
            if (det && !show) { det.classList.remove('visible'); }
        }
        if (show) vis++;
    });

    document.getElementById('noResults').style.display = vis === 0 ? 'block' : 'none';
});

/* Mark all */
function setAll(status) {
    document.querySelectorAll('.status-select').forEach(sel => {
        sel.value = status;
        highlightRow(sel);
    });
}

/* Row highlight on change */
function highlightRow(sel) {
    const row = sel.closest('tr');
    row.style.transition = 'background 0.3s';
    row.style.background = sel.value === 'present' ? '#F0FBF4' : '#FEF3F3';
    setTimeout(() => { row.style.background = ''; }, 800);
}

/* Detail toggle */
function toggleDetail(btn, detailId) {
    const detRow = document.getElementById(detailId);
    const open   = detRow.classList.toggle('visible');
    btn.classList.toggle('open', open);
    btn.setAttribute('aria-expanded', open);
}
</script>

@endsection