@extends('student.layout')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

.attendance-page {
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

/* ── Page header ── */
.page-header { margin-bottom: 1.75rem; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; }
.page-header-left { display: flex; align-items: center; gap: 13px; }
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
    gap: 12px; margin-bottom: 1.75rem;
}
.stat-card {
    background: #fff; border: 1px solid #E6E3DA; border-radius: 13px;
    padding: 15px 17px; position: relative; overflow: hidden;
}
.stat-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px; }
.sc-navy::before  { background: #1A1A2E; }
.sc-green::before { background: #1A7A42; }
.sc-red::before   { background: #A0203A; }
.sc-blue::before  { background: #2B52CC; }
.stat-num   { font-size: 26px; font-weight: 600; color: #1A1A2E; font-family: 'DM Mono', monospace; }
.stat-label { font-size: 11px; color: #7A7870; text-transform: uppercase; letter-spacing: 0.07em; margin-top: 4px; }

/* ── Course cards grid ── */
.courses-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(420px, 1fr));
    gap: 14px;
}
@media (max-width: 520px) { .courses-grid { grid-template-columns: 1fr; } }

/* stagger cards */
.course-card { animation: fadeUp 0.4s ease both; }
.course-card:nth-child(1) { animation-delay: 0.08s; }
.course-card:nth-child(2) { animation-delay: 0.13s; }
.course-card:nth-child(3) { animation-delay: 0.18s; }
.course-card:nth-child(4) { animation-delay: 0.23s; }
.course-card:nth-child(n+5) { animation-delay: 0.27s; }

.course-card {
    background: #fff;
    border: 1px solid #E6E3DA;
    border-radius: 16px;
    padding: 20px 22px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.04), 0 4px 14px rgba(0,0,0,0.04);
    position: relative;
    overflow: hidden;
    transition: box-shadow 0.2s, transform 0.2s;
}
.course-card:hover { box-shadow: 0 4px 20px rgba(0,0,0,0.09); transform: translateY(-2px); }

/* coloured left accent */
.course-card::before {
    content: ''; position: absolute; left: 0; top: 0; bottom: 0;
    width: 4px; border-radius: 16px 0 0 16px;
}
.ca-green::before { background: #1A7A42; }
.ca-amber::before { background: #9A5A00; }
.ca-red::before   { background: #A0203A; }
.ca-none::before  { background: #D8D5CC; }

/* ── Card header ── */
.card-header { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; margin-bottom: 16px; }
.course-name { font-size: 15px; font-weight: 600; color: #1A1A2E; }
.course-code { font-size: 11.5px; color: #A9A69D; font-family: 'DM Mono', monospace; margin-top: 3px; }

/* Percentage ring */
.pct-ring-wrap { flex-shrink: 0; position: relative; width: 58px; height: 58px; }
.pct-ring-wrap svg { transform: rotate(-90deg); }
.ring-bg   { fill: none; stroke: #F0EDE5; stroke-width: 5; }
.ring-fill { fill: none; stroke-width: 5; stroke-linecap: round; transition: stroke-dashoffset 0.8s ease; }
.ring-green { stroke: #1A7A42; }
.ring-amber { stroke: #9A5A00; }
.ring-red   { stroke: #A0203A; }
.ring-none  { stroke: #D8D5CC; }
.pct-label-center {
    position: absolute; inset: 0;
    display: flex; align-items: center; justify-content: center;
    font-size: 12px; font-weight: 700; font-family: 'DM Mono', monospace;
}
.cl-green { color: #1A7A42; }
.cl-amber { color: #9A5A00; }
.cl-red   { color: #A0203A; }
.cl-none  { color: #A9A69D; }

/* ── Progress bar ── */
.prog-bar-wrap { margin-bottom: 14px; }
.prog-bar-track { height: 6px; border-radius: 99px; background: #F0EDE5; overflow: hidden; }
.prog-bar-fill  { height: 100%; border-radius: 99px; transition: width 0.7s ease; }
.pb-green { background: #1A7A42; }
.pb-amber { background: #9A5A00; }
.pb-red   { background: #A0203A; }
.pb-none  { background: #D8D5CC; }

/* ── Mini stats ── */
.mini-stats { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 14px; }
.mini-stat {
    display: flex; align-items: center; gap: 6px;
    padding: 5px 10px; border-radius: 8px; border: 1px solid;
    font-size: 12px; font-weight: 500;
}
.mini-stat svg { width: 11px; height: 11px; stroke: currentColor; fill: none; stroke-width: 2.5; stroke-linecap: round; stroke-linejoin: round; }
.ms-present { background: #E8F7EE; color: #1A7A42; border-color: #B8E8C8; }
.ms-absent  { background: #FEEBEF; color: #A0203A; border-color: #F5BAC5; }
.ms-total   { background: #F0EDE5; color: #4A4740; border-color: #E0DDD5; }
.ms-val { font-family: 'DM Mono', monospace; font-weight: 600; }

/* ── Status chip ── */
.status-chip {
    display: inline-flex; align-items: center; gap: 6px;
    font-size: 12px; font-weight: 500; padding: 5px 12px;
    border-radius: 99px; border: 1px solid;
}
.status-chip svg { width: 12px; height: 12px; stroke: currentColor; fill: none; stroke-width: 2.5; stroke-linecap: round; stroke-linejoin: round; }
.chip-excellent { background: #E8F7EE; color: #1A7A42; border-color: #B8E8C8; }
.chip-average   { background: #FEF3E2; color: #9A5A00; border-color: #F8D99B; }
.chip-risk      { background: #FEEBEF; color: #A0203A; border-color: #F5BAC5; }
.chip-none      { background: #F7F6F2; color: #9A9690; border-color: #E0DDD5; font-style: italic; }

/* ── Empty state ── */
.empty-state {
    background: #fff; border: 1px solid #E6E3DA; border-radius: 16px;
    padding: 3.5rem 1.5rem; text-align: center;
}
.empty-icon {
    width: 50px; height: 50px; border-radius: 13px; background: #F0EDE5;
    display: flex; align-items: center; justify-content: center; margin: 0 auto 14px;
}
.empty-icon svg { width: 22px; height: 22px; stroke: #7A7870; fill: none; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
.empty-title { font-size: 15px; font-weight: 500; color: #1A1A2E; }
.empty-sub   { font-size: 13px; color: #A9A69D; margin-top: 5px; }

/* ── Print ── */
@media print {
    @page { margin: 16mm 12mm; size: A4; }
    body { background: #fff !important; }
    .no-print { display: none !important; }
    .attendance-page { max-width: 100% !important; }
    .anim, .anim-1, .anim-2 { animation: none !important; opacity: 1 !important; transform: none !important; }
    .course-card { animation: none !important; break-inside: avoid; }
    .course-card:hover { transform: none !important; box-shadow: none !important; }
    .stats-row, .courses-grid { gap: 8px !important; }
    .stat-card::before, .course-card::before, .prog-bar-fill, .ring-fill {
        -webkit-print-color-adjust: exact; print-color-adjust: exact;
    }
    .pdf-header { display: block !important; }
}
.pdf-header { display: none; border-bottom: 2px solid #1A1A2E; padding-bottom: 10px; margin-bottom: 16px; }
.pdf-header-top { display: flex; justify-content: space-between; align-items: flex-end; }
.pdf-school { font-size: 17px; font-weight: 700; color: #1A1A2E; }
.pdf-meta   { text-align: right; font-size: 11px; color: #4A4740; line-height: 1.6; font-family: 'DM Mono', monospace; }

/* Export btn */
.export-btn {
    display: inline-flex; align-items: center; gap: 8px;
    background: #1A1A2E; color: #E8E4D8; border: none;
    padding: 10px 18px; border-radius: 10px; font-size: 13.5px;
    font-weight: 500; cursor: pointer; font-family: 'DM Sans', sans-serif;
    transition: background 0.15s, transform 0.1s; flex-shrink: 0;
}
.export-btn:hover  { background: #2D2D47; }
.export-btn:active { transform: scale(0.97); }
.export-btn svg { width: 15px; height: 15px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
</style>

@php
    $courses = \App\Models\Course::where('department_id', auth()->user()->department_id)
        ->where('level', auth()->user()->level)
        ->get();

    /* Pre-compute all data */
    $rows         = [];
    $totalPresent = 0;
    $totalAbsent  = 0;
    $totalSessions= 0;

    foreach ($courses as $course) {
        $attendances = auth()->user()->attendances()->where('course_id', $course->id)->get();
        $present     = $attendances->where('status','present')->count();
        $absent      = $attendances->where('status','absent')->count();
        $total       = $attendances->count();
        $pct         = $total > 0 ? round(($present / $total) * 100) : 0;

        $totalPresent  += $present;
        $totalAbsent   += $absent;
        $totalSessions += $total;

        /* Tier */
        if ($total === 0)    { $tier = 'none'; }
        elseif ($pct >= 75)  { $tier = 'green'; }
        elseif ($pct >= 50)  { $tier = 'amber'; }
        else                 { $tier = 'red'; }

        $rows[] = compact('course','present','absent','total','pct','tier');
    }

    $overallPct = $totalSessions > 0 ? round(($totalPresent / $totalSessions) * 100) : 0;

    /* SVG ring calc: r=24, circumference = 2π×24 ≈ 150.8 */
    $circ = 150.8;
@endphp

<div class="attendance-page">

    {{-- ── PDF-only header ── --}}
    <div class="pdf-header">
        <div class="pdf-header-top">
            <div>
                <div class="pdf-school">Attendance Report</div>
                <div style="font-size:11px;color:#7A7870;margin-top:2px;text-transform:uppercase;letter-spacing:0.07em;">Student Attendance Summary</div>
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
        <div class="page-header-left">
            <div class="page-icon">
                <svg viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
            </div>
            <div>
                <div class="page-title">My Attendance</div>
                <div class="page-subtitle">Session-by-session overview across all enrolled courses</div>
            </div>
        </div>
        <button onclick="printPDF()" class="export-btn no-print">
            <svg viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            Export PDF
        </button>
    </div>

    {{-- ── Summary stats ── --}}
    <div class="stats-row anim anim-1">
        <div class="stat-card sc-navy">
            <div class="stat-num">{{ $courses->count() }}</div>
            <div class="stat-label">Courses</div>
        </div>
        <div class="stat-card sc-green">
            <div class="stat-num">{{ $totalPresent }}</div>
            <div class="stat-label">Total present</div>
        </div>
        <div class="stat-card sc-red">
            <div class="stat-num">{{ $totalAbsent }}</div>
            <div class="stat-label">Total absent</div>
        </div>
        <div class="stat-card sc-blue">
            <div class="stat-num">{{ $overallPct }}%</div>
            <div class="stat-label">Overall rate</div>
        </div>
    </div>

    {{-- ── Course cards ── --}}
    @if($rows)
        <div class="courses-grid anim anim-2">
            @foreach($rows as $row)
                @php
                    $t    = $row['tier'];
                    $pct  = $row['pct'];
                    $dash = $circ - ($circ * $pct / 100);

                    $caClass   = 'ca-'.$t;
                    $ringClass = 'ring-'.$t;
                    $pbClass   = 'pb-'.$t;
                    $clClass   = 'cl-'.$t;
                @endphp

                <div class="course-card {{ $caClass }}">

                    {{-- Card header --}}
                    <div class="card-header">
                        <div>
                            <div class="course-name">{{ $row['course']->course_name }}</div>
                            <div class="course-code">{{ $row['course']->course_code ?? 'No code' }}</div>
                        </div>

                        {{-- SVG ring --}}
                        <div class="pct-ring-wrap">
                            <svg width="58" height="58" viewBox="0 0 58 58">
                                <circle class="ring-bg"   cx="29" cy="29" r="24"/>
                                <circle class="{{ $ringClass }} ring-fill" cx="29" cy="29" r="24"
                                    stroke-dasharray="{{ $circ }}"
                                    stroke-dashoffset="{{ $row['total'] > 0 ? $dash : $circ }}"/>
                            </svg>
                            <div class="pct-label-center {{ $clClass }}">
                                {{ $row['total'] > 0 ? $pct.'%' : '—' }}
                            </div>
                        </div>
                    </div>

                    {{-- Progress bar --}}
                    <div class="prog-bar-wrap">
                        <div class="prog-bar-track">
                            <div class="prog-bar-fill {{ $pbClass }}"
                                 style="width:{{ $row['total'] > 0 ? $pct : 0 }}%;"></div>
                        </div>
                    </div>

                    {{-- Mini stats --}}
                    <div class="mini-stats">
                        <div class="mini-stat ms-present">
                            <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                            Present <span class="ms-val">{{ $row['present'] }}</span>
                        </div>
                        <div class="mini-stat ms-absent">
                            <svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                            Absent <span class="ms-val">{{ $row['absent'] }}</span>
                        </div>
                        <div class="mini-stat ms-total">
                            <svg viewBox="0 0 24 24" style="width:11px;height:11px;stroke:#4A4740;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                            Sessions <span class="ms-val">{{ $row['total'] }}</span>
                        </div>
                    </div>

                    {{-- Status chip --}}
                    @if($row['total'] === 0)
                        <span class="status-chip chip-none">No sessions recorded</span>
                    @elseif($pct >= 75)
                        <span class="status-chip chip-excellent">
                            <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                            Excellent attendance
                        </span>
                    @elseif($pct >= 50)
                        <span class="status-chip chip-average">
                            <svg viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                            Average — improve if possible
                        </span>
                    @else
                        <span class="status-chip chip-risk">
                            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            Low — at risk
                        </span>
                    @endif

                </div>
            @endforeach
        </div>

    @else
        <div class="empty-state anim anim-2">
            <div class="empty-icon">
                <svg viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
            </div>
            <div class="empty-title">No attendance records yet</div>
            <div class="empty-sub">Your attendance will appear here once sessions are recorded by your teacher.</div>
        </div>
    @endif

</div>

<script>
function printPDF() {
    document.title = 'Attendance Report - {{ auth()->user()->name }} - {{ now()->format("Y-m-d") }}';
    window.print();
}
</script>

@endsection