<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Produk
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-3xl border border-slate-800 bg-slate-950/95 shadow-xl shadow-slate-950/40">
                <div class="p-6 text-slate-100">
                    @if ($errors->any())
                        <div class="mb-4 rounded-3xl border border-rose-500/20 bg-rose-500/10 px-4 py-3 text-sm text-rose-200">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('products.update', $product->id) }}" method="POST" class="space-y-5">
                        @csrf
                        @method('PUT')
                        <div class="space-y-4">
                            <div>
                                <label for="name" class="block text-sm font-semibold text-slate-200 mb-2">Nama Produk:</label>
                                <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" class="block w-full rounded-3xl border border-slate-800 bg-slate-900/90 py-2 px-3 text-slate-100 shadow-sm focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-500/20" required>
                            </div>
                            <div>
                                <label for="price" class="block text-sm font-semibold text-slate-200 mb-2">Harga:</label>
                                <input type="number" name="price" id="price" value="{{ old('price', $product->price) }}" class="block w-full rounded-3xl border border-slate-800 bg-slate-900/90 py-2 px-3 text-slate-100 shadow-sm focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-500/20" required>
                            </div>
                            <div>
                                <label for="stock" class="block text-sm font-semibold text-slate-200 mb-2">Stok:</label>
                                <input type="number" name="stock" id="stock" value="{{ old('stock', $product->stock) }}" class="block w-full rounded-3xl border border-slate-800 bg-slate-900/90 py-2 px-3 text-slate-100 shadow-sm focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-500/20" required>
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center gap-3 pt-3">
                            <button type="submit" class="rounded-3xl bg-cyan-500 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-cyan-400">Update</button>
                            <a href="{{ route('products.index') }}" class="rounded-3xl bg-slate-700 px-4 py-2 text-sm font-semibold text-slate-100 hover:bg-slate-600">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>