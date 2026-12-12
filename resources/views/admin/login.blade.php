@extends('layouts.admin')
@section('content')
<h1>Administrator access</h1><form method="post" action="{{ route('admin.authenticate') }}">@csrf<label>Password<input type="password" name="password" autocomplete="current-password" required></label><button>Sign in</button></form>
@endsection