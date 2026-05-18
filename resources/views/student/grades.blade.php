@extends('student.layout')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

.grades-page {
    font-family: 'DM Sans', sans-serif;
    max-width: 960px;
}

@keyframes fadeUp {
    from { opacity: 0; transform: translateY(12px); }
    to   { opacity: 1; transform: translateY(0); }
}
.anim   { animation: fadeUp 0.4s ease both; }
.anim-1 { animation-delay: 0.05s; }
.anim-2 { animation-delay: 0.11s; }
.anim-3 { animation-delay: 0.17s; }

/* ── Page header ── */
.page-header { margin-bottom: 1.75rem; }
.page-header-inner { display: flex; align-items: center; gap: 13px; }
.page-icon {
    width: 44px; height: 44px; background: #1A1A2E; border-radius: 12px;
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.page-icon svg { width: 20px; height: 20px; stroke: #E8E4D8; fill: none; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
.page-title    { font-size: 21px; font-weight: 600; color: #1A1A2E; letter-spacing: -0.02em; }
.page-subtitle { font-size: 13px; color: #7A7870; margin-top: 2px; }

/* ── Summary stats ── */
.stats-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
    gap: 12px; margin-bottom: 1.5rem;
}
.stat-card {
    background: #fff; border: 1px solid #E6E3DA; border-radius: 13px;
    padding: 15px 17px; position: relative; overflow: hidden;
}
.stat-card::before {
    content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px;
}
.sc-navy::before  { background: #1A1A2E; }
.sc-green::before { background: #1A7A42; }
.sc-blue::before  { background: #2B52CC; }
.sc-amber::before { background: #9A5A00; }
.stat-num   { font-size: 26px; font-weight: 600; color: #1A1A2E; font-family: 'DM Mono', monospace; }
.stat-label { font-size: 11px; color: #7A7870; text-transform: uppercase; letter-spacing: 0.07em; margin-top: 4px; }

/* ── Table card ── */
.table-card {
    background: #fff; border: 1px solid #E6E3DA; border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(0,0,0,0.04), 0 4px 16px rgba(0,0,0,0.04);
}
table { width: 100%; border-collapse: collapse; }
thead tr { background: #F7F6F2; border-bottom: 1px solid #E6E3DA; }
th {
    padding: 11px 18px; font-size: 10.5px; font-weight: 600;
    color: #7A7870; text-transform: uppercase; letter-spacing: 0.08em; text-align: left;
}
tbody tr { border-bottom: 1px solid #F0EDE5; transition: background 0.15s; }
tbody tr:last-child { border-bottom: none; }
tbody tr:hover { background: #FAFAF7; }
td { padding: 14px 18px; vertical-align: middle; }

/* stagger rows */
tbody tr { animation: fadeUp 0.35s ease both; }
tbody tr:nth-child(1) { animation-delay: 0.10s; }
tbody tr:nth-child(2) { animation-delay: 0.15s; }
tbody tr:nth-child(3) { animation-delay: 0.20s; }
tbody tr:nth-child(4) { animation-delay: 0.25s; }
tbody tr:nth-child(n+5) { animation-delay: 0.28s; }

/* ── Course cell ── */
.course-cell { display: flex; align-items: center; gap: 11px; }
.course-dot  {
    width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0;
}
.course-name { font-size: 14px; font-weight: 500; color: #1A1A2E; }

/* dot colors cycling */
.cd-0 { background: #2B52CC; } .cd-1 { background: #1A7A42; }
.cd-2 { background: #9A5A00; } .cd-3 { background: #A0203A; }
.cd-4 { background: #0E7372; } .cd-5 { background: #6D28D9; }

/* ── Score ── */
.score-val { font-size: 14px; font-weight: 600; color: #1A1A2E; font-family: 'DM Mono', monospace; }
.score-na  { font-size: 13px; color: #C0BDB5; font-style: italic; }

/* ── Progress bar ── */
.pct-wrap { display: flex; align-items: center; gap: 10px; }
.pct-bar  { flex: 1; max-width: 100px; height: 5px; border-radius: 99px; background: #F0EDE5; overflow: hidden; }
.pct-fill { height: 100%; border-radius: 99px; }
.pct-label { font-size: 12.5px; font-weight: 600; font-family: 'DM Mono', monospace; min-width: 38px; }

.pf-dist  { background: #2B52CC; } .pl-dist  { color: #2B52CC; }
.pf-pass  { background: #1A7A42; } .pl-pass  { color: #1A7A42; }
.pf-avg   { background: #9A5A00; } .pl-avg   { color: #9A5A00; }
.pf-fail  { background: #A0203A; } .pl-fail  { color: #A0203A; }
.pf-none  { background: #D8D5CC; } .pl-none  { color: #A9A69D; }

/* ── Letter grade badge ── */
.grade-badge {
    display: inline-flex; align-items: center; justify-content: center;
    width: 36px; height: 36px; border-radius: 9px;
    font-size: 15px; font-weight: 700; font-family: 'DM Mono', monospace;
    border: 1px solid;
}
.gb-A  { background: #EBF1FF; color: #2B52CC; border-color: #BFD0F8; }
.gb-B  { background: #E8F7EE; color: #1A7A42; border-color: #B8E8C8; }
.gb-C  { background: #FEF3E2; color: #9A5A00; border-color: #F8D99B; }
.gb-D  { background: #FEF3E2; color: #C07A00; border-color: #F8D99B; }
.gb-F  { background: #FEEBEF; color: #A0203A; border-color: #F5BAC5; }
.gb-na { background: #F0EDE5; color: #A9A69D; border-color: #E0DDD5; font-size: 12px; font-style: italic; font-weight: 400; }

/* ── Remarks badge ── */
.remark-badge {
    display: inline-flex; align-items: center; gap: 5px;
    font-size: 12px; font-weight: 500; padding: 4px 10px;
    border-radius: 99px; border: 1px solid;
}
.rb-dot { width: 5px; height: 5px; border-radius: 50%; flex-shrink: 0; }
.rr-dist { background: #EBF1FF; color: #2B52CC; border-color: #BFD0F8; }
.rr-dist .rb-dot { background: #2B52CC; }
.rr-pass { background: #E8F7EE; color: #1A7A42; border-color: #B8E8C8; }
.rr-pass .rb-dot { background: #1A7A42; }
.rr-avg  { background: #FEF3E2; color: #9A5A00; border-color: #F8D99B; }
.rr-avg .rb-dot  { background: #9A5A00; }
.rr-fail { background: #FEEBEF; color: #A0203A; border-color: #F5BAC5; }
.rr-fail .rb-dot { background: #A0203A; }
.rr-na   { background: #F7F6F2; color: #9A9690; border-color: #E0DDD5; font-style: italic; }

/* ── Empty state ── */
.empty-cell { text-align: center; padding: 3.5rem 1rem; }
.empty-icon {
    width: 48px; height: 48px; border-radius: 13px;
    background: #F0EDE5; display: flex; align-items: center;
    justify-content: center; margin: 0 auto 12px;
}
.empty-icon svg { width: 22px; height: 22px; stroke: #7A7870; fill: none; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
.empty-title { font-size: 15px; font-weight: 500; color: #1A1A2E; }
.empty-sub   { font-size: 13px; color: #A9A69D; margin-top: 4px; }

/* ── Print / PDF styles ── */
@media print {
    @page { margin: 18mm 14mm; size: A4; }

    body, html { background: #fff !important; }

    /* hide layout chrome */
    .no-print { display: none !important; }

    /* reset page wrapper */
    .grades-page { max-width: 100% !important; }

    /* kill animations */
    .anim, .anim-1, .anim-2, .anim-3 { animation: none !important; opacity: 1 !important; transform: none !important; }

    /* stat cards inline */
    .stats-row { display: flex !important; gap: 8px !important; margin-bottom: 12px !important; }
    .stat-card { flex: 1; border-radius: 6px !important; padding: 10px 12px !important; border: 1px solid #ccc !important; }
    .stat-card::before { -webkit-print-color-adjust: exact; print-color-adjust: exact; }

    /* table */
    .table-card { box-shadow: none !important; border: 1px solid #ccc !important; border-radius: 6px !important; }
    table { font-size: 12px !important; }
    th, td { padding: 9px 12px !important; }
    thead tr { -webkit-print-color-adjust: exact; print-color-adjust: exact; }

    /* force colours */
    .pct-fill, .grade-badge, .remark-badge, .course-dot {
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    /* PDF header block */
    .pdf-header { display: block !important; }
}

.pdf-header {
    display: none;
    border-bottom: 2px solid #1A1A2E;
    padding-bottom: 12px;
    margin-bottom: 16px;
}
.pdf-header-top { display: flex; justify-content: space-between; align-items: flex-end; }
.pdf-school   { font-size: 18px; font-weight: 700; color: #1A1A2E; letter-spacing: -0.02em; }
.pdf-doc-type { font-size: 11px; color: #7A7870; text-transform: uppercase; letter-spacing: 0.08em; margin-top: 2px; }
.pdf-meta     { text-align: right; font-size: 11px; color: #4A4740; line-height: 1.6; font-family: 'DM Mono', monospace; }


/* ── Export button ── */
.export-btn {
    display: inline-flex; align-items: center; gap: 8px;
    background: #1A1A2E; color: #E8E4D8; border: none;
    padding: 10px 18px; border-radius: 10px; font-size: 13.5px;
    font-weight: 500; cursor: pointer; font-family: 'DM Sans', sans-serif;
    transition: background 0.15s, transform 0.1s;
    flex-shrink: 0;
}
.export-btn:hover  { background: #2D2D47; }
.export-btn:active { transform: scale(0.97); }
.export-btn svg { width: 15px; height: 15px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

</style>

@php
    /* ── Pre-compute all grade data ── */
    $gradeRows   = [];
    $totalScore  = 0;
    $gradedCount = 0;
    $passCount   = 0;
    $distCount   = 0;

    $dotColors = ['cd-0','cd-1','cd-2','cd-3','cd-4','cd-5'];

    foreach ($myCourses as $i => $course) {
        $grade  = auth()->user()->grades()->where('subject_name', $course->course_name)->first();
        $score  = $grade->score ?? null;
        $pct    = $score ?? 0;

        if ($score !== null) {
            $gradedCount++;
            $totalScore += $pct;
            if ($pct >= 50) $passCount++;
            if ($pct >= 75) $distCount++;
        }

        /* Letter */
        if ($score === null)   { $letter = null; }
        elseif ($pct >= 90)    { $letter = 'A+'; }
        elseif ($pct >= 80)    { $letter = 'A';  }
        elseif ($pct >= 75)    { $letter = 'B+'; }
        elseif ($pct >= 65)    { $letter = 'B';  }
        elseif ($pct >= 60)    { $letter = 'C+'; }
        elseif ($pct >= 50)    { $letter = 'C';  }
        elseif ($pct >= 40)    { $letter = 'D';  }
        else                   { $letter = 'F';  }

        /* Remarks */
        $remarks = $grade->remarks ?? ($score !== null ? ($pct >= 50 ? 'Pass' : 'Fail') : null);

        /* CSS classes */
        if ($score === null)   { $pf = 'pf-none'; $pl = 'pl-none'; $gb = 'gb-na'; $rr = 'rr-na'; }
        elseif ($pct >= 75)    { $pf = 'pf-dist'; $pl = 'pl-dist'; $gb = 'gb-A';  $rr = 'rr-dist'; }
        elseif ($pct >= 50)    { $pf = 'pf-pass'; $pl = 'pl-pass'; $gb = 'gb-B';  $rr = 'rr-pass'; }
        elseif ($pct >= 40)    { $pf = 'pf-avg';  $pl = 'pl-avg';  $gb = 'gb-D';  $rr = 'rr-avg'; }
        else                   { $pf = 'pf-fail'; $pl = 'pl-fail'; $gb = 'gb-F';  $rr = 'rr-fail'; }

        /* Letter badge class override */
        if ($letter === 'F') $gb = 'gb-F';
        elseif (in_array($letter, ['D'])) $gb = 'gb-D';
        elseif (in_array($letter, ['C','C+'])) $gb = 'gb-C';
        elseif (in_array($letter, ['B','B+'])) $gb = 'gb-B';
        elseif (in_array($letter, ['A','A+'])) $gb = 'gb-A';

        $gradeRows[] = compact('course','score','pct','letter','remarks','pf','pl','gb','rr','i');
    }

    $avgScore  = $gradedCount > 0 ? round($totalScore / $gradedCount, 1) : null;
    $passRate  = $gradedCount > 0 ? round($passCount  / $gradedCount * 100) : 0;
@endphp

<div class="grades-page">

    {{-- ── PDF-only header (hidden on screen) ── --}}
    <div class="pdf-header">
        <div class="pdf-header-top">
            <div>
                <div class="pdf-school">Academic Grade Report</div>
                <div class="pdf-doc-type">Official Student Grade Transcript</div>
            </div>
            <div class="pdf-meta">
                Student: {{ auth()->user()->name }}<br>
                Badge: {{ auth()->user()->badge_id }}<br>
                Printed: {{ now()->format('d M Y, H:i') }}
            </div>
        </div>
    </div>

    {{-- ── Header ── --}}
    <div class="page-header anim">
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
            <div class="page-header-inner">
                <div class="page-icon">
                    <svg viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                </div>
                <div>
                    <div class="page-title">My Grades</div>
                    <div class="page-subtitle">Academic performance across all enrolled courses</div>
                </div>
            </div>
            <button onclick="exportPDF()" class="export-btn no-print">
                <svg viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                Export PDF
            </button>
        </div>
    </div>

    {{-- ── Stats ── --}}
    <div class="stats-row anim anim-1">
        <div class="stat-card sc-navy">
            <div class="stat-num">{{ $myCourses->count() }}</div>
            <div class="stat-label">Courses</div>
        </div>
        <div class="stat-card sc-blue">
            <div class="stat-num">{{ $gradedCount }}</div>
            <div class="stat-label">Graded</div>
        </div>
        <div class="stat-card sc-green">
            <div class="stat-num">{{ $avgScore !== null ? $avgScore.'%' : '—' }}</div>
            <div class="stat-label">Average score</div>
        </div>
        <div class="stat-card sc-amber">
            <div class="stat-num">{{ $passRate }}%</div>
            <div class="stat-label">Pass rate</div>
        </div>
    </div>

    {{-- ── Table ── --}}
    <div class="table-card anim anim-2">
        <table>
            <thead>
                <tr>
                    <th>Course</th>
                    <th>Score</th>
                    <th>Percentage</th>
                    <th>Grade</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                @forelse($gradeRows as $row)
                    <tr>
                        {{-- Course --}}
                        <td>
                            <div class="course-cell">
                                <span class="course-dot {{ $dotColors[$row['i'] % 6] }}"></span>
                                <span class="course-name">{{ $row['course']->course_name }}</span>
                            </div>
                        </td>

                        {{-- Score --}}
                        <td>
                            @if($row['score'] !== null)
                                <span class="score-val">{{ $row['score'] }}</span>
                            @else
                                <span class="score-na">Not graded</span>
                            @endif
                        </td>

                        {{-- Percentage with progress bar --}}
                        <td>
                            <div class="pct-wrap">
                                <div class="pct-bar">
                                    <div class="pct-fill {{ $row['pf'] }}"
                                         style="width:{{ $row['score'] !== null ? $row['pct'] : 0 }}%;"></div>
                                </div>
                                <span class="pct-label {{ $row['pl'] }}">
                                    {{ $row['score'] !== null ? $row['pct'].'%' : '—' }}
                                </span>
                            </div>
                        </td>

                        {{-- Letter grade --}}
                        <td>
                            <span class="grade-badge {{ $row['gb'] }}">
                                {{ $row['letter'] ?? '—' }}
                            </span>
                        </td>

                        {{-- Remarks --}}
                        <td>
                            @if($row['remarks'])
                                <span class="remark-badge {{ $row['rr'] }}">
                                    @if($row['score'] !== null)<span class="rb-dot"></span>@endif
                                    {{ $row['remarks'] }}
                                </span>
                            @else
                                <span class="remark-badge rr-na">Pending</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty-cell">
                            <div class="empty-icon">
                                <svg viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                            </div>
                            <div class="empty-title">No grades yet</div>
                            <div class="empty-sub">Your grades will appear here once your teacher submits them.</div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>


<script>
function exportPDF() {
    document.title = 'Grade Report - {{ auth()->user()->name }} - {{ now()->format("Y-m-d") }}';
    window.print();
}
</script>

@endsection