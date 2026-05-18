@extends('teacher.layout')
@section('content')

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

.dash {
    font-family: 'DM Sans', sans-serif;
    padding: 2.5rem 2rem;
    min-height: 100vh;
    background: #F7F6F2;
}

@keyframes fadeUp {
    from { opacity: 0; transform: translateY(14px); }
    to   { opacity: 1; transform: translateY(0); }
}
.anim   { animation: fadeUp 0.45s ease both; }
.anim-1 { animation-delay: 0.05s; }
.anim-2 { animation-delay: 0.10s; }
.anim-3 { animation-delay: 0.16s; }
.anim-4 { animation-delay: 0.22s; }
.anim-5 { animation-delay: 0.28s; }

/* ── Top bar ── */
.top-bar {
    display: flex; align-items: center; justify-content: space-between;
    flex-wrap: wrap; gap: 12px; margin-bottom: 1.75rem;
}
.top-bar-left { display: flex; align-items: center; gap: 14px; }
.page-icon {
    width: 46px; height: 46px; background: #1A1A2E; border-radius: 12px;
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.page-icon svg { width: 22px; height: 22px; stroke: #E8E4D8; fill: none; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
.page-title    { font-size: 21px; font-weight: 600; color: #1A1A2E; letter-spacing: -0.02em; }
.page-subtitle { font-size: 13px; color: #7A7870; margin-top: 2px; }
.date-chip {
    font-size: 12px; font-weight: 500; padding: 6px 14px;
    border-radius: 99px; background: #fff; border: 1px solid #E6E3DA;
    color: #5C5A55; font-family: 'DM Mono', monospace;
}

/* ── Stats grid ── */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
    gap: 12px; margin-bottom: 1.5rem;
}
.stat-card {
    background: #fff; border: 1px solid #E6E3DA; border-radius: 14px;
    padding: 18px 20px; position: relative; overflow: hidden;
}
.stat-card::before {
    content: ''; position: absolute; top: 0; left: 0; right: 0;
    height: 3px; border-radius: 14px 14px 0 0;
}
.stat-card.c1::before { background: #1A1A2E; }
.stat-card.c2::before { background: #1A7A42; }
.stat-card.c3::before { background: #2B52CC; }
.stat-card.c4::before { background: #9A5A00; }

.stat-icon {
    width: 32px; height: 32px; border-radius: 8px;
    display: flex; align-items: center; justify-content: center; margin-bottom: 12px;
}
.stat-icon svg { width: 15px; height: 15px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
.si1 { background: #F0EDE5; color: #1A1A2E; }
.si2 { background: #E8F7EE; color: #1A7A42; }
.si3 { background: #EBF1FF; color: #2B52CC; }
.si4 { background: #FEF3E2; color: #9A5A00; }

.stat-num   { font-size: 28px; font-weight: 600; color: #1A1A2E; font-family: 'DM Mono', monospace; line-height: 1; }
.stat-label { font-size: 11px; color: #7A7870; text-transform: uppercase; letter-spacing: 0.07em; margin-top: 5px; }
.stat-trend { font-size: 11px; margin-top: 8px; font-weight: 500; }
.trend-up   { color: #1A7A42; }
.trend-na   { color: #A9A69D; }

/* ── Two-col charts layout ── */
.charts-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px; margin-bottom: 1.5rem;
}
@media (max-width: 800px) { .charts-row { grid-template-columns: 1fr; } }

.chart-card {
    background: #fff; border: 1px solid #E6E3DA; border-radius: 16px;
    padding: 20px; overflow: hidden;
}
.chart-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 4px; }
.chart-title  { font-size: 14px; font-weight: 600; color: #1A1A2E; }
.chart-sub    { font-size: 12px; color: #A9A69D; margin-bottom: 16px; }
.chart-wrap   { position: relative; height: 210px; }

/* ── Courses table card ── */
.table-card {
    background: #fff; border: 1px solid #E6E3DA; border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(0,0,0,0.04), 0 4px 16px rgba(0,0,0,0.03);
}
.table-card-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 16px 20px; border-bottom: 1px solid #F0EDE5;
}
.table-card-title { font-size: 14px; font-weight: 600; color: #1A1A2E; display: flex; align-items: center; gap: 8px; }
.table-card-title svg { width: 15px; height: 15px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; color: #7A7870; }
.view-all {
    font-size: 12.5px; font-weight: 500; color: #2B52CC;
    text-decoration: none; display: flex; align-items: center; gap: 4px;
}
.view-all:hover { text-decoration: underline; }
.view-all svg { width: 12px; height: 12px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

table { width: 100%; border-collapse: collapse; }
thead tr { background: #F7F6F2; }
th { padding: 10px 18px; font-size: 10.5px; font-weight: 600; color: #7A7870; text-transform: uppercase; letter-spacing: 0.08em; text-align: left; white-space: nowrap; }
tbody tr { border-top: 1px solid #F0EDE5; transition: background 0.15s; }
tbody tr:hover { background: #FAFAF7; }
td { padding: 13px 18px; vertical-align: middle; }

/* Course name cell */
.course-cell { display: flex; align-items: center; gap: 10px; }
.course-dot  { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
.cd0 { background: #2B52CC; } .cd1 { background: #1A7A42; }
.cd2 { background: #9A5A00; } .cd3 { background: #A0203A; }
.cd4 { background: #0E7372; } .cd5 { background: #1A1A2E; }
.course-name-text { font-size: 14px; font-weight: 500; color: #1A1A2E; }

.level-pill {
    display: inline-block; font-size: 11px; font-weight: 600;
    padding: 3px 9px; border-radius: 99px;
    background: #F0EDE5; color: #4A4740;
    font-family: 'DM Mono', monospace;
}
.batch-text { font-size: 13px; color: #5C5A55; font-family: 'DM Mono', monospace; }

.action-group { display: flex; gap: 7px; }
.btn {
    display: inline-flex; align-items: center; gap: 5px;
    font-size: 12px; font-weight: 500; padding: 6px 12px;
    border-radius: 7px; border: 1px solid; text-decoration: none;
    transition: all 0.15s; white-space: nowrap;
    font-family: 'DM Sans', sans-serif;
}
.btn svg { width: 11px; height: 11px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
.btn-students   { background: #fff; color: #1A1A2E; border-color: #D8D5CC; }
.btn-students:hover { background: #F7F6F2; }
.btn-attendance { background: #1A1A2E; color: #E8E4D8; border-color: #1A1A2E; }
.btn-attendance:hover { background: #2D2D47; }

/* Empty */
.empty-row td { text-align: center; padding: 2.5rem; color: #A9A69D; font-size: 14px; }
</style>

@php
    $dotColors = ['cd0','cd1','cd2','cd3','cd4','cd5'];

    /* ── Build chart data from $courses ── */
    /* Attendance per course (last 6) */
    $chartLabels   = [];
    $chartStudents = [];
    foreach (($courses ?? collect())->take(6) as $c) {
        $chartLabels[]   = strlen($c->course_name) > 14 ? substr($c->course_name,0,12).'…' : $c->course_name;
        $chartStudents[] = 0; // replace 0 with your real relation e.g. $c->users()->count()
    }

    /* Weekly attendance for line chart — last 7 days */
    $weekLabels = [];
    $weekData   = [];
    for ($d = 6; $d >= 0; $d--) {
        $date = now()->subDays($d);
        $weekLabels[] = $date->format('D');
        $weekData[]   = \App\Models\Attendance::whereDate('created_at', $date->toDateString())->count();
    }
@endphp

<div class="dash">

    {{-- ── Top bar ── --}}
    <div class="top-bar anim">
        <div class="top-bar-left">
            <div class="page-icon">
                <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
            </div>
            <div>
                <div class="page-title">Teacher Dashboard</div>
                <div class="page-subtitle">Welcome back — here's your overview</div>
            </div>
        </div>
        <span class="date-chip">{{ now()->format('D, d M Y') }}</span>
    </div>

    {{-- ── Stats ── --}}
    <div class="stats-grid anim anim-1">
        <div class="stat-card c1">
            <div class="stat-icon si1">
                <svg viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            </div>
            <div class="stat-num">{{ $courseCount ?? 0 }}</div>
            <div class="stat-label">Courses</div>
            <div class="stat-trend trend-na">assigned to you</div>
        </div>

        <div class="stat-card c2">
            <div class="stat-icon si2">
                <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
            <div class="stat-num">{{ $studentsCount ?? 0 }}</div>
            <div class="stat-label">Students</div>
            <div class="stat-trend trend-up">across all courses</div>
        </div>

        <div class="stat-card c3">
            <div class="stat-icon si3">
                <svg viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
            </div>
            <div class="stat-num">{{ ($present ?? 0) + ($absent ?? 0) }}</div>
            <div class="stat-label">Attendance records</div>
            <div class="stat-trend trend-up">total logged</div>
        </div>

        <div class="stat-card c4">
            <div class="stat-icon si4">
                <svg viewBox="0 0 24 24"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
            </div>
            <div class="stat-num">{{ $avgGrade ? round($avgGrade, 1).'%' : '—' }}</div>
            <div class="stat-label">Avg. grade</div>
            <div class="stat-trend trend-na">across all subjects</div>
        </div>

        <div class="stat-card c1">
            <div class="stat-icon si2">
                <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            <div class="stat-num">{{ $present ?? 0 }}</div>
            <div class="stat-label">Present</div>
            <div class="stat-trend trend-up">in your courses</div>
        </div>

        <div class="stat-card c1">
            <div class="stat-icon si4">
                <svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </div>
            <div class="stat-num">{{ $absent ?? 0 }}</div>
            <div class="stat-label">Absent</div>
            <div class="stat-trend trend-na">in your courses</div>
        </div>
    </div>

    {{-- ── Charts ── --}}
    <div class="charts-row anim anim-2">

        {{-- Line: 7-day attendance trend --}}
        <div class="chart-card">
            <div class="chart-header">
                <div class="chart-title">Attendance trend</div>
            </div>
            <div class="chart-sub">Records logged — last 7 days</div>
            <div class="chart-wrap">
                <canvas id="lineChart"></canvas>
            </div>
        </div>

        {{-- Bar: students per course --}}
        <div class="chart-card">
            <div class="chart-header">
                <div class="chart-title">Students per course</div>
            </div>
            <div class="chart-sub">Enrolment breakdown by course</div>
            <div class="chart-wrap">
                <canvas id="barChart"></canvas>
            </div>
        </div>

    </div>

    {{-- ── Recent Courses Table ── --}}
    <div class="table-card anim anim-3">
        <div class="table-card-header">
            <div class="table-card-title">
                <svg viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                Recent Courses
            </div>
            <a href="{{ route('teacher.courses') }}" class="view-all">
                View all
                <svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
            </a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Course</th>
                    <th>Level</th>
                    <th>Batch</th>
                    <th>Students</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse(($courses ?? collect())->take(6) as $i => $course)
                    <tr>
                        <td>
                            <div class="course-cell">
                                <span class="course-dot {{ $dotColors[$i % 6] }}"></span>
                                <span class="course-name-text">{{ $course->course_name }}</span>
                            </div>
                        </td>
                        <td><span class="level-pill">L{{ $course->level }}</span></td>
                        <td><span class="batch-text">{{ $course->batch }}</span></td>
                        <td>
                            <span style="font-family:'DM Mono',monospace;font-size:13px;color:#1A1A2E;font-weight:500;">
                                {{ $studentsCount ?? '—' }}
                            </span>
                        </td>
                        <td>
                            <div class="action-group">
                                <a href="{{ route('teacher.students', $course->id) }}" class="btn btn-students">
                                    <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                                    Students
                                </a>
                                <a href="{{ route('teacher.attendance', $course->id) }}" class="btn btn-attendance">
                                    <svg viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/></svg>
                                    Attendance
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row"><td colspan="5">No courses assigned yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

<script>
const NAVY   = '#1A1A2E';
const GREEN  = '#1A7A42';
const BLUE   = '#2B52CC';
const AMBER  = '#9A5A00';
const MUTED  = '#E6E3DA';
const GRAY   = '#7A7870';

const weekLabels     = @json($weekLabels);
const weekData       = @json($weekData);
const courseLabels   = @json($chartLabels);
const studentCounts  = @json($chartStudents);

const sharedOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: { display: false },
        tooltip: {
            backgroundColor: NAVY,
            titleColor: '#E8E4D8',
            bodyColor: '#C0BDB5',
            padding: 10,
            cornerRadius: 8,
            titleFont: { family: "'DM Mono', monospace", size: 12 },
            bodyFont:  { family: "'DM Mono', monospace", size: 12 },
        }
    },
    scales: {
        x: {
            grid: { display: false },
            border: { display: false },
            ticks: { color: GRAY, font: { family: "'DM Sans', sans-serif", size: 11 } }
        },
        y: {
            grid: { color: '#F0EDE5', drawBorder: false },
            border: { display: false, dash: [4,4] },
            ticks: { color: GRAY, font: { family: "'DM Mono', monospace", size: 11 }, stepSize: 1 }
        }
    }
};

/* ── Line chart ── */
new Chart(document.getElementById('lineChart'), {
    type: 'line',
    data: {
        labels: weekLabels,
        datasets: [{
            data: weekData,
            borderColor: NAVY,
            backgroundColor: 'rgba(26,26,46,0.06)',
            borderWidth: 2,
            pointBackgroundColor: NAVY,
            pointRadius: 4,
            pointHoverRadius: 6,
            tension: 0.4,
            fill: true,
        }]
    },
    options: { ...sharedOptions }
});

/* ── Bar chart ── */
new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: {
        labels: courseLabels,
        datasets: [{
            data: studentCounts,
            backgroundColor: [
                'rgba(43,82,204,0.85)',
                'rgba(26,122,66,0.85)',
                'rgba(154,90,0,0.85)',
                'rgba(160,32,58,0.85)',
                'rgba(14,115,114,0.85)',
                'rgba(26,26,46,0.85)',
            ],
            borderRadius: 7,
            borderSkipped: false,
        }]
    },
    options: {
        ...sharedOptions,
        scales: {
            ...sharedOptions.scales,
            x: { ...sharedOptions.scales.x, ticks: { ...sharedOptions.scales.x.ticks, maxRotation: 30 } }
        }
    }
});
</script>

@endsection