@extends('layouts.sis', ['title' => 'Student Overview'])

@section('content')
    <div class="card">
        <div style="display:flex; justify-content:space-between; gap:12px; flex-wrap:wrap; align-items:flex-end;">
            <div>
                <div style="font-weight:900; color:#0b3b24; font-size:16px;">Student Overview</div>
                <div style="font-size:12px; color:#64748b; margin-top:4px;">Limited access: view-only dashboard.</div>
            </div>
        </div>

        @if(!$student)
            <div style="margin-top:12px; color:#b91c1c;">
                Student record not found. Please contact the admin.
            </div>
        @else
            <div style="margin-top:12px; display:grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:10px;">
                <div class="card" style="box-shadow:none;">
                    <div class="muted" style="font-size:12px;">Student ID</div>
                    <div style="font-size:20px; font-weight:900; color:#146c43; margin-top:4px;">{{ $student->student_id }}</div>
                </div>
                <div class="card" style="box-shadow:none;">
                    <div class="muted" style="font-size:12px;">Course</div>
                    <div style="margin-top:6px;"><span class="pill">{{ $student->course }}</span></div>
                </div>
                <div class="card" style="box-shadow:none;">
                    <div class="muted" style="font-size:12px;">Full Name</div>
                    <div style="font-size:18px; font-weight:800; margin-top:4px;">{{ $student->first_name }} {{ $student->last_name }}</div>
                </div>
                <div class="card" style="box-shadow:none;">
                    <div class="muted" style="font-size:12px;">Age</div>
                    <div style="font-size:18px; font-weight:800; margin-top:4px;">{{ $student->age }}</div>
                </div>
            </div>

            <div style="margin-top:12px; font-size:12px; color:#64748b;">
                You cannot edit or delete records. If something is incorrect, contact the admin.
            </div>
        @endif
    </div>
@endsection

