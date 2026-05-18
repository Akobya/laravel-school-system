@extends('admin.layout')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

<style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    .edit-user-page {
        font-family: 'DM Sans', sans-serif;
        padding: 2.5rem 2rem;
        min-height: 100vh;
        background: #F7F6F2;
    }

    /* ── Page Header ── */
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
    .form-group { margin-bottom: 0.25rem; }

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

    /* ── Actions ── */
    .form-actions {
        display: flex;
        justify-content: flex-end;
        margin-top: 1.5rem;
        gap: 12px;
    }

    .btn-submit {
        background: #2B52CC;
        color: #EBF1FF;
        border: 1px solid #2B52CC;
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
        text-decoration: none;
    }

    .btn-submit:hover {
        background: #1B3AA3;
        border-color: #1B3AA3;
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
        .edit-user-page { padding: 1.5rem 1rem; }
        .form-card { padding: 1.25rem; }
        .form-grid {
            grid-template-columns: 1fr;
        }
        .page-header { flex-direction: column; align-items: stretch; }
    }
</style>

<div class="edit-user-page">

    {{-- Page Header --}}
    <div class="page-header">
        <div class="page-header-left">
            <div class="page-icon" style="background: #2B52CC;">
                <svg viewBox="0 0 24 24">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                </svg>
            </div>
            <div>
                <div class="page-title">Edit User: {{ $user->name }}</div>
                <div class="page-subtitle">Make adjustments to the user record</div>
            </div>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="form-card">
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-grid">

                {{-- Name --}}
                <div class="form-group full-width">
                    <label for="name">Full Name</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ $user->name }}" required>
                </div>

                {{-- Email --}}
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" class="form-control" value="{{ $user->email }}">
                </div>

                {{-- Role --}}
                <div class="form-group">
                    <label for="roleSelect">Role</label>
                    <select name="role" id="roleSelect" class="form-control">
                        <option value="student" {{ $user->role == 'student' ? 'selected' : '' }}>Student</option>
                        <option value="teacher" {{ $user->role == 'teacher' ? 'selected' : '' }}>Teacher</option>
                        <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="dept_head" {{ $user->role == 'dept_head' ? 'selected' : '' }}>Dept Head</option>
                        <option value="dean" {{ $user->role == 'dean' ? 'selected' : '' }}>Dean</option>
                        <option value="financier" {{ $user->role == 'financier' ? 'selected' : '' }}>Financier</option>
                        <option value="alumni_tracker" {{ $user->role == 'alumni_tracker' ? 'selected' : '' }}>Alumni Tracker</option>
                    </select>
                </div>

                {{-- Department --}}
                <div class="form-group">
                    <label for="department_id">Department</label>
                    <select name="department_id" id="department_id" class="form-control">
                        <option value="">-- Select Department --</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" 
                                {{ $user->department_id == $dept->id ? 'selected' : '' }}>
                                {{ $dept->dept_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Badge ID --}}
                <div class="form-group">
                    <label for="badge_id">Badge ID</label>
                    <input type="text" name="badge_id" id="badge_id" class="form-control" value="{{ $user->badge_id }}">
                </div>

                {{-- Phone --}}
                <div class="form-group">
                    <label for="phone">Phone</label>
                    <input type="text" name="phone" id="phone" class="form-control" value="{{ $user->phone }}">
                </div>

                {{-- Level --}}
                <div class="form-group">
                    <label for="level">Level</label>
                    <input type="text" name="level" id="level" class="form-control" value="{{ $user->level }}">
                </div>

                {{-- Batch --}}
                <div class="form-group">
                    <label for="batch">Batch</label>
                    <input type="text" name="batch" id="batch" class="form-control" value="{{ $user->batch }}">
                </div>

                {{-- Status --}}
                <div class="form-group">
                    <label for="status">Status</label>
                    <select name="status" id="status" class="form-control">
                        <option value="active" {{ $user->status == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ $user->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                {{-- Password --}}
                <div class="form-group">
                    <label for="password">New Password (optional)</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Leave blank to keep current">
                </div>

                {{-- Photo --}}
                <div class="form-group full-width" style="margin-top: 0.25rem;">
                    <label for="photo">Profile Photo</label>
                    <input type="file" name="photo" id="photo" class="form-control-file">

                    @if($user->photo)
                        <div style="margin-top:12px;">
                            <img src="{{ asset('storage/' . $user->photo) }}" width="60" height="60" style="border-radius:50%; object-fit:cover; border:1px solid #D8D5CC;" alt="Profile Picture">
                        </div>
                    @endif
                </div>

            </div>

            <div class="form-actions">
                <button type="submit" class="btn-submit">
                    <svg viewBox="0 0 24 24" width="14" height="14" stroke="currentColor" fill="none" stroke-width="2">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                        <polyline points="17 21 17 13 7 13 7 21"></polyline>
                        <polyline points="7 3 7 8 15 8"></polyline>
                    </svg>
                    Update Records
                </button>
            </div>
        </form>
    </div>
</div>

@endsection