<x-layout title="Admin">
    <h1 class="mb-6 text-3xl font-bold">Admin dashboard</h1>

    <div class="card bg-base-100 shadow-sm">
        <div class="card-body">
            <h2 class="card-title">Welcome, {{ auth()->user()->name }}</h2>
            <p>This page is visible only to users that pass the <code>view-admin</code> gate.</p>
            <div class="stats shadow">
                <div class="stat">
                    <div class="stat-title">Users</div>
                    <div class="stat-value">{{ App\Models\User::count() }}</div>
                </div>
                <div class="stat">
                    <div class="stat-title">Tasks</div>
                    <div class="stat-value">{{ App\Models\Task::count() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
