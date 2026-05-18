@extends('alumni.layout')

@section('title', 'Edit Alumni Record')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

<style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    .alumni-edit-page {
        font-family: 'DM Sans', sans-serif;
        padding: 2.5rem 2rem;
        min-height: 100vh;
        background: #F7F6F2;
    }

    /* ── Header ── */
    .page-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        margin-bottom: 2rem;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .page-header-left { display: flex; align-items: center; gap: 14px; }

    .page-icon {
        width: 46px; height: 46px;
        background: #1A1A2E;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }

    .page-icon svg { width: 22px; height: 22px; stroke: #E8E4D8; fill: none; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }

    .page-title { font-size: 22px; font-weight: 600; color: #1A1A2E; letter-spacing: -0.02em; }
    .page-subtitle { font-size: 13px; color: #7A7870; margin-top: 2px; font-weight: 400; }

    /* ── Form Card ── */
    .form-card {
        background: #fff;
        border: 1px solid #E6E3DA;
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.04), 0 4px 12px rgba(0,0,0,0.04);
        max-width: 1000px;
        margin: 0 auto;
    }

    /* ── Form Layout ── */
    .form-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.25rem;
    }

    .full-width {
        grid-column: 1 / -1;
    }

    /* ── Form Controls ── */
    .form-group { margin-bottom: 0.5rem; }

    .form-group label {
        display: block;
        font-size: 12.5px;
        font-weight: 600;
        color: #1A1A2E;
        margin-bottom: 4px;
    }

    .form-control, .form-control-file {
        width: 100%;
        padding: 8px 12px;
        font-size: 13px;
        font-family: 'DM Sans', sans-serif;
        color: #1A1A2E;
        background: #F8F7F3;
        border: 1px solid #D8D5CC;
        border-radius: 6px;
        outline: none;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .form-control:focus {
        border-color: #2B52CC;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(43, 82, 204, 0.15);
    }

    textarea.form-control { resize: vertical; min-height: 38px; }

    /* ── Actions ── */
    .form-actions {
        display: flex;
        justify-content: flex-end;
        margin-top: 1.5rem;
        gap: 12px;
    }

    .btn-submit {
        background: #9A5A00;
        color: #FEF3E2;
        border: 1px solid #9A5A00;
        padding: 9px 18px;
        font-size: 12.5px;
        font-weight: 500;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.15s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-family: 'DM Sans', sans-serif;
    }

    .btn-submit:hover {
        background: #804B00;
        border-color: #804B00;
        transform: translateY(-1px);
    }

    .btn-secondary {
        background: #fff;
        color: #5C5A55;
        border: 1px solid #D8D5CC;
        padding: 9px 18px;
        font-size: 12.5px;
        font-weight: 500;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.15s ease;
        text-decoration: none;
    }

    .btn-secondary:hover {
        background: #F7F6F2;
        border-color: #B8B5AC;
        transform: translateY(-1px);
    }

    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .form-card { animation: fadeUp 0.4s ease both; }

    @media (max-width: 900px) {
        .form-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 600px) {
        .alumni-edit-page { padding: 1.5rem 1rem; }
        .form-card { padding: 1.25rem; }
        .form-grid {
            grid-template-columns: 1fr;
        }
        .page-header { flex-direction: column; align-items: stretch; }
    }
</style>

<div class="alumni-edit-page">

    @if($errors->any())
        <div class="alert alert-danger" style="margin-bottom:1.5rem; padding:10px 16px; background:#FEEBEF; color:#A0203A; border-radius:8px;">
            <ul style="list-style-type: none; padding-left: 0;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Page Header --}}
    <div class="page-header">
        <div class="page-header-left">
            <div class="page-icon" style="background: #9A5A00;">
                <svg viewBox="0 0 24 24">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                </svg>
            </div>
            <div>
                <div class="page-title">Edit Alumni Record</div>
                <div class="page-subtitle">Make adjustments to the alumni data</div>
            </div>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="form-card">
        <form action="{{ route('alumni.update', $alumni->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-grid">
                {{-- Batch --}}
                <div class="form-group">
                    <label for="batch">Select Batch (Year)</label>
                    <select name="batch" id="batch" class="form-control" required>
                        <option value="">Select a batch year</option>
                        @foreach($batches as $batch)
                            <option value="{{ $batch }}"
                                {{ $alumni->user->batch == $batch ? 'selected' : '' }}>
                                {{ $batch }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Student --}}
                <div class="form-group">
                    <label for="user_id">Select Student</label>
                    <select name="user_id" id="user_id" class="form-control" required>
                        <option value="{{ $alumni->user_id }}">{{ $alumni->user->name ?? 'Current Student' }}</option>
                    </select>
                </div>

                {{-- Job Title --}}
                <div class="form-group">
                    <label for="job_title">Job Title</label>
                    <input type="text" name="job_title" id="job_title" class="form-control"
                           value="{{ old('job_title', $alumni->job_title) }}" required>
                </div>

                {{-- Company --}}
                <div class="form-group">
                    <label for="company_name">Company Name</label>
                    <input type="text" name="company_name" id="company_name" class="form-control"
                           value="{{ old('company_name', $alumni->company_name) }}" required>
                </div>

                {{-- Location --}}
                <div class="form-group">
                    <label for="location">Location</label>
                    <input type="text" name="location" id="location" class="form-control"
                           value="{{ old('location', $alumni->location) }}">
                </div>

                {{-- COC --}}
                <div class="form-group">
                    <label for="coc_pass">COC Status</label>
                    <select name="coc_pass" id="coc_pass" class="form-control">
                        <option value="pass" {{ $alumni->coc_pass === 'pass' ? 'selected' : '' }}>Pass</option>
                        <option value="fail" {{ $alumni->coc_pass === 'fail' ? 'selected' : '' }}>Fail</option>
                    </select>
                </div>

                {{-- Job Status --}}
                <div class="form-group">
                    <label for="job_status">Job Status</label>
                    <select name="job_status" id="job_status" class="form-control">
                        <option value="yes" {{ $alumni->job_status === 'yes' ? 'selected' : '' }}>Yes</option>
                        <option value="no" {{ $alumni->job_status === 'no' ? 'selected' : '' }}>No</option>
                    </select>
                </div>

                {{-- Current Status --}}
                <div class="form-group">
                    <label for="current_status">Current Status</label>
                    <select name="current_status" id="current_status" class="form-control">
                        <option value="worker" {{ $alumni->current_status === 'worker' ? 'selected' : '' }}>Worker</option>
                        <option value="student" {{ $alumni->current_status === 'student' ? 'selected' : '' }}>Student</option>
                        <option value="both" {{ $alumni->current_status === 'both' ? 'selected' : '' }}>Both</option>
                    </select>
                </div>

                {{-- Object Title --}}
                <div class="form-group">
                    <label for="object_title">Object Title</label>
                    <input type="text" name="object_title" id="object_title" class="form-control"
                           value="{{ old('object_title', $alumni->object_title) }}">
                </div>

                {{-- Coordinates --}}
                <div class="form-group">
                    <label for="location_coordinates">Location Coordinates</label>
                    <input type="text" name="location_coordinates" id="location_coordinates" class="form-control"
                           value="{{ old('location_coordinates', $alumni->location_coordinates) }}">
                </div>

                {{-- Album --}}
                <div class="form-group full-width">
                    <label for="album">Album (Add more photos)</label>
                    <input type="file" name="album[]" id="album" class="form-control-file" multiple>
                    @if($alumni->album && count($alumni->album))
                        <div class="mt-2 d-flex flex-wrap" style="gap: 8px;">
                            @foreach($alumni->album as $photo)
                                <img src="{{ asset('storage/' . $photo) }}"
                                     style="width:60px;height:60px;object-fit:cover;border-radius:6px;border:1px solid #D8D5CC;" alt="">
                            @endforeach
                        </div>
                        <small style="display:block; margin-top:4px; font-size:11px; color:#7A7870;">Uploading new photos will replace the current ones.</small>
                    @endif
                </div>

                {{-- Bio --}}
                <div class="form-group full-width">
                    <label for="bio">Bio</label>
                    <textarea name="bio" id="bio" class="form-control" rows="2">{{ old('bio', $alumni->bio) }}</textarea>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('alumni.index') }}" class="btn-secondary">Back</a>
                <button type="submit" class="btn-submit">
                    <svg viewBox="0 0 24 24" width="14" height="14" stroke="currentColor" fill="none" stroke-width="2">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                        <polyline points="17 21 17 13 7 13 7 21"></polyline>
                        <polyline points="7 3 7 8 15 8"></polyline>
                    </svg>
                    Update Alumni Record
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Re-populate student dropdown on batch change
    document.getElementById('batch').addEventListener('change', function () {
        let batch = this.value;
        if (batch) {
            fetch(`/get-students-by-batch?batch=${batch}`)
                .then(res => res.json())
                .then(data => {
                    let select = document.getElementById('user_id');
                    select.innerHTML = '<option value="">Select a Student</option>';
                    data.forEach(student => {
                        let opt = document.createElement('option');
                        opt.value = student.id;
                        opt.textContent = student.name;
                        if (student.id == {{ $alumni->user_id }}) opt.selected = true;
                        select.appendChild(opt);
                    });
                });
        }
    });

    // Auto-load students for current batch on page load
    window.addEventListener('DOMContentLoaded', function () {
        let batch = document.getElementById('batch').value;
        if (batch) document.getElementById('batch').dispatchEvent(new Event('change'));
    });
</script>
@endsection