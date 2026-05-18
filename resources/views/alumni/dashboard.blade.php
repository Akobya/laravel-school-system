@extends('alumni.layout')

@section('title', 'Alumni Dashboard')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
.dash { font-family: 'DM Sans', sans-serif; max-width: 1120px; }

@keyframes fadeUp {
    from { opacity: 0; transform: translateY(18px); }
    to   { opacity: 1; transform: translateY(0); }
}
.anim   { animation: fadeUp 0.5s ease both; }
.anim-1 { animation-delay: 0.05s; }
.anim-2 { animation-delay: 0.12s; }
.anim-3 { animation-delay: 0.19s; }
.anim-4 { animation-delay: 0.26s; }
.anim-5 { animation-delay: 0.33s; }
.anim-6 { animation-delay: 0.40s; }

/* ══ HERO ══ */
.hero {
    position: relative; overflow: hidden;
    background: linear-gradient(135deg, #0F0F1A 0%, #1A1200 50%, #2C1E00 100%);
    border-radius: 24px; padding: 34px 36px 30px; margin-bottom: 20px;
}
.hero-grid {
    position: absolute; inset: 0;
    background-image:
        linear-gradient(rgba(246,173,85,0.06) 1px, transparent 1px),
        linear-gradient(90deg, rgba(246,173,85,0.06) 1px, transparent 1px);
    background-size: 30px 30px;
}
.hero-orb-a {
    position: absolute; right: -80px; top: -80px;
    width: 350px; height: 350px; border-radius: 50%;
    background: radial-gradient(circle, rgba(154,90,0,0.22) 0%, transparent 65%);
    pointer-events: none;
}
.hero-orb-b {
    position: absolute; left: 25%; bottom: -100px;
    width: 250px; height: 250px; border-radius: 50%;
    background: radial-gradient(circle, rgba(26,122,66,0.10) 0%, transparent 70%);
    pointer-events: none;
}
.hero-inner {
    position: relative; z-index: 2;
    display: flex; align-items: center; justify-content: space-between;
    flex-wrap: wrap; gap: 24px;
}
.hero-eyebrow {
    font-size: 10px; font-weight: 700; letter-spacing: 0.18em;
    text-transform: uppercase; color: rgba(246,173,85,0.65);
    font-family: 'DM Mono', monospace; margin-bottom: 8px;
    display: flex; align-items: center; gap: 8px;
}
.hero-eyebrow::before { content: ''; display: block; width: 20px; height: 1px; background: rgba(246,173,85,0.4); }
.hero-title { font-size: 30px; font-weight: 700; color: #fff; letter-spacing: -0.025em; line-height: 1.15; }
.hero-title span { color: #F6AD55; }
.hero-sub { font-size: 13px; color: rgba(255,255,255,0.38); margin-top: 7px; font-family: 'DM Mono', monospace; }
.hero-cta { display: flex; gap: 10px; margin-top: 22px; flex-wrap: wrap; }
.hbtn {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 10px 20px; border-radius: 10px; font-size: 13px; font-weight: 600;
    text-decoration: none; border: 1px solid; transition: all 0.18s;
    font-family: 'DM Sans', sans-serif; cursor: pointer;
}
.hbtn svg { width: 13px; height: 13px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
.hbtn-primary { background: #9A5A00; color: #fff; border-color: #9A5A00; }
.hbtn-primary:hover { background: #B06800; }
.hbtn-ghost { background: rgba(255,255,255,0.07); color: rgba(255,255,255,0.75); border-color: rgba(255,255,255,0.14); }
.hbtn-ghost:hover { background: rgba(255,255,255,0.12); }
.hero-right { display: flex; gap: 14px; flex-wrap: wrap; }
.hero-kpi {
    background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.10);
    border-radius: 16px; padding: 18px 22px; text-align: center;
    backdrop-filter: blur(10px); min-width: 88px; transition: background 0.18s;
}
.hero-kpi:hover { background: rgba(255,255,255,0.09); }
.hk-num   { font-size: 32px; font-weight: 700; font-family: 'DM Mono', monospace; line-height: 1; }
.hk-label { font-size: 10px; color: rgba(255,255,255,0.38); text-transform: uppercase; letter-spacing: 0.09em; margin-top: 5px; }
.hk-amber { color: #F6AD55; } .hk-green { color: #6EE7B7; } .hk-blue { color: #93C5FD; }

/* ══ FILTER BAR (shared for batch + dept) ══ */
.filter-panel {
    background: #fff; border: 1px solid #E6E3DA; border-radius: 18px;
    margin-bottom: 20px; overflow: hidden;
    box-shadow: 0 1px 4px rgba(0,0,0,0.04);
}
.filter-panel-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 14px 24px; border-bottom: 1px solid #F0EDE5;
    flex-wrap: wrap; gap: 10px;
}
.filter-panel-title {
    font-size: 12px; font-weight: 700; color: #5C5A55;
    text-transform: uppercase; letter-spacing: 0.09em;
    display: flex; align-items: center; gap: 7px;
}
.filter-panel-title svg { width: 14px; height: 14px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; color: #A9A69D; }
.filter-active-summary {
    font-size: 12px; color: #A9A69D; font-family: 'DM Mono', monospace;
    display: flex; align-items: center; gap: 10px;
}
.fas-chip {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 3px 10px; border-radius: 99px;
    font-size: 11px; font-weight: 600; font-family: 'DM Mono', monospace;
}
.fas-batch { background: #1A1A2E; color: #fff; }
.fas-dept  { background: #4F6EF7; color: #fff; }
.fas-reset {
    font-size: 11px; color: #A0203A; cursor: pointer; font-weight: 600;
    padding: 3px 9px; border-radius: 99px; border: 1px solid #F5BAC5;
    background: #FEEBEF; transition: all 0.15s;
}
.fas-reset:hover { background: #FDD8E0; }

.filter-row {
    display: grid; grid-template-columns: 1fr 1fr;
    gap: 0;
}
@media (max-width: 640px) { .filter-row { grid-template-columns: 1fr; } }

.filter-section {
    padding: 16px 24px;
}
.filter-section:first-child { border-right: 1px solid #F0EDE5; }
@media (max-width: 640px) { .filter-section:first-child { border-right: none; border-bottom: 1px solid #F0EDE5; } }

.filter-label {
    font-size: 11px; font-weight: 700; color: #7A7870;
    text-transform: uppercase; letter-spacing: 0.09em;
    display: flex; align-items: center; gap: 6px; margin-bottom: 10px;
}
.filter-label svg { width: 12px; height: 12px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

/* chips */
.chip-group { display: flex; flex-wrap: wrap; gap: 7px; }
.chip {
    padding: 6px 14px; border-radius: 99px; font-size: 12px; font-weight: 600;
    border: 1.5px solid #E6E3DA; background: #F7F6F2; color: #7A7870;
    cursor: pointer; transition: all 0.18s; font-family: 'DM Mono', monospace;
    user-select: none; white-space: nowrap;
}
.chip:hover { border-color: #C8A060; color: #9A5A00; background: #FEF3E2; }

/* batch chip active */
.chip.batch-chip.active {
    background: #1A1A2E; color: #fff; border-color: #1A1A2E;
    box-shadow: 0 2px 10px rgba(15,15,26,0.25);
}
.chip.batch-chip.all-chip.active {
    background: #1A1A2E; border-color: #1A1A2E;
}

/* dept chip active */
.chip.dept-chip.active {
    background: #4F6EF7; color: #fff; border-color: #4F6EF7;
    box-shadow: 0 2px 10px rgba(79,110,247,0.30);
}
.chip.dept-chip:hover { border-color: #7B9FF9; color: #4F6EF7; background: #EBF1FF; }
.chip.dept-chip.all-chip.active {
    background: #4F6EF7; border-color: #4F6EF7;
}

/* ══ STAT CARDS ══ */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(148px, 1fr));
    gap: 13px; margin-bottom: 20px;
}
.stat-card {
    background: #fff; border: 1px solid #E6E3DA; border-radius: 16px;
    padding: 18px 20px; position: relative; overflow: hidden;
    transition: transform 0.18s, box-shadow 0.18s;
}
.stat-card:hover { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(0,0,0,0.08); }
.stat-card::before {
    content: ''; position: absolute; top: 0; left: 0; right: 0;
    height: 3px; border-radius: 16px 16px 0 0;
}
.sc-amber::before  { background: linear-gradient(90deg,#9A5A00,#F6AD55); }
.sc-green::before  { background: linear-gradient(90deg,#1A7A42,#68D391); }
.sc-red::before    { background: linear-gradient(90deg,#A0203A,#F687B3); }
.sc-blue::before   { background: linear-gradient(90deg,#2B52CC,#7B9FF9); }
.sc-teal::before   { background: linear-gradient(90deg,#0E7372,#4FD1C5); }
.sc-purple::before { background: linear-gradient(90deg,#6B46C1,#B794F4); }
.sc-navy::before   { background: linear-gradient(90deg,#0F0F1A,#3B5BDB); }
.sc-indigo::before { background: linear-gradient(90deg,#4F6EF7,#A5B4FC); }

.stat-icon { width: 34px; height: 34px; border-radius: 9px; display: flex; align-items: center; justify-content: center; margin-bottom: 13px; }
.stat-icon svg { width: 15px; height: 15px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
.si-amber  { background: #FEF3E2; color: #9A5A00; }
.si-green  { background: #E8F7EE; color: #1A7A42; }
.si-red    { background: #FEEBEF; color: #A0203A; }
.si-blue   { background: #EBF1FF; color: #2B52CC; }
.si-teal   { background: #E6FFFA; color: #0E7372; }
.si-purple { background: #F3EEFF; color: #6B46C1; }
.si-navy   { background: #EBF0FF; color: #0F0F1A; }
.si-indigo { background: #EEF2FF; color: #4F6EF7; }

.stat-num   { font-size: 30px; font-weight: 700; color: #1A1A2E; font-family: 'DM Mono', monospace; line-height: 1; }
.stat-label { font-size: 11px; color: #7A7870; text-transform: uppercase; letter-spacing: 0.07em; margin-top: 5px; }
.stat-sub   { font-size: 11.5px; font-weight: 500; margin-top: 8px; }
.t-amber { color: #9A5A00; } .t-green { color: #1A7A42; }
.t-blue  { color: #2B52CC; } .t-red   { color: #A0203A; }
.t-teal  { color: #0E7372; } .t-muted { color: #A9A69D; }
.t-purple{ color: #6B46C1; } .t-indigo{ color: #4F6EF7; }

.stat-bar { margin-top: 10px; height: 4px; border-radius: 99px; background: #F0EDE5; overflow: hidden; }
.stat-bar-fill { height: 100%; border-radius: 99px; transition: width 1s cubic-bezier(.4,0,.2,1); }
.sbf-green  { background: linear-gradient(90deg,#1A7A42,#68D391); }
.sbf-blue   { background: linear-gradient(90deg,#2B52CC,#7B9FF9); }
.sbf-amber  { background: linear-gradient(90deg,#9A5A00,#F6AD55); }
.sbf-indigo { background: linear-gradient(90deg,#4F6EF7,#A5B4FC); }

/* ══ CHARTS ══ */
.charts-row-3 { display: grid; grid-template-columns: 1.5fr 1fr 1fr; gap: 14px; margin-bottom: 18px; }
.charts-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 18px; }
@media (max-width: 960px) { .charts-row-3 { grid-template-columns: 1fr 1fr; } }
@media (max-width: 640px) { .charts-row-3, .charts-row-2 { grid-template-columns: 1fr; } }

.chart-card {
    background: #fff; border: 1px solid #E6E3DA; border-radius: 18px;
    padding: 22px 24px; overflow: hidden;
    box-shadow: 0 1px 3px rgba(0,0,0,0.03); transition: box-shadow 0.2s;
}
.chart-card:hover { box-shadow: 0 6px 24px rgba(0,0,0,0.07); }
.cc-head { display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 3px; }
.cc-title { font-size: 14px; font-weight: 700; color: #1A1A2E; }
.cc-sub   { font-size: 12px; color: #A9A69D; margin-bottom: 18px; }
.cc-badge { font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 99px; font-family: 'DM Mono', monospace; border: 1px solid; }
.cb-amber  { background: #FEF3E2; color: #9A5A00; border-color: #F6D9A0; }
.cb-green  { background: #E8F7EE; color: #1A7A42; border-color: #B8E8C8; }
.cb-blue   { background: #EBF1FF; color: #2B52CC; border-color: #BFD0F8; }
.cb-indigo { background: #EEF2FF; color: #4F6EF7; border-color: #C7D2FE; }

.chart-wrap    { position: relative; height: 210px; }
.chart-wrap-sm { position: relative; height: 175px; }
.chart-wrap-lg { position: relative; height: 240px; }

.dl { display: flex; flex-direction: column; gap: 7px; margin-top: 14px; }
.dl-row { display: flex; align-items: center; justify-content: space-between; }
.dl-left { display: flex; align-items: center; gap: 8px; }
.dl-dot  { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
.dl-name { font-size: 12px; color: #5C5A55; }
.dl-pct  { font-size: 10.5px; color: #A9A69D; margin-left: 4px; font-family: 'DM Mono', monospace; }
.dl-val  { font-size: 13px; font-weight: 700; color: #1A1A2E; font-family: 'DM Mono', monospace; }

/* ══ TABLE CARD ══ */
.table-card {
    background: #fff; border: 1px solid #E6E3DA; border-radius: 18px;
    overflow: hidden; margin-bottom: 18px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.03);
}
.tc-head {
    display: flex; align-items: center; justify-content: space-between;
    padding: 18px 24px; border-bottom: 1px solid #F0EDE5;
    flex-wrap: wrap; gap: 10px;
}
.tc-title { font-size: 14px; font-weight: 700; color: #1A1A2E; }
.tc-sub   { font-size: 12px; color: #A9A69D; margin-top: 1px; }
.tc-add {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 7px 15px; border-radius: 9px; font-size: 12.5px; font-weight: 600;
    background: #9A5A00; color: #fff; text-decoration: none;
    transition: background 0.15s;
}
.tc-add:hover { background: #B06800; }
.tc-add svg { width: 12px; height: 12px; stroke: currentColor; fill: none; stroke-width: 2.5; stroke-linecap: round; stroke-linejoin: round; }

table { width: 100%; border-collapse: collapse; }
thead tr { background: #F7F6F2; }
th { padding: 10px 18px; font-size: 10px; font-weight: 700; color: #7A7870; text-transform: uppercase; letter-spacing: 0.09em; text-align: left; white-space: nowrap; }
tbody tr { border-top: 1px solid #F0EDE5; transition: background 0.13s; }
tbody tr:hover { background: #FAFAF7; }
td { padding: 12px 18px; vertical-align: middle; }

.td-name { font-size: 14px; font-weight: 500; color: #1A1A2E; }
.td-sub  { font-size: 11.5px; color: #A9A69D; margin-top: 2px; }
.td-mono { font-family: 'DM Mono', monospace; font-size: 13px; font-weight: 500; color: #1A1A2E; }
.td-muted{ font-family: 'DM Mono', monospace; font-size: 13px; color: #A9A69D; }

.pill { display: inline-flex; align-items: center; gap: 4px; font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 99px; }
.pill svg { width: 9px; height: 9px; stroke: currentColor; fill: none; stroke-width: 2.5; stroke-linecap: round; stroke-linejoin: round; }
.pill-green  { background: #E8F7EE; color: #1A7A42; }
.pill-red    { background: #FEEBEF; color: #A0203A; }
.pill-blue   { background: #EBF1FF; color: #2B52CC; }
.pill-amber  { background: #FEF3E2; color: #9A5A00; }
.pill-teal   { background: #E6FFFA; color: #0E7372; }
.pill-gray   { background: #F0EDE5; color: #5C5A55; }
.pill-indigo { background: #EEF2FF; color: #4F6EF7; }

.act-group { display: flex; gap: 6px; }
.act-btn { display: inline-flex; align-items: center; gap: 4px; padding: 5px 11px; border-radius: 7px; font-size: 11.5px; font-weight: 600; text-decoration: none; border: 1px solid; transition: all 0.13s; }
.act-btn svg { width: 11px; height: 11px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
.ab-view { background: #fff; color: #1A1A2E; border-color: #D8D5CC; }
.ab-view:hover { background: #F7F6F2; }
.ab-edit { background: #FEF3E2; color: #9A5A00; border-color: #F6D9A0; }
.ab-edit:hover { background: #FDEBC8; }

.empty-row td { text-align: center; padding: 3rem; color: #A9A69D; font-size: 13.5px; }
.empty-row td svg { display: block; margin: 0 auto 10px; width: 28px; height: 28px; stroke: #D8D5CC; fill: none; stroke-width: 1.5; stroke-linecap: round; stroke-linejoin: round; }

/* loading overlay */
.loading-overlay {
    display: none; position: absolute; inset: 0;
    background: rgba(255,255,255,0.7); border-radius: 16px;
    align-items: center; justify-content: center; z-index: 10;
    backdrop-filter: blur(2px);
}
.loading-overlay.show { display: flex; }
.spinner {
    width: 28px; height: 28px; border-radius: 50%;
    border: 3px solid #E6E3DA; border-top-color: #9A5A00;
    animation: spin 0.7s linear infinite;
}
@keyframes spin { to { transform: rotate(360deg); } }
</style>

@php
    use App\Models\Alumni;
    use App\Models\User;
    use App\Models\Department;

    /* ── All batches ── */
    $allBatches = User::where('role', 'student')
                      ->whereNotNull('batch')->where('batch', '!=', '')
                      ->distinct()->orderByDesc('batch')->pluck('batch');

    /* ── All departments that have alumni ── */
    $allDepts = Department::orderBy('dept_name')->get();

    /* ── Active filters ── */
    $selectedBatch = request('batch', 'all');
    $selectedDept  = request('dept',  'all');

    /* ── Build filtered collection ── */
    $query = Alumni::with('user.department');

    if ($selectedBatch !== 'all') {
        $query->whereHas('user', fn($q) => $q->where('batch', $selectedBatch));
    }
    if ($selectedDept !== 'all') {
        $query->whereHas('user', fn($q) => $q->where('department_id', $selectedDept));
    }

    $filtered    = $query->get();
    $total       = $filtered->count();
    $employed    = $filtered->where('job_status', 'yes')->count();
    $notEmployed = $filtered->where('job_status', 'no')->count();
    $empRate     = $total > 0 ? round(($employed / $total) * 100) : 0;
    $cocPass     = $filtered->where('coc_pass', 'pass')->count();
    $cocFail     = $filtered->where('coc_pass', 'fail')->count();
    $cocRate     = $total > 0 ? round(($cocPass / $total) * 100) : 0;
    $workers     = $filtered->where('current_status', 'worker')->count();
    $students    = $filtered->where('current_status', 'student')->count();
    $both        = $filtered->where('current_status', 'both')->count();

    /* ── Grand totals (no filter) ── */
    $grandTotal    = Alumni::count();
    $grandEmployed = Alumni::where('job_status', 'yes')->count();
    $grandCocPass  = Alumni::where('coc_pass', 'pass')->count();
    $grandEmpRate  = $grandTotal > 0 ? round(($grandEmployed / $grandTotal) * 100) : 0;

    /* ══════════════════════════════════════
       Build JS-ready lookup table:
       ALL_DATA[batch][dept_id] = { stats }
       ALL_DATA[batch]['all']   = { stats }
       ALL_DATA['all'][dept_id] = { stats }
       ALL_DATA['all']['all']   = { stats }
    ══════════════════════════════════════ */
    $allData = [];

    $deptKeys  = $allDepts->pluck('id')->push('all');
    $batchKeys = $allBatches->push('all');

    foreach ($batchKeys as $b) {
        foreach ($deptKeys as $d) {
            $q = Alumni::with('user');
            if ($b !== 'all') $q->whereHas('user', fn($qq) => $qq->where('batch', $b));
            if ($d !== 'all') $q->whereHas('user', fn($qq) => $qq->where('department_id', $d));
            $col = $q->get();
            $t   = $col->count();
            $emp = $col->where('job_status','yes')->count();
            $cp  = $col->where('coc_pass','pass')->count();
            $w   = $col->where('current_status','worker')->count();
            $s   = $col->where('current_status','student')->count();
            $bo  = $col->where('current_status','both')->count();
            $allData[$b][$d] = [
                'total'        => $t,
                'employed'     => $emp,
                'not_employed' => $t - $emp,
                'coc_pass'     => $cp,
                'coc_fail'     => $t - $cp,
                'workers'      => $w,
                'students'     => $s,
                'both'         => $bo,
                'emp_rate'     => $t > 0 ? round(($emp/$t)*100) : 0,
                'coc_rate'     => $t > 0 ? round(($cp/$t)*100)  : 0,
            ];
        }
    }

    /* ── Chart: emp rate per batch (for selected dept) ── */
    $chartBatches  = $allBatches->filter(fn($b) => $b !== 'all')->values();
    $bLabels       = $chartBatches->toArray();
    $bEmpData      = $chartBatches->map(fn($b) => $allData[$b][$selectedDept]['emp_rate'] ?? 0)->values()->toArray();
    $bCocData      = $chartBatches->map(fn($b) => $allData[$b][$selectedDept]['coc_rate'] ?? 0)->values()->toArray();

    /* ── Chart: emp rate per dept (for selected batch) ── */
    $dLabels       = $allDepts->pluck('dept_code')->toArray();
    $dNames        = $allDepts->pluck('dept_name')->toArray();
    $dEmpData      = $allDepts->map(fn($d) => $allData[$selectedBatch][$d->id]['emp_rate'] ?? 0)->values()->toArray();
    $dCocData      = $allDepts->map(fn($d) => $allData[$selectedBatch][$d->id]['coc_rate'] ?? 0)->values()->toArray();
@endphp

<div class="dash">

{{-- ══ HERO ══ --}}
<div class="hero anim">
    <div class="hero-grid"></div>
    <div class="hero-orb-a"></div>
    <div class="hero-orb-b"></div>
    <div class="hero-inner">
        <div class="hero-left">
            <div class="hero-eyebrow">Alumni Analytics</div>
            <div class="hero-title">Track every <span>graduate</span><br>by batch & department</div>
            <div class="hero-sub">{{ now()->format('l, d M Y') }} · {{ $allBatches->filter(fn($b)=>$b!=='all')->count() }} batches · {{ $allDepts->count() }} departments</div>
            <div class="hero-cta">
                <a href="{{ route('alumni.create') }}" class="hbtn hbtn-primary">
                    <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Add Alumni
                </a>
                <a href="{{ route('alumni.index') }}" class="hbtn hbtn-ghost">
                    <svg viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    All Records
                </a>
            </div>
        </div>
        <div class="hero-right">
            <div class="hero-kpi"><div class="hk-num hk-amber">{{ $grandTotal }}</div><div class="hk-label">Total</div></div>
            <div class="hero-kpi"><div class="hk-num hk-green">{{ $grandEmpRate }}%</div><div class="hk-label">Employed</div></div>
            <div class="hero-kpi"><div class="hk-num hk-blue">{{ $grandTotal > 0 ? round(($grandCocPass/$grandTotal)*100) : 0 }}%</div><div class="hk-label">COC Pass</div></div>
            <div class="hero-kpi"><div class="hk-num" style="color:#C084FC;">{{ $allDepts->count() }}</div><div class="hk-label">Depts</div></div>
        </div>
    </div>
</div>

{{-- ══ FILTER PANEL ══ --}}
<div class="filter-panel anim anim-1">
    <div class="filter-panel-header">
        <div class="filter-panel-title">
            <svg viewBox="0 0 24 24"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
            Filter Analytics
        </div>
        <div class="filter-active-summary">
            <span class="fas-chip fas-batch" id="fas-batch-chip">
                Batch: {{ $selectedBatch === 'all' ? 'All' : $selectedBatch }}
            </span>
            <span class="fas-chip fas-dept" id="fas-dept-chip">
                Dept: {{ $selectedDept === 'all' ? 'All' : ($allDepts->firstWhere('id', $selectedDept)?->dept_code ?? $selectedDept) }}
            </span>
            <span class="fas-reset" onclick="resetFilters()">✕ Reset</span>
        </div>
    </div>

    <div class="filter-row">
        {{-- Batch filter --}}
        <div class="filter-section">
            <div class="filter-label">
                <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                Batch Year
            </div>
            <div class="chip-group" id="batchChips">
                <div class="chip batch-chip all-chip {{ $selectedBatch === 'all' ? 'active' : '' }}"
                     onclick="setFilter('batch','all',this)">All Batches</div>
                @foreach($allBatches->filter(fn($b)=>$b!=='all') as $b)
                    <div class="chip batch-chip {{ $selectedBatch == $b ? 'active' : '' }}"
                         onclick="setFilter('batch','{{ $b }}',this)">{{ $b }}</div>
                @endforeach
            </div>
        </div>

        {{-- Department filter --}}
        <div class="filter-section">
            <div class="filter-label">
                <svg viewBox="0 0 24 24"><path d="M3 21h18M9 8h1m-1 4h1m4-4h1m-1 4h1M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16"/></svg>
                Department
            </div>
            <div class="chip-group" id="deptChips">
                <div class="chip dept-chip all-chip {{ $selectedDept === 'all' ? 'active' : '' }}"
                     onclick="setFilter('dept','all',this)">All Depts</div>
                @foreach($allDepts as $dept)
                    <div class="chip dept-chip {{ $selectedDept == $dept->id ? 'active' : '' }}"
                         onclick="setFilter('dept','{{ $dept->id }}',this)"
                         title="{{ $dept->dept_name }}">
                        {{ $dept->dept_code }}
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- ══ STAT CARDS ══ --}}
<div class="stats-grid anim anim-2" style="position:relative;">
    <div class="loading-overlay" id="statsLoading">
        <div class="spinner"></div>
    </div>

    <div class="stat-card sc-amber">
        <div class="stat-icon si-amber">
            <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <div class="stat-num" id="s-total">{{ $total }}</div>
        <div class="stat-label">Total Alumni</div>
        <div class="stat-sub t-muted">filtered selection</div>
    </div>

    <div class="stat-card sc-green">
        <div class="stat-icon si-green">
            <svg viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
        </div>
        <div class="stat-num" id="s-employed">{{ $employed }}</div>
        <div class="stat-label">Employed</div>
        <div class="stat-sub" id="s-emp-rate">
            <span class="{{ $empRate >= 60 ? 't-green' : 't-amber' }}">{{ $empRate }}% rate</span>
        </div>
        <div class="stat-bar"><div class="stat-bar-fill sbf-green" id="bar-emp" style="width:{{ $empRate }}%"></div></div>
    </div>

    <div class="stat-card sc-red">
        <div class="stat-icon si-red">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
        </div>
        <div class="stat-num" id="s-unemployed">{{ $notEmployed }}</div>
        <div class="stat-label">Not Employed</div>
        <div class="stat-sub t-muted" id="s-uemp-rate">{{ $total > 0 ? round(($notEmployed/$total)*100) : 0 }}% of total</div>
    </div>

    <div class="stat-card sc-blue">
        <div class="stat-icon si-blue">
            <svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        </div>
        <div class="stat-num" id="s-coc-pass">{{ $cocPass }}</div>
        <div class="stat-label">COC Passed</div>
        <div class="stat-sub t-blue" id="s-coc-rate">{{ $cocRate }}% pass rate</div>
        <div class="stat-bar"><div class="stat-bar-fill sbf-blue" id="bar-coc" style="width:{{ $cocRate }}%"></div></div>
    </div>

    <div class="stat-card sc-red">
        <div class="stat-icon si-red">
            <svg viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        </div>
        <div class="stat-num" id="s-coc-fail">{{ $cocFail }}</div>
        <div class="stat-label">COC Failed</div>
        <div class="stat-sub t-muted" id="s-cfail-rate">{{ $total > 0 ? round(($cocFail/$total)*100) : 0 }}% of total</div>
    </div>

    <div class="stat-card sc-teal">
        <div class="stat-icon si-teal">
            <svg viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
        </div>
        <div class="stat-num" id="s-workers">{{ $workers }}</div>
        <div class="stat-label">Workers</div>
        <div class="stat-sub t-teal">current status</div>
    </div>

    <div class="stat-card sc-purple">
        <div class="stat-icon si-purple">
            <svg viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
        </div>
        <div class="stat-num" id="s-students">{{ $students }}</div>
        <div class="stat-label">Still Studying</div>
        <div class="stat-sub t-purple">current status</div>
    </div>

    <div class="stat-card sc-navy">
        <div class="stat-icon si-navy">
            <svg viewBox="0 0 24 24"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
        </div>
        <div class="stat-num" id="s-both">{{ $both }}</div>
        <div class="stat-label">Worker + Student</div>
        <div class="stat-sub t-muted">dual status</div>
    </div>
</div>

{{-- ══ CHARTS ROW 1 ══ --}}
<div class="charts-row-3 anim anim-3">

    {{-- Employment rate per batch --}}
    <div class="chart-card">
        <div class="cc-head">
            <div class="cc-title">Employment by Batch</div>
            <span class="cc-badge cb-green" id="badge-emp-batch">all depts</span>
        </div>
        <div class="cc-sub" id="sub-emp-batch">% employed per graduation year</div>
        <div class="chart-wrap-lg"><canvas id="empByBatchChart"></canvas></div>
    </div>

    {{-- Employment donut --}}
    <div class="chart-card">
        <div class="cc-head">
            <div class="cc-title">Employment</div>
            <span class="cc-badge cb-green" id="donut-emp-badge">{{ $empRate }}%</span>
        </div>
        <div class="cc-sub">Current filter breakdown</div>
        <div class="chart-wrap-sm"><canvas id="empDonut"></canvas></div>
        <div class="dl">
            <div class="dl-row">
                <div class="dl-left"><div class="dl-dot" style="background:#1A7A42"></div><div class="dl-name">Employed</div><span class="dl-pct" id="dl-emp-pct">({{ $empRate }}%)</span></div>
                <div class="dl-val" id="dl-employed">{{ $employed }}</div>
            </div>
            <div class="dl-row">
                <div class="dl-left"><div class="dl-dot" style="background:#A0203A"></div><div class="dl-name">Not Employed</div></div>
                <div class="dl-val" id="dl-unemployed">{{ $notEmployed }}</div>
            </div>
        </div>
    </div>

    {{-- COC donut --}}
    <div class="chart-card">
        <div class="cc-head">
            <div class="cc-title">COC Result</div>
            <span class="cc-badge cb-blue" id="donut-coc-badge">{{ $cocRate }}%</span>
        </div>
        <div class="cc-sub">Current filter breakdown</div>
        <div class="chart-wrap-sm"><canvas id="cocDonut"></canvas></div>
        <div class="dl">
            <div class="dl-row">
                <div class="dl-left"><div class="dl-dot" style="background:#2B52CC"></div><div class="dl-name">Passed</div><span class="dl-pct" id="dl-coc-pct">({{ $cocRate }}%)</span></div>
                <div class="dl-val" id="dl-coc-pass">{{ $cocPass }}</div>
            </div>
            <div class="dl-row">
                <div class="dl-left"><div class="dl-dot" style="background:#A0203A"></div><div class="dl-name">Failed</div></div>
                <div class="dl-val" id="dl-coc-fail">{{ $cocFail }}</div>
            </div>
        </div>
    </div>

</div>

{{-- ══ CHARTS ROW 2 ══ --}}
<div class="charts-row-2 anim anim-4">

    {{-- Employment by department bar --}}
    <div class="chart-card">
        <div class="cc-head">
            <div class="cc-title">Employment by Department</div>
            <span class="cc-badge cb-indigo" id="badge-emp-dept">selected batch</span>
        </div>
        <div class="cc-sub">% employed per department</div>
        <div class="chart-wrap-lg"><canvas id="empByDeptChart"></canvas></div>
    </div>

    {{-- Current status donut + COC line --}}
    <div class="chart-card">
        <div class="cc-head">
            <div class="cc-title">Current Status</div>
            <span class="cc-badge cb-amber">filter selection</span>
        </div>
        <div class="cc-sub">Worker · Student · Both</div>
        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:16px; align-items:center;">
            <div class="chart-wrap" style="height:190px;"><canvas id="statusDonut"></canvas></div>
            <div class="dl" style="margin-top:0;">
                <div class="dl-row">
                    <div class="dl-left"><div class="dl-dot" style="background:#0E7372"></div><div class="dl-name">Worker</div></div>
                    <div class="dl-val" id="dl-workers">{{ $workers }}</div>
                </div>
                <div class="dl-row">
                    <div class="dl-left"><div class="dl-dot" style="background:#6B46C1"></div><div class="dl-name">Student</div></div>
                    <div class="dl-val" id="dl-students">{{ $students }}</div>
                </div>
                <div class="dl-row">
                    <div class="dl-left"><div class="dl-dot" style="background:#9A5A00"></div><div class="dl-name">Both</div></div>
                    <div class="dl-val" id="dl-both">{{ $both }}</div>
                </div>
                <div style="margin-top:14px; padding-top:12px; border-top:1px solid #F0EDE5;">
                    <div style="font-size:11px;color:#A9A69D;text-transform:uppercase;letter-spacing:.07em;margin-bottom:5px;">Filtered Total</div>
                    <div style="font-size:24px;font-weight:700;font-family:'DM Mono',monospace;color:#1A1A2E;" id="dl-total">{{ $total }}</div>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- ══ COC TREND LINE ══ --}}
<div class="chart-card anim anim-4" style="margin-bottom:18px;">
    <div class="cc-head">
        <div class="cc-title">COC Pass Rate by Batch</div>
        <span class="cc-badge cb-blue" id="badge-coc-batch">trend</span>
    </div>
    <div class="cc-sub">Certification pass % across graduation years (filtered by department)</div>
    <div class="chart-wrap"><canvas id="cocByBatchChart"></canvas></div>
</div>

{{-- ══ RECENT TABLE ══ --}}
<div class="table-card anim anim-5">
    <div class="tc-head">
        <div>
            <div class="tc-title" id="recent-title">Recent Alumni — {{ $selectedBatch === 'all' ? 'All Batches' : 'Batch '.$selectedBatch }} · {{ $selectedDept === 'all' ? 'All Departments' : ($allDepts->firstWhere('id',$selectedDept)?->dept_name ?? '') }}</div>
            <div class="tc-sub">Latest records matching current filters</div>
        </div>
        <div style="display:flex;gap:8px;">
            <a href="{{ route('alumni.create') }}" class="tc-add">
                <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Add Alumni
            </a>
            <a href="{{ route('alumni.index') }}" class="act-btn ab-view" style="padding:7px 14px; font-size:12.5px;">
                <svg viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                View All
            </a>
        </div>
    </div>
    <table>
        <thead>
            <tr>
                <th>#</th><th>Name</th><th>Batch</th><th>Department</th>
                <th>Job Title</th><th>Company</th>
                <th>Employment</th><th>COC</th><th>Status</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($filtered->sortByDesc('created_at')->take(10) as $a)
            <tr>
                <td><span class="td-muted">{{ $loop->iteration }}</span></td>
                <td><div class="td-name">{{ $a->user->name ?? '—' }}</div></td>
                <td><span class="td-mono">{{ $a->user->batch ?? '—' }}</span></td>
                <td>
                    @if($a->user?->department)
                        <span class="pill pill-indigo">{{ $a->user->department->dept_code }}</span>
                    @else
                        <span class="td-muted">—</span>
                    @endif
                </td>
                <td><span style="font-size:13px;color:#1A1A2E;">{{ Str::limit($a->job_title,18) }}</span></td>
                <td><span style="font-size:12.5px;color:#5C5A55;">{{ Str::limit($a->company_name,18) }}</span></td>
                <td>
                    @if($a->job_status === 'yes')
                        <span class="pill pill-green"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>Employed</span>
                    @else
                        <span class="pill pill-gray">Not Employed</span>
                    @endif
                </td>
                <td>
                    @if($a->coc_pass === 'pass')
                        <span class="pill pill-blue">Pass</span>
                    @else
                        <span class="pill pill-red">Fail</span>
                    @endif
                </td>
                <td>
                    @if($a->current_status==='worker')      <span class="pill pill-teal">Worker</span>
                    @elseif($a->current_status==='student') <span class="pill pill-blue">Student</span>
                    @elseif($a->current_status==='both')    <span class="pill pill-amber">Both</span>
                    @else                                   <span class="pill pill-gray">—</span>
                    @endif
                </td>
                <td>
                    <div class="act-group">
                        <a href="{{ route('alumni.show', $a->id) }}" class="act-btn ab-view">
                            <svg viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            View
                        </a>
                        <a href="{{ route('alumni.edit', $a->id) }}" class="act-btn ab-edit">
                            <svg viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        </a>
                    </div>
                </td>
            </tr>
            @empty
            <tr class="empty-row">
                <td colspan="10">
                    <svg viewBox="0 0 24 24"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                    No alumni records match the current filters.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

</div>

<script>
/* ══ DATA FROM PHP ══ */
const ALL_DATA   = @json($allData);
const B_LABELS   = @json($bLabels);
const D_LABELS   = @json($dLabels);
const D_NAMES    = @json($dNames);
const DEPT_IDS   = @json($allDepts->pluck('id')->toArray());

let activeBatch = '{{ $selectedBatch }}';
let activeDept  = '{{ $selectedDept }}';

/* ══ COLORS ══ */
const NAVY  = '#0F0F1A', AMBER = '#9A5A00', GREEN = '#1A7A42';
const BLUE  = '#2B52CC', RED   = '#A0203A', TEAL  = '#0E7372';
const PURPLE= '#6B46C1', GRAY  = '#7A7870', INDIGO= '#4F6EF7';

const tt = {
    backgroundColor: NAVY, titleColor: '#E8E4D8', bodyColor: '#C0BDB5',
    padding: 11, cornerRadius: 9,
    titleFont: { family: "'DM Mono'", size: 12 },
    bodyFont:  { family: "'DM Mono'", size: 12 },
};
const xAx = { grid: { display: false }, border: { display: false }, ticks: { color: GRAY, font: { family: "'DM Sans'", size: 11 }, maxRotation: 35 } };
const yPct = { beginAtZero: true, max: 100, grid: { color: '#F0EDE5' }, border: { display: false }, ticks: { color: GRAY, font: { family: "'DM Mono'", size: 11 }, callback: v => v + '%' } };

/* ══ INIT CHARTS ══ */
const empByBatchChart = new Chart(document.getElementById('empByBatchChart'), {
    type: 'bar',
    data: {
        labels: B_LABELS,
        datasets: [{ label: 'Employment %', data: @json($bEmpData), backgroundColor: @json($bEmpData).map(v => v>=60?'rgba(26,122,66,0.85)':v>=30?'rgba(154,90,0,0.85)':'rgba(160,32,58,0.85)'), borderRadius: 9, borderSkipped: false }]
    },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false }, tooltip: { ...tt, callbacks: { label: c => ` Employed: ${c.parsed.y}%` } } }, scales: { x: xAx, y: yPct } }
});

const empByDeptChart = new Chart(document.getElementById('empByDeptChart'), {
    type: 'bar',
    data: {
        labels: D_LABELS,
        datasets: [{ label: 'Employment %', data: @json($dEmpData), backgroundColor: @json($dEmpData).map(v => v>=60?'rgba(79,110,247,0.85)':v>=30?'rgba(154,90,0,0.85)':'rgba(160,32,58,0.85)'), borderRadius: 9, borderSkipped: false }]
    },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false }, tooltip: { ...tt, callbacks: { label: c => ` Employed: ${c.parsed.y}%`, title: items => D_NAMES[items[0].dataIndex] || items[0].label } } }, scales: { x: xAx, y: yPct } }
});

const empDonut = new Chart(document.getElementById('empDonut'), {
    type: 'doughnut',
    data: { labels: ['Employed','Not Employed'], datasets: [{ data: [{{ $employed }},{{ $notEmployed }}], backgroundColor: [GREEN,RED], borderWidth: 0, hoverOffset: 6 }] },
    options: { responsive: true, maintainAspectRatio: false, cutout: '70%', plugins: { legend: { display: false }, tooltip: tt } }
});

const cocDonut = new Chart(document.getElementById('cocDonut'), {
    type: 'doughnut',
    data: { labels: ['Passed','Failed'], datasets: [{ data: [{{ $cocPass }},{{ $cocFail }}], backgroundColor: [BLUE,RED], borderWidth: 0, hoverOffset: 6 }] },
    options: { responsive: true, maintainAspectRatio: false, cutout: '70%', plugins: { legend: { display: false }, tooltip: tt } }
});

const statusDonut = new Chart(document.getElementById('statusDonut'), {
    type: 'doughnut',
    data: { labels: ['Worker','Student','Both'], datasets: [{ data: [{{ $workers }},{{ $students }},{{ $both }}], backgroundColor: [TEAL,PURPLE,AMBER], borderWidth: 0, hoverOffset: 6 }] },
    options: { responsive: true, maintainAspectRatio: false, cutout: '65%', plugins: { legend: { display: false }, tooltip: tt } }
});

const cocByBatchChart = new Chart(document.getElementById('cocByBatchChart'), {
    type: 'line',
    data: {
        labels: B_LABELS,
        datasets: [{ label: 'COC Pass %', data: @json($bCocData), borderColor: BLUE, backgroundColor: 'rgba(43,82,204,0.07)', borderWidth: 2.5, pointBackgroundColor: BLUE, pointBorderColor: '#fff', pointBorderWidth: 2, pointRadius: 5, pointHoverRadius: 7, tension: 0.4, fill: true }]
    },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false }, tooltip: { ...tt, callbacks: { label: c => ` COC Pass: ${c.parsed.y}%` } } }, scales: { x: xAx, y: yPct } }
});

/* ══ FILTER LOGIC ══ */
function setFilter(type, value, el) {
    if (type === 'batch') {
        activeBatch = value;
        document.querySelectorAll('#batchChips .chip').forEach(c => c.classList.remove('active'));
        el.classList.add('active');
        document.getElementById('fas-batch-chip').textContent = 'Batch: ' + (value === 'all' ? 'All' : value);
    } else {
        activeDept = value;
        document.querySelectorAll('#deptChips .chip').forEach(c => c.classList.remove('active'));
        el.classList.add('active');
        const deptName = value === 'all' ? 'All' : (D_LABELS[DEPT_IDS.indexOf(parseInt(value))] || value);
        document.getElementById('fas-dept-chip').textContent = 'Dept: ' + deptName;
    }
    applyFilters();
}

function resetFilters() {
    activeBatch = 'all';
    activeDept  = 'all';
    document.querySelectorAll('#batchChips .chip').forEach(c => c.classList.remove('active'));
    document.querySelectorAll('#deptChips  .chip').forEach(c => c.classList.remove('active'));
    document.querySelector('#batchChips .all-chip').classList.add('active');
    document.querySelector('#deptChips  .all-chip').classList.add('active');
    document.getElementById('fas-batch-chip').textContent = 'Batch: All';
    document.getElementById('fas-dept-chip').textContent  = 'Dept: All';
    applyFilters();
}

function applyFilters() {
    const d = getStats(activeBatch, activeDept);

    /* animate stat numbers */
    ['s-total','s-employed','s-unemployed','s-coc-pass','s-coc-fail','s-workers','s-students','s-both']
        .forEach((id, i) => {
            const vals = [d.total, d.employed, d.not_employed, d.coc_pass, d.coc_fail, d.workers, d.students, d.both];
            animNum(id, vals[i]);
        });

    /* sub-labels */
    document.getElementById('s-emp-rate').innerHTML = `<span class="${d.emp_rate>=60?'t-green':'t-amber'}">${d.emp_rate}% rate</span>`;
    document.getElementById('s-coc-rate').textContent   = d.coc_rate + '% pass rate';
    document.getElementById('s-uemp-rate').textContent  = (d.total>0?Math.round((d.not_employed/d.total)*100):0) + '% of total';
    document.getElementById('s-cfail-rate').textContent = (d.total>0?Math.round((d.coc_fail/d.total)*100):0) + '% of total';

    /* bars */
    animBar('bar-emp', d.emp_rate);
    animBar('bar-coc', d.coc_rate);

    /* donuts */
    empDonut.data.datasets[0].data    = [d.employed, d.not_employed];   empDonut.update('active');
    cocDonut.data.datasets[0].data    = [d.coc_pass, d.coc_fail];       cocDonut.update('active');
    statusDonut.data.datasets[0].data = [d.workers, d.students, d.both]; statusDonut.update('active');

    /* donut badges & legends */
    document.getElementById('donut-emp-badge').textContent = d.emp_rate + '%';
    document.getElementById('donut-coc-badge').textContent = d.coc_rate + '%';
    document.getElementById('dl-emp-pct').textContent  = `(${d.emp_rate}%)`;
    document.getElementById('dl-coc-pct').textContent  = `(${d.coc_rate}%)`;
    document.getElementById('dl-employed').textContent   = d.employed;
    document.getElementById('dl-unemployed').textContent = d.not_employed;
    document.getElementById('dl-coc-pass').textContent   = d.coc_pass;
    document.getElementById('dl-coc-fail').textContent   = d.coc_fail;
    document.getElementById('dl-workers').textContent    = d.workers;
    document.getElementById('dl-students').textContent   = d.students;
    document.getElementById('dl-both').textContent       = d.both;
    document.getElementById('dl-total').textContent      = d.total;

    /* update empByBatch chart (for selected dept) */
    const newBEmp = B_LABELS.map(b => getStats(b, activeDept).emp_rate);
    const newBCoc = B_LABELS.map(b => getStats(b, activeDept).coc_rate);
    empByBatchChart.data.datasets[0].data = newBEmp;
    empByBatchChart.data.datasets[0].backgroundColor = newBEmp.map(v => v>=60?'rgba(26,122,66,0.85)':v>=30?'rgba(154,90,0,0.85)':'rgba(160,32,58,0.85)');
    empByBatchChart.update('active');
    cocByBatchChart.data.datasets[0].data = newBCoc;
    cocByBatchChart.update('active');

    /* update empByDept chart (for selected batch) */
    const newDEmp = DEPT_IDS.map(id => getStats(activeBatch, id).emp_rate);
    empByDeptChart.data.datasets[0].data = newDEmp;
    empByDeptChart.data.datasets[0].backgroundColor = newDEmp.map(v => v>=60?'rgba(79,110,247,0.85)':v>=30?'rgba(154,90,0,0.85)':'rgba(160,32,58,0.85)');
    empByDeptChart.update('active');

    /* chart badge labels */
    const bLabel = activeBatch === 'all' ? 'all batches' : 'batch ' + activeBatch;
    const dLabel = activeDept  === 'all' ? 'all depts'  : (D_LABELS[DEPT_IDS.indexOf(parseInt(activeDept))] || activeDept);
    document.getElementById('badge-emp-batch').textContent = dLabel;
    document.getElementById('badge-emp-dept').textContent  = bLabel;
    document.getElementById('badge-coc-batch').textContent = dLabel;

    /* recent table title */
    document.getElementById('recent-title').textContent =
        'Recent Alumni — ' +
        (activeBatch==='all'?'All Batches':'Batch '+activeBatch) + ' · ' +
        (activeDept==='all'?'All Departments': D_NAMES[DEPT_IDS.indexOf(parseInt(activeDept))] || activeDept);
}

function getStats(batch, dept) {
    const key  = String(dept);
    const bKey = String(batch);
    return (ALL_DATA[bKey] && ALL_DATA[bKey][key]) ? ALL_DATA[bKey][key] : {
        total:0, employed:0, not_employed:0, coc_pass:0, coc_fail:0,
        workers:0, students:0, both:0, emp_rate:0, coc_rate:0
    };
}

/* ══ ANIMATIONS ══ */
function animNum(id, target) {
    const el = document.getElementById(id);
    if (!el) return;
    const start = parseInt(el.textContent) || 0;
    const steps = 18;
    let i = 0;
    const t = setInterval(() => {
        el.textContent = Math.round(start + (target - start) * (i / steps));
        if (++i > steps) { el.textContent = target; clearInterval(t); }
    }, 16);
}
function animBar(id, pct) {
    const el = document.getElementById(id);
    if (!el) return;
    el.style.width = '0%';
    requestAnimationFrame(() => setTimeout(() => { el.style.width = pct + '%'; }, 40));
}

/* init bars */
document.querySelectorAll('.stat-bar-fill').forEach(el => {
    const w = el.style.width; el.style.width = '0%';
    requestAnimationFrame(() => setTimeout(() => { el.style.width = w; }, 350));
});
</script>

@endsection