@extends('dean.layout')

@section('content')
<div style="padding-bottom: 24px;">
    <h2 style="font-size: 22px; font-weight: 600;">Create Student Status</h2>
    <p style="color: var(--muted); font-size: 14px;">Add new discipline and behavior record</p>
</div>

@if ($errors->any())
    <div style="background:#FFF5F5; color:#C53030; padding:12px 16px; border-radius:8px; margin-bottom:20px;">
        <ul style="margin:0; padding-left:18px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div style="background: var(--white); padding: 24px; border-radius: var(--radius); border: 1px solid var(--border);">

    <form action="{{ route('dean.student-status.store') }}" method="POST">
        @csrf

        <!-- Student -->
        <div style="margin-bottom: 16px;">
            <label style="font-size: 13px; font-weight: 600;">Student</label>
            <select name="student_id" style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;">
                <option value="">Select Student</option>
@foreach($students as $student)
                    <option value="{{ $student->id }}">{{ $student->name }}</option>
                @endforeach
            </select>
        </div>

       <!-- Discipline Status -->
<select name="discipline_status" required>
    <option value="good">Good Standing</option>
    <option value="warning">Warning</option>
    <option value="bad">Probation</option>
</select>

        <!-- Behavior Score -->
        <div style="margin-bottom: 16px;">
            <label style="font-size: 13px; font-weight: 600;">Behavior Score (0-100)</label>
            <input type="number" name="behavior_score" min="0" max="100"
                   style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;">
        </div>

        <!-- Note -->
        <div style="margin-bottom: 20px;">
            <label style="font-size: 13px; font-weight: 600;">Note (optional)</label>
            <textarea name="behavior_note" rows="4"
                      style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;"></textarea>
        </div>

        <button type="submit"
                style="background: var(--accent); color:white; padding:10px 18px; border:none; border-radius:8px; cursor:pointer;">
            Save Record
        </button>
    </form>

</div>
@endsection