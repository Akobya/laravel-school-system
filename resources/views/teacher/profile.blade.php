@extends('teacher.layout')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

.profile-page {
    font-family: 'DM Sans', sans-serif;
    max-width: 860px;
}

@keyframes fadeUp {
    from { opacity: 0; transform: translateY(12px); }
    to   { opacity: 1; transform: translateY(0); }
}
.anim   { animation: fadeUp 0.4s ease both; }
.anim-1 { animation-delay: 0.05s; }
.anim-2 { animation-delay: 0.12s; }
.anim-3 { animation-delay: 0.18s; }

/* ── Page header ── */
.page-header { margin-bottom: 1.75rem; }
.page-title    { font-size: 21px; font-weight: 600; color: #1A1A2E; letter-spacing: -0.02em; }
.page-subtitle { font-size: 13px; color: #7A7870; margin-top: 3px; }

/* ── Hero card ── */
.hero-card {
    background: #fff;
    border: 1px solid #E6E3DA;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(0,0,0,0.04), 0 6px 20px rgba(0,0,0,0.05);
    margin-bottom: 16px;
}

.hero-banner {
    height: 110px;
    background: linear-gradient(135deg, #1A1A2E 0%, #2D2D5E 50%, #1A3A5E 100%);
    position: relative;
    overflow: hidden;
}

.hero-banner::before {
    content: '';
    position: absolute; inset: 0;
    background-image:
        linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
    background-size: 28px 28px;
}

.hero-body {
    padding: 0 28px 28px;
    display: flex;
    align-items: flex-end;
    gap: 20px;
    flex-wrap: wrap;
}

/* Avatar */
.avatar-wrap {
    margin-top: -44px;
    position: relative;
    flex-shrink: 0;
}
.avatar-img {
    width: 90px; height: 90px;
    border-radius: 50%; object-fit: cover;
    border: 4px solid #fff;
    box-shadow: 0 2px 12px rgba(0,0,0,0.12);
    display: block;
}
.avatar-init {
    width: 90px; height: 90px;
    border-radius: 50%;
    background: #EBF1FF;
    color: #2B52CC;
    border: 4px solid #fff;
    box-shadow: 0 2px 12px rgba(0,0,0,0.12);
    display: flex; align-items: center; justify-content: center;
    font-size: 26px; font-weight: 600;
    font-family: 'DM Mono', monospace;
}
.online-dot {
    position: absolute; bottom: 4px; right: 4px;
    width: 14px; height: 14px; border-radius: 50%;
    background: #1A7A42; border: 2px solid #fff;
}

/* Hero text */
.hero-info { padding-top: 14px; flex: 1; min-width: 0; }
.hero-name  { font-size: 20px; font-weight: 600; color: #1A1A2E; letter-spacing: -0.02em; }
.hero-role  { font-size: 13px; color: #7A7870; margin-top: 3px; }
.hero-tags  { display: flex; flex-wrap: wrap; gap: 7px; margin-top: 10px; }
.hero-tag {
    display: inline-flex; align-items: center; gap: 5px;
    font-size: 12px; font-weight: 500; padding: 4px 10px;
    border-radius: 99px; border: 1px solid;
}
.tag-dept   { background: #EBF1FF; color: #2B52CC; border-color: #BFD0F8; }
.tag-badge  { background: #F0EDE5; color: #4A4740; border-color: #E0DDD5; font-family: 'DM Mono', monospace; }
.tag-level  { background: #E8F7EE; color: #1A7A42; border-color: #B8E8C8; }
.tag-batch  { background: #FEF3E2; color: #9A5A00; border-color: #F8D99B; }

/* ── Stats row ── */
.stats-row {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    margin-bottom: 16px;
}
@media (max-width: 600px) { .stats-row { grid-template-columns: 1fr; } }

.stat-mini {
    background: #fff; border: 1px solid #E6E3DA; border-radius: 14px;
    padding: 16px 18px; text-align: center;
    position: relative; overflow: hidden;
}
.stat-mini::before {
    content: ''; position: absolute; top: 0; left: 0; right: 0;
    height: 3px;
}
.sm-1::before { background: #1A1A2E; }
.sm-2::before { background: #1A7A42; }
.sm-3::before { background: #2B52CC; }
.stat-mini-num   { font-size: 26px; font-weight: 600; color: #1A1A2E; font-family: 'DM Mono', monospace; }
.stat-mini-label { font-size: 11px; color: #7A7870; text-transform: uppercase; letter-spacing: 0.07em; margin-top: 4px; }

/* ── Info grid ── */
.info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}
@media (max-width: 600px) { .info-grid { grid-template-columns: 1fr; } }

.info-card {
    background: #fff;
    border: 1px solid #E6E3DA;
    border-radius: 14px;
    padding: 18px 20px;
    display: flex; align-items: center; gap: 14px;
}
.info-icon {
    width: 40px; height: 40px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.info-icon svg { width: 17px; height: 17px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
.ii-blue   { background: #EBF1FF; color: #2B52CC; }
.ii-green  { background: #E8F7EE; color: #1A7A42; }
.ii-amber  { background: #FEF3E2; color: #9A5A00; }
.ii-navy   { background: #F0EDE5; color: #1A1A2E; }
.ii-teal   { background: #E5F5F4; color: #0E7372; }
.ii-rose   { background: #FEEBEF; color: #A0203A; }

.info-label { font-size: 11px; font-weight: 600; color: #A9A69D; text-transform: uppercase; letter-spacing: 0.07em; }
.info-value { font-size: 14px; font-weight: 500; color: #1A1A2E; margin-top: 2px; }
.info-value.mono { font-family: 'DM Mono', monospace; font-size: 13.5px; }
</style>

@php
    $user     = auth()->user();
    $initials = implode('', array_map(
        fn($w) => strtoupper(substr($w, 0, 1)),
        array_slice(explode(' ', $user->name), 0, 2)
    ));

    $courseCount     = \App\Models\Course::where('teacher_id', $user->id)->count();
    $attendanceCount = \App\Models\Attendance::whereIn(
        'course_id',
        \App\Models\Course::where('teacher_id', $user->id)->pluck('id')
    )->count();
    $avgGrade = round(\App\Models\Grade::avg('score') ?? 0, 1);
@endphp

<div class="profile-page">

    {{-- ── Page header ── --}}
    <div class="page-header anim">
        <div class="page-title">My Profile</div>
        <div class="page-subtitle">Your personal information and teaching summary</div>
    </div>

    {{-- ── Hero card ── --}}
    <div class="hero-card anim anim-1">
        <div class="hero-banner"></div>
        <div class="hero-body">

            <div class="avatar-wrap">
                @if($user->photo)
                    <img class="avatar-img"
                         src="{{ asset('storage/' . $user->photo) }}"
                         alt="{{ $user->name }}">
                @else
                    <div class="avatar-init">{{ $initials }}</div>
                @endif
                <span class="online-dot" title="Active"></span>
            </div>

            <div class="hero-info">
                <div class="hero-name">{{ $user->name }}</div>
                <div class="hero-role">Teacher &nbsp;·&nbsp; {{ $user->department->dept_name ?? 'N/A' }}</div>
                <div class="hero-tags">
                    <span class="hero-tag tag-badge">{{ $user->badge_id }}</span>
                    <span class="hero-tag tag-dept">{{ $user->department->dept_name ?? 'N/A' }}</span>
                    @if($user->level)
                        <span class="hero-tag tag-level">Level {{ $user->level }}</span>
                    @endif
                    @if($user->batch)
                        <span class="hero-tag tag-batch">Batch {{ $user->batch }}</span>
                    @endif
                </div>
            </div>

        </div>
    </div>

    {{-- ── Stats ── --}}
    <div class="stats-row anim anim-2">
        <div class="stat-mini sm-1">
            <div class="stat-mini-num">{{ $courseCount }}</div>
            <div class="stat-mini-label">Courses assigned</div>
        </div>
        <div class="stat-mini sm-2">
            <div class="stat-mini-num">{{ $attendanceCount }}</div>
            <div class="stat-mini-label">Attendance records</div>
        </div>
        <div class="stat-mini sm-3">
            <div class="stat-mini-num">{{ $avgGrade }}%</div>
            <div class="stat-mini-label">Avg. grade</div>
        </div>
    </div>

    {{-- ── Info grid ── --}}
    <div class="info-grid anim anim-3">

        <div class="info-card">
            <div class="info-icon ii-navy">
                <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </div>
            <div>
                <div class="info-label">Full name</div>
                <div class="info-value">{{ $user->name }}</div>
            </div>
        </div>

        <div class="info-card">
            <div class="info-icon ii-blue">
                <svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            </div>
            <div>
                <div class="info-label">Email address</div>
                <div class="info-value mono">{{ $user->email }}</div>
            </div>
        </div>

        <div class="info-card">
            <div class="info-icon ii-amber">
                <svg viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
            </div>
            <div>
                <div class="info-label">Badge ID</div>
                <div class="info-value mono">{{ $user->badge_id }}</div>
            </div>
        </div>

        <div class="info-card">
            <div class="info-icon ii-teal">
                <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            </div>
            <div>
                <div class="info-label">Department</div>
                <div class="info-value">{{ $user->department->dept_name ?? 'N/A' }}</div>
            </div>
        </div>

        <div class="info-card">
            <div class="info-icon ii-green">
                <svg viewBox="0 0 24 24"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
            </div>
            <div>
                <div class="info-label">Level</div>
                <div class="info-value mono">{{ $user->level ?? 'N/A' }}</div>
            </div>
        </div>

        <div class="info-card">
            <div class="info-icon ii-rose">
                <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            </div>
            <div>
                <div class="info-label">Batch</div>
                <div class="info-value mono">{{ $user->batch ?? 'N/A' }}</div>
            </div>
        </div>

    </div>

</div>

@endsection