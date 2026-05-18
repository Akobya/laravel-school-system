
@extends('admin.layout')

@section('content')
<div style="max-width: 400px; margin: 20px auto; font-family: sans-serif;">
    <h3>Edit Department</h3>
<form action="{{ route('admin.departments.update', $department->id) }}" method="POST">        @csrf
        @method('PUT') <label>Name:</label>
        <input type="text" name="dept_name" value="{{ $department->dept_name }}" style="width:100%; margin-bottom:10px;">

        <label>Code:</label>
        <input type="text" name="dept_code" value="{{ $department->dept_code }}" style="width:100%; margin-bottom:10px;">

        <label>Head:</label>
        <input type="text" name="head_of_dept" value="{{ $department->head_of_dept }}" style="width:100%; margin-bottom:10px;">

        <button type="submit" style="background: blue; color: white; padding: 10px; border: none; cursor: pointer;">
            Update Department
        </button>
        <a href="{{ route('admin.departments.index') }}">Cancel</a>
    </form>
</div>
@endsection