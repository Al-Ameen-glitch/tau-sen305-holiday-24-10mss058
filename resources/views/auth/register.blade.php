@extends('layouts.app')

@section('content')
<form method="POST" action="{{ route('register') }}" class="col-md-5 mx-auto">
    @csrf
    <h2 class="mb-3">Register</h2>
    <input name="name" value="{{ old('name') }}" placeholder="Name" class="form-control mb-2" required>
    <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" class="form-control mb-2" required>
    <input type="password" name="password" placeholder="Password (8+ characters)" class="form-control mb-2" required>
    <input type="password" name="password_confirmation" placeholder="Confirm password" class="form-control mb-3" required>
    <button class="btn btn-dark w-100">Create account</button>
</form>
@endsection
