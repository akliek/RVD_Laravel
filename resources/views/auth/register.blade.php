<x-layout title="Register">
    <h1 class="mb-6 text-3xl font-bold">Register</h1>

    <div class="card bg-base-100 shadow-sm">
        <div class="card-body">
            <form method="POST" action="/register" class="flex flex-col gap-2">
                @csrf

                <fieldset class="fieldset">
                    <label for="name" class="fieldset-legend">Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" class="input w-full">
                    <x-error name="name" />
                </fieldset>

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

                <fieldset class="fieldset">
                    <label for="password_confirmation" class="fieldset-legend">Confirm Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="input w-full">
                </fieldset>

                <div class="card-actions justify-end">
                    <button type="submit" class="btn btn-primary">Register</button>
                </div>
            </form>
        </div>
    </div>
</x-layout>
