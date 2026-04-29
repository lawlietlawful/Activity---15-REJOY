@extends('layouts.sis', ['title' => 'Admin - Students'])

@push('top-actions')
    @php($exportQuery = request()->except('page'))
    <a class="btn btn-green" href="{{ route('students.export.csv', $exportQuery) }}">Export CSV</a>
    <a class="btn btn-green" href="{{ route('students.export.pdf', $exportQuery) }}">Export PDF</a>
    <button class="btn btn-green" type="button" onclick="openStudentModal()">New Student</button>
@endpush

@section('content')
    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:flex-end; gap:12px; flex-wrap:wrap;">
            <div>
                <div style="font-weight:800; color:#0b3b24; font-size:16px;">Students</div>
                <div style="font-size:12px; color:#64748b; margin-top:4px;">Manage student records (Admin only).</div>
            </div>
            <div style="display:flex; gap:8px; flex-wrap:wrap;">
                <div class="pill">Total: {{ $students->total() }}</div>
                <div class="pill">Registered: {{ $registeredCount }}</div>
                <div class="pill" style="background:#fff7ed; border-color:#fed7aa; color:#9a3412;">Not Registered: {{ $unregisteredCount }}</div>
            </div>
        </div>

        <div style="margin-top:12px; padding:12px; border:1px solid #e5e7eb; border-radius:14px; background:#f9fdfb;">
            <form id="filterForm" method="GET" action="/admin/students" style="display:grid; grid-template-columns: 1.2fr 1fr 1fr auto auto; gap:8px; align-items:center;">
                <input id="searchInput" class="field" type="text" name="q" placeholder="Search student ID, name, or course..." value="{{ request('q') }}">
                <select id="courseSelect" class="select" name="course">
                    <option value="">All Courses</option>
                    @foreach($courses as $course)
                        <option value="{{ $course }}" {{ request('course') === $course ? 'selected' : '' }}>{{ $course }}</option>
                    @endforeach
                </select>
                <select class="select" name="reg_status">
                    <option value="">All Status</option>
                    <option value="registered" {{ request('reg_status') === 'registered' ? 'selected' : '' }}>Registered</option>
                    <option value="unregistered" {{ request('reg_status') === 'unregistered' ? 'selected' : '' }}>Not Registered</option>
                </select>
                <button class="btn btn-green btn-sm" type="submit">Filter</button>
                <a class="btn btn-outline btn-sm" href="/admin/students">Reset</a>
            </form>
        </div>

        @if($students->isEmpty())
            <div style="margin-top:12px;" class="card">No records found.</div>
        @else
            <div class="table-wrap" style="margin-top:12px;">
                <table>
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Age</th>
                            <th>Course</th>
                            <th>Account Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $student)
                            <tr>
                                <td style="font-weight:900; color:#0b3b24;">{{ $student->student_id }}</td>
                                <td>{{ $student->first_name }}</td>
                                <td>{{ $student->last_name }}</td>
                                <td>{{ $student->age }}</td>
                                <td><span class="pill">{{ $student->course }}</span></td>
                                <td>
                                    @if($student->userAccount)
                                        <span class="pill">Registered</span>
                                    @else
                                        <span class="pill" style="background:#fff7ed; border-color:#fed7aa; color:#9a3412;">Not Registered</span>
                                    @endif
                                </td>
                                <td>
                                    <div style="display:flex; gap:8px; align-items:center; white-space:nowrap;">
                                        <button class="btn btn-outline btn-sm" type="button"
                                                data-id="{{ $student->id }}"
                                                data-first-name="{{ $student->first_name }}"
                                                data-last-name="{{ $student->last_name }}"
                                                data-age="{{ $student->age }}"
                                                data-course="{{ $student->course }}"
                                                onclick="openStudentFromButton(this)">Edit</button>
                                        <form method="POST" action="/admin/students/{{ $student->id }}" onsubmit="return openDeleteModal(event, this)">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm" type="submit">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-top:10px; display:flex; justify-content:space-between; gap:10px; align-items:center; flex-wrap:wrap;">
                <div style="font-size:12px; color:#64748b;">Page {{ $students->currentPage() }} of {{ $students->lastPage() }}</div>
                <div style="display:flex; gap:8px;">
                    @if($students->onFirstPage())
                        <span class="btn btn-outline btn-sm" style="opacity:0.6; cursor:default;">Previous</span>
                    @else
                        <a class="btn btn-outline btn-sm" href="{{ $students->previousPageUrl() }}">Previous</a>
                    @endif

                    @if($students->hasMorePages())
                        <a class="btn btn-green btn-sm" href="{{ $students->nextPageUrl() }}">Next</a>
                    @else
                        <span class="btn btn-green btn-sm" style="opacity:0.6; cursor:default;">Next</span>
                    @endif
                </div>
            </div>
        @endif
    </div>

    <div id="studentModalBackdrop" style="display:none; position:fixed; inset:0; background:rgba(2,16,10,.55); align-items:center; justify-content:center; padding:16px; z-index:999;">
        <div style="width:100%; max-width:520px; background:#fff; border-radius:14px; padding:18px; border:1px solid #d8e0ea; box-shadow:0 18px 40px rgba(0,0,0,.22);">
            <h3 id="studentModalTitle" style="margin:0 0 14px; color:#146c43;">New Student</h3>
            <form id="studentModalForm" method="POST" action="/admin/students">
                @csrf
                <input type="hidden" id="studentMethod" name="_method" value="POST">

                <label style="display:block; margin-bottom:6px; font-size:13px; font-weight:700;">First Name</label>
                <input id="studentFirstName" type="text" name="first_name" required style="width:100%; border:1px solid #cfd8e3; border-radius:9px; padding:9px 10px; margin-bottom:11px;">

                <label style="display:block; margin-bottom:6px; font-size:13px; font-weight:700;">Last Name</label>
                <input id="studentLastName" type="text" name="last_name" required style="width:100%; border:1px solid #cfd8e3; border-radius:9px; padding:9px 10px; margin-bottom:11px;">

                <label style="display:block; margin-bottom:6px; font-size:13px; font-weight:700;">Age</label>
                <input id="studentAge" type="number" name="age" min="1" required style="width:100%; border:1px solid #cfd8e3; border-radius:9px; padding:9px 10px; margin-bottom:11px;">

                <label style="display:block; margin-bottom:6px; font-size:13px; font-weight:700;">Course</label>
                <input id="studentCourse" type="text" name="course" required style="width:100%; border:1px solid #cfd8e3; border-radius:9px; padding:9px 10px; margin-bottom:11px;">

                <div style="display:flex; justify-content:flex-end; gap:8px; margin-top:6px;">
                    <button class="btn btn-outline" type="button" onclick="closeStudentModal()">Cancel</button>
                    <button id="studentSubmitBtn" class="btn btn-green" type="submit">Save</button>
                </div>
                <div style="margin-top:10px; font-size:12px; color:#64748b;">
                    Student ID will be generated automatically (starting at 20260001).
                </div>
            </form>
        </div>
    </div>

    <div id="deleteModalBackdrop" style="display:none; position:fixed; inset:0; background:rgba(2,16,10,.55); align-items:center; justify-content:center; padding:16px; z-index:999;">
        <div style="width:100%; max-width:500px; background:#fff; border-radius:14px; padding:18px; border:1px solid #d8e0ea; box-shadow:0 18px 40px rgba(0,0,0,.22);">
            <h3 style="margin:0 0 10px; color:#146c43;">Delete Student</h3>
            <p style="margin:0 0 14px; color:#475569;">Are you sure you want to delete this student?</p>
            <div style="display:flex; justify-content:flex-end; gap:8px;">
                <button class="btn btn-outline" type="button" onclick="closeDeleteModal()">Cancel</button>
                <button class="btn btn-danger" type="button" onclick="confirmDelete()">Yes, Delete</button>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    let pendingDeleteForm = null;
    const studentBackdrop = document.getElementById('studentModalBackdrop');
    const deleteBackdrop = document.getElementById('deleteModalBackdrop');
    const studentForm = document.getElementById('studentModalForm');
    const studentMethod = document.getElementById('studentMethod');
    const studentModalTitle = document.getElementById('studentModalTitle');
    const studentSubmitBtn = document.getElementById('studentSubmitBtn');
    const firstNameInput = document.getElementById('studentFirstName');
    const lastNameInput = document.getElementById('studentLastName');
    const ageInput = document.getElementById('studentAge');
    const courseInput = document.getElementById('studentCourse');
    const filterForm = document.getElementById('filterForm');
    const searchInput = document.getElementById('searchInput');
    const courseSelect = document.getElementById('courseSelect');
    let searchDebounceTimer = null;

    function openStudentModal(id = null, firstName = '', lastName = '', age = '', course = '') {
        if (id) {
            studentModalTitle.textContent = 'Edit Student';
            studentSubmitBtn.textContent = 'Update';
            studentForm.action = `/admin/students/${id}`;
            studentMethod.value = 'PUT';
            firstNameInput.value = firstName;
            lastNameInput.value = lastName;
            ageInput.value = age;
            courseInput.value = course;
        } else {
            studentModalTitle.textContent = 'New Student';
            studentSubmitBtn.textContent = 'Save';
            studentForm.action = '/admin/students';
            studentMethod.value = 'POST';
            studentForm.reset();
        }
        studentBackdrop.style.display = 'flex';
        firstNameInput.focus();
    }

    function openStudentFromButton(button) {
        openStudentModal(
            button.dataset.id,
            button.dataset.firstName,
            button.dataset.lastName,
            button.dataset.age,
            button.dataset.course
        );
    }

    function closeStudentModal() {
        studentBackdrop.style.display = 'none';
    }

    function openDeleteModal(event, form) {
        event.preventDefault();
        pendingDeleteForm = form;
        deleteBackdrop.style.display = 'flex';
        return false;
    }
    function closeDeleteModal() {
        pendingDeleteForm = null;
        deleteBackdrop.style.display = 'none';
    }
    function confirmDelete() {
        if (pendingDeleteForm) pendingDeleteForm.submit();
    }

    studentBackdrop.addEventListener('click', function (e) {
        if (e.target === studentBackdrop) closeStudentModal();
    });
    deleteBackdrop.addEventListener('click', function (e) {
        if (e.target === deleteBackdrop) closeDeleteModal();
    });

    if (searchInput && filterForm) {
        searchInput.addEventListener('input', function () {
            const value = searchInput.value.trim();
            window.clearTimeout(searchDebounceTimer);
            if (value.length === 0 || value.length >= 2) {
                searchDebounceTimer = window.setTimeout(function () {
                    filterForm.submit();
                }, 350);
            }
        });
    }
    if (courseSelect && filterForm) {
        courseSelect.addEventListener('change', function () { filterForm.submit(); });
    }
</script>
@endpush

@push('styles')
<style>
    @media (max-width: 980px) {
        #filterForm {
            grid-template-columns: 1fr !important;
        }
    }
</style>
@endpush

