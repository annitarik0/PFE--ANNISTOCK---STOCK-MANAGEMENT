<x-app-layout :title="$category->name">
    <a href="{{ route('categories.index') }}" class="mb-4 inline-flex items-center gap-2 text-sm text-muted hover:text-cream"><x-icon name="arrow-left" class="h-4 w-4" />Categories</a>
    <x-page-header :title="$category->name" eyebrow="Category">
        <x-slot:actions>
            <a href="{{ route('categories.edit', $category) }}" class="btn-secondary"><x-icon name="edit" class="h-4 w-4" />Edit</a>
            <a href="{{ route('products.index', ['category' => $category->id]) }}" class="btn-primary">Browse in catalog</a>
        </x-slot:actions>
    </x-page-header>
    <div class="card card-pad">
        @if ($products->isEmpty())
            <x-empty-state icon="box" title="No products in this category" />
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th scope="col">Product</th><th scope="col" class="text-right">Price</th><th scope="col">Stock</th></tr></thead>
                    <tbody>
                        @foreach ($products as $p)
                            <tr>
                                <td><a href="{{ route('products.show', $p) }}" class="font-medium text-cream hover:text-gold">{{ $p->name }}</a></td>
                                <td class="text-right tabular-nums">{{ $p->formatted_price }}</td>
                                <td><x-stock-badge :product="$p" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $products->links() }}</div>
        @endif
    </div>
</x-app-layout>
