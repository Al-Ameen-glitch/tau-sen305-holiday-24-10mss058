@extends('layouts.app')

@section('content')
<form method="POST" action="{{ route('login') }}" class="col-md-5 mx-auto">
    @csrf
    <h2 class="mb-3">Login</h2>
    <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" class="form-control mb-2" required>
    @error("email")
        <div class="text-danger small mb-2">{{ $message }}</div>
    @enderror
    <input type="password" name="password" placeholder="Password" class="form-control mb-3" required>
    @error("password")
        <div class="text-danger small mb-2">{{ $message }}</div>
    @enderror
    <button class="btn btn-dark w-100">Login</button>
</form>
@endsection
