<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Struk Transaksi
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-md mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-3xl border border-slate-800 bg-slate-950/95 shadow-xl shadow-slate-950/40">
                <div class="p-6 font-mono text-slate-100">
                    <div class="text-center space-y-1">
                        <h3 class="text-lg font-bold tracking-widest text-white">TOKO TARIZ</h3>
                        <p class="text-sm text-slate-400">Binjai, North Sumatra</p>
                        <p class="text-xs text-slate-600">--------------------------------</p>
                    </div>
                    <div class="text-xs mt-4 space-y-1 text-slate-300">
                        <p>No: {{ $transaction->invoice_number }}</p>
                        <p>Tgl: {{ $transaction->created_at->format('d/m/Y H:i') }}</p>
                        <p>Kasir: {{ $transaction->user->name }}</p>
                        <p class="text-slate-600">--------------------------------</p>
                    </div>
                    <table class="w-full text-xs my-2 text-slate-200">
                        @foreach($transaction->details as $detail)
                        <tr>
                            <td colspan="3" class="pb-1">{{ $detail->product->name }}</td>
                        </tr>
                        <tr class="text-slate-400">
                            <td>{{ $detail->qty }} x {{ number_format($detail->product->price) }}</td>
                            <td></td>
                            <td class="text-right">{{ number_format($detail->subtotal) }}</td>
                        </tr>
                        @endforeach
                    </table>
                    <p class="text-xs text-slate-600">--------------------------------</p>
                    <table class="w-full text-sm text-slate-100">
                        <tr>
                            <td>Total</td>
                            <td class="text-right font-bold text-white">Rp {{ number_format($transaction->total_price) }}</td>
                        </tr>
                        <tr>
                            <td>Bayar</td>
                            <td class="text-right text-slate-300">Rp {{ number_format($transaction->paid) }}</td>
                        </tr>
                        <tr>
                            <td>Kembali</td>
                            <td class="text-right text-emerald-300">Rp {{ number_format($transaction->change) }}</td>
                        </tr>
                    </table>
                    <p class="text-xs text-center mt-4 text-slate-600">--------------------------------</p>
                    <p class="text-center text-sm text-slate-200">Terima Kasih</p>
                    
                    <div class="text-center mt-6">
                        <a href="{{ route('pos.index') }}" class="rounded-3xl bg-cyan-500 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-cyan-400">Transaksi Baru</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>