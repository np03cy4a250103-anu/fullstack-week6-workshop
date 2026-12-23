@extends('layout')

@section('title', 'Register - LearnSpace')
@section('subtitle', 'Create a Student Account')

@section('content')
    <section>
        <h2>Register</h2>

        @if ($error)
            <ul class="errors">
                <li>{{ $error }}</li>
            </ul>
        @endif

        <form method="post" class="crud-form">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Username" value="{{ $username }}">

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Password">

            <div class="form-buttons">
                <button type="submit">Register</button>
            </div>
        </form>
    </section>
@endsection