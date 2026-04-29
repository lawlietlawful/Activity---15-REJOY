@extends('layouts.auth', [
    'title' => 'Login - Student Information System',
    'leftBadge' => 'Secure Role-Based Access',
    'leftTitle' => 'Student Information<br>System',
    'leftDescription' => 'Admin can manage student records with full control. Students can only view their own dashboard after verified signup.',
    'leftFooter' => 'Student login uses Student ID as username.',
    'formTitle' => 'Login',
    'formSubtitle' => 'Use admin or your Student ID to continue.',
])

@section('form-content')
    <div class="message-slot">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                {{ $errors->first() }}
            </div>
        @endif
    </div>

    <form method="POST" action="/login">
        @csrf
        <div class="field-group">
            <label>Username</label>
            <input name="username" value="{{ old('username') }}" placeholder="admin or 20260001" required>
        </div>

        <div class="field-group">
            <label>Password</label>
            <input name="password" type="password" placeholder="Enter password" required>
        </div>

        <button class="btn" type="submit">Login</button>
    </form>

    <div class="meta">
        <span>No student account yet?</span>
        <a href="/signup">Sign up</a>
    </div>

    <div class="security-note">Tip: Student username is your 8-digit Student ID.</div>
@endsection

