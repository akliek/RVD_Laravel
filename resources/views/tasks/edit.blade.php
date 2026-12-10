<x-layout :title="'Edit task '.$task->id">
    <h1 class="mb-6 text-3xl font-bold">Edit Task {{ $task->id }}</h1>

    <div class="card bg-base-100 shadow-sm">
        <div class="card-body">
            @if ($errors->any())
                <div role="alert" class="alert alert-error alert-soft">
                    <span>Please fix the errors below.</span>
                </div>
            @endif

            <form action="/tasks/{{ $task->id }}" method="POST" class="flex flex-col gap-2">
                @csrf
                @method('PATCH')

                <fieldset class="fieldset">
                    <legend class="fieldset-legend">Description</legend>
                    <textarea name="description" id="description" rows="3" @class(['textarea w-full', 'textarea-error' => $errors->has('description')])>{{ old('description', $task->description) }}</textarea>
                    @error('description')
                        <p class="label text-error">{{ $message }}</p>
                    @enderror
                </fieldset>

                <fieldset class="fieldset">
                    <legend class="fieldset-legend">Status</legend>
                    <select name="status" id="status" @class(['select w-full', 'select-error' => $errors->has('status')])>
                        @foreach (\App\Models\Task::STATUSES as $status)
                            <option value="{{ $status }}" @selected(old('status', $task->status) === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                    @error('status')
                        <p class="label text-error">{{ $message }}</p>
                    @enderror
                </fieldset>

                <fieldset class="fieldset">
                    <legend class="fieldset-legend">Due date</legend>
                    <input type="date" name="due_date" id="due_date" value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}" @class(['input w-full', 'input-error' => $errors->has('due_date')])>
                    @error('due_date')
                        <p class="label text-error">{{ $message }}</p>
                    @enderror
                </fieldset>

                <div class="card-actions justify-end">
                    <a href="/tasks/{{ $task->id }}" class="btn btn-ghost">Cancel</a>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</x-layout>
