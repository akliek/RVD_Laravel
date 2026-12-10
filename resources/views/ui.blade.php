<x-layout title="UI components">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-3xl font-bold">UI components</h1>

        <label class="flex items-center gap-2">
            <span class="text-sm">Theme</span>
            <select class="select select-sm" onchange="document.documentElement.setAttribute('data-theme', this.value)">
                <option value="light">light</option>
                <option value="dark">dark</option>
                <option value="cupcake">cupcake</option>
                <option value="retro">retro</option>
                <option value="cyberpunk">cyberpunk</option>
                <option value="valentine">valentine</option>
                <option value="synthwave">synthwave</option>
                <option value="forest">forest</option>
            </select>
        </label>
    </div>

    {{-- Button --}}
    <section class="mb-8">
        <h2 class="mb-3 text-xl font-semibold">Button</h2>
        <div class="flex flex-wrap items-center gap-2">
            <button class="btn">Default</button>
            <button class="btn btn-primary">Primary</button>
            <button class="btn btn-secondary">Secondary</button>
            <button class="btn btn-accent">Accent</button>
            <button class="btn btn-success">Success</button>
            <button class="btn btn-error">Error</button>
            <button class="btn btn-outline btn-primary">Outline</button>
            <button class="btn btn-soft btn-primary">Soft</button>
            <button class="btn btn-ghost">Ghost</button>
            <button class="btn btn-primary btn-xs">xs</button>
            <button class="btn btn-primary btn-lg">lg</button>
        </div>
    </section>

    {{-- Card --}}
    <section class="mb-8">
        <h2 class="mb-3 text-xl font-semibold">Card</h2>
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body">
                <h3 class="card-title">Card title</h3>
                <p>A card consists of a body, a title and an actions area.</p>
                <div class="card-actions justify-end">
                    <button class="btn btn-primary">Action</button>
                </div>
            </div>
        </div>
    </section>

    {{-- Navbar --}}
    <section class="mb-8">
        <h2 class="mb-3 text-xl font-semibold">Navbar</h2>
        <div class="navbar rounded-box bg-base-100 shadow-sm">
            <div class="navbar-start">
                <a class="btn btn-ghost text-xl">Logo</a>
            </div>
            <div class="navbar-center">
                <ul class="menu menu-horizontal px-1">
                    <li><a>Home</a></li>
                    <li><a>Docs</a></li>
                </ul>
            </div>
            <div class="navbar-end">
                <button class="btn btn-primary btn-sm">Sign in</button>
            </div>
        </div>
    </section>

    {{-- Input --}}
    <section class="mb-8">
        <h2 class="mb-3 text-xl font-semibold">Input</h2>
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body gap-2">
                <fieldset class="fieldset">
                    <legend class="fieldset-legend">Text input</legend>
                    <input type="text" class="input w-full" placeholder="Type here">
                </fieldset>
                <fieldset class="fieldset">
                    <legend class="fieldset-legend">Select</legend>
                    <select class="select w-full">
                        <option>pending</option>
                        <option>in_progress</option>
                        <option>done</option>
                    </select>
                </fieldset>
                <fieldset class="fieldset">
                    <legend class="fieldset-legend">Textarea</legend>
                    <textarea class="textarea w-full" placeholder="Write something"></textarea>
                </fieldset>
                <div class="flex items-center gap-6">
                    <label class="flex items-center gap-2"><input type="checkbox" class="checkbox" checked> Checkbox</label>
                    <label class="flex items-center gap-2"><input type="checkbox" class="toggle" checked> Toggle</label>
                </div>
            </div>
        </div>
    </section>

    {{-- Alert --}}
    <section class="mb-8">
        <h2 class="mb-3 text-xl font-semibold">Alert</h2>
        <div class="flex flex-col gap-3">
            <div role="alert" class="alert alert-info"><span>Info: a new software update is available.</span></div>
            <div role="alert" class="alert alert-success"><span>Success: your task has been saved.</span></div>
            <div role="alert" class="alert alert-warning"><span>Warning: the due date is very close.</span></div>
            <div role="alert" class="alert alert-error"><span>Error: the description is too short.</span></div>
        </div>
    </section>

    {{-- Modal --}}
    <section class="mb-8">
        <h2 class="mb-3 text-xl font-semibold">Modal</h2>
        <button class="btn btn-primary" onclick="demo_modal.showModal()">Open modal</button>
        <dialog id="demo_modal" class="modal">
            <div class="modal-box">
                <h3 class="text-lg font-bold">Hello!</h3>
                <p class="py-4">Press the button below or click outside to close this modal.</p>
                <div class="modal-action">
                    <form method="dialog">
                        <button class="btn">Close</button>
                    </form>
                </div>
            </div>
            <form method="dialog" class="modal-backdrop">
                <button>close</button>
            </form>
        </dialog>
    </section>
</x-layout>
