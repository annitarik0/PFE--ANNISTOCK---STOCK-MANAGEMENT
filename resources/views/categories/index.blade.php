<x-app-layout title="Categories">
    <x-page-header title="Categories" eyebrow="Catalog" description="Group products so they are easier to find and report on.">
        <x-slot:actions><a href="{{ route('categories.create') }}" class="btn-primary"><x-icon name="plus" class="h-4 w-4" />Add category</a></x-slot:actions>
    </x-page-header>

    @if ($categories->isEmpty())
        <div class="card"><x-empty-state icon="tag" title="No categories yet"><a href="{{ route('categories.create') }}" class="btn-primary">Create the first one</a></x-empty-state></div>
    @else
        <ul class="stagger grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($categories as $c)
                <li class="card lift flex items-center gap-4 p-5">
                    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-accent/10 font-semibold tracking-tight text-lg text-accent">{{ mb_strtoupper(mb_substr($c->name, 0, 1)) }}</span>
                    <a href="{{ route('categories.show', $c) }}" class="min-w-0 flex-1">
                        <span class="block truncate font-semibold tracking-tight text-lg text-fg hover:text-accent">{{ $c->name }}</span>
                        <span class="block text-sm text-muted">{{ $c->products_count }} {{ Str::plural('product', $c->products_count) }} · {{ (int) $c->units }} units</span>
                    </a>
                    <a href="{{ route('categories.edit', $c) }}" class="btn-ghost px-2.5"><x-icon name="edit" class="h-4 w-4" /><span class="sr-only">Edit {{ $c->name }}</span></a>
                </li>
            @endforeach
        </ul>
    @endif
</x-app-layout>
