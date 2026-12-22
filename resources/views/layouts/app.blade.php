<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', 'Victor Edward - Laravel developer and digital product designer.')">
    <title>@yield('title', 'Victor Edward')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=dm-sans:400,500,600,700|space-grotesk:500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header">
        <nav class="nav shell" aria-label="Main navigation">
            <a class="brand" href="{{ route('welcome') }}" aria-label="Victor Edward home">
                <span>VE</span>
                <strong>Victor Edward</strong>
            </a>

            <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="nav-links">
                <span></span><span></span>
                <span class="sr-only">Toggle menu</span>
            </button>

            <div class="nav-links" id="nav-links">
                <a href="{{ route('about') }}">About</a>
                <a href="{{ route('projects') }}">Projects</a>
                <a href="{{ route('skills') }}">Skills</a>
                <a class="nav-contact" href="{{ route('contact') }}">Let&rsquo;s talk <span>&nearr;</span></a>
            </div>
        </nav>
    </header>

    <main>@yield('content')</main>

    <footer class="footer">
        <div class="shell footer-inner">
            <a class="brand footer-brand" href="{{ route('welcome') }}"><span>VE</span><strong>Victor Edward</strong></a>
            <p>&copy; <span id="year"></span> Victor Edward</p>
            <div class="socials">
                <a href="#">LinkedIn</a>
                <a href="#">GitHub</a>
                <a href="#">Instagram</a>
            </div>
        </div>
    </footer>
</body>
</html>
