@extends('layouts.app')
@section('content')
<div class="card" style="max-width:420px;margin:80px auto"><h1>CMS sign in</h1><p class="muted">Use a CMS user from TrackX API.</p>
<form method="post" action="{{ route('cms.login.store') }}">@csrf
<label>Email</label><input type="email" name="email" value="{{ old('email') }}" required autofocus>
<label>Password</label><input type="password" name="password" required>
@error('email')<p class="error">{{ $message }}</p>@enderror
<button type="submit">Sign in</button>
</form></div>
@endsection
