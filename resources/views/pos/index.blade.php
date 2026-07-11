<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Halaman Kasir') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 rounded-3xl border border-emerald-500/20 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="mb-4 rounded-3xl border border-rose-500/20 bg-rose-500/10 px-4 py-3 text-sm text-rose-200">
                    {{ session('error') }}
                </div>
            @endif

            <div class="grid grid-cols-3 gap-6">
                <!-- Kolom 1: Daftar Produk -->
                <div class="col-span-2 overflow-hidden rounded-3xl border border-slate-800 bg-slate-950/95 shadow-xl shadow-slate-950/30">
                    <div class="p-6 text-slate-100">
                        <h3 class="text-lg font-bold mb-4">Pilih Produk</h3>
                        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                            @forelse ($products as $product)
                                <form action="{{ route('pos.add', $product->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full text-left rounded-3xl border border-slate-800 bg-slate-900/95 p-4 transition hover:border-cyan-400 hover:bg-slate-900">
                                        <div class="font-bold text-slate-100">{{ $product->name }}</div>
                                        <div class="text-sm text-slate-400">Stok: {{ $product->stock }}</div>
                                        <div class="text-cyan-400 font-semibold mt-2">Rp {{ number_format($product->price) }}</div>
                                    </button>
                                </form>
                            @empty
                                <p class="text-slate-400">Tidak ada produk / stok habis.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Kolom 2: Keranjang -->
                <div class="col-span-1 overflow-hidden rounded-3xl border border-slate-800 bg-slate-950/95 shadow-xl shadow-slate-950/30">
                    <div class="p-6 text-slate-100">
                        <h3 class="text-lg font-bold mb-4">Keranjang</h3>
                        
                        @if(count($cart) > 0)
                            <div class="mb-4 rounded-3xl border border-slate-800 bg-slate-900/90 p-4">
                                <table class="w-full text-sm">
                                    @foreach($cart as $id => $item)
                                    <tr class="border-b border-slate-800">
                                        <td class="py-2 text-slate-200">
                                            {{ $item['name'] }} <br>
                                            <span class="text-slate-400">{{ $item['qty'] }} x Rp {{ number_format($item['price']) }}</span>
                                        </td>
                                        <td class="py-2 text-right text-slate-100">
                                            <strong>Rp {{ number_format($item['price'] * $item['qty']) }}</strong>
                                            <form action="{{ route('pos.remove', $id) }}" method="POST" class="mt-1">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="text-rose-400 text-xs hover:text-rose-300">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </table>
                            </div>

                            <div class="text-xl font-bold flex justify-between mb-4 text-slate-100">
                                <span>Total:</span>
                                <span>Rp {{ number_format($totalPrice) }}</span>
                            </div>

                            <!-- Form Pembayaran -->
                            <form action="{{ route('pos.checkout') }}" method="POST">
                                @csrf
                                <div class="mb-4">
                                    <label for="paid" class="block font-medium text-sm text-slate-300">Uang Bayar</label>
                                    <input type="number" name="paid" id="paid" class="block mt-1 w-full rounded-3xl border border-slate-800 bg-slate-900/90 px-3 py-2 text-slate-100 shadow-sm focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-500/30" required min="{{ $totalPrice }}">
                                </div>
                                <button type="submit" class="w-full rounded-3xl bg-cyan-500 px-4 py-2 text-white font-bold hover:bg-cyan-400 transition">
                                    Bayar
                                </button>
                            </form>
                        @else
                            <p class="text-slate-400">Keranjang masih kosong.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>