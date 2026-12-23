<header>
    <h1>LearnSpace</h1>
    <p>@yield('subtitle', 'Your Gateway to Learning and Knowledge')</p>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="index.php#courses">Courses</a>
    <a href="index.php#resources">Resources</a>
    @if ($isLoggedIn)
        <a href="add.php">+ Add Resource</a>
        <a href="logout.php">Logout ({{ $currentUsername }})</a>
    @else
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    @endif
    <a href="index.php#multimedia">Multimedia</a>
    <a href="index.php#about">About Us</a>
    <a href="index.php#contact">Contact</a>
</nav>