@extends('layouts.app')

@section('title', 'Students')

@section('content')
  <div style="display:flex; justify-content:space-between; align-items:baseline; gap:12px; flex-wrap:wrap;">
    <h2 style="margin:0;">Students</h2>
    <span class="pill">{{ $students->count() }}</span>
  </div>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Student #</th>
        <th>Name</th>
        <th>Course</th>
        <th>Age</th>
        <th>Email</th>
        <th style="width:170px;">Actions</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($students as $s)
        <tr>
          <td class="pill">#{{ $s->id }}</td>
          <td>{{ $s->student_number }}</td>
          <td style="font-weight:700">{{ $s->name }}</td>
          <td>{{ $s->course }}</td>
          <td>{{ $s->age }}</td>
          <td>{{ $s->email }}</td>
          <td>
            <div class="actions">
              <a class="btn" href="{{ route('students.edit', $s) }}">Edit</a>
              <form action="{{ route('students.destroy', $s) }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button class="btn danger" type="submit" onclick="return confirm('Delete this student?')">Delete</button>
              </form>
            </div>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="7" style="color:var(--muted); padding:14px 10px;">No records.</td>
        </tr>
      @endforelse
    </tbody>
  </table>
@endsection