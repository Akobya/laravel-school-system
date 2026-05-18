@extends('dean.layout')

@section('content')
<div style="padding-bottom: 24px;">
    <h2 style="font-size: 22px; font-weight: 600;">Edit Student Status</h2>
    <p style="color: var(--muted); font-size: 14px;">Update existing record</p>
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

    <form action="{{ route('dean.student-status.update', $studentStatus->id) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Discipline Status -->
        <div style="margin-bottom: 16px;">
            <label style="font-size: 13px; font-weight: 600;">Discipline Status</label>
         <label>Discipline Status</label>

<select name="discipline_status"
        style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;">

    <option value="good" {{ $studentStatus->discipline_status == 'good' ? 'selected' : '' }}>
        Good Standing
    </option>

    <option value="warning" {{ $studentStatus->discipline_status == 'warning' ? 'selected' : '' }}>
        Warning
    </option>

    <option value="bad" {{ $studentStatus->discipline_status == 'bad' ? 'selected' : '' }}>
        Probation
    </option>

</select>
        </div>

        <!-- Behavior Score -->
        <div style="margin-bottom: 16px;">
            <label style="font-size: 13px; font-weight: 600;">Behavior Score</label>
            <input type="number" name="behavior_score" min="0" max="100"
                   value="{{ $studentStatus->behavior_score }}"
                   style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;">
        </div>

        <!-- Note -->
        <div style="margin-bottom: 20px;">
            <label style="font-size: 13px; font-weight: 600;">Note</label>
            <textarea name="behavior_note" rows="4"
                      style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px;">{{ $studentStatus->behavior_note }}</textarea>
        </div>

        <button type="submit"
                style="background: var(--accent); color:white; padding:10px 18px; border:none; border-radius:8px; cursor:pointer;">
            Update Record
        </button>
    </form>

</div>
@endsection