@extends('layout')

@section('title', 'Student Learning Platform')

@section('content')
    <section id="home">
        <h2>Welcome to LearnSpace</h2>
        <p>Explore learning materials, improve your skills and discover new knowledge.</p>
        <figure>
            <img src="https://placehold.co/900x300/243b64/ffffff?text=Welcome+to+LearnSpace"
                 alt="LearnSpace online learning platform banner">
            <figcaption>Learn new skills and explore knowledge with LearnSpace.</figcaption>
        </figure>
    </section>

    <section id="courses">
        <h2>Explore Our Courses</h2>
        <div class="course-container">
            @foreach ($courses as $course)
                @php
                    $imgSrc = $courseImages[$course['CourseName']]
                        ?? 'https://placehold.co/400x250/243b64/ffffff?text=' . rawurlencode($course['CourseName']);
                @endphp
                <article class="course-card">
                    <img src="{{ $imgSrc }}" alt="{{ $course['CourseName'] }}">
                    <h3>{{ $course['CourseName'] }}</h3>
                    <p>{{ $course['Description'] ?? '' }}</p>
                    <a href="index.php?course={{ (int) $course['CourseID'] }}#resources">View Resources</a>
                </article>
            @endforeach
        </div>
    </section>

    <section id="resources">
        <h2>Learning Resources</h2>
        <p>Explore useful resources to support your learning journey.</p>

        <!-- Search & Filter Form -->
        <form method="get" action="index.php#resources" class="search-form">
            <input type="search" name="q" placeholder="Search resources..." value="{{ $search }}">

            <select name="course">
                <option value="">All courses</option>
                @foreach ($courses as $c)
                    <option value="{{ (int) $c['CourseID'] }}"
                        {{ (int) $c['CourseID'] === $courseId ? 'selected' : '' }}>
                        {{ $c['CourseName'] }}
                    </option>
                @endforeach
            </select>

            <button type="submit">Search</button>
            <a href="index.php#resources" class="btn-reset">Reset</a>
        </form>

        <!-- Resource Cards Grid -->
        <div class="resource-container">
            @forelse ($resources as $row)
                @include('partials.resource-card', ['resource' => $row])
            @empty
                <p>No resources match your search.</p>
            @endforelse
        </div>

        <!-- Pagination Links -->
        <div class="pagination">
            @for ($i = 1; $i <= $totalPages; $i++)
                @php
                    $linkParams = ['page' => $i];
                    if ($search !== '') {
                        $linkParams['q'] = $search;
                    }
                    if ($courseId !== false && $courseId > 0) {
                        $linkParams['course'] = $courseId;
                    }
                    $url = 'index.php?' . http_build_query($linkParams) . '#resources';
                @endphp
                <a class="{{ $i === $page ? 'active' : '' }}" href="{{ $url }}">{{ $i }}</a>
            @endfor
        </div>
    </section>

    <section id="multimedia">
        <h2>Multimedia Learning</h2>
        <p>Improve your learning experience with video and audio materials.</p>
        <div class="media-container">
            <div class="media-card">
                <h3>Educational Video</h3>
                <p>Watch this video to explore an introduction to web development.</p>
                <video controls width="100%">
                    <source src="https://www.w3schools.com/html/mov_bbb.mp4" type="video/mp4">
                </video>
            </div>
            <div class="media-card">
                <h3>Audio</h3>
                <audio controls>
                    <source src="music.wav" type="audio/wav">
                </audio>
            </div>
        </div>
    </section>

    <section id="about">
        <h2>About LearnSpace</h2>
        <p>LearnSpace is an online student learning platform designed to help students access educational resources, develop new skills and improve their knowledge.</p>
    </section>

    <section id="contact">
        <h2>Contact Us</h2>
        <p>Email: learnspace@example.com</p>
        <p>We welcome students who want to explore and learn new things.</p>
    </section>
@endsection