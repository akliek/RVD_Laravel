<x-layout title="Log In">
    <h1 class="mb-6 text-3xl font-bold">Log In</h1>

    <div class="card bg-base-100 shadow-sm">
        <div class="card-body">
            <form method="POST" action="/login" class="flex flex-col gap-2">
                @csrf

                <fieldset class="fieldset">
                    <label for="email" class="fieldset-legend">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="input w-full">
                    <x-error name="email" />
                </fieldset>

                <fieldset class="fieldset">
                    <label for="password" class="fieldset-legend">Password</label>
                    <input type="password" id="password" name="password" class="input w-full">
                    <x-error name="password" />
                </fieldset>

                <div class="card-actions justify-end">
                    <button type="submit" class="btn btn-primary">Log In</button>
                </div>
            </form>
        </div>
    </div>
</x-layout>
