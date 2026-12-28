@extends('layout')

@section('content')
<form method="POST" action="{{ route('admin.login') }}" class="card mt-20">
    @csrf
    <h1 class="text-2xl font-bold mb-3">Login Admin</h1>
    <input type="password" name="password" class="input" placeholder="Password" required autofocus>
    <button class="btn w-full">Masuk</button>
</form>
@endsection
