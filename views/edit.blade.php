@extends('layout')

@section('title', 'Edit Resource - LearnSpace')
@section('subtitle', 'Edit Learning Resource')

@section('content')
    <section>
        <h2>Edit Resource</h2>

        @if ($errors)
            <ul class="errors">
                @foreach ($errors as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form method="post" enctype="multipart/form-data" class="crud-form">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" value="{{ $title }}">

            <label for="resource_type">Resource Type</label>
            <input type="text" id="resource_type" name="resource_type" value="{{ $resourceType }}">

            <label for="course_id">Course</label>
            <select id="course_id" name="course_id">
                <option value="">-- Choose a course --</option>
                @foreach ($courses as $c)
                    <option value="{{ (int) $c['CourseID'] }}"
                        {{ (int) $c['CourseID'] === $courseId ? 'selected' : '' }}>
                        {{ $c['CourseName'] }}
                    </option>
                @endforeach
            </select>

            <label for="file">Replace Image (leave empty to keep current image)</label>
            <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

            <div class="form-buttons">
                <button type="submit">Save Changes</button>
                <a href="index.php#resources" class="btn-cancel">Cancel</a>
            </div>
        </form>
    </section>
@endsection