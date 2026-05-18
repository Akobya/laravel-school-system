@extends('alumni.layout')

@section('title', 'Alumni Details — ' . ($alumni->user->name ?? 'Record'))

@section('content')

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

.page { font-family: 'DM Sans', sans-serif; max-width: 1060px; }

@keyframes fadeUp {
    from { opacity: 0; transform: translateY(14px); }
    to   { opacity: 1; transform: translateY(0); }
}
.anim   { animation: fadeUp 0.45s ease both; }
.anim-1 { animation-delay: 0.06s; }
.anim-2 { animation-delay: 0.12s; }
.anim-3 { animation-delay: 0.18s; }
.anim-4 { animation-delay: 0.24s; }
.anim-5 { animation-delay: 0.30s; }

/* ── Back bar ── */
.back-bar {
    display: flex; align-items: center; justify-content: space-between;
    flex-wrap: wrap; gap: 10px; margin-bottom: 20px;
}
.back-link {
    display: inline-flex; align-items: center; gap: 6px;
    font-size: 13px; font-weight: 500; color: #7A7870;
    text-decoration: none; transition: color 0.15s;
}
.back-link:hover { color: #1A1A2E; }
.back-link svg { width: 14px; height: 14px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
.action-group { display: flex; gap: 8px; flex-wrap: wrap; }

.btn {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 8px 16px; border-radius: 9px; font-size: 13px; font-weight: 500;
    text-decoration: none; border: 1px solid; cursor: pointer;
    transition: all 0.15s; font-family: 'DM Sans', sans-serif;
}
.btn svg { width: 13px; height: 13px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
.btn-edit   { background: #FEF3E2; color: #9A5A00; border-color: #F6D9A0; }
.btn-edit:hover { background: #FDEBC8; }
.btn-delete { background: #FEEBEF; color: #A0203A; border-color: #F5BAC5; }
.btn-delete:hover { background: #FDD8E0; }

/* ── Profile hero ── */
.profile-hero {
    background: linear-gradient(135deg, #0F0F1A 0%, #1A1400 55%, #2A1F00 100%);
    border-radius: 20px; overflow: hidden;
    margin-bottom: 16px; position: relative;
}
.profile-hero::before {
    content: '';
    position: absolute; inset: 0;
    background-image:
        linear-gradient(rgba(154,90,0,0.07) 1px, transparent 1px),
        linear-gradient(90deg, rgba(154,90,0,0.07) 1px, transparent 1px);
    background-size: 28px 28px;
}
.profile-hero-orb {
    position: absolute; right: -60px; top: -60px;
    width: 280px; height: 280px; border-radius: 50%;
    background: radial-gradient(circle, rgba(154,90,0,0.18) 0%, transparent 70%);
    pointer-events: none;
}
.profile-hero-inner {
    position: relative; z-index: 2;
    display: flex; align-items: center; gap: 24px;
    padding: 30px 32px; flex-wrap: wrap;
}
.profile-avatar-img {
    width: 82px; height: 82px; border-radius: 50%;
    object-fit: cover; border: 3px solid rgba(246,173,85,0.5); display: block; flex-shrink: 0;
}
.profile-avatar-init {
    width: 82px; height: 82px; border-radius: 50%; flex-shrink: 0;
    background: rgba(154,90,0,0.25); border: 3px solid rgba(246,173,85,0.4);
    display: flex; align-items: center; justify-content: center;
    font-size: 28px; font-weight: 600; color: #F6AD55; font-family: 'DM Mono', monospace;
}
.profile-info { flex: 1; min-width: 200px; }
.profile-name  { font-size: 22px; font-weight: 600; color: #fff; letter-spacing: -0.02em; }
.profile-job   { font-size: 13.5px; color: rgba(246,173,85,0.85); margin-top: 4px; }
.profile-co    { font-size: 12px; color: rgba(255,255,255,0.4); margin-top: 2px; font-family: 'DM Mono', monospace; }
.profile-tags  { display: flex; flex-wrap: wrap; gap: 7px; margin-top: 14px; }
.ptag {
    display: inline-flex; align-items: center; gap: 5px;
    font-size: 11px; font-weight: 600; padding: 4px 10px;
    border-radius: 99px; border: 1px solid; font-family: 'DM Mono', monospace;
}
.ptag svg { width: 9px; height: 9px; stroke: currentColor; fill: none; stroke-width: 2.5; stroke-linecap: round; stroke-linejoin: round; }
.pt-batch    { background: rgba(255,255,255,0.07); color: rgba(255,255,255,0.65); border-color: rgba(255,255,255,0.15); }
.pt-emp-yes  { background: rgba(26,122,66,0.25);  color: #68D391; border-color: rgba(104,211,145,0.3); }
.pt-emp-no   { background: rgba(160,32,58,0.25);  color: #F687B3; border-color: rgba(246,135,179,0.3); }
.pt-coc-pass { background: rgba(43,82,204,0.25);  color: #7B9FF9; border-color: rgba(123,159,249,0.3); }
.pt-coc-fail { background: rgba(160,32,58,0.25);  color: #F687B3; border-color: rgba(246,135,179,0.3); }
.pt-status   { background: rgba(14,115,114,0.25); color: #4FD1C5; border-color: rgba(79,209,197,0.3); }
.pt-loc      { background: rgba(154,90,0,0.20);   color: #F6AD55; border-color: rgba(246,173,85,0.3); }

/* ── Grid ── */
.detail-grid {
    display: grid; grid-template-columns: 1fr 1fr;
    gap: 14px; margin-bottom: 14px;
}
@media (max-width: 700px) { .detail-grid { grid-template-columns: 1fr; } }

/* ── Info card ── */
.info-card {
    background: #fff; border: 1px solid #E6E3DA; border-radius: 16px;
    overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.03);
    transition: box-shadow 0.18s;
}
.info-card:hover { box-shadow: 0 4px 18px rgba(0,0,0,0.07); }
.info-card-header {
    display: flex; align-items: center; gap: 10px;
    padding: 15px 20px; border-bottom: 1px solid #F0EDE5;
}
.ici { width: 30px; height: 30px; border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.ici svg { width: 14px; height: 14px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
.ici-amber { background: #FEF3E2; color: #9A5A00; }
.ici-blue  { background: #EBF1FF; color: #2B52CC; }
.ici-green { background: #E8F7EE; color: #1A7A42; }
.ici-teal  { background: #E6FFFA; color: #0E7372; }
.icard-title { font-size: 13px; font-weight: 600; color: #1A1A2E; }

.info-row {
    display: flex; align-items: flex-start;
    padding: 11px 20px; border-bottom: 1px solid #F7F6F2;
}
.info-row:last-child { border-bottom: none; }
.info-key {
    width: 118px; flex-shrink: 0;
    font-size: 11px; font-weight: 600; color: #A9A69D;
    text-transform: uppercase; letter-spacing: 0.06em; padding-top: 2px;
}
.info-val { flex: 1; font-size: 13.5px; color: #1A1A2E; font-weight: 500; word-break: break-word; }
.info-val.muted { color: #A9A69D; font-weight: 400; font-style: italic; }
.info-val.mono  { font-family: 'DM Mono', monospace; font-size: 12.5px; }

/* Pills */
.pill {
    display: inline-flex; align-items: center; gap: 4px;
    font-size: 11px; font-weight: 600; padding: 3px 9px; border-radius: 99px;
}
.pill svg { width: 9px; height: 9px; stroke: currentColor; fill: none; stroke-width: 2.5; stroke-linecap: round; stroke-linejoin: round; }
.pill-green { background: #E8F7EE; color: #1A7A42; }
.pill-red   { background: #FEEBEF; color: #A0203A; }
.pill-blue  { background: #EBF1FF; color: #2B52CC; }
.pill-amber { background: #FEF3E2; color: #9A5A00; }
.pill-teal  { background: #E6FFFA; color: #0E7372; }
.pill-gray  { background: #F0EDE5; color: #5C5A55; }

/* Bio */
.bio-text { padding: 16px 20px; font-size: 13.5px; color: #3A3835; line-height: 1.75; }
.bio-text.empty { color: #A9A69D; font-style: italic; }

/* Album */
.album-grid {
    display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
    gap: 10px; padding: 16px 20px;
}
.album-img-wrap {
    aspect-ratio: 1; border-radius: 10px; overflow: hidden;
    border: 1px solid #E6E3DA; cursor: pointer; position: relative;
    transition: transform 0.18s, box-shadow 0.18s;
}
.album-img-wrap:hover { transform: scale(1.03); box-shadow: 0 6px 20px rgba(0,0,0,0.12); }
.album-img-wrap img { width: 100%; height: 100%; object-fit: cover; display: block; }
.album-overlay {
    position: absolute; inset: 0; background: rgba(15,15,26,0);
    display: flex; align-items: center; justify-content: center;
    transition: background 0.18s;
}
.album-img-wrap:hover .album-overlay { background: rgba(15,15,26,0.35); }
.album-overlay svg { width: 22px; height: 22px; stroke: #fff; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; opacity: 0; transition: opacity 0.18s; }
.album-img-wrap:hover .album-overlay svg { opacity: 1; }

/* Lightbox */
.lightbox {
    display: none; position: fixed; inset: 0; z-index: 1000;
    background: rgba(0,0,0,0.88); align-items: center; justify-content: center;
    backdrop-filter: blur(6px);
}
.lightbox.open { display: flex; }
.lightbox img { max-width: 88vw; max-height: 88vh; border-radius: 12px; object-fit: contain; }
.lb-close {
    position: absolute; top: 20px; right: 24px;
    width: 38px; height: 38px; border-radius: 50%;
    background: rgba(255,255,255,0.12); border: none; cursor: pointer;
    display: flex; align-items: center; justify-content: center; color: #fff;
    transition: background 0.15s;
}
.lb-close:hover { background: rgba(255,255,255,0.22); }
.lb-close svg { width: 16px; height: 16px; stroke: currentColor; fill: none; stroke-width: 2.5; stroke-linecap: round; stroke-linejoin: round; }
</style>

@php
    $user     = $alumni->user;
    $initials = $user
        ? implode('', array_map(fn($w) => strtoupper(substr($w,0,1)), array_slice(explode(' ', $user->name), 0, 2)))
        : 'AL';
@endphp

<div class="page">

    {{-- Back bar --}}
    <div class="back-bar anim">
        <a href="{{ route('alumni.index') }}" class="back-link">
            <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
            Back to Alumni Records
        </a>
        <div class="action-group">
            <a href="{{ route('alumni.edit', $alumni->id) }}" class="btn btn-edit">
                <svg viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                Edit
            </a>
            <form action="{{ route('alumni.destroy', $alumni->id) }}" method="POST" style="display:inline"
                  onsubmit="return confirm('Delete this alumni record?')">
                @csrf @method('DELETE')
                <button class="btn btn-delete" type="submit">
                    <svg viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                    Delete
                </button>
            </form>
        </div>
    </div>

    {{-- Profile hero --}}
    <div class="profile-hero anim anim-1">
        <div class="profile-hero-orb"></div>
        <div class="profile-hero-inner">
            @if($user && $user->photo)
                <img class="profile-avatar-img" src="{{ asset('storage/' . $user->photo) }}" alt="{{ $user->name }}">
            @else
                <div class="profile-avatar-init">{{ $initials }}</div>
            @endif
            <div class="profile-info">
                <div class="profile-name">{{ $user->name ?? 'Unknown Alumni' }}</div>
                <div class="profile-job">{{ $alumni->job_title }}</div>
                <div class="profile-co">@ {{ $alumni->company_name }}</div>
                <div class="profile-tags">
                    @if($user && $user->batch)
                        <span class="ptag pt-batch">
                            <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                            Batch {{ $user->batch }}
                        </span>
                    @endif
                    @if($alumni->job_status === 'yes')
                        <span class="ptag pt-emp-yes"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>Employed</span>
                    @else
                        <span class="ptag pt-emp-no"><svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>Not Employed</span>
                    @endif
                    @if($alumni->coc_pass === 'pass')
                        <span class="ptag pt-coc-pass"><svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>COC Passed</span>
                    @else
                        <span class="ptag pt-coc-fail"><svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>COC Failed</span>
                    @endif
                    @if($alumni->current_status)
                        <span class="ptag pt-status">
                            <svg viewBox="0 0 24 24"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                            {{ ucfirst($alumni->current_status) }}
                        </span>
                    @endif
                    @if($alumni->location)
                        <span class="ptag pt-loc">
                            <svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            {{ $alumni->location }}
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Detail grid --}}
    <div class="detail-grid anim anim-2">

        {{-- Personal --}}
        <div class="info-card">
            <div class="info-card-header">
                <div class="ici ici-amber">
                    <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                </div>
                <div class="icard-title">Personal Information</div>
            </div>
            <div class="info-row">
                <div class="info-key">Full Name</div>
                <div class="info-val">{{ $user->name ?? '—' }}</div>
            </div>
            <div class="info-row">
                <div class="info-key">Email</div>
                <div class="info-val mono">{{ $user->email ?? '—' }}</div>
            </div>
            <div class="info-row">
                <div class="info-key">Badge ID</div>
                <div class="info-val mono">{{ $user->badge_id ?? '—' }}</div>
            </div>
            <div class="info-row">
                <div class="info-key">Batch</div>
                <div class="info-val mono">{{ $user->batch ?? '—' }}</div>
            </div>
            <div class="info-row">
                <div class="info-key">Location</div>
                <div class="info-val">{{ $alumni->location ?: '—' }}</div>
            </div>
            <div class="info-row">
                <div class="info-key">Coordinates</div>
                <div class="info-val mono" style="font-size:11.5px;">{{ $alumni->location_coordinates ?: '—' }}</div>
            </div>
        </div>

        {{-- Career --}}
        <div class="info-card">
            <div class="info-card-header">
                <div class="ici ici-blue">
                    <svg viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                </div>
                <div class="icard-title">Career Information</div>
            </div>
            <div class="info-row">
                <div class="info-key">Job Title</div>
                <div class="info-val">{{ $alumni->job_title }}</div>
            </div>
            <div class="info-row">
                <div class="info-key">Company</div>
                <div class="info-val">{{ $alumni->company_name }}</div>
            </div>
            <div class="info-row">
                <div class="info-key">Job Status</div>
                <div class="info-val">
                    @if($alumni->job_status === 'yes')
                        <span class="pill pill-green"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>Employed</span>
                    @else
                        <span class="pill pill-gray">Not Employed</span>
                    @endif
                </div>
            </div>
            <div class="info-row">
                <div class="info-key">COC Result</div>
                <div class="info-val">
                    @if($alumni->coc_pass === 'pass')
                        <span class="pill pill-blue"><svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>Passed</span>
                    @else
                        <span class="pill pill-red"><svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>Failed</span>
                    @endif
                </div>
            </div>
            <div class="info-row">
                <div class="info-key">Current Status</div>
                <div class="info-val">
                    @php $cs = $alumni->current_status; @endphp
                    @if($cs === 'worker')     <span class="pill pill-teal">Worker</span>
                    @elseif($cs === 'student') <span class="pill pill-blue">Student</span>
                    @elseif($cs === 'both')    <span class="pill pill-amber">Worker + Student</span>
                    @else                      <span class="info-val muted">—</span>
                    @endif
                </div>
            </div>
            <div class="info-row">
                <div class="info-key">Object Title</div>
                <div class="info-val">{{ $alumni->object_title ?: '—' }}</div>
            </div>
        </div>

    </div>

    {{-- Bio --}}
    <div class="info-card anim anim-3" style="margin-bottom:14px;">
        <div class="info-card-header">
            <div class="ici ici-teal">
                <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
            </div>
            <div class="icard-title">Biography</div>
        </div>
        <div class="bio-text {{ $alumni->bio ? '' : 'empty' }}">
            {{ $alumni->bio ?: 'No biography provided for this alumni.' }}
        </div>
    </div>

    {{-- Map --}}
    @if($alumni->location_coordinates)
    @php
        $coords = explode(',', $alumni->location_coordinates);
        $lat = trim($coords[0] ?? '');
        $lng = trim($coords[1] ?? '');
    @endphp
    <div class="info-card anim anim-3" style="margin-bottom:14px;">
        <div class="info-card-header">
            <div class="ici ici-green">
                <svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            </div>
            <div class="icard-title">Location Map</div>
        </div>
        @if($lat && $lng)
            <iframe
                width="100%" height="220"
                style="border:none; display:block;"
                src="https://maps.google.com/maps?q={{ $lat }},{{ $lng }}&z=14&output=embed"
                loading="lazy">
            </iframe>
        @else
            <div style="padding:2rem; text-align:center; color:#A9A69D; font-size:13px;">
                Invalid coordinate format: {{ $alumni->location_coordinates }}
            </div>
        @endif
    </div>
    @endif

    {{-- Album --}}
    @if($alumni->album && count($alumni->album))
    <div class="info-card anim anim-4" style="margin-bottom:14px;">
        <div class="info-card-header">
            <div class="ici ici-amber">
                <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
            </div>
            <div class="icard-title">Photo Album &nbsp;·&nbsp; {{ count($alumni->album) }} photo{{ count($alumni->album) !== 1 ? 's' : '' }}</div>
        </div>
        <div class="album-grid">
            @foreach($alumni->album as $photo)
                <div class="album-img-wrap" onclick="openLb('{{ asset('storage/' . $photo) }}')">
                    <img src="{{ asset('storage/' . $photo) }}" alt="Album photo" loading="lazy">
                    <div class="album-overlay">
                        <svg viewBox="0 0 24 24"><path d="M1 6s4-4 11-4 11 4 11 4"/><path d="M1 18s4 4 11 4 11-4 11-4"/><circle cx="12" cy="12" r="3"/></svg>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif

</div>

{{-- Lightbox --}}
<div class="lightbox" id="lb" onclick="closeLb()">
    <button class="lb-close" onclick="closeLb()">
        <svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
    </button>
    <img id="lbImg" src="" alt="">
</div>

<script>
function openLb(src) {
    document.getElementById('lbImg').src = src;
    document.getElementById('lb').classList.add('open');
    document.body.style.overflow = 'hidden';
}
function closeLb() {
    document.getElementById('lb').classList.remove('open');
    document.body.style.overflow = '';
}
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeLb(); });
</script>

@endsection