<x-app-layout title="Users">
    <x-page-header title="Users" eyebrow="Administration" description="Admins manage everything. Employees browse products and place orders.">
        <x-slot:actions><a href="{{ route('users.create') }}" class="btn-primary"><x-icon name="plus" class="h-4 w-4" />Add user</a></x-slot:actions>
    </x-page-header>
    <div class="card card-pad">
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th scope="col">Name</th><th scope="col">Role</th><th scope="col" class="text-right">Orders</th><th scope="col">Joined</th><th scope="col"><span class="sr-only">Actions</span></th></tr></thead>
                <tbody>
                    @foreach ($users as $u)
                        <tr>
                            <td>
                                <a href="{{ route('users.show', $u) }}" class="flex items-center gap-3">
                                    <x-avatar :user="$u" />
                                    <span class="min-w-0"><span class="block font-medium text-fg hover:text-accent">{{ $u->name }}</span><span class="block truncate text-xs text-muted">{{ $u->email }}</span></span>
                                </a>
                            </td>
                            <td><span class="badge {{ $u->isAdmin() ? 'border-accent/50 bg-accent/10 text-accent' : 'border-line-strong text-muted' }}">{{ ucfirst($u->role) }}</span></td>
                            <td class="text-right tabular-nums">{{ $u->orders_count }}</td>
                            <td class="whitespace-nowrap text-muted">{{ $u->created_at?->format('d M Y') }}</td>
                            <td class="text-right"><a href="{{ route('users.edit', $u) }}" class="btn-ghost btn-sm"><x-icon name="edit" class="h-4 w-4" /><span class="sr-only">Edit {{ $u->name }}</span></a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $users->links() }}</div>
    </div>
</x-app-layout>
