@extends('layouts.auth', [
    'title' => 'Student Signup - Student Information System',
    'leftBadge' => 'Student Registration',
    'leftTitle' => 'Create Your<br>Student Access',
    'leftDescription' => 'Signup is allowed only for Student IDs already created by admin. Your Student ID will be your username when logging in.',
    'leftFooter' => 'Ask admin first if your Student ID is not yet listed.',
    'formTitle' => 'Student Signup',
    'formSubtitle' => 'Register using your existing Student ID in the system.',
])

@push('auth-page-styles')
<style>
    .register-compact .message-slot { min-height: 40px; }
    .register-compact .field-group { margin-bottom: 0; }
    .register-compact label { margin: 8px 0 4px; }
    .register-compact input { padding: 9px 11px; }
    .register-compact .btn { margin-top: 10px; padding: 10px; }
    .register-compact .meta { margin-top: 8px; }
    .register-compact .security-note { margin-top: 10px; padding: 8px 10px; }
</style>
@endpush

@section('form-content')
    <div class="register-compact">
        <div class="message-slot">
            @if($errors->any())
                <div class="alert alert-error">{{ $errors->first() }}</div>
            @endif
        </div>

        <form method="POST" action="/signup">
            @csrf
            <div class="field-group">
                <label>Student ID (Username)</label>
                <input name="student_id" value="{{ old('student_id') }}" placeholder="20260001" required>
            </div>

            <div class="password-grid">
                <div class="field-group">
                    <label>Password</label>
                    <input name="password" type="password" required>
                </div>

                <div class="field-group">
                    <label>Confirm Password</label>
                    <input name="password_confirmation" type="password" required>
                </div>
            </div>

            <button class="btn" type="submit">Create Account</button>
        </form>

        <div class="meta">
            <span>Already registered?</span>
            <a href="/login">Back to login</a>
        </div>

        <div class="security-note">
            Student ID must already exist in admin records.
        </div>
    </div>
@endsection

