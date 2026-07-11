<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Daftar Barang
                </h2>
                <p class="text-sm text-gray-500">Pantau stok dan kelola barang dagangan Anda</p>
            </div>
            <a href="{{ route('products.create') }}" class="inline-flex items-center rounded-lg bg-orange-500 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-orange-600">
                + Tambah Barang
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 rounded-3xl border border-emerald-500/20 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-6 grid gap-4 md:grid-cols-3">
                <div class="rounded-3xl border border-slate-800 bg-slate-950/95 p-5 shadow-xl shadow-slate-950/20">
                    <p class="text-sm text-slate-400">Total Barang</p>
                    <p class="mt-1 text-2xl font-semibold text-slate-100">{{ $totalProducts }}</p>
                </div>
                <div class="rounded-3xl border border-slate-800 bg-slate-950/95 p-5 shadow-xl shadow-slate-950/20">
                    <p class="text-sm text-slate-400">Stok Tersedia</p>
                    <p class="mt-1 text-2xl font-semibold text-emerald-300">{{ $stockAvailable }}</p>
                </div>
                <div class="rounded-3xl border border-slate-800 bg-slate-950/95 p-5 shadow-xl shadow-slate-950/20">
                    <p class="text-sm text-slate-400">Nilai Stok</p>
                    <p class="mt-1 text-2xl font-semibold text-amber-400">Rp {{ number_format($stockValue) }}</p>
                </div>
            </div>

            <div class="overflow-hidden rounded-3xl border border-slate-800 bg-slate-950/95 shadow-xl shadow-slate-950/30">
                <div class="border-b border-slate-800 bg-slate-900/90 px-4 py-4">
                    <h3 class="text-lg font-semibold text-slate-100">Daftar Stok Barang</h3>
                </div>

                <div class="p-4">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-slate-900/90">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">No</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Nama Barang</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Harga</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Stok</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-800 bg-slate-950/95">
                                @forelse($products as $product)
                                    <tr class="hover:bg-slate-900/80">
                                        <td class="px-4 py-3 text-sm text-slate-300">{{ $loop->iteration }}</td>
                                        <td class="px-4 py-3">
                                            <div class="font-medium text-slate-100">{{ $product->name }}</div>
                                        <div class="text-xs text-slate-500">{{ optional($product->category)->name ?? 'Umum' }}</div>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-slate-300">Rp {{ number_format($product->price) }}</td>
                                        <td class="px-4 py-3">
                                            <span class="rounded-full px-2.5 py-1 text-sm font-medium {{ $product->stock > 0 ? 'bg-emerald-500/10 text-emerald-300' : 'bg-rose-500/10 text-rose-300' }}">
                                                {{ $product->stock }} unit
                                            </span>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="flex flex-wrap gap-2">
                                                <a href="{{ route('products.edit', $product->id) }}" class="rounded-full bg-amber-500 px-3 py-1.5 text-sm font-medium text-slate-950 hover:bg-amber-400">Edit</a>
                                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin hapus barang ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="rounded-full bg-rose-500 px-3 py-1.5 text-sm font-medium text-white hover:bg-rose-600">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-6 text-center text-sm text-slate-500">Belum ada barang</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $products->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>