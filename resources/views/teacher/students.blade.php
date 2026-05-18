@extends('teacher.layout')
@section('content')

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

.grades-page {
    font-family: 'DM Sans', sans-serif;
    padding: 2.5rem 2rem;
    min-height: 100vh;
    background: #F7F6F2;
}

@keyframes fadeUp {
    from { opacity: 0; transform: translateY(12px); }
    to   { opacity: 1; transform: translateY(0); }
}
.anim   { animation: fadeUp 0.4s ease both; }
.anim-1 { animation-delay: 0.05s; }
.anim-2 { animation-delay: 0.10s; }
.anim-3 { animation-delay: 0.15s; }

/* ── Header ── */
.page-header {
    display: flex; align-items: flex-start;
    justify-content: space-between; flex-wrap: wrap;
    gap: 1rem; margin-bottom: 1.75rem;
}
.page-header-left { display: flex; align-items: center; gap: 14px; }
.page-icon {
    width: 46px; height: 46px; background: #1A1A2E; border-radius: 12px;
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.page-icon svg { width: 22px; height: 22px; stroke: #E8E4D8; fill: none; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }

.breadcrumb { display: flex; align-items: center; gap: 6px; font-size: 12px; color: #9A9690; margin-bottom: 5px; }
.breadcrumb a { color: #9A9690; text-decoration: none; }
.breadcrumb a:hover { color: #1A1A2E; }

.page-title { font-size: 21px; font-weight: 600; color: #1A1A2E; letter-spacing: -0.02em; }
.page-meta  { display: flex; align-items: center; gap: 10px; margin-top: 4px; flex-wrap: wrap; }
.meta-chip  {
    display: inline-flex; align-items: center; gap: 5px;
    font-size: 12px; font-weight: 500; padding: 3px 9px;
    border-radius: 6px; background: #F0EDE5;
    color: #4A4740; border: 1px solid #E0DDD5;
}
.meta-chip svg { width: 11px; height: 11px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

/* ── Stats Row ── */
.stats-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
    gap: 12px; margin-bottom: 1.5rem;
}
.stat-card {
    background: #fff; border: 1px solid #E6E3DA;
    border-radius: 12px; padding: 14px 16px;
}
.stat-num   { font-size: 24px; font-weight: 600; color: #1A1A2E; font-family: 'DM Mono', monospace; }
.stat-label { font-size: 11px; color: #7A7870; text-transform: uppercase; letter-spacing: 0.07em; margin-top: 3px; }
.stat-bar   { height: 3px; border-radius: 99px; margin-top: 10px; background: #F0EDE5; overflow: hidden; }
.stat-bar-fill { height: 100%; border-radius: 99px; }

/* ── Alert ── */
.alert-success {
    display: flex; align-items: center; gap: 10px;
    background: #E8F7EE; color: #1A7A42;
    border: 1px solid #B8E8C8; border-radius: 10px;
    padding: 12px 16px; font-size: 13.5px; font-weight: 500;
    margin-bottom: 1.25rem;
}
.alert-success svg { width: 16px; height: 16px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; flex-shrink: 0; }

/* ── Search bar ── */
.controls-card {
    background: #fff; border: 1px solid #E6E3DA; border-radius: 16px;
    padding: 14px 18px; margin-bottom: 1.5rem;
    display: flex; align-items: center; gap: 12px; flex-wrap: wrap;
}
.search-wrap { position: relative; flex: 1; min-width: 200px; max-width: 320px; }
.search-wrap svg { position: absolute; left: 11px; top: 50%; transform: translateY(-50%); width: 14px; height: 14px; stroke: #9A9690; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; pointer-events: none; }
.search-input {
    width: 100%; padding: 8px 12px 8px 34px;
    border: 1px solid #E6E3DA; border-radius: 8px;
    font-size: 13.5px; font-family: 'DM Sans', sans-serif;
    background: #F7F6F2; color: #1A1A2E; outline: none;
    transition: border-color 0.15s, background 0.15s;
}
.search-input:focus { border-color: #1A1A2E; background: #fff; }
.search-input::placeholder { color: #A9A69D; }
.controls-note { font-size: 12.5px; color: #7A7870; margin-left: auto; }

/* ── Table Card ── */
.table-card {
    background: #fff; border: 1px solid #E6E3DA; border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(0,0,0,0.04), 0 4px 16px rgba(0,0,0,0.04);
}
table { width: 100%; border-collapse: collapse; }
thead tr { background: #F7F6F2; border-bottom: 1px solid #E6E3DA; }
th {
    padding: 11px 16px; font-size: 10.5px; font-weight: 600;
    color: #7A7870; text-transform: uppercase; letter-spacing: 0.08em;
    text-align: left; white-space: nowrap;
}
tbody tr { border-bottom: 1px solid #F0EDE5; transition: background 0.15s; }
tbody tr:last-child { border-bottom: none; }
tbody tr:hover { background: #FAFAF7; }
td { padding: 13px 16px; vertical-align: middle; }

/* Stagger tbody rows */
tbody tr { animation: fadeUp 0.35s ease both; }
tbody tr:nth-child(odd)  { animation-delay: calc(var(--i, 0) * 0.04s); }

/* ── Avatar ── */
.student-cell { display: flex; align-items: center; gap: 12px; }
.avatar-wrap  { position: relative; flex-shrink: 0; }
.avatar-img   { width: 38px; height: 38px; border-radius: 10px; object-fit: cover; border: 1.5px solid #E6E3DA; display: block; }
.avatar-init  {
    width: 38px; height: 38px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 13px; font-weight: 600; font-family: 'DM Mono', monospace;
    flex-shrink: 0;
}
.av-0 { background: #EBF1FF; color: #2B52CC; }
.av-1 { background: #E8F7EE; color: #1A7A42; }
.av-2 { background: #FEF3E2; color: #9A5A00; }
.av-3 { background: #FEEBEF; color: #A0203A; }
.av-4 { background: #E5F5F4; color: #0E7372; }

.student-name-main { font-size: 14px; font-weight: 500; color: #1A1A2E; }
.student-badge-id  { font-size: 11px; color: #A9A69D; font-family: 'DM Mono', monospace; margin-top: 1px; }

/* ── Current score badge ── */
.score-badge {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 4px 10px; border-radius: 99px; font-size: 12px; font-weight: 600;
    font-family: 'DM Mono', monospace; border: 1px solid;
}
.badge-pass    { background: #E8F7EE; color: #1A7A42; border-color: #B8E8C8; }
.badge-fail    { background: #FEEBEF; color: #A0203A; border-color: #F5BAC5; }
.badge-none    { background: #F7F6F2; color: #9A9690; border-color: #E0DDD5; font-style: italic; font-weight: 400; }
.badge-credit  { background: #EBF1FF; color: #2B52CC; border-color: #BFD0F8; }
.badge-dist    { background: #FEF3E2; color: #9A5A00; border-color: #F8D99B; }

/* ── Score input ── */
.score-input-wrap { position: relative; width: 90px; }
.score-input {
    width: 100%; padding: 8px 28px 8px 10px;
    border: 1px solid #E6E3DA; border-radius: 8px;
    font-size: 14px; font-weight: 500; font-family: 'DM Mono', monospace;
    color: #1A1A2E; background: #F7F6F2; outline: none;
    text-align: center; transition: border-color 0.15s, background 0.15s;
}
.score-input:focus { border-color: #1A1A2E; background: #fff; }
.score-unit {
    position: absolute; right: 9px; top: 50%; transform: translateY(-50%);
    font-size: 11px; color: #9A9690; pointer-events: none;
}

/* ── Grade letter auto-display ── */
.grade-letter {
    display: inline-flex; align-items: center; justify-content: center;
    width: 28px; height: 28px; border-radius: 7px;
    font-size: 13px; font-weight: 600; font-family: 'DM Mono', monospace;
    border: 1px solid #E6E3DA; color: #4A4740; background: #F0EDE5;
    transition: all 0.2s;
}

/* ── Remarks input ── */
.remarks-input {
    width: 100%; padding: 8px 12px;
    border: 1px solid #E6E3DA; border-radius: 8px;
    font-size: 13px; font-family: 'DM Sans', sans-serif;
    color: #1A1A2E; background: #F7F6F2; outline: none;
    transition: border-color 0.15s, background 0.15s;
}
.remarks-input:focus { border-color: #1A1A2E; background: #fff; }
.remarks-input::placeholder { color: #C0BDB5; }

/* ── Form footer ── */
.form-footer {
    padding: 16px 20px;
    border-top: 1px solid #F0EDE5;
    display: flex; align-items: center; justify-content: space-between;
    flex-wrap: wrap; gap: 12px; background: #FAFAF7;
}
.footer-note { font-size: 12.5px; color: #7A7870; display: flex; align-items: center; gap: 6px; }
.footer-note svg { width: 13px; height: 13px; stroke: #7A7870; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
.footer-actions { display: flex; align-items: center; gap: 10px; }

.btn-back {
    display: inline-flex; align-items: center; gap: 6px;
    font-size: 13px; font-weight: 500; padding: 9px 16px;
    border-radius: 9px; border: 1px solid #D8D5CC;
    background: #fff; color: #4A4740;
    text-decoration: none; cursor: pointer; transition: all 0.15s;
    font-family: 'DM Sans', sans-serif;
}
.btn-back svg { width: 14px; height: 14px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
.btn-back:hover { background: #F7F6F2; border-color: #B8B5AC; }

.btn-save {
    display: inline-flex; align-items: center; gap: 8px;
    background: #1A1A2E; color: #E8E4D8; border: none;
    padding: 10px 22px; border-radius: 10px; font-size: 14px;
    font-weight: 500; cursor: pointer; font-family: 'DM Sans', sans-serif;
    transition: background 0.15s, transform 0.1s;
}
.btn-save:hover  { background: #2D2D47; }
.btn-save:active { transform: scale(0.98); }
.btn-save svg { width: 15px; height: 15px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

/* ── No results ── */
.no-results {
    text-align: center; padding: 2.5rem 1rem;
    color: #A9A69D; font-size: 14px; display: none;
}
.empty-row td { text-align: center; padding: 3rem 1rem; color: #A9A69D; font-size: 14px; }

@media (max-width: 768px) {
    .grades-page { padding: 1.25rem 1rem; }
    th:nth-child(1), td:nth-child(1),
    th:nth-child(4), td:nth-child(4) { display: none; }
}
</style>

@php
    $avatarColors  = ['av-0','av-1','av-2','av-3','av-4'];
    $initials      = fn(string $n) =>
        implode('', array_map(fn($w) => strtoupper(substr($w,0,1)),
                              array_slice(explode(' ', $n), 0, 2)));

    $totalStudents = $students->count();

    /* Pre-compute grades for stats */
    $gradedCount   = 0; $passCount = 0; $totalScore = 0;
    $gradeData     = [];
    foreach ($students as $student) {
        $ex = $student->grades()
              ->where('subject_name', $course->course_name)
              ->first();
        $gradeData[$student->id] = $ex;
        if ($ex) {
            $gradedCount++;
            $totalScore += $ex->score;
            if ($ex->score >= 50) $passCount++;
        }
    }
    $avgScore   = $gradedCount > 0 ? round($totalScore / $gradedCount, 1) : null;
    $passRate   = $gradedCount > 0 ? round($passCount / $gradedCount * 100) : 0;
    $gradedPct  = $totalStudents > 0 ? round($gradedCount / $totalStudents * 100) : 0;
@endphp

<div class="grades-page">

    {{-- ── Header ── --}}
    <div class="page-header anim">
        <div class="page-header-left">
            <div class="page-icon">
                <svg viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            </div>
            <div>
                <div class="breadcrumb">
                    <a href="{{ route('teacher.dashboard') }}">Dashboard</a>
                    <span>›</span>
                    <a href="{{ route('teacher.courses') }}">My Courses</a>
                    <span>›</span>
                    <span>Grade Entry</span>
                </div>
                <div class="page-title">Grade Entry</div>
                <div class="page-meta">
                    <span class="meta-chip">
                        <svg viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                        {{ $course->course_name }}
                    </span>
                    <span class="meta-chip">
                        <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                        {{ $course->department->dept_name ?? 'N/A' }}
                    </span>
                    <span class="meta-chip">Level {{ $course->level }}</span>
                    <span class="meta-chip">Batch {{ $course->batch }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Success Alert ── --}}
    @if(session('success'))
        <div class="alert-success anim">
            <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- ── Stats ── --}}
    <div class="stats-row anim anim-1">
        <div class="stat-card">
            <div class="stat-num">{{ $totalStudents }}</div>
            <div class="stat-label">Total students</div>
            <div class="stat-bar"><div class="stat-bar-fill" style="width:100%;background:#D8D5CC;"></div></div>
        </div>
        <div class="stat-card">
            <div class="stat-num">{{ $gradedCount }}</div>
            <div class="stat-label">Graded</div>
            <div class="stat-bar"><div class="stat-bar-fill" style="width:{{ $gradedPct }}%;background:#1A1A2E;"></div></div>
        </div>
        <div class="stat-card">
            <div class="stat-num">{{ $passCount }}</div>
            <div class="stat-label">Passing</div>
            <div class="stat-bar"><div class="stat-bar-fill" style="width:{{ $passRate }}%;background:#1A7A42;"></div></div>
        </div>
        <div class="stat-card">
            <div class="stat-num">{{ $avgScore !== null ? $avgScore.'%' : '—' }}</div>
            <div class="stat-label">Class average</div>
            <div class="stat-bar"><div class="stat-bar-fill" style="width:{{ $avgScore ?? 0 }}%;background:#2B52CC;"></div></div>
        </div>
        <div class="stat-card">
            <div class="stat-num">{{ $passRate }}%</div>
            <div class="stat-label">Pass rate</div>
            <div class="stat-bar"><div class="stat-bar-fill" style="width:{{ $passRate }}%;background:#9A5A00;"></div></div>
        </div>
    </div>

    {{-- ── Search ── --}}
    <div class="controls-card anim anim-2">
        <div class="search-wrap">
            <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="text" id="searchInput" class="search-input" placeholder="Search student by name or badge ID…">
        </div>
        <span class="controls-note">Score 0–100 · Pass threshold: 50</span>
    </div>

    {{-- ── Table ── --}}
    <div class="table-card anim anim-3">
        <form action="{{ route('teacher.grades.store') }}" method="POST">
            @csrf
            <input type="hidden" name="course_name"    value="{{ $course->course_name }}">
            <input type="hidden" name="department_id"  value="{{ $course->department_id }}">
            <input type="hidden" name="course_id"      value="{{ $course->id }}">

            <table id="gradeTable">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Badge ID</th>
                        <th>Current grade</th>
                        <th>Letter</th>
                        <th>New score</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $i => $student)
                        @php
                            $existing = $gradeData[$student->id] ?? null;
                            $avClass  = $avatarColors[$i % 5];
                            $initStr  = $initials($student->name);
                        @endphp

                        <tr class="student-row"
                            data-search="{{ strtolower($student->name) }} {{ strtolower($student->badge_id) }}">

                            {{-- Student --}}
                            <td>
                                <div class="student-cell">
                                    @if($student->photo)
                                        <img class="avatar-img"
                                             src="{{ asset('storage/'.$student->photo) }}"
                                             alt="{{ $student->name }}">
                                    @else
                                        <div class="avatar-init {{ $avClass }}">{{ $initStr }}</div>
                                    @endif
                                    <div>
                                        <div class="student-name-main">{{ $student->name }}</div>
                                    </div>
                                </div>
                            </td>

                            {{-- Badge ID --}}
                            <td>
                                <span style="font-family:'DM Mono',monospace;font-size:13px;color:#5C5A55;">
                                    {{ $student->badge_id }}
                                </span>
                            </td>

                            {{-- Current grade badge --}}
                            <td>
                                @if($existing)
                                    @php
                                        $s = $existing->score;
                                        $bc = $s >= 80 ? 'badge-dist' : ($s >= 65 ? 'badge-credit' : ($s >= 50 ? 'badge-pass' : 'badge-fail'));
                                    @endphp
                                    <span class="score-badge {{ $bc }}">{{ $s }}%</span>
                                @else
                                    <span class="score-badge badge-none">Not graded</span>
                                @endif
                            </td>

                            {{-- Letter grade --}}
                            <td>
                                <span class="grade-letter" id="letter-{{ $student->id }}">
                                    @if($existing)
                                        @php $s = $existing->score; @endphp
                                        {{ $s >= 90 ? 'A+' : ($s >= 80 ? 'A' : ($s >= 70 ? 'B+' : ($s >= 65 ? 'B' : ($s >= 60 ? 'C+' : ($s >= 50 ? 'C' : ($s >= 40 ? 'D' : 'F')))))) }}
                                    @else
                                        —
                                    @endif
                                </span>
                            </td>

                            {{-- Score input --}}
                            <td>
                                <input type="hidden"
                                       name="grades[{{ $student->id }}][user_id]"
                                       value="{{ $student->id }}">

                                <div class="score-input-wrap">
                                    <input class="score-input"
                                           type="number" min="0" max="100"
                                           name="grades[{{ $student->id }}][score]"
                                           value="{{ $existing->score ?? '' }}"
                                           placeholder="—"
                                           data-student="{{ $student->id }}"
                                           onchange="updateLetter(this)"
                                           oninput="updateLetter(this)">
                                    <span class="score-unit">%</span>
                                </div>
                            </td>

                            {{-- Remarks --}}
                            <td>
                                <input class="remarks-input"
                                       type="text"
                                       name="grades[{{ $student->id }}][remarks]"
                                       value="{{ $existing->remarks ?? '' }}"
                                       placeholder="e.g. Excellent, Needs improvement…">
                            </td>
                        </tr>

                    @empty
                        <tr class="empty-row">
                            <td colspan="6">No students enrolled in this course.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div id="noResults" class="no-results">No students match your search.</div>

            <div class="form-footer">
                <span class="footer-note">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    Saving will overwrite existing grades for this course.
                </span>
                <div class="footer-actions">
                    <a href="{{ route('teacher.dashboard') }}" class="btn-back">
                        <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
                        Back
                    </a>
                    @if($students->count() > 0)
                        <button type="submit" class="btn-save">
                            <svg viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                            Save grades
                        </button>
                    @endif
                </div>
            </div>
        </form>
    </div>

</div>

<script>
/* ── Letter grade from score ── */
function letterFromScore(s) {
    if (s === '' || s === null || isNaN(s)) return '—';
    s = parseInt(s);
    if (s >= 90) return 'A+';
    if (s >= 80) return 'A';
    if (s >= 70) return 'B+';
    if (s >= 65) return 'B';
    if (s >= 60) return 'C+';
    if (s >= 50) return 'C';
    if (s >= 40) return 'D';
    return 'F';
}

function gradeColor(s) {
    if (s === '' || isNaN(s)) return { bg: '#F0EDE5', color: '#4A4740', border: '#E0DDD5' };
    s = parseInt(s);
    if (s >= 80) return { bg: '#FEF3E2', color: '#9A5A00', border: '#F8D99B' };
    if (s >= 65) return { bg: '#EBF1FF', color: '#2B52CC', border: '#BFD0F8' };
    if (s >= 50) return { bg: '#E8F7EE', color: '#1A7A42', border: '#B8E8C8' };
    return { bg: '#FEEBEF', color: '#A0203A', border: '#F5BAC5' };
}

function updateLetter(input) {
    const sid  = input.dataset.student;
    const el   = document.getElementById('letter-' + sid);
    if (!el) return;
    const val  = input.value;
    el.textContent = letterFromScore(val);
    const c = gradeColor(val);
    el.style.background   = c.bg;
    el.style.color        = c.color;
    el.style.borderColor  = c.border;
}

/* ── Search ── */
document.getElementById('searchInput').addEventListener('keyup', function () {
    const val  = this.value.toLowerCase().trim();
    const rows = document.querySelectorAll('.student-row');
    let vis = 0;
    rows.forEach(row => {
        const match = row.dataset.search.includes(val);
        row.style.display = match ? '' : 'none';
        if (match) vis++;
    });
    document.getElementById('noResults').style.display = vis === 0 ? 'block' : 'none';
});

/* ── Init letters on load ── */
document.querySelectorAll('.score-input').forEach(input => {
    if (input.value !== '') updateLetter(input);
});
</script>

@endsection