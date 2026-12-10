<x-layout :title="'Task '.$task->id">
    <h1 class="mb-6 text-3xl font-bold">Task {{ $task->id }}</h1>

    <div class="card bg-base-100 shadow-sm">
        <div class="card-body">
            <div class="flex items-start justify-between gap-4">
                <p class="text-lg">{{ $task->description }}</p>
                <span @class([
                    'badge',
                    'badge-warning' => $task->status === 'pending',
                    'badge-info' => $task->status === 'in_progress',
                    'badge-success' => $task->status === 'done',
                ])>{{ $task->status }}</span>
            </div>
            <p class="text-sm text-base-content/60">
                Due date: {{ $task->due_date ? $task->due_date->format('Y-m-d') : '—' }}
            </p>

            <div class="card-actions justify-end">
                <a href="/tasks" class="btn btn-ghost">Back to list</a>
                @can('update', $task)
                    <a href="/tasks/{{ $task->id }}/edit" class="btn btn-outline">Edit</a>
                @endcan
                @can('delete', $task)
                    <button type="button" class="btn btn-error btn-outline" onclick="delete_modal.showModal()">Delete</button>
                @endcan
            </div>
        </div>
    </div>

    <dialog id="delete_modal" class="modal">
        <div class="modal-box">
            <h3 class="text-lg font-bold">Delete this task?</h3>
            <p class="py-4">This action cannot be undone.</p>
            <div class="modal-action">
                <form method="dialog">
                    <button class="btn">Cancel</button>
                </form>
                <form method="POST" action="/tasks/{{ $task->id }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-error">Delete</button>
                </form>
            </div>
        </div>
        <form method="dialog" class="modal-backdrop">
            <button>close</button>
        </form>
    </dialog>
</x-layout>
