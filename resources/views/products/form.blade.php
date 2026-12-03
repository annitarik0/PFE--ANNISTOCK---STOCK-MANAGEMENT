@php($editing = $product->exists)
<x-app-layout :title="$editing ? 'Edit ' . $product->name : 'Add product'">
    <a href="{{ $editing ? route('products.show', $product) : route('products.index') }}" class="mb-4 inline-flex items-center gap-2 text-sm text-muted hover:text-cream"><x-icon name="arrow-left" class="h-4 w-4" />Back</a>
    <x-page-header :title="$editing ? 'Edit product' : 'Add product'" eyebrow="Catalog"
                   :description="$editing ? 'Quantity is changed from the stock form so every change is recorded.' : 'The starting quantity is saved as the opening stock movement.'" />

    <form method="POST" action="{{ $editing ? route('products.update', $product) : route('products.store') }}" enctype="multipart/form-data" class="grid gap-6 lg:grid-cols-3">
        @csrf
        @if ($editing) @method('PUT') @endif

        <section class="card card-pad space-y-5 lg:col-span-2">
            <x-field name="name" label="Name" :value="$product->name" required maxlength="255" />
            <div>
                <label for="f-category" class="label">Category <span class="text-gold" aria-hidden="true">*</span></label>
                <select id="f-category" name="category_id" required class="input @error('category_id') input-error @enderror">
                    <option value="">Choose a category</option>
                    @foreach ($categories as $c)
                        <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
                @error('category_id')<p class="field-error">{{ $message }}</p>@enderror
                @if ($categories->isEmpty())<p class="hint">No categories yet. <a class="text-gold underline" href="{{ route('categories.create') }}">Create one first.</a></p>@endif
            </div>
            <div>
                <label for="f-description" class="label">Description</label>
                <textarea id="f-description" name="description" rows="4" maxlength="2000" class="input">{{ old('description', $product->description) }}</textarea>
            </div>
        </section>

        <section class="card card-pad space-y-5">
            <x-field name="price" type="number" step="0.01" min="0" label="Unit price ($)" :value="$product->price" required />
            @unless ($editing)
                <x-field name="quantity" type="number" min="0" step="1" label="Opening quantity" :value="0" required />
            @endunless
            <x-field name="min_stock" type="number" min="0" step="1" label="Minimum stock" :value="$product->min_stock ?? 10" required hint="Below this level the product shows as low stock." />
            <div>
                <label for="f-image" class="label">Image</label>
                <input id="f-image" name="image" type="file" accept="image/jpeg,image/png,image/webp"
                       class="block w-full text-sm text-muted file:mr-3 file:rounded-lg file:border-0 file:bg-raised file:px-3 file:py-2 file:text-sm file:font-semibold file:text-cream hover:file:bg-line">
                <p class="hint">JPG, PNG or WebP, up to 2 MB.</p>
                @error('image')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="flex gap-2 pt-2">
                <button class="btn-primary flex-1">{{ $editing ? 'Save changes' : 'Create product' }}</button>
                <a href="{{ $editing ? route('products.show', $product) : route('products.index') }}" class="btn-ghost">Cancel</a>
            </div>
        </section>
    </form>
</x-app-layout>
