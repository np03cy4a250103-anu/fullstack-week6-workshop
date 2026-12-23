@extends('layout')

@section('title', 'Delete Resource - LearnSpace')
@section('subtitle', 'Confirm Deletion')

@section('content')
    <section>
        <h2>Delete Resource</h2>

        @if ($error)
            <p class="errors">{{ $error }}</p>
        @endif

        <p style="margin-bottom: 20px;">
            Are you sure you want to delete <strong>{{ $resource['Title'] }}</strong>?
        </p>

        <form method="post" class="form-buttons">
            <button type="submit" class="btn-danger">Yes, delete</button>
            <a href="index.php#resources" class="btn-cancel">Cancel</a>
        </form>
    </section>
@endsection