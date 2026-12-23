@extends('layout')

@section('title', 'Login - LearnSpace')
@section('subtitle', 'Student Login')

@section('content')
    <section>
        <h2>Login</h2>

        @if ($error)
            <ul class="errors">
                <li>{{ $error }}</li>
            </ul>
        @endif

        <form method="post" class="crud-form">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Username">

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Password">

            <div class="form-buttons">
                <button type="submit">Login</button>
            </div>
        </form>
    </section>
@endsection