<x-layout title="Tasks App">
    <div class="hero rounded-box bg-base-100 py-16 shadow-sm">
        <div class="hero-content text-center">
            <div class="max-w-md">
                <h1 class="text-4xl font-bold">Tasks App</h1>
                <p class="py-6">Laravel From Scratch &mdash; a small task manager built step by step.</p>
                @auth
                    <a href="/tasks" class="btn btn-primary">Open my tasks</a>
                @else
                    <a href="/login" class="btn btn-primary">Log In</a>
                @endauth
            </div>
        </div>
    </div>
</x-layout>
