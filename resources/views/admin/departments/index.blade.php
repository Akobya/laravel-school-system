@extends('admin.layout')

@section('content')

<title>MHC School - Departments</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    .departments-page {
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

    /* ── Alert ── */
    .alert {
        padding: 12px 18px;
        border-radius: 10px;
        margin-bottom: 1.75rem;
        font-size: 13px;
        font-weight: 500;
    }

    .alert-success {
        background: #E8F7EE;
        color: #1A7A42;
        border: 1px solid #B2E6C1;
    }

    /* ── Main Layout ── */
    .departments-container {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 2rem;
        align-items: flex-start;
    }

    /* ── Form Card ── */
    .form-card {
        background: #fff;
        border: 1px solid #E6E3DA;
        border-radius: 16px;
        padding: 1.75rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.03), 0 4px 12px rgba(0,0,0,0.03);
    }

    .form-card h3 {
        font-size: 16px;
        font-weight: 600;
        color: #1A1A2E;
        margin-bottom: 1.25rem;
    }

    .form-group {
        margin-bottom: 1rem;
    }

    .form-group label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #5C5A55;
        margin-bottom: 4px;
    }

    .form-control {
        width: 100%;
        padding: 9px 12px;
        font-size: 13px;
        font-family: 'DM Sans', sans-serif;
        color: #1A1A2E;
        background: #F8F7F3;
        border: 1px solid #D8D5CC;
        border-radius: 6px;
        outline: none;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
        resize: vertical;
        min-height: 40px;
    }

    .form-control:focus {
        border-color: #2B52CC;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(43, 82, 204, 0.15);
    }

    .btn-submit {
        background: #1A7A42;
        color: #E8F7EE;
        border: 1px solid #1A7A42;
        padding: 9px 16px;
        font-size: 13px;
        font-weight: 500;
        border-radius: 6px;
        cursor: pointer;
        width: 100%;
        transition: all 0.15s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        font-family: 'DM Sans', sans-serif;
        margin-top: 0.5rem;
    }

    .btn-submit:hover {
        background: #12542B;
        border-color: #12542B;
        transform: translateY(-1px);
    }

    /* ── Table Card ── */
    .table-card {
        background: #fff;
        border: 1px solid #E6E3DA;
        border-radius: 16px;
        padding: 1.75rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.03), 0 4px 12px rgba(0,0,0,0.03);
    }

    .table-card h3 {
        font-size: 16px;
        font-weight: 600;
        color: #1A1A2E;
        margin-bottom: 1.25rem;
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
        font-size: 13px;
    }

    th {
        background: #F8F7F3;
        color: #5C5A55;
        font-weight: 600;
        padding: 12px 14px;
        border-bottom: 1px solid #D8D5CC;
        text-transform: uppercase;
        font-size: 10.5px;
        letter-spacing: 0.05em;
    }

    td {
        padding: 12px 14px;
        border-bottom: 1px solid #E6E3DA;
        color: #1A1A2E;
        vertical-align: middle;
    }

    .badge-code {
        font-family: monospace;
        background: #F0EDE5;
        color: #4A4740;
        padding: 2px 6px;
        border-radius: 4px;
        font-size: 12px;
    }

    .action-cell {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .btn-action {
        padding: 6px 10px;
        font-size: 11.5px;
        font-weight: 500;
        text-decoration: none;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        cursor: pointer;
        border: 1px solid transparent;
        transition: all 0.15s ease;
    }

    .btn-edit {
        background: #FEF3E2;
        color: #9A5A00;
        border-color: #F8D99B;
    }

    .btn-edit:hover {
        background: #F3E5C8;
    }

    .btn-delete {
        background: #FEEBEF;
        color: #A0203A;
        border-color: #F9C5D0;
    }

    .btn-delete:hover {
        background: #FCD7DF;
    }

    /* ── Animations ── */
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .departments-container { animation: fadeUp 0.4s ease both; }

    @media (max-width: 900px) {
        .departments-container {
            grid-template-columns: 1fr;
        }
        .departments-page { padding: 1.5rem 1rem; }
    }
</style>

<div class="departments-page">

    {{-- Page Header --}}
    <div class="page-header">
        <div class="page-header-left">
            <div class="page-icon" style="background: #1A1A2E;">
                <svg viewBox="0 0 24 24">
                    <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/>
                </svg>
            </div>
            <div>
                <div class="page-title">Department Management</div>
                <div class="page-subtitle">Configure faculties and sub-departments</div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    <div class="departments-container">

        {{-- Add Department Form --}}
        <div class="form-card">
            <h3>Add New Department</h3>
            <form action="{{ route('admin.departments.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Department Name</label>
                    <input type="text" name="dept_name" class="form-control" placeholder="e.g. Information & Comm. Tech" required>
                </div>

                <div class="form-group">
                    <label>Short Code</label>
                    <input type="text" name="dept_code" class="form-control" placeholder="e.g. ICT-01" required>
                </div>

                <div class="form-group">
                    <label>Head of Department Name</label>
                    <input type="text" name="head_of_dept" class="form-control" placeholder="e.g. Dr. Jane Doe">
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control" placeholder="Brief description of the department"></textarea>
                </div>

                <button type="submit" class="btn-submit">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                        <polyline points="17 21 17 13 7 13 7 21"></polyline>
                        <polyline points="7 3 7 8 15 8"></polyline>
                    </svg>
                    Save Department
                </button>
            </form>
        </div>

        {{-- Department List Table --}}
        <div class="table-card">
            <h3>Existing Departments</h3>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Department Name</th>
                            <th>Head</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($departments as $dept)
                        <tr>
                            <td><span class="badge-code">{{ $dept->dept_code }}</span></td>
                            <td style="font-weight: 500;">{{ $dept->dept_name }}</td>
                            <td>{{ $dept->head_of_dept ?? 'Not Assigned' }}</td>
                            <td>
                                <div class="action-cell">
                                    <a href="{{ route('admin.departments.edit', $dept->id) }}" class="btn-action btn-edit">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.departments.destroy', $dept->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this department?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-delete">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        
    </div>

</div>

@endsection