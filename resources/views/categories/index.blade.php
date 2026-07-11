<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Daftar Kategori
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-3xl border border-slate-800 bg-slate-950/95 shadow-xl shadow-slate-950/40">
                <div class="p-6 text-slate-100">
                    @if (session('success'))
                        <div class="mb-4 rounded-3xl border border-emerald-500/20 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200">
                            {{ session('success') }}
                        </div>
                    @endif

                    <a href="{{ route('categories.create') }}" class="mb-4 inline-flex items-center rounded-3xl bg-cyan-500 px-4 py-2 text-sm font-semibold text-slate-950 shadow-lg shadow-cyan-500/20 hover:bg-cyan-400">
                        + Tambah Kategori
                    </a>

                    <div class="overflow-hidden rounded-3xl border border-slate-800 bg-slate-900/95">
                        <table class="w-full border-collapse border border-slate-800 text-sm text-slate-200">
                            <thead class="bg-slate-950/90">
                                <tr>
                                    <th class="border border-slate-800 px-4 py-3 text-left">ID</th>
                                    <th class="border border-slate-800 px-4 py-3 text-left">Nama</th>
                                    <th class="border border-slate-800 px-4 py-3 text-left">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-slate-950/95">
                                @forelse($categories as $cat)
                                <tr class="hover:bg-slate-900/80">
                                    <td class="border border-slate-800 px-4 py-3">{{ $cat->id }}</td>
                                    <td class="border border-slate-800 px-4 py-3">{{ $cat->name }}</td>
                                    <td class="border border-slate-800 px-4 py-3">
                                        <a href="{{ route('categories.edit', $cat->id) }}" class="rounded-full bg-amber-500 px-3 py-1.5 text-sm font-medium text-slate-950 hover:bg-amber-400">Edit</a>
                                        <form action="{{ route('categories.destroy', $cat->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin hapus?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-full bg-rose-500 px-3 py-1.5 text-sm font-medium text-white hover:bg-rose-600">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="border border-slate-800 px-4 py-3 text-center text-slate-500">Data kosong</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $categories->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>