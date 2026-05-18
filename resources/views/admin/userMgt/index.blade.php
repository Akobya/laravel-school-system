@extends('admin.layout')

@section('content')

<title>User Roster - MHC Admin</title>

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'DM Sans', sans-serif; background: #f0f2f5; color: #333; }

    .header { 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        background: #343a40; 
        color: white; 
        padding: 20px 25px; 
        border-radius: 12px; 
        margin-bottom: 20px; 
    }

    .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: bold; }
    .alert-success { background: #dcfce7; color: #16a34a; }

    .top-controls {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .filter-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .filter-bar a {
        text-decoration: none;
        padding: 8px 14px;
        border-radius: 6px;
        background: #e5e7eb;
        color: #374151;
        font-weight: 500;
        font-size: 13px;
        transition: all 0.15s ease;
    }

    .filter-bar a:hover {
        background: #d1d5db;
    }

    .search-form {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .search-input {
        padding: 8px 14px;
        border-radius: 6px;
        border: 1px solid #d1d5db;
        font-family: 'DM Sans', sans-serif;
        font-size: 13px;
        width: 260px;
        outline: none;
        background: #fff;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .search-input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
    }

    .search-btn {
        padding: 8px 16px;
        border-radius: 6px;
        border: 1px solid #2563eb;
        background: #2563eb;
        color: white;
        font-weight: 500;
        font-size: 13px;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .search-btn:hover {
        background: #1d4ed8;
    }

    .table-card { 
        background: white; 
        padding: 20px; 
        border-radius: 12px; 
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05), 0 2px 4px -1px rgba(0,0,0,0.03);
    }

    table { width: 100%; border-collapse: collapse; }

    th { 
        text-align: left; 
        background: #f9fafb; 
        padding: 14px 16px; 
        font-size: 12px;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 1px solid #e5e7eb;
    }

    td { 
        padding: 14px 16px; 
        border-bottom: 1px solid #f3f4f6; 
        vertical-align: middle;
    }

    .user-profile-flex { display: flex; align-items: center; gap: 14px; }

    .avatar { 
        width: 46px; 
        height: 46px; 
        border-radius: 50%; 
        object-fit: cover; 
        background: #f3f4f6;
        border: 1px solid #e5e7eb;
    }

    .badge { padding: 5px 10px; border-radius: 6px; font-size: 11.5px; font-weight: 600; }

    .admin-badge { background: #fee2e2; color: #dc2626; }
    .teacher-badge { background: #dcfce7; color: #16a34a; }
    .student-badge { background: #dbeafe; color: #2563eb; }
    .dept-head-badge { background: #fff3cd; color: #856404; }
    .dean-badge { background: #e0f2fe; color: #0369a1; }
    .financier-badge { background: #fef3c7; color: #92400e; }
    .alumni-badge { background: #ede9fe; color: #5b21b6; }

    .btn-add {
        background: #ffc107;
        color: #333;
        padding: 10px 20px;
        text-decoration: none;
        border-radius: 6px;
        font-weight: bold;
        font-size: 13px;
        transition: filter 0.15s ease;
    }

    .btn-add:hover {
        filter: brightness(0.9);
    }

    .btn-edit {
        color: #2563eb;
        text-decoration: none;
        font-weight: 600;
        font-size: 13px;
    }

    .btn-edit:hover {
        text-decoration: underline;
    }
</style>

<div class="header">
    <div>
        <h2 style="margin:0;">User Management</h2>
        <span style="opacity: 0.8; font-size: 13px;">MHC System Roster</span>
    </div>
    <a href="{{ route('admin.users.create') }}" class="btn-add">+ Register New User</a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        ✓ {{ session('success') }}
    </div>
@endif

<div class="top-controls">
    <div class="filter-bar">
        <a href="{{ route('admin.users.index') }}">All</a>
        <a href="{{ route('admin.users.role', 'student') }}">Students</a>
        <a href="{{ route('admin.users.role', 'teacher') }}">Teachers</a>
        <a href="{{ route('admin.users.role', 'dept_head') }}">Dept Heads</a>
        <a href="{{ route('admin.users.role', 'dean') }}">Deans</a>
        <a href="{{ route('admin.users.role', 'financier') }}">Financiers</a>
        <a href="{{ route('admin.users.role', 'alumni_tracker') }}">Alumni</a>
    </div>

 <form method="GET" action="{{ route('admin.users.index') }}" style="margin-bottom:15px; display:flex; gap:10px;">
    
    <input 
        type="text" 
        name="search" 
        value="{{ request('search') }}"
        placeholder="Search name, email, badge, department..."
        style="padding:8px 12px; border:1px solid var(--border); border-radius:6px; width:250px;"
    >

    <button type="submit" 
        style="padding:8px 12px; border:none; background:#1A1A2E; color:white; border-radius:6px;">
        Search
    </button>

    @if(request('search'))
        <a href="{{ route('admin.users.index') }}" 
           style="padding:8px 12px; background:#ccc; border-radius:6px; text-decoration:none;">
            Reset
        </a>
    @endif

</form>
</div>

<div class="table-card">
    <table>
        <thead>
            <tr>
                <th>User Profile</th>
                <th>Badge ID</th>
                <th>Role</th>
                <th>Department</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($users as $user)
            <tr>
                <td>
                    <div class="user-profile-flex">
                        @if($user->photo)
                            <img src="{{ asset('storage/' . $user->photo) }}" class="avatar" alt="Photo">
                        @else
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}" class="avatar" alt="Avatar">
                        @endif

                        <div>
                            <strong>{{ $user->name }}</strong><br>
                            <small style="color: #6b7280;">{{ $user->email }}</small>
                        </div>
                    </div>
                </td>

                <td><code>{{ $user->badge_id }}</code></td>

                <td>
                    @switch($user->role)
                        @case('admin')
                            <span class="badge admin-badge">Admin</span>
                            @break
                        @case('teacher')
                            <span class="badge teacher-badge">Teacher</span>
                            @break
                        @case('student')
                            <span class="badge student-badge">Student</span>
                            @break
                        @case('dept_head')
                            <span class="badge dept-head-badge">Dept Head</span>
                            @break
                        @case('dean')
                            <span class="badge dean-badge">Dean</span>
                            @break
                        @case('financier')
                            <span class="badge financier-badge">Financier</span>
                            @break
                        @case('alumni_tracker')
                            <span class="badge alumni-badge">Alumni</span>
                            @break
                        @default
                            <span class="badge">Unknown</span>
                    @endswitch
                </td>

                <td>
                    {{ $user->department->dept_name ?? 'Unassigned' }}
                </td>

                <td>
                    <a href="{{ route('admin.users.edit', $user->id) }}" class="btn-edit">Edit</a>
                </td>
            </tr>

            @empty
            <tr>
                <td colspan="5" style="text-align:center; padding: 40px; color: #6b7280;">
                    No users found.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection