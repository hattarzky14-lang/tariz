<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Tambah Barang') }}
                </h2>
                <p class="text-sm text-gray-500">Isi data barang baru untuk stok kasir</p>
            </div>
            <a href="{{ route('products.index') }}" class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50">
                ← Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-3xl border border-slate-800 bg-slate-950/95 shadow-xl shadow-slate-950/40">
                <div class="border-b border-slate-800 bg-gradient-to-r from-slate-900 via-cyan-700 to-cyan-500 px-6 py-5">
                    <h3 class="text-lg font-semibold text-white">Form Tambah Barang</h3>
                    <p class="text-sm text-cyan-100">Lengkapi informasi barang sebelum ditambahkan ke daftar stok</p>
                </div>

                <div class="p-6 text-slate-100">
                    @if ($errors->any())
                        <div class="mb-5 rounded-3xl border border-rose-500/20 bg-rose-500/10 px-4 py-3 text-sm text-rose-200">
                            <ul class="list-disc space-y-1 pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('products.store') }}" method="POST" class="space-y-5">
                        @csrf

                        <div class="grid gap-5 md:grid-cols-2">
                            <div>
                                <label for="name" class="mb-2 block text-sm font-semibold text-slate-200">Nama Barang</label>
                                <input type="text" name="name" id="name" value="{{ old('name') }}"
                                       class="block w-full rounded-3xl border border-slate-800 bg-slate-900/90 px-3 py-2.5 text-slate-100 shadow-sm focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-500/20"
                                       placeholder="Contoh: Kopi Arabica"
                                       required autofocus>
                            </div>

                            <div>
                                <label for="price" class="mb-2 block text-sm font-semibold text-slate-200">Harga</label>
                                <input type="number" name="price" id="price" value="{{ old('price') }}"
                                       class="block w-full rounded-3xl border border-slate-800 bg-slate-900/90 px-3 py-2.5 text-slate-100 shadow-sm focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-500/20"
                                       placeholder="10000"
                                       required>
                            </div>

                            <div>
                                <label for="stock" class="mb-2 block text-sm font-semibold text-slate-200">Stok</label>
                                <input type="number" name="stock" id="stock" value="{{ old('stock') }}"
                                       class="block w-full rounded-3xl border border-slate-800 bg-slate-900/90 px-3 py-2.5 text-slate-100 shadow-sm focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-500/20"
                                       placeholder="10"
                                       required>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-3 border-t border-slate-800 pt-5">
                            <button type="submit" class="rounded-3xl bg-cyan-500 px-5 py-2.5 text-sm font-semibold text-slate-950 shadow-sm hover:bg-cyan-400">
                                Simpan Barang
                            </button>
                            <a href="{{ route('products.index') }}" class="rounded-3xl border border-slate-800 bg-slate-900/90 px-5 py-2.5 text-sm font-semibold text-slate-100 shadow-sm hover:bg-slate-800">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>