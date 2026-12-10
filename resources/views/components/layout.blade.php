@props(['title' => 'Laravel From Scratch', 'theme' => 'light'])
<!DOCTYPE html>
<html lang="en" data-theme="{{ $theme }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>

    {{-- Lab 6: assets compiled by Vite (the reset must be listed before app.css) --}}
    @vite(['resources/scss/reset.scss', 'resources/css/app.css'])

    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body {{ $attributes->merge(['class' => 'min-h-screen bg-base-200']) }}>
    <div class="navbar bg-base-100 shadow-sm">
        <div class="navbar-start">
            <a href="/about" class="btn btn-ghost text-xl">Laravel From Scratch</a>
        </div>
        <div class="navbar-end gap-2">
            <ul class="menu menu-horizontal px-1">
                <li><a href="/about" @class(['menu-active' => request()->is('about')])>About</a></li>
                <li><a href="/notes" @class(['menu-active' => request()->is('notes')])>Notes</a></li>
                <li><a href="/ui" @class(['menu-active' => request()->is('ui')])>UI</a></li>

                @auth
                    <li><a href="/tasks" @class(['menu-active' => request()->is('tasks*')])>Tasks</a></li>
                    @can('view-admin')
                        <li><a href="/admin" @class(['menu-active' => request()->is('admin')])>Admin</a></li>
                    @endcan
                @endauth

                @guest
                    <li><a href="/login" @class(['menu-active' => request()->is('login')])>Log In</a></li>
                    <li><a href="/register" @class(['menu-active' => request()->is('register')])>Register</a></li>
                @endguest
            </ul>

            @auth
                <form method="POST" action="/logout">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline btn-sm">Log Out</button>
                </form>
            @endauth
        </div>
    </div>

    <main class="mx-auto w-full max-w-3xl p-4 sm:p-6">
        {{ $slot }}
    </main>

    <footer class="footer footer-center p-4 text-sm text-base-content/60">
        <p>Laravel From Scratch &mdash; Tailwind CSS &amp; daisyUI</p>
    </footer>
</body>
</html>
