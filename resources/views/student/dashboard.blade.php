@extends('student.layout')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

.dash {
    font-family: 'DM Sans', sans-serif;
    max-width: 1100px;
}

@keyframes fadeUp {
    from { opacity: 0; transform: translateY(13px); }
    to   { opacity: 1; transform: translateY(0); }
}
.anim   { animation: fadeUp 0.42s ease both; }
.anim-1 { animation-delay: 0.05s; }
.anim-2 { animation-delay: 0.11s; }
.anim-3 { animation-delay: 0.17s; }
.anim-4 { animation-delay: 0.23s; }

/* ── Welcome hero ── */
.welcome-card {
    background: #fff;
    border: 1px solid #E6E3DA;
    border-radius: 20px;
    overflow: hidden;
    margin-bottom: 16px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.04), 0 6px 20px rgba(0,0,0,0.05);
}
.welcome-banner {
    height: 90px;
    background: linear-gradient(135deg, #0A1628 0%, #0F2952 50%, #0A2440 100%);
    position: relative; overflow: hidden;
}
.welcome-banner::before {
    content: '';
    position: absolute; inset: 0;
    background-image:
        linear-gradient(rgba(59,130,246,0.07) 1px, transparent 1px),
        linear-gradient(90deg, rgba(59,130,246,0.07) 1px, transparent 1px);
    background-size: 28px 28px;
}
.welcome-banner::after {
    content: '';
    position: absolute; right: -50px; bottom: -50px;
    width: 220px; height: 220px; border-radius: 50%;
    background: rgba(59,130,246,0.07);
}
.welcome-body {
    padding: 0 26px 24px;
    display: flex; align-items: flex-end; justify-content: space-between;
    flex-wrap: wrap; gap: 16px;
}
.welcome-left { display: flex; align-items: flex-end; gap: 16px; }

/* Avatar */
.welcome-avatar-wrap { margin-top: -38px; position: relative; flex-shrink: 0; }
.welcome-avatar {
    width: 78px; height: 78px; border-radius: 50%;
    object-fit: cover; display: block;
    border: 4px solid #fff;
    box-shadow: 0 2px 14px rgba(0,0,0,0.12);
}
.welcome-avatar-init {
    width: 78px; height: 78px; border-radius: 50%;
    background: rgba(59,130,246,0.12); color: #3B82F6;
    border: 4px solid #fff;
    box-shadow: 0 2px 14px rgba(0,0,0,0.12);
    display: flex; align-items: center; justify-content: center;
    font-size: 24px; font-weight: 600; font-family: 'DM Mono', monospace;
}
.online-dot {
    position: absolute; bottom: 4px; right: 4px;
    width: 14px; height: 14px; border-radius: 50%;
    background: #1A7A42; border: 2.5px solid #fff;
}

.welcome-text { padding-top: 14px; }
.welcome-name { font-size: 19px; font-weight: 600; color: #1A1A2E; letter-spacing: -0.02em; }
.welcome-meta { font-size: 13px; color: #7A7870; margin-top: 3px; }
.welcome-tags { display: flex; flex-wrap: wrap; gap: 7px; margin-top: 10px; }
.wtag {
    display: inline-flex; align-items: center; gap: 5px;
    font-size: 12px; font-weight: 500; padding: 3px 9px;
    border-radius: 99px; border: 1px solid;
}
.wt-badge { background: #F0EDE5; color: #4A4740; border-color: #E0DDD5; font-family: 'DM Mono', monospace; }
.wt-dept  { background: #EBF1FF; color: #2B52CC; border-color: #BFD0F8; }
.wt-lvl   { background: #E8F7EE; color: #1A7A42; border-color: #B8E8C8; }
.wt-batch { background: #FEF3E2; color: #9A5A00; border-color: #F8D99B; }

/* date chip */
.date-chip {
    font-size: 12px; font-weight: 500; padding: 7px 14px;
    border-radius: 99px; background: #F7F6F2; border: 1px solid #E6E3DA;
    color: #5C5A55; font-family: 'DM Mono', monospace; align-self: center;
    flex-shrink: 0;
}

/* ── Stats grid ── */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 12px; margin-bottom: 16px;
}
.stat-card {
    background: #fff; border: 1px solid #E6E3DA; border-radius: 14px;
    padding: 17px 19px; position: relative; overflow: hidden;
}
.stat-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px; }
.sc-1::before { background: #0A1628; }
.sc-2::before { background: #3B82F6; }
.sc-3::before { background: #1A7A42; }
.sc-4::before { background: #9A5A00; }

.stat-icon {
    width: 32px; height: 32px; border-radius: 8px;
    display: flex; align-items: center; justify-content: center; margin-bottom: 11px;
}
.stat-icon svg { width: 15px; height: 15px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
.si1 { background: #F0EDE5; color: #1A1A2E; }
.si2 { background: #EBF1FF; color: #3B82F6; }
.si3 { background: #E8F7EE; color: #1A7A42; }
.si4 { background: #FEF3E2; color: #9A5A00; }

.stat-num   { font-size: 28px; font-weight: 600; color: #1A1A2E; font-family: 'DM Mono', monospace; line-height: 1; }
.stat-label { font-size: 11px; color: #7A7870; text-transform: uppercase; letter-spacing: 0.07em; margin-top: 4px; }
.stat-trend { font-size: 11px; margin-top: 7px; font-weight: 500; }
.t-green { color: #1A7A42; } .t-amber { color: #9A5A00; } .t-muted { color: #A9A69D; }

/* ── Charts row ── */
.charts-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}
@media (max-width: 700px) { .charts-row { grid-template-columns: 1fr; } }

.chart-card {
    background: #fff; border: 1px solid #E6E3DA; border-radius: 16px;
    padding: 20px 22px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.03), 0 4px 14px rgba(0,0,0,0.04);
}
.chart-header { display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 3px; }
.chart-title  { font-size: 14px; font-weight: 600; color: #1A1A2E; }
.chart-avg-badge {
    font-size: 11px; font-weight: 600; padding: 3px 9px;
    border-radius: 99px; font-family: 'DM Mono', monospace; border: 1px solid;
}
.cab-green { background: #E8F7EE; color: #1A7A42; border-color: #B8E8C8; }
.cab-blue  { background: #EBF1FF; color: #2B52CC; border-color: #BFD0F8; }
.cab-amber { background: #FEF3E2; color: #9A5A00; border-color: #F8D99B; }
.cab-red   { background: #FEEBEF; color: #A0203A; border-color: #F5BAC5; }

.chart-sub  { font-size: 12px; color: #A9A69D; margin-bottom: 16px; }
.chart-wrap { position: relative; height: 220px; }
</style>

@php
    $user     = auth()->user();
    $initials = implode('', array_map(
        fn($w) => strtoupper(substr($w,0,1)),
        array_slice(explode(' ', $user->name), 0, 2)
    ));
    $hour     = now()->hour;
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');

    $avgAttendance = round(array_sum($attendanceData) / max(count($attendanceData), 1));
    $avgGrade      = round(array_sum($gradeData)      / max(count($gradeData),      1));

    /* Attendance avg badge colour */
    $attClass = $avgAttendance >= 75 ? 'cab-green' : ($avgAttendance >= 50 ? 'cab-amber' : 'cab-red');
    $attTrend = $avgAttendance >= 75 ? 't-green'   : ($avgAttendance >= 50 ? 't-amber'   : 't-muted');

    /* Grade avg badge colour */
    $gradeClass = $avgGrade >= 75 ? 'cab-green' : ($avgGrade >= 50 ? 'cab-blue' : 'cab-red');
    $gradeTrend = $avgGrade >= 75 ? 't-green'   : ($avgGrade >= 50 ? 't-muted'  : 't-muted');
@endphp

<div class="dash">

    {{-- ── Welcome hero ── --}}
    <div class="welcome-card anim">
        <div class="welcome-banner"></div>
        <div class="welcome-body">
            <div class="welcome-left">
                <div class="welcome-avatar-wrap">
                    @if($user->photo)
                        <img class="welcome-avatar"
                             src="{{ asset('storage/' . $user->photo) }}"
                             alt="{{ $user->name }}">
                    @else
                        <div class="welcome-avatar-init">{{ $initials }}</div>
                    @endif
                    <span class="online-dot"></span>
                </div>
                <div class="welcome-text">
                    <div class="welcome-name">{{ $greeting }}, {{ $user->name }}</div>
                    <div class="welcome-meta">{{ now()->format('l, d M Y') }}</div>
                    <div class="welcome-tags">
                        <span class="wtag wt-badge">{{ $user->badge_id }}</span>
                        <span class="wtag wt-dept">{{ $user->department->dept_name ?? 'N/A' }}</span>
                        @if($user->level)
                            <span class="wtag wt-lvl">Level {{ $user->level }}</span>
                        @endif
                        @if($user->batch)
                            <span class="wtag wt-batch">Batch {{ $user->batch }}</span>
                        @endif
                    </div>
                </div>
            </div>
            <span class="date-chip">Semester {{ now()->month <= 6 ? '1' : '2' }} · {{ now()->year }}</span>
        </div>
    </div>

    {{-- ── Stats ── --}}
    <div class="stats-grid anim anim-1">
        <div class="stat-card sc-1">
            <div class="stat-icon si1">
                <svg viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            </div>
            <div class="stat-num">{{ count($courses) }}</div>
            <div class="stat-label">Courses</div>
            <div class="stat-trend t-muted">enrolled this semester</div>
        </div>

        <div class="stat-card sc-2">
            <div class="stat-icon si2">
                <svg viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
            </div>
            <div class="stat-num">{{ $avgAttendance }}%</div>
            <div class="stat-label">Avg. attendance</div>
            <div class="stat-trend {{ $attTrend }}">
                {{ $avgAttendance >= 75 ? 'On track' : ($avgAttendance >= 50 ? 'Needs improvement' : 'At risk') }}
            </div>
        </div>

        <div class="stat-card sc-3">
            <div class="stat-icon si3">
                <svg viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            </div>
            <div class="stat-num">{{ $avgGrade }}%</div>
            <div class="stat-label">Avg. grade</div>
            <div class="stat-trend {{ $gradeTrend }}">
                {{ $avgGrade >= 75 ? 'Excellent' : ($avgGrade >= 50 ? 'Passing' : 'Below pass') }}
            </div>
        </div>

        <div class="stat-card sc-4">
            <div class="stat-icon si4">
                <svg viewBox="0 0 24 24"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
            </div>
            <div class="stat-num">{{ count($labels) }}</div>
            <div class="stat-label">Subjects tracked</div>
            <div class="stat-trend t-muted">with data</div>
        </div>
    </div>

    {{-- ── Charts ── --}}
    <div class="charts-row anim anim-2">

        {{-- Attendance bar chart --}}
        <div class="chart-card">
            <div class="chart-header">
                <div class="chart-title">Attendance performance</div>
                <span class="chart-avg-badge {{ $attClass }}">avg {{ $avgAttendance }}%</span>
            </div>
            <div class="chart-sub">Percentage per course</div>
            <div class="chart-wrap">
                <canvas id="attendanceChart"></canvas>
            </div>
        </div>

        {{-- Grade bar chart --}}
        <div class="chart-card">
            <div class="chart-header">
                <div class="chart-title">Grade performance</div>
                <span class="chart-avg-badge {{ $gradeClass }}">avg {{ $avgGrade }}%</span>
            </div>
            <div class="chart-sub">Score per subject</div>
            <div class="chart-wrap">
                <canvas id="gradeChart"></canvas>
            </div>
        </div>

    </div>

</div>

<script>
const labels         = @json($labels);
const attendanceData = @json($attendanceData);
const gradeData      = @json($gradeData);

const NAVY  = '#0A1628';
const BLUE  = '#3B82F6';
const GREEN = '#1A7A42';
const AMBER = '#9A5A00';
const RED   = '#A0203A';
const GRAY  = '#7A7870';

const sharedOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: { display: false },
        tooltip: {
            backgroundColor: NAVY,
            titleColor: '#E8E4D8',
            bodyColor: '#C0BDB5',
            padding: 10, cornerRadius: 8,
            titleFont: { family: "'DM Mono', monospace", size: 12 },
            bodyFont:  { family: "'DM Mono', monospace", size: 12 },
        }
    },
    scales: {
        x: {
            grid: { display: false },
            border: { display: false },
            ticks: { color: GRAY, font: { family: "'DM Sans', sans-serif", size: 11 }, maxRotation: 30 }
        },
        y: {
            beginAtZero: true, max: 100,
            grid: { color: '#F0EDE5' },
            border: { display: false, dash: [4,4] },
            ticks: {
                color: GRAY,
                font: { family: "'DM Mono', monospace", size: 11 },
                callback: v => v + '%'
            }
        }
    }
};

/* ── Attendance chart: colour each bar by tier ── */
const attColors = attendanceData.map(v =>
    v >= 75 ? 'rgba(26,122,66,0.85)'
    : v >= 50 ? 'rgba(154,90,0,0.85)'
    : 'rgba(160,32,58,0.85)'
);

new Chart(document.getElementById('attendanceChart'), {
    type: 'bar',
    data: {
        labels,
        datasets: [{
            data: attendanceData,
            backgroundColor: attColors,
            borderRadius: 8,
            borderSkipped: false,
        }]
    },
    options: sharedOptions
});

/* ── Grade chart: blue gradient bars ── */
const gradeColors = gradeData.map(v =>
    v >= 75 ? 'rgba(26,122,66,0.85)'
    : v >= 50 ? 'rgba(59,130,246,0.85)'
    : 'rgba(160,32,58,0.85)'
);

new Chart(document.getElementById('gradeChart'), {
    type: 'bar',
    data: {
        labels,
        datasets: [{
            data: gradeData,
            backgroundColor: gradeColors,
            borderRadius: 8,
            borderSkipped: false,
        }]
    },
    options: sharedOptions
});
</script>

@endsection