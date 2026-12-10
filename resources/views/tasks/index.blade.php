<x-layout title="Tasks">
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-3xl font-bold">Tasks</h1>
        @can('create', App\Models\Task::class)
            <a href="/tasks/create" class="btn btn-primary">Add a task</a>
        @endcan
    </div>

    <div class="flex flex-col gap-4">
        @forelse ($tasks as $task)
            <div class="card bg-base-100 shadow-sm">
                <div class="card-body">
                    <div class="flex items-start justify-between gap-4">
                        <a href="/tasks/{{ $task->id }}" class="card-title link link-hover">{{ $task->description }}</a>
                        <span @class([
                            'badge',
                            'badge-warning' => $task->status === 'pending',
                            'badge-info' => $task->status === 'in_progress',
                            'badge-success' => $task->status === 'done',
                        ])>{{ $task->status }}</span>
                    </div>
                    @if ($task->due_date)
                        <p class="text-sm text-base-content/60">Due {{ $task->due_date->format('Y-m-d') }}</p>
                    @endif
                    @can('update', $task)
                        <div class="card-actions justify-end">
                            <a href="/tasks/{{ $task->id }}/edit" class="btn btn-outline btn-sm">Edit</a>
                        </div>
                    @endcan
                </div>
            </div>
        @empty
            <div class="alert alert-info alert-soft">
                <span>No tasks yet.</span>
            </div>
        @endforelse
    </div>
</x-layout>
