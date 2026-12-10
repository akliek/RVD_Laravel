<x-layout title="Notes">
    <h1 class="mb-6 text-3xl font-bold">Notes</h1>

    <div class="card bg-base-100 shadow-sm">
        <div class="card-body">
            <h2 class="card-title">Add a note</h2>
            <form action="/notes" method="POST" class="flex flex-col gap-4">
                @csrf
                <textarea name="note" rows="3" class="textarea w-full" placeholder="Write a note..."></textarea>
                <div class="card-actions justify-end">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>

    <h2 class="mb-3 mt-8 text-xl font-semibold">Saved notes</h2>
    <div class="flex flex-col gap-3">
        @forelse ($notes as $note)
            <div class="alert alert-soft">
                <span>{{ $note }}</span>
            </div>
        @empty
            <div class="alert alert-info alert-soft">
                <span>No notes saved yet.</span>
            </div>
        @endforelse
    </div>
</x-layout>
